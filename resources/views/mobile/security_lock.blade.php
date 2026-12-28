@extends('layouts.app')
@section('title', $is_bn ? 'অ্যাপ PIN লক ও সিকিউরিটি' : 'App PIN Lock & Security')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color:var(--hm-text,#0B1526);">{{ $is_bn ? 'অ্যাপ PIN ও বায়োমেট্রিক লক' : 'App PIN & Biometric Security' }}</h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'দোকানের ডিভাইস দ্রুত আনলক ও সুরক্ষিত রাখুন' : 'Secure counter device with 4-digit PIN & device biometric' }}</p>
        </div>
        <a href="{{ route('mobile.profile') }}" class="hm-sec-action">{{ $is_bn ? 'প্রোফাইল' : 'Profile' }}</a>
    </div>

    <div class="hm-card tw-text-center">
        <div class="tw-mb-2">
            <span class="hm-status-badge {{ $has_pin ? 'hm-status-badge--green' : 'hm-status-badge--amber' }}">
                <i class="fa {{ $has_pin ? 'fa-shield-alt' : 'fa-unlock' }}"></i>
                {{ $has_pin ? ($is_bn ? '৪-ডিজিট PIN চালু আছে' : '4-Digit PIN Active') : ($is_bn ? 'কোনো PIN সেট করা নেই' : 'PIN Not Configured') }}
            </span>
        </div>

        @if($has_pin)
            <p class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? '৪-ডিজিটের পিন দিয়ে যাচাই করুন' : 'Enter your 4-digit PIN to test or unlock' }}</p>
            <div class="hm-pin-dots" id="hm_pin_dots">
                <span class="hm-pin-dot"></span><span class="hm-pin-dot"></span><span class="hm-pin-dot"></span><span class="hm-pin-dot"></span>
            </div>
            <div class="hm-pin-pad">
                @foreach([1,2,3,4,5,6,7,8,9,'bio',0,'back'] as $k)
                    <button type="button" class="hm-pin-key js-pin-key" data-key="{{ $k }}">
                        @if($k === 'bio')
                            <i class="fa fa-fingerprint" style="font-size:18px;color:#185FAD;" title="Biometric"></i>
                        @elseif($k === 'back')
                            <i class="fa fa-backspace" style="font-size:16px;"></i>
                        @else
                            {{ $k }}
                        @endif
                    </button>
                @endforeach
            </div>
            <div id="hm_pin_msg" class="tw-text-xs tw-font-bold tw-mt-3"></div>
        @endif

        @if($can_manage)
            <hr style="border-color:var(--hm-border,#EAECF0);margin:18px 0;">
            <form method="POST" action="{{ route('mobile.security-lock.save') }}" class="tw-text-left">
                @csrf
                <div class="form-group">
                    <label>{{ $has_pin ? ($is_bn ? 'নতুন ৪-ডিজিট PIN সেট করুন' : 'Change 4-Digit PIN') : ($is_bn ? 'নতুন ৪-ডিজিট PIN চালু করুন' : 'Enable 4-Digit PIN') }}</label>
                    <input type="password" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" name="pin" required class="form-control" placeholder="••••">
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

    function paintDots() {
        $('#hm_pin_dots .hm-pin-dot').each(function(idx) {
            $(this).toggleClass('is-filled', idx < entered.length);
        });
    }

    function submitPin() {
        $.ajax({
            method: 'POST',
            url: '{{ route('mobile.security-lock.verify') }}',
            data: { _token: $('meta[name="csrf-token"]').attr('content'), pin: entered },
            success: function() {
                $('#hm_pin_msg').css('color', '#16A34A').text(isBn ? 'PIN যাচাই সফল হয়েছে!' : 'PIN verified!');
                entered = '';
                paintDots();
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
