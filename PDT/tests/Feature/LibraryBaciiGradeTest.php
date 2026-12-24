<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\CourseSubject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LibraryBaciiGradeTest extends TestCase
{
    use RefreshDatabase;

    protected function actingAsAdmin(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-' . uniqid() . '@test.com',
            'password' => 'secret',
            'status' => 'active',
            'is_approved' => true,
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin);
        $this->withSession([
            'session_version' => (int) Cache::get('session_version:' . $admin->id, 0),
        ]);
    }

    public function test_book_can_be_created_with_science_grade_and_cover_image_url(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);

        $response = $this->postJson('/api/library/books', [
            'title' => 'រូបវិទ្យា ថ្នាក់ទី ១១',
            'author' => 'ក្រសួងអប់រំ',
            'grade' => 'science',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/book.pdf',
            'cover_image_url' => 'https://example.com/cover.jpg',
            'quantity' => 5,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        // Verify via list endpoint that the book is formatted correctly
        $listResponse = $this->getJson('/api/library?paginate=1');
        $listResponse->assertStatus(200);
        $book = collect($listResponse->json('books'))->firstWhere('title', 'រូបវិទ្យា ថ្នាក់ទី ១១');
        $this->assertNotNull($book);
        $this->assertSame('បាក់ឌុប', $book['grade']);
        $this->assertSame('science', $book['grade_value']);
        $this->assertSame('https://example.com/cover.jpg', $book['cover_image_url']);
        $this->assertSame('https://example.com/cover.jpg', $book['cover_image']);
    }

    public function test_book_can_be_created_with_social_grade(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $response = $this->postJson('/api/library/books', [
            'title' => 'ប្រវត្តិវិទ្យា ថ្នាក់ទី ១១',
            'author' => 'ក្រសួងអប់រំ',
            'grade' => 'social',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/book.pdf',
            'quantity' => 3,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        // Verify via list endpoint that the book is formatted correctly
        $listResponse = $this->getJson('/api/library?paginate=1');
        $listResponse->assertStatus(200);
        $book = collect($listResponse->json('books'))->firstWhere('title', 'ប្រវត្តិវិទ្យា ថ្នាក់ទី ១១');
        $this->assertNotNull($book);
        $this->assertSame('បាក់ឌុប', $book['grade']);
        $this->assertSame('social', $book['grade_value']);
    }

    public function test_filter_by_science_grade_returns_only_science_books(): void
    {
        $this->actingAsAdmin();
        $scienceSubject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $socialSubject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);
        $mathSubject = CourseSubject::create(['name' => 'គណិតវិទ្យា', 'code' => 'MTH-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $scienceSubject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Social Book',
            'author' => 'Author',
            'grade' => 'social',
            'course_subject_id' => $socialSubject->id,
            'external_pdf_url' => 'https://example.com/s2.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Math Book',
            'author' => 'Author',
            'grade' => '11',
            'course_subject_id' => $mathSubject->id,
            'external_pdf_url' => 'https://example.com/m1.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1&grade=science');
        $response->assertStatus(200);
        $titles = collect($response->json('books'))->pluck('title')->all();
        $this->assertContains('Science Book', $titles);
        $this->assertNotContains('Social Book', $titles);
        $this->assertNotContains('Math Book', $titles);
    }

    public function test_filter_by_social_grade_returns_only_social_books(): void
    {
        $this->actingAsAdmin();
        $scienceSubject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $socialSubject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $scienceSubject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Social Book',
            'author' => 'Author',
            'grade' => 'social',
            'course_subject_id' => $socialSubject->id,
            'external_pdf_url' => 'https://example.com/s2.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1&grade=social');
        $response->assertStatus(200);
        $titles = collect($response->json('books'))->pluck('title')->all();
        $this->assertContains('Social Book', $titles);
        $this->assertNotContains('Science Book', $titles);
    }

    public function test_filter_by_bacii_includes_science_and_social_books(): void
    {
        $this->actingAsAdmin();
        $scienceSubject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $socialSubject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $scienceSubject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Social Book',
            'author' => 'Author',
            'grade' => 'social',
            'course_subject_id' => $socialSubject->id,
            'external_pdf_url' => 'https://example.com/s2.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1&grade=' . rawurlencode('បាក់ឌុប'));
        $response->assertStatus(200);
        $titles = collect($response->json('books'))->pluck('title')->all();
        $this->assertContains('Science Book', $titles);
        $this->assertContains('Social Book', $titles);
    }

    public function test_edit_book_preserves_grade_value(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);

        $createResponse = $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);
        $bookId = $createResponse->json('book.id');

        $response = $this->postJson('/api/library/books', [
            'id' => $bookId,
            'title' => 'Updated Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('books', [
            'id' => $bookId,
            'grade' => 'science',
        ]);
    }

    public function test_existing_book_with_khmer_bacii_grade_is_unchanged(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);

        Book::create([
            'title' => 'Old Bacii Book',
            'author' => 'Author',
            'grade' => 'បាក់ឌុប',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/old.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1');
        $response->assertStatus(200);
        $book = collect($response->json('books'))->firstWhere('title', 'Old Bacii Book');
        $this->assertNotNull($book);
        $this->assertSame('បាក់ឌុប', $book['grade']);
        $this->assertSame('បាក់ឌុប', $book['grade_value']);
    }
}
