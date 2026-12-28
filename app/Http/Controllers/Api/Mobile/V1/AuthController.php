<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Business;
use App\BusinessLocation;
use App\Http\Controllers\Controller;
use App\Rules\Turnstile;
use App\User;
use App\Utils\BusinessTypeUtil;
use App\Utils\BusinessUtil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected $businessUtil;

    public function __construct(BusinessUtil $businessUtil)
    {
        $this->businessUtil = $businessUtil;
    }

    /**
     * Public login configuration (Cloudflare Turnstile site key & state).
     */
    public function authConfig()
    {
        return response()->json([
            'turnstile_enabled' => Turnstile::isEnabled(),
            'turnstile_site_key' => Turnstile::siteKey(),
            'widget_url' => url('/api/mobile/v1/turnstile-widget'),
        ]);
    }

    /**
     * Lightweight host page on pos.dealerosbd.xyz for Flutter Turnstile WebView.
     */
    public function turnstileWidget()
    {
        $siteKey = e(Turnstile::siteKey());
        $html = <<<HTML
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
<style>
  body { margin: 0; padding: 6px 0; display: flex; justify-content: center; align-items: center; background: transparent; font-family: sans-serif; }
</style>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
</head>
<body>
<div class="cf-turnstile" data-sitekey="{$siteKey}" data-theme="light" data-callback="onTsSuccess" data-expired-callback="onTsReset" data-error-callback="onTsReset"></div>
<script>
  function onTsSuccess(token) {
    if (window.TurnstileChannel && window.TurnstileChannel.postMessage) {
      window.TurnstileChannel.postMessage(token);
    }
    if (window.parent && window.parent !== window) {
      window.parent.postMessage({ type: 'turnstile', token: token }, '*');
    }
  }
  function onTsReset() {
    if (window.TurnstileChannel && window.TurnstileChannel.postMessage) {
      window.TurnstileChannel.postMessage('');
    }
  }
</script>
</body>
</html>
HTML;

        return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    /**
     * Mobile App Login issuing Passport Bearer access token.
     */
    public function login(Request $request)
    {
        $rules = [
            'username' => 'required|string|max:191',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:100',
        ];

        if (Turnstile::isEnabled()) {
            $rules['cf_turnstile_response'] = ['required', new Turnstile];
        }

        $request->validate($rules, [
            'cf_turnstile_response.required' => __('lang_v1.turnstile_failed'),
        ]);

        $login = trim((string) $request->input('username'));
        $user = User::where('username', $login)
            ->orWhere('email', $login)
            ->orWhere('contact_number', $login)
            ->first();

        if (! $user || ! Hash::check((string) $request->input('password'), (string) $user->password)) {
            return response()->json([
                'message' => __('auth.failed'),
            ], 422);
        }

        if (! $user->business || ! $user->business->is_active) {
            return response()->json([
                'message' => __('lang_v1.business_inactive'),
            ], 403);
        }

        if ($user->status !== 'active') {
            return response()->json([
                'message' => __('lang_v1.user_inactive'),
            ], 403);
        }

        if (! $user->allow_login) {
            return response()->json([
                'message' => __('lang_v1.login_not_allowed'),
            ], 403);
        }

        $this->businessUtil->activityLog($user, 'login', null, ['source' => 'mobile_app'], false, $user->business_id);

        $deviceName = trim((string) $request->input('device_name', 'DealerOS-Mobile')) ?: 'DealerOS-Mobile';
        $accessToken = $user->createToken($deviceName)->accessToken;

        return response()->json(array_merge([
            'token_type' => 'Bearer',
            'access_token' => $accessToken,
        ], $this->buildProfilePayload($user)));
    }

    /**
     * Authenticated user + business + tiles + permissions payload.
     */
    public function me(Request $request)
    {
        return response()->json($this->buildProfilePayload($request->user()));
    }

    /**
     * Revoke current mobile access token.
     */
    public function logout(Request $request)
    {
        $token = $request->user()?->token();
        if ($token) {
            $token->revoke();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Verify 4-digit App PIN against hashed business PIN.
     */
    public function verifyPin(Request $request)
    {
        $request->validate(['pin' => 'required|digits:4']);
        $user = $request->user();
        $business = Business::findOrFail((int) $user->business_id);

        if (! empty($business->app_pin_hash) && Hash::check((string) $request->input('pin'), (string) $business->app_pin_hash)) {
            return response()->json(['success' => true]);
        }

        return response()->json([
            'success' => false,
            'message' => 'ভুল PIN! আবার চেষ্টা করুন।',
        ], 422);
    }

    /**
     * Set or disable 4-digit App PIN (admin or business_settings.access).
     */
    public function setPin(Request $request)
    {
        $user = $request->user();
        $businessId = (int) $user->business_id;
        if (! $this->businessUtil->is_admin($user, $businessId) && ! $user->can('business_settings.access')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $business = Business::findOrFail($businessId);
        if ($request->boolean('disable')) {
            $business->app_pin_hash = null;
            $business->save();

            return response()->json(['success' => true, 'has_pin' => false]);
        }

        $request->validate(['pin' => 'required|digits:4']);
        $business->app_pin_hash = Hash::make((string) $request->input('pin'));
        $business->save();

        return response()->json(['success' => true, 'has_pin' => true]);
    }

    protected function buildProfilePayload(User $user): array
    {
        $businessId = (int) $user->business_id;
        $business = Business::with('currency')->findOrFail($businessId);
        $location = BusinessLocation::where('business_id', $businessId)->active()->first()
            ?? BusinessLocation::where('business_id', $businessId)->first();

        $businessType = BusinessTypeUtil::resolveType($business);
        $catalog = BusinessTypeUtil::tileCatalog($businessId);
        $tiles = BusinessTypeUtil::resolveHomeTiles($business);
        $selectedTileKeys = collect($tiles)->pluck('id')->values()->all();

        $isAdmin = $this->businessUtil->is_admin($user, $businessId);
        $canDashboard = $isAdmin || $user->can('dashboard.data');
        $canEditTiles = $isAdmin || $user->can('business_settings.access');

        $locationParts = array_filter([
            $location->location_id ?? null,
            trim(implode(', ', array_filter([$location->city ?? null, $location->state ?? null]))),
        ]);

        return [
            'user' => [
                'id' => (int) $user->id,
                'first_name' => (string) $user->first_name,
                'last_name' => (string) ($user->last_name ?? ''),
                'full_name' => trim($user->first_name . ' ' . ($user->last_name ?? '')),
                'username' => (string) $user->username,
                'email' => (string) ($user->email ?? ''),
                'role' => $canDashboard ? 'owner' : 'cashier',
                'is_admin' => $isAdmin,
            ],
            'permissions' => [
                'dashboard' => $canDashboard,
                'sell_create' => $isAdmin || $user->can('sell.create'),
                'product_view' => $isAdmin || $user->can('product.view'),
                'purchase_create' => $isAdmin || $user->can('purchase.create'),
                'business_settings' => $canEditTiles,
                'reports' => $isAdmin || $user->can('profit_loss_report.view') || $user->can('stock_report.view'),
            ],
            'business' => [
                'id' => $businessId,
                'name' => (string) $business->name,
                'business_type' => $businessType,
                'time_zone' => (string) ($business->time_zone ?: 'Asia/Dhaka'),
                'currency_symbol' => (string) ($business->currency->symbol ?? '৳'),
                'location_id' => $location ? (int) $location->id : null,
                'location_label' => implode(' · ', $locationParts),
                'has_pin' => ! empty($business->app_pin_hash),
            ],
            'business_types' => array_values(array_map(function ($key, $meta) {
                return array_merge(['id' => $key], $meta);
            }, array_keys(BusinessTypeUtil::types()), BusinessTypeUtil::types())),
            'home_tiles' => array_values($tiles),
            'available_tiles' => array_values($catalog),
            'selected_tile_keys' => $selectedTileKeys,
        ];
    }
}
