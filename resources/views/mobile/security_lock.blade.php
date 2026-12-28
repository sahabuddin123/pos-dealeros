@extends('layouts.app')
@section('title', $is_bn ? 'অ্যাপ PIN লক ও সিকিউরিটি' : 'App PIN Lock & Security')

@section('content')
@php
    $bnDigits = ['0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪', '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯'];
@endphp
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color:var(--hm-text,#0B1526);">
                {{ !empty($unlock_mode) ? ($is_bn ? 'স্বাগতম ফিরে — PIN দিন' : 'Welcome Back — Enter PIN') : ($is_bn ? 'অ্যাপ PIN ও বায়োমেট্রিক লক' : 'App PIN & Biometric Security') }}
            </h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color:var(--hm-muted,#5B6B8C);">
                {{ $business->name ?? config('app.name') }} · {{ auth()->user()->first_name }}
            </p>
        </div>
        @if(empty($unlock_mode))
            <a href="{{ route('mobile.profile') }}" class="hm-sec-action">{{ $is_bn ? 'প্রোফাইল' : 'Profile' }}</a>
        @endif
    </div>

    <div class="hm-card tw-text-center">
        <div class="tw-mb-2 tw-flex tw-justify-center tw-flex-wrap tw-gap-2 tw-items-center">
            <span class="hm-status-badge {{ $has_pin ? 'hm-status-badge--green' : 'hm-status-badge--amber' }}">
                <i class="fa {{ $has_pin ? 'fa-shield-alt' : 'fa-unlock' }}"></i>
                {{ $has_pin ? ($is_bn ? '৪-ডিজিট PIN চালু আছে' : '4-Digit PIN Active') : ($is_bn ? 'PIN এখনো সেট করা নেই' : 'PIN Not Configured') }}
            </span>
            @if(empty($unlock_mode))
                <form method="POST" action="{{ route('mobile.security-lock.lock') }}" class="tw-m-0">
                    @csrf
                    <button type="submit" id="hm_lock_now_btn" class="btn btn-xs {{ $has_pin ? 'btn-warning' : 'btn-default' }}"
                        style="border-radius:999px;font-weight:700;"
                        @if(!$has_pin) title="{{ $is_bn ? 'লক করতে আগে নিচে PIN সংরক্ষণ করুন' : 'Save a 4-digit PIN below first' }}" @endif>
                        <i class="fa fa-lock"></i> {{ $is_bn ? 'এখনই লক করুন' : 'Lock Now' }}
                    </button>
                </form>
            @endif
        </div>

        <p class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">
            @if($has_pin)
                {{ $is_bn ? '৪ সংখ্যার PIN দিয়ে আনলক / যাচাই করুন' : 'Enter your 4-digit PIN to unlock or verify' }}
            @else
                {{ $is_bn ? 'নিচের বাংলা কীপ্যাড থেকে ৪ সংখ্যার PIN চাপুন ও সংরক্ষণ করুন' : 'Tap 4 digits on the keypad below and save to enable lock' }}
            @endif
        </p>

        <div class="hm-pin-dots" id="hm_pin_dots" style="gap:10px;">
            @for($i = 0; $i < 4; $i++)
                <span class="hm-pin-dot hm-pin-box" style="width:44px;height:48px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;"></span>
            @endfor
        </div>

        <div class="hm-pin-pad">
            @foreach([1,2,3,4,5,6,7,8,9,'bio',0,'back'] as $k)
                <button type="button" class="hm-pin-key js-pin-key" data-key="{{ $k }}">
                    @if($k === 'bio')
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="1.9" stroke="#185FAD" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M18.9 7a8 8 0 0 1 1.1 5v1a6 6 0 0 0 .8 3" />
                            <path d="M8 11a4 4 0 0 1 8 0v1a10 10 0 0 0 2 6" />
                            <path d="M12 11v2a14 14 0 0 0 2.5 8" />
                            <path d="M8 15a18 18 0 0 0 1.8 6" />
                            <path d="M4.9 19a22 22 0 0 1 -.9 -7v-1a8 8 0 0 1 12 -6.95" />
                        </svg>
                    @elseif($k === 'back')
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M20 6a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-11l-5 -5a1.5 1.5 0 0 1 0 -2l5 -5z" />
                            <path d="M12 10l4 4m0 -4l-4 4" />
                        </svg>
                    @else
                        {{ $is_bn ? ($bnDigits[(string)$k] ?? $k) : $k }}
                    @endif
                </button>
            @endforeach
        </div>

        <div id="hm_pin_msg" class="tw-text-xs tw-font-bold tw-mt-3"></div>

        @if($has_pin)
            <div class="tw-mt-3">
                <a href="{{ action([\App\Http\Controllers\Auth\LoginController::class, 'logout']) }}" class="tw-text-xs tw-font-semibold" style="color:var(--hm-muted,#5B6B8C);">
                    {{ $is_bn ? 'অথবা লগআউট করে পাসওয়ার্ড দিয়ে ঢুকুন' : 'Or sign out & sign in with password' }}
                </a>
            </div>
        @endif

        @if($can_manage && empty($unlock_mode))
            <hr style="border-color:var(--hm-border,#EAECF0);margin:18px 0;">
            <form method="POST" action="{{ route('mobile.security-lock.save') }}" class="tw-text-left" id="hm_save_pin_form">
                @csrf
                <div class="form-group">
                    <label>{{ $has_pin ? ($is_bn ? 'নতুন ৪-ডিজিট PIN পরিবর্তন করুন' : 'Change 4-Digit PIN') : ($is_bn ? 'নতুন ৪-ডিজিট PIN চালু করুন' : 'Enable 4-Digit PIN') }}</label>
                    <input type="password" id="hm_pin_setup_input" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" name="pin" required class="form-control" placeholder="••••">
                </div>
                <div class="tw-flex tw-gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius:12px;background:#185FAD;border-color:#185FAD;font-weight:700;">
                        {{ $is_bn ? 'PIN সংরক্ষণ করুন' : 'Save PIN' }}
                    </button>
                    @if($has_pin)
                        <button type="submit" name="disable_pin" value="1" class="btn btn-danger" formnovalidate style="border-radius:12px;">
                            {{ $is_bn ? 'PIN বন্ধ করুন' : 'Disable PIN' }}
                        </button>
                    @endif
                </div>
            </form>
        @endif
    </div>
</div>
@endsection

@section('javascript')
<script>
$(function() {
    var entered = '';
    var isBn = {{ $is_bn ? 'true' : 'false' }};
    var hasPin = {{ $has_pin ? 'true' : 'false' }};
    var unlockMode = {{ !empty($unlock_mode) ? 'true' : 'false' }};

    function paintDots() {
        $('#hm_pin_dots .hm-pin-box').each(function(idx) {
            var filled = idx < entered.length;
            $(this).toggleClass('is-filled', filled).html(filled ? '<span style="color:#fff;">•</span>' : '');
        });
        if (!hasPin && $('#hm_pin_setup_input').length) {
            $('#hm_pin_setup_input').val(entered);
        }
    }

    function submitPin() {
        if (!hasPin) {
            $('#hm_pin_msg').css('color', '#185FAD').text(isBn ? '৪ সংখ্যা নির্বাচন সম্পন্ন — নিচে "PIN সংরক্ষণ করুন" চাপুন।' : '4 digits selected — tap "Save PIN" below.');
            return;
        }
        $.ajax({
            method: 'POST',
            url: '{{ route('mobile.security-lock.verify') }}',
            data: { _token: $('meta[name="csrf-token"]').attr('content'), pin: entered },
            success: function(res) {
                $('#hm_pin_msg').css('color', '#16A34A').text(isBn ? 'PIN যাচাই সফল হয়েছে!' : 'PIN verified!');
                entered = '';
                paintDots();
                if (unlockMode && res && res.redirect) {
                    window.location.href = res.redirect;
                }
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : (isBn ? 'ভুল PIN!' : 'Wrong PIN');
                $('#hm_pin_msg').css('color', '#B42318').text(msg);
                entered = '';
                paintDots();
            }
        });
    }

    $('.js-pin-key').on('click', function() {
        var k = String($(this).data('key'));
        if (k === 'back') {
            entered = entered.slice(0, -1);
            paintDots();
            return;
        }
        if (k === 'bio') {
            if (window.PublicKeyCredential) {
                $('#hm_pin_msg').css('color', '#185FAD').text(isBn ? 'ডিভাইসের বায়োমেট্রিক হার্ডওয়্যার সক্রিয় আছে।' : 'Device WebAuthn biometric capability ready.');
            } else {
                $('#hm_pin_msg').css('color', '#5B6B8C').text(isBn ? 'এই ব্রাউজারে বায়োমেট্রিক সাপোর্ট নেই; ৪-ডিজিট PIN ব্যবহার করুন।' : 'Use 4-digit PIN (biometric unavailable in this browser).');
            }
            return;
        }
        if (entered.length < 4) {
            entered += k;
            paintDots();
            if (entered.length === 4) submitPin();
        }
    });
});
</script>
@endsection
