<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSessionVersion
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            try {
                $user = Auth::user();
                $dbVersion = (int) $user->session_version;
                $cookieVersion = (int) session('session_version', -1);

                if ($cookieVersion !== $dbVersion) {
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

                session(['session_version' => $dbVersion]);
            } catch (\Throwable $e) {
            }
        }

        return $next($request);
    }
}
