@extends('layouts.app')
@section('title', $is_bn ? 'শপ সেটআপ উইজার্ড' : 'Store Setup Wizard')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color:var(--hm-text,#0B1526);">{{ $is_bn ? '৪-ধাপে শপ সেটআপ' : '4-Step Store Setup Wizard' }}</h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'ধাপ ' . $step . ' / ৪' : 'Step ' . $step . ' of 4' }}</p>
        </div>
        <a href="{{ route('home') }}" class="hm-sec-action">{{ $is_bn ? 'হোম' : 'Home' }}</a>
    </div>

    <div class="hm-wizard-steps">
        @for($i = 1; $i <= 4; $i++)
            <div class="hm-wizard-step {{ $i < $step ? 'is-done' : ($i === $step ? 'is-active' : '') }}"></div>
        @endfor
    </div>

    <div class="hm-card">
        @if($step === 1)
            <h2 class="tw-text-base tw-font-bold tw-mt-0">{{ $is_bn ? 'ধাপ ১: ব্যবসার তথ্য' : 'Step 1: Business Details' }}</h2>
            <form method="POST" action="{{ route('mobile.setup-wizard.save') }}">
                @csrf
                <input type="hidden" name="step" value="1">
                <div class="form-group">
                    <label>{{ $is_bn ? 'দোকান / প্রতিষ্ঠানের নাম*' : 'Business Name*' }}</label>
                    <input type="text" name="name" value="{{ $business->name }}" required class="form-control">
                </div>
                <button type="submit" class="btn btn-primary" style="border-radius:12px;background:#185FAD;border-color:#185FAD;font-weight:700;">
                    {{ $is_bn ? 'পরবর্তী ধাপ' : 'Next Step' }} <i class="fa fa-arrow-right"></i>
                </button>
            </form>
        @elseif($step === 2)
            <h2 class="tw-text-base tw-font-bold tw-mt-0">{{ $is_bn ? 'ধাপ ২: ব্যবসার ধরন ও হোম টেমপ্লেট' : 'Step 2: Business Type & Home Layout' }}</h2>
            <form method="POST" action="{{ route('mobile.setup-wizard.save') }}">
                @csrf
                <input type="hidden" name="step" value="2">
                <div class="tw-grid tw-gap-2 tw-mb-3">
                    @foreach($types as $tk => $tmeta)
                        <label class="hm-tile-check-item" style="cursor:pointer;">
                            <input type="radio" name="business_type" value="{{ $tk }}" {{ $active_type === $tk ? 'checked' : '' }}>
                            <span>
                                <strong>{{ $is_bn ? $tmeta['label_bn'] : $tmeta['label_en'] }}</strong><br>
                                <small style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? ($tmeta['subtitle_bn'] ?? '') : ($tmeta['subtitle_en'] ?? '') }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
                <div class="tw-flex tw-gap-2">
                    <a href="{{ route('mobile.setup-wizard', ['step' => 1]) }}" class="btn btn-default" style="border-radius:12px;">{{ $is_bn ? 'আগে' : 'Back' }}</a>
                    <button type="submit" class="btn btn-primary" style="border-radius:12px;background:#185FAD;border-color:#185FAD;font-weight:700;">
                        {{ $is_bn ? 'সেভ ও পরবর্তী' : 'Save & Next' }} <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        @elseif($step === 3)
            <h2 class="tw-text-base tw-font-bold tw-mt-0">{{ $is_bn ? 'ধাপ ৩: পণ্য ও প্রারম্ভিক স্টক' : 'Step 3: Products & Opening Stock' }}</h2>
            <p class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'আপনার বিদ্যমান পণ্যের তথ্য অক্ষুণ্ণ রয়েছে। চাইলে নতুন পণ্য যোগ বা Excel থেকে আমদানি করুন।' : 'Your existing products remain intact. You may add or import additional items below.' }}</p>
            <div class="tw-flex tw-flex-wrap tw-gap-2 tw-mb-3">
                <a href="{{ url('/products/create') }}" class="btn btn-primary" style="border-radius:12px;background:#185FAD;border-color:#185FAD;">
                    <i class="fa fa-plus"></i> {{ $is_bn ? 'নতুন পণ্য যোগ' : 'Add Product' }}
                </a>
                <a href="{{ url('/import-products') }}" class="btn btn-default" style="border-radius:12px;">
                    <i class="fa fa-file-excel"></i> {{ $is_bn ? 'Excel থেকে আমদানি' : 'Import Products' }}
                </a>
            </div>
            <div class="tw-flex tw-gap-2">
                <a href="{{ route('mobile.setup-wizard', ['step' => 2]) }}" class="btn btn-default" style="border-radius:12px;">{{ $is_bn ? 'আগে' : 'Back' }}</a>
                <a href="{{ route('mobile.setup-wizard', ['step' => 4]) }}" class="btn btn-success" style="border-radius:12px;background:#16A34A;border-color:#16A34A;font-weight:700;">
                    {{ $is_bn ? 'শেষ ধাপ' : 'Continue' }} <i class="fa fa-arrow-right"></i>
                </a>
            </div>
        @else
            <div class="tw-text-center tw-py-4">
                <div style="font-size:38px;color:#16A34A;margin-bottom:8px;"><i class="fa fa-check-circle"></i></div>
                <h2 class="tw-text-lg tw-font-bold tw-m-0">{{ $is_bn ? 'অভিনন্দন! সব প্রস্তুত' : 'Setup Complete!' }}</h2>
                <p class="tw-text-xs tw-mt-1" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'আপনার দোকান এখন বিলিং, স্টক ও বাকি আদায়ের জন্য প্রস্তুত।' : 'Your store is configured and ready for POS billing.' }}</p>
                <form method="POST" action="{{ route('mobile.setup-wizard.save') }}" class="tw-mt-4">
                    @csrf
                    <input type="hidden" name="step" value="4">
                    <button type="submit" class="btn btn-success btn-lg" style="border-radius:14px;background:#16A34A;border-color:#16A34A;font-weight:700;">
                        {{ $is_bn ? 'ড্যাশবোর্ডে যান' : 'Go to Dashboard' }}
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
