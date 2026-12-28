<?php

namespace App\Rules;

use App\System;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;

class Turnstile implements Rule
{
    public static function isEnabled(): bool
    {
        $sysVal = System::getProperty('enable_turnstile');
        $enabled = $sysVal !== null ? ($sysVal === '1' || $sysVal === 1 || $sysVal === true) : (bool) config('constants.enable_turnstile');

        return $enabled && self::siteKey() !== '' && self::secretKey() !== '';
    }

    public static function siteKey(): string
    {
        $sysVal = trim((string) (System::getProperty('cloudflare_turnstile_site_key') ?? ''));

        return $sysVal !== '' ? $sysVal : trim((string) config('constants.cloudflare_turnstile_site_key'));
    }

    public static function secretKey(): string
    {
        $sysVal = trim((string) (System::getProperty('cloudflare_turnstile_secret_key') ?? ''));

        return $sysVal !== '' ? $sysVal : trim((string) config('constants.cloudflare_turnstile_secret_key'));
    }

    /**
     * Verify the Cloudflare Turnstile response token via Cloudflare Siteverify API.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $secret = self::secretKey();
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
