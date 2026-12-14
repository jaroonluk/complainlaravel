<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleOAuth
{
    public function authorizationUrl(string $state): string
    {
        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);
    }

    public function userFromCode(string $code): array
    {
        $token = Http::asForm()
            ->timeout(8)
            ->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
            ]);

        $accessToken = $token->json('access_token');

        if (! $token->ok() || ! is_string($accessToken) || $accessToken === '') {
            throw new RuntimeException('Google token exchange failed.');
        }

        $profile = Http::withToken($accessToken)
            ->timeout(8)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        $user = $profile->json();

        if (! $profile->ok() || ! is_array($user) || empty($user['email'])) {
            throw new RuntimeException('Google profile request failed.');
        }

        return $user;
    }
}
