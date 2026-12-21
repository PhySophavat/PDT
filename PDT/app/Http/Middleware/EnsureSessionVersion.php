<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class EnsureSessionVersion
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $key = 'session_version:'.$user->id;
            $current = (int) Cache::get($key, 0);
            $cookie = (int) session('session_version', -1);

            if ($cookie !== $current) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Session revoked, please sign in again.',
                    ], 401);
                }

                return redirect()->route('login')
                    ->with('error', 'Session revoked, please sign in again.');
            }

            session(['session_version' => $current]);
        }

        return $next($request);
    }
}
