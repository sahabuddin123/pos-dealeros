<?php

namespace App\Http\Middleware;

use Closure;

class Superadmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $administrator_list = (string) config('constants.administrator_usernames', '');
        $admins = array_filter(array_map('trim', explode(',', strtolower($administrator_list))));

        if (! empty($request->user()) && ! empty($admins) && in_array(strtolower((string) $request->user()->username), $admins, true)) {
            return $next($request);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
}
