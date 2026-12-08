<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Rules\ReCaptcha;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Maximum failed login attempts before temporary lockout.
     *
     * @var int
     */
    protected $maxAttempts = 5;

    /**
     * Lockout duration in minutes after exceeding maxAttempts.
     *
     * @var int
     */
    protected $decayMinutes = 5;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * All Utils instance.
     */
    protected $businessUtil;

    protected $moduleUtil;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(BusinessUtil $businessUtil, ModuleUtil $moduleUtil)
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('throttle:15,1')->only('login');
        $this->businessUtil = $businessUtil;
        $this->moduleUtil = $moduleUtil;
    }

    public function showLoginForm()
    {
        $captcha_svg = base64_encode($this->generateCaptchaSvg());

        return view('auth.login', compact('captcha_svg'));
    }

    /**
     * Serve a fresh manual CAPTCHA SVG challenge for the login form.
     */
    public function captcha()
    {
        return response($this->generateCaptchaSvg(), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    /**
     * Generate a crisp, human-readable SVG CAPTCHA and store its HMAC digest in session.
     */
    protected function generateCaptchaSvg(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        session([
            'login_captcha' => [
                'hash' => hash_hmac('sha256', $code, (string) config('app.key')),
                'expires_at' => now()->addMinutes(10)->timestamp,
            ],
        ]);

        $width = 168;
        $height = 50;
        $colors = ['#1e293b', '#312e81', '#0f172a', '#1d4ed8', '#334155'];
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$width.'" height="'.$height.'" viewBox="0 0 '.$width.' '.$height.'">';
        $svg .= '<defs><linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">';
        $svg .= '<stop offset="0%" stop-color="#f8fafc"/><stop offset="100%" stop-color="#e0e7ff"/>';
        $svg .= '</linearGradient></defs>';
        $svg .= '<rect width="100%" height="100%" rx="8" fill="url(#bg)"/>';

        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(0, 30);
            $y1 = random_int(8, $height - 8);
            $cx = random_int(45, 120);
            $cy = random_int(5, $height - 5);
            $x2 = random_int(135, $width);
            $y2 = random_int(8, $height - 8);
            $stroke = $colors[array_rand($colors)];
            $svg .= '<path d="M '.$x1.' '.$y1.' Q '.$cx.' '.$cy.' '.$x2.' '.$y2.'" stroke="'.$stroke.'" stroke-opacity="0.28" stroke-width="1.4" fill="none"/>';
        }

        for ($i = 0; $i < 8; $i++) {
            $cx = random_int(8, $width - 8);
            $cy = random_int(6, $height - 6);
            $r = random_int(1, 2);
            $svg .= '<circle cx="'.$cx.'" cy="'.$cy.'" r="'.$r.'" fill="#6366f1" fill-opacity="0.25"/>';
        }

        for ($i = 0; $i < 5; $i++) {
            $x = 18 + ($i * 29) + random_int(-2, 2);
            $y = random_int(32, 38);
            $rot = random_int(-14, 14);
            $color = $colors[array_rand($colors)];
            $char = htmlspecialchars($code[$i], ENT_QUOTES, 'UTF-8');
            $svg .= '<text x="'.$x.'" y="'.$y.'" fill="'.$color.'" font-family="DejaVu Sans, Arial, sans-serif" font-size="25" font-weight="700" transform="rotate('.$rot.' '.$x.' '.$y.')">'.$char.'</text>';
        }

        $svg .= '</svg>';

        return $svg;
    }

    /**
     * Change authentication from email to username
     *
     * @return void
     */
    public function username()
    {
        return 'username';
    }

    public function logout()
    {
        if (auth()->check()) {
            $this->businessUtil->activityLog(auth()->user(), 'logout');
        }

        \Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * The user has been authenticated.
     * Check if the business is active or not.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        $this->businessUtil->activityLog($user, 'login', null, [], false, $user->business_id);

        if (! $user->business->is_active) {
            \Auth::logout();

            return redirect('/login')
              ->with(
                  'status',
                  ['success' => 0, 'msg' => __('lang_v1.business_inactive')]
              );
        } elseif ($user->status != 'active') {
            \Auth::logout();

            return redirect('/login')
              ->with(
                  'status',
                  ['success' => 0, 'msg' => __('lang_v1.user_inactive')]
              );
        } elseif (! $user->allow_login) {
            \Auth::logout();

            return redirect('/login')
                ->with(
                    'status',
                    ['success' => 0, 'msg' => __('lang_v1.login_not_allowed')]
                );
        } elseif (($user->user_type == 'user_customer') && ! $this->moduleUtil->hasThePermissionInSubscription($user->business_id, 'crm_module')) {
            \Auth::logout();

            return redirect('/login')
                ->with(
                    'status',
                    ['success' => 0, 'msg' => __('lang_v1.business_dont_have_crm_subscription')]
                );
        }
    }

    protected function redirectTo()
    {
        $user = \Auth::user();
        if (! $user->can('dashboard.data') && $user->can('sell.create')) {
            return '/pos/create';
        }

        if ($user->user_type == 'user_customer') {
            return 'contact/contact-dashboard';
        }

        return '/home';
    }

    public function validateLogin(Request $request)
    {
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $rules = [
            $this->username() => 'required|string',
            'password' => 'required|string',
            'captcha' => 'required|string',
        ];
        if (config('constants.enable_recaptcha')) {
            $rules['g-recaptcha-response'] = ['required', new ReCaptcha];
        }

        $this->validate($request, $rules);

        $stored = session('login_captcha');
        // One-time challenge: clear immediately to prevent replay across attempts.
        session()->forget('login_captcha');

        $entered = strtoupper(trim((string) $request->input('captcha')));
        $expectedHash = is_array($stored) ? ($stored['hash'] ?? '') : '';
        $expiresAt = is_array($stored) ? ($stored['expires_at'] ?? 0) : 0;
        $enteredHash = hash_hmac('sha256', $entered, (string) config('app.key'));

        if (empty($expectedHash) || $expiresAt < now()->timestamp || ! hash_equals($expectedHash, $enteredHash)) {
            $this->incrementLoginAttempts($request);

            throw ValidationException::withMessages([
                'captcha' => ['Invalid or expired security code. Please try again.'],
            ]);
        }
    }

}
