<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AiChatTest extends TestCase
{
    use RefreshDatabase;

    private const INTERACTIONS_URL = 'https://generativelanguage.googleapis.com/v1beta/interactions';

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush(); // isolate the rate limiter between tests
    }

    private function actingAsStudent(): User
    {
        $user = User::create([
            'name' => 'Student',
            'email' => 'student-'.uniqid().'@test.com',
            'password' => 'secret',
            'status' => 'active',
            'is_approved' => true,
        ]);
        $this->actingAs($user);
        $this->withSession([
            'session_version' => (int) Cache::get('session_version:'.$user->id, 0),
        ]);

        return $user;
    }

    private function fakeGemini(array $body, int $status = 200): void
    {
        Http::preventStrayRequests();
        Http::fake([
            self::INTERACTIONS_URL => Http::response($body, $status),
        ]);
    }

    public function test_unauthenticated_chat_is_rejected(): void
    {
        $this->postJson('/api/ai/chat', ['message' => 'Hello'])->assertStatus(401);
    }

    public function test_guest_chat_allows_five_successful_messages_and_blocks_the_sixth(): void
    {
        config(['services.gemini.api_key' => 'test-key-123']);
        $this->fakeGemini(['id' => 'int_guest', 'output_text' => 'Guest reply']);

        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/api/ai/guest/chat', ['message' => 'Guest message '.$i])
                ->assertOk()
                ->assertJsonPath('remaining', 5 - $i);
        }

        $this->postJson('/api/ai/guest/chat', ['message' => 'Guest message 6'])
            ->assertStatus(429)
            ->assertJsonPath('error', 'guest_limit')
            ->assertJsonPath('remaining', 0);
    }

    public function test_guest_usage_returns_server_side_remaining_allowance(): void
    {
        $this->getJson('/api/ai/guest/usage')
            ->assertOk()
            ->assertJsonPath('limit', 5)
            ->assertJsonPath('remaining', 5);
    }

    public function test_failed_guest_request_does_not_consume_allowance(): void
    {
        config(['services.gemini.api_key' => 'test-key-123']);
        Http::preventStrayRequests();
        Http::fake([
            self::INTERACTIONS_URL => Http::response(['error' => ['message' => 'unavailable']], 503),
        ]);

        $this->postJson('/api/ai/guest/chat', ['message' => 'Failed guest message'])
            ->assertStatus(503)
            ->assertJsonPath('remaining', 5);

        $this->getJson('/api/ai/guest/usage')
            ->assertOk()
            ->assertJsonPath('remaining', 5);
    }

    public function test_new_chat_returns_success_without_server_storage(): void
    {
        $this->actingAsStudent();

        $this->postJson('/api/ai/new-chat')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_chat_returns_reply_and_interaction_id_without_storing_messages(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'test-key-123', 'services.gemini.model' => 'gemini-2.5-flash-lite']);

        $this->fakeGemini(['id' => 'int_abc', 'output_text' => 'សួស្តី! នេះជាចម្លែកជឿជាក់អំពី photosynthesis.']);

        $response = $this->postJson('/api/ai/chat', ['message' => 'Explain photosynthesis']);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('interaction_id', 'int_abc')
            ->assertJsonPath('reply', 'សួស្តី! នេះជាចម្លែកជឿជាក់អំពី photosynthesis.');

        Http::assertSent(function ($request) {
            return $request->url() === self::INTERACTIONS_URL
                && $request->method() === 'POST'
                && $request->hasHeader('x-goog-api-key', 'test-key-123')
                && ($request->data()['input'] ?? '') === 'Explain photosynthesis';
        });

        $this->assertFalse(Schema::hasTable('ai_conversations'));
        $this->assertFalse(Schema::hasTable('ai_messages'));
    }

    public function test_general_question_uses_general_purpose_vat_vat_instruction(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'test-key-123']);

        $this->fakeGemini(['id' => 'int_general', 'output_text' => 'A general answer.']);

        $this->postJson('/api/ai/chat', [
            'message' => 'Give me a Python debugging tip.',
            'language' => 'en',
        ])->assertOk();

        Http::assertSent(function ($request) {
            $instruction = $request->data()['system_instruction'] ?? '';

            return str_contains($instruction, 'You are VAT VAT, a friendly and intelligent general-purpose AI assistant')
                && str_contains($instruction, 'You are not limited to school-related topics.')
                && str_contains($instruction, 'The user prefers English.');
        });
    }

    public function test_follow_up_continues_with_previous_interaction_id(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'test-key-123']);

        Http::preventStrayRequests();
        Http::fake([
            self::INTERACTIONS_URL => Http::response(['id' => 'int_B', 'output_text' => 'second reply'], 200),
        ]);

        $first = $this->postJson('/api/ai/chat', ['message' => 'My name is Ana.'])->assertOk()->json();
        $this->assertSame('int_B', $first['interaction_id']);

        $second = $this->postJson('/api/ai/chat', [
            'message' => 'What is my name?',
            'interaction_id' => 'int_A',
        ])->assertOk()->json();

        $this->assertSame('int_B', $second['interaction_id']);

        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && ($request->data()['previous_interaction_id'] ?? null) === 'int_A');
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'test-key-123']);

        $this->postJson('/api/ai/chat', ['message' => ''])->assertStatus(422);
        $this->postJson('/api/ai/chat', ['message' => str_repeat('a', 5000)])->assertStatus(422);
        $this->postJson('/api/ai/chat', ['message' => 'hi', 'language' => 'french'])->assertStatus(422);
    }

    public function test_expired_conversation_returns_409_and_implies_new_chat(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'test-key-123']);

        Http::preventStrayRequests();
        Http::fake([
            self::INTERACTIONS_URL => Http::response(['error' => ['message' => 'not found']], 400),
        ]);

        $this->postJson('/api/ai/chat', ['message' => 'hi', 'interaction_id' => 'stale_id'])
            ->assertStatus(409)
            ->assertJsonPath('error', 'invalid_conversation');
    }

    public function test_rate_limiting_blocks_excess_requests(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'test-key-123']);
        $this->fakeGemini(['id' => 'int_r', 'output_text' => 'ok']);

        for ($i = 0; $i < 12; $i++) {
            $this->postJson('/api/ai/chat', ['message' => 'message '.$i])->assertOk();
        }

        $this->postJson('/api/ai/chat', ['message' => 'one too many'])->assertStatus(429);
    }

    public function test_api_key_is_never_returned_to_the_client(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'SUPER_SECRET_KEY_DO_NOT_LEAK']);

        $this->fakeGemini(['id' => 'int_x', 'output_text' => 'hello']);

        $response = $this->postJson('/api/ai/chat', ['message' => 'hi']);

        $response->assertOk();
        $this->assertStringNotContainsString('SUPER_SECRET_KEY_DO_NOT_LEAK', $response->getContent());

        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'SUPER_SECRET_KEY_DO_NOT_LEAK'));
    }

    public function test_missing_api_key_returns_503(): void
    {
        $this->actingAsStudent();

        config(['services.gemini.api_key' => null]);
        putenv('GEMINI_API_KEY');
        $_ENV['GEMINI_API_KEY'] = null;
        $_SERVER['GEMINI_API_KEY'] = null;

        $this->postJson('/api/ai/chat', ['message' => 'hi'])
            ->assertStatus(503)
            ->assertJsonPath('error', 'missing_key');
    }

    public function test_delete_chat_is_best_effort_and_reports_outcome(): void
    {
        $this->actingAsStudent();
        config(['services.gemini.api_key' => 'test-key-123']);

        Http::preventStrayRequests();
        Http::fake([
            self::INTERACTIONS_URL.'/int_del' => Http::response([], 200),
        ]);

        $this->deleteJson('/api/ai/chat', ['interaction_id' => 'int_del'])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('deleted', true);
    }
}
