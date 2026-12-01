<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class RequirePhotoToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();

        abort_unless(
            is_string($bearer) && strlen($bearer) <= 256,
            401,
            'A photo API token is required.'
        );

        $token = PersonalAccessToken::findToken($bearer);
        $user = $request->user();

        $ability = $request->isMethod('GET')
            ? 'photos:read'
            : 'photos:write';

        abort_unless(
            $token
                && $user
                && $token->tokenable_type === $user->getMorphClass()
                && (int) $token->tokenable_id === (int) $user->id
                && $token->expires_at
                && $token->expires_at->isFuture()
                && $token->can($ability),
            401,
            'The photo API token is invalid or expired.'
        );

        return $next($request);
    }
}