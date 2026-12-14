<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class RecaptchaVerifier
{
    public function passes(?string $token, ?string $ip): bool
    {
        $secret = (string) config('services.recaptcha.secret');

        if ($secret === '' || $token === null || $token === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]);
        } catch (Throwable) {
            return false;
        }

        return $response->ok() && $response->json('success') === true;
    }
}
