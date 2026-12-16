<?php

namespace Tests\Feature;

use App\Http\Controllers\ApiController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NotifVersionCacheTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Cache::setDefaultDriver('database');
        Cache::flush();
    }

    private function controller()
    {
        return new class extends ApiController
        {
            public function exposeEnsureNotifVersionCacheKey(): void
            {
                $this->ensureNotifVersionCacheKey();
            }
        };
    }

    public function test_missing_notif_version_is_seeded_so_increment_works_on_database_store(): void
    {
        $this->assertNull(Cache::get('notif_version'));

        $this->controller()->exposeEnsureNotifVersionCacheKey();

        $this->assertSame(1, Cache::get('notif_version'));
        $this->assertSame(2, Cache::increment('notif_version'));
    }

    public function test_ensure_never_resets_existing_notif_version(): void
    {
        $controller = $this->controller();

        $controller->exposeEnsureNotifVersionCacheKey();
        $controller->exposeEnsureNotifVersionCacheKey();
        $this->assertSame(1, Cache::get('notif_version'));

        Cache::increment('notif_version');
        $controller->exposeEnsureNotifVersionCacheKey();

        $this->assertSame(2, Cache::get('notif_version'));
        $this->assertSame(3, Cache::increment('notif_version'));
    }

    public function test_ensure_reseeds_after_key_is_forgotten(): void
    {
        $controller = $this->controller();

        $controller->exposeEnsureNotifVersionCacheKey();
        Cache::increment('notif_version');
        Cache::forget('notif_version');
        $this->assertNull(Cache::get('notif_version'));

        $controller->exposeEnsureNotifVersionCacheKey();

        $this->assertSame(1, Cache::get('notif_version'));
    }
}
