<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if ($user->role === 'user' && ! $user->email_verified_at) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Email verification is required before accessing this resource.',
                ], 403);
            }

            return redirect()
                ->route('verification.notice')
                ->with('error', 'Please verify your email first.');
        }

        return $next($request);
    }
}
