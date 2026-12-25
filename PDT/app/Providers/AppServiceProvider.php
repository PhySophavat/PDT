<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('ai-chat', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();
            return [
                Limit::perMinute(12)->by($key),
                Limit::perHour(60)->by($key),
                Limit::perDay(300)->by($key),
            ];
        });

        RateLimiter::for('guest-ai', function (Request $request) {
            $key = $request->ip();
            return [
                Limit::perMinute(6)->by($key),
                Limit::perHour(20)->by($key),
                Limit::perDay(100)->by($key),
            ];
        });

        RateLimiter::for('guest-ai-status', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        if (config('app.env') === 'production' || isset($_ENV['VERCEL']) || getenv('VERCEL')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view): void {
            $user = auth()->user();
            $view->with('sidebarMenuItems', $this->getSidebarMenuItems($user));
        });
    }

    private function getSidebarMenuItems(?User $user): array
    {
        if (!$user) {
            return [];
        }

        $menuItems = require database_path('seeders/sidebar_menu.php');

        $filterItem = function (array $item) use ($user, &$filterItem): ?array {
            $ability = $item['ability'] ?? null;
            $roles = $item['roles'] ?? [];
            $permissions = $item['permissions'] ?? [];

            $isAllowed = false;
            if ($roles === [] && $permissions === [] && !$ability) {
                $isAllowed = true;
            } elseif (is_string($ability) && method_exists($user, $ability) && (bool) $user->{$ability}()) {
                $isAllowed = true;
            } elseif (($roles !== [] && $user->hasAnyRole($roles)) || ($permissions !== [] && $user->hasAnyPermission($permissions))) {
                $isAllowed = true;
            }

            if (!$isAllowed) {
                return null;
            }

            if (!empty($item['children'])) {
                $item['children'] = array_values(array_filter(array_map($filterItem, $item['children'])));
                if (empty($item['children']) && empty($item['route'])) {
                    return null;
                }
            }

            return $item;
        };

        return array_values(array_filter(array_map($filterItem, $menuItems)));
    }
}
