<?php

namespace App\Http\Middleware;

use App\Business;
use Closure;
use Illuminate\Http\Request;

class CheckAppPinLock
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->check() || $request->ajax() || $request->expectsJson() || ! $request->isMethod('GET')) {
            return $next($request);
        }

        if (
            $request->is('mobile/security-lock*') ||
            $request->is('logout*') ||
            $request->is('login*') ||
            $request->is('user/switch-language') ||
            $request->is('sells/pos/offline-*') ||
            $request->is('sells/pos/get-product-suggestion')
        ) {
            return $next($request);
        }

        if ($request->session()->get('hm_pin_unlocked')) {
            return $next($request);
        }

        $business_id = (int) $request->session()->get('user.business_id');
        if ($business_id <= 0) {
            return $next($request);
        }

        $pin_hash = Business::where('id', $business_id)->value('app_pin_hash');
        if (! empty($pin_hash)) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()->route('mobile.security-lock', ['unlock' => 1]);
        }

        return $next($request);
    }
}
