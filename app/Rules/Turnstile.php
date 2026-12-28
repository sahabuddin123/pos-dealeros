<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;

class Turnstile implements Rule
{
    /**
     * Verify the Cloudflare Turnstile response token via Cloudflare Siteverify API.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $secret = (string) config('constants.cloudflare_turnstile_secret_key');
        if (empty($secret) || ! is_string($value) || trim($value) === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => trim($value),
                    'remoteip' => request()->ip(),
                ]);

            return $response->successful() && (bool) $response->json('success');
        } catch (\Throwable $e) {
            \Log::warning('Cloudflare Turnstile verification error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('lang_v1.turnstile_failed');
    }
}
