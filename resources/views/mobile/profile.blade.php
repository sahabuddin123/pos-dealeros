@extends('layouts.app')
@section('title', $is_bn ? 'প্রোফাইল ও সেটিংস হাব' : 'Profile, Theme & App Settings')

@section('content')
@php
    $u = auth()->user();
    $cur_lang = session()->get('user.language', config('app.locale', 'en'));
    $initials = strtoupper(substr((string) $u->first_name, 0, 1) . substr((string) $u->last_name, 0, 1)) ?: 'U';
@endphp
<div class="hm-hub-page">
    <div class="hm-card" style="background:linear-gradient(135deg, #185FAD 0%, #0D3F73 100%);color:#FFFFFF;border:0;">
        <div class="tw-flex tw-items-center tw-gap-3">
            <div style="width:52px;height:52px;border-radius:16px;background:rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:18px;flex-shrink:0;">
                {{ $initials }}
            </div>
            <div class="tw-min-w-0 tw-flex-1">
                <h1 class="tw-text-lg tw-font-bold tw-m-0 tw-truncate" style="color:#FFFFFF;">{{ $u->first_name }} {{ $u->last_name }}</h1>
                <p class="tw-text-xs tw-m-0 tw-mt-0.5 tw-truncate" style="color:rgba(255,255,255,0.85);">
                    {{ $business->name ?? config('app.name') }} · {{ $u->email ?: $u->username }}
                </p>
            </div>
        </div>
        <div class="tw-flex tw-flex-wrap tw-gap-2 tw-mt-3">
            <a href="{{ route('user.getProfile') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.18);color:#FFFFFF;border-radius:10px;font-weight:600;">
                <i class="fa fa-user-edit"></i> {{ $is_bn ? 'প্রোফাইল ও পাসওয়ার্ড' : 'Edit Profile & Password' }}
            </a>
            <a href="{{ route('mobile.security-lock') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.18);color:#FFFFFF;border-radius:10px;font-weight:600;">
                <i class="fa fa-lock"></i> {{ $is_bn ? 'অ্যাপ PIN লক' : 'App PIN Lock' }}
            </a>
        </div>
    </div>

    {{-- Theme Picker --}}
    <div class="hm-hub-group">
        <div class="hm-hub-group-title">{{ $is_bn ? 'থিম ও কালার মোড' : 'Appearance & Theme' }}</div>
        <div class="tw-p-3 tw-flex tw-gap-2">
            <button type="button" class="btn btn-default tw-flex-1 js-hm-theme-pick" data-mode="light" style="border-radius:12px;font-weight:700;">
                <i class="fa fa-sun"></i> {{ $is_bn ? 'লাইট' : 'Light' }}
            </button>
            <button type="button" class="btn btn-default tw-flex-1 js-hm-theme-pick" data-mode="dark" style="border-radius:12px;font-weight:700;">
                <i class="fa fa-moon"></i> {{ $is_bn ? 'ডার্ক' : 'Dark' }}
            </button>
            <button type="button" class="btn btn-default tw-flex-1 js-hm-theme-pick" data-mode="auto" style="border-radius:12px;font-weight:700;">
                <i class="fa fa-adjust"></i> {{ $is_bn ? 'অটো' : 'Auto' }}
            </button>
        </div>
    </div>

    {{-- Language Switcher --}}
    <div class="hm-hub-group">
        <div class="hm-hub-group-title">{{ $is_bn ? 'অ্যাপের ভাষা' : 'App Language' }}</div>
        <form method="POST" action="{{ route('user.switchLanguage') }}" class="tw-p-3 tw-flex tw-gap-2 tw-m-0">
            @csrf
            <button type="submit" name="language" value="bn" class="btn tw-flex-1 {{ $cur_lang === 'bn' ? 'btn-primary' : 'btn-default' }}" style="border-radius:12px;font-weight:700;">
                বাংলা (Bangla)
            </button>
            <button type="submit" name="language" value="en" class="btn tw-flex-1 {{ $cur_lang === 'en' ? 'btn-primary' : 'btn-default' }}" style="border-radius:12px;font-weight:700;">
                English
            </button>
        </form>
    </div>

    {{-- Quick Controls --}}
    <div class="hm-hub-group">
        <div class="hm-hub-group-title">{{ $is_bn ? 'সিস্টেম ও শর্টকাট' : 'System & Controls' }}</div>
        <a href="{{ route('mobile.sync') }}" class="hm-hub-link">
            <span class="hm-hub-link-left">
                <span class="hm-hub-link-icon hm-tint-blue">@include('layouts.partials.mobile_icon', ['name' => 'refresh', 'class' => 'tw-size-4'])</span>
                <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'অফলাইন সিঙ্ক কিউ' : 'Offline Sync Queue' }}</span>
            </span>
            <i class="fa fa-chevron-right tw-text-xs" style="color:var(--hm-muted,#5B6B8C);"></i>
        </a>
        <a href="{{ route('mobile.notifications') }}" class="hm-hub-link">
            <span class="hm-hub-link-left">
                <span class="hm-hub-link-icon hm-tint-amber">@include('layouts.partials.mobile_icon', ['name' => 'bell', 'class' => 'tw-size-4'])</span>
                <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'নোটিফিকেশন ও সতর্কতা' : 'Notifications & Alerts' }}</span>
            </span>
            <i class="fa fa-chevron-right tw-text-xs" style="color:var(--hm-muted,#5B6B8C);"></i>
        </a>
        @if(auth()->user()->can('business_settings.access'))
            <a href="{{ route('mobile.setup-wizard') }}" class="hm-hub-link">
                <span class="hm-hub-link-left">
                    <span class="hm-hub-link-icon hm-tint-green">@include('layouts.partials.mobile_icon', ['name' => 'settings', 'class' => 'tw-size-4'])</span>
                    <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'শপ সেটআপ উইজার্ড (৪ ধাপ)' : 'Store Setup Wizard (4 Steps)' }}</span>
                </span>
                <i class="fa fa-chevron-right tw-text-xs" style="color:var(--hm-muted,#5B6B8C);"></i>
            </a>
            <a href="{{ url('/business/settings') }}" class="hm-hub-link">
                <span class="hm-hub-link-left">
                    <span class="hm-hub-link-icon hm-tint-indigo">@include('layouts.partials.mobile_icon', ['name' => 'wrench', 'class' => 'tw-size-4'])</span>
                    <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'পূর্ণ বিজনেস সেটিংস' : 'Full Business Settings' }}</span>
                </span>
                <i class="fa fa-chevron-right tw-text-xs" style="color:var(--hm-muted,#5B6B8C);"></i>
            </a>
        @endif
        <a href="{{ action([\App\Http\Controllers\Auth\LoginController::class, 'logout']) }}" class="hm-hub-link">
            <span class="hm-hub-link-left">
                <span class="hm-hub-link-icon hm-tint-red">@include('layouts.partials.mobile_icon', ['name' => 'lock', 'class' => 'tw-size-4'])</span>
                <span class="tw-text-sm tw-font-bold" style="color:#B42318;">{{ $is_bn ? 'লগআউট করুন' : 'Sign Out' }}</span>
            </span>
            <i class="fa fa-chevron-right tw-text-xs" style="color:#B42318;"></i>
        </a>
    </div>

    {{-- PDF #214: Data Export Hub --}}
    <div class="hm-hub-group">
        <div class="hm-hub-group-title">{{ $is_bn ? 'ডেটা রপ্তানি (Excel / CSV / PDF)' : 'Data Export (Excel / CSV / PDF)' }}</div>
        <a href="{{ url('/products') }}" class="hm-hub-link">
            <span class="hm-hub-link-left">
                <span class="hm-hub-link-icon hm-tint-blue">@include('layouts.partials.mobile_icon', ['name' => 'box', 'class' => 'tw-size-4'])</span>
                <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'পণ্য তালিকা ও দাম রপ্তানি' : 'Export Products & Stock' }}</span>
            </span>
            <span class="hm-status-badge hm-status-badge--blue">Excel</span>
        </a>
        <a href="{{ url('/contacts?type=customer') }}" class="hm-hub-link">
            <span class="hm-hub-link-left">
                <span class="hm-hub-link-icon hm-tint-green">@include('layouts.partials.mobile_icon', ['name' => 'users', 'class' => 'tw-size-4'])</span>
                <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'ক্রেতা ও বাকি তালিকা রপ্তানি' : 'Export Customers & Dues' }}</span>
            </span>
            <span class="hm-status-badge hm-status-badge--blue">Excel</span>
        </a>
        <a href="{{ url('/sells') }}" class="hm-hub-link">
            <span class="hm-hub-link-left">
                <span class="hm-hub-link-icon hm-tint-indigo">@include('layouts.partials.mobile_icon', ['name' => 'receipt', 'class' => 'tw-size-4'])</span>
                <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'বিক্রয় ইতিহাস রপ্তানি' : 'Export Sales History' }}</span>
            </span>
            <span class="hm-status-badge hm-status-badge--blue">Excel / PDF</span>
        </a>
    </div>

    {{-- PDF #216: Desktop Keyboard Shortcuts --}}
    <div class="hm-hub-group">
        <div class="hm-hub-group-title">{{ $is_bn ? 'কীবোর্ড শর্টকাট (ডেস্কটপ POS)' : 'Keyboard Shortcuts (Desktop POS)' }}</div>
        <div class="tw-p-3 tw-grid tw-gap-2">
            @foreach([['Ctrl + K', ($is_bn ? 'সব মেনু খুঁজুন' : 'Search All Menus')], ['F2', ($is_bn ? 'দ্রুত নতুন বিক্রয় (POS)' : 'Quick POS Sale')], ['F4', ($is_bn ? 'পেমেন্ট ও বিল সম্পন্ন' : 'Complete Payment')], ['Esc', ($is_bn ? 'ড্রপডাউন / পপআপ বন্ধ করুন' : 'Close Popups')]] as $kb)
                <div class="tw-flex tw-items-center tw-justify-between tw-text-xs tw-py-1">
                    <span class="tw-font-semibold" style="color:var(--hm-text,#0B1526);">{{ $kb[1] }}</span>
                    <span class="hm-status-badge hm-status-badge--blue" style="font-family:monospace;">{{ $kb[0] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- PDF #217: About Dealer OS --}}
    <div class="hm-card">
        <div class="tw-flex tw-items-center tw-justify-between tw-mb-2">
            <div>
                <div class="tw-text-sm tw-font-extrabold" style="color:var(--hm-text,#0B1526);">Dealer OS · Hybrid Modern</div>
                <div class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">V7.3 · {{ $business->name ?? config('app.name') }}</div>
            </div>
            <span class="hm-status-badge hm-status-badge--green">{{ $is_bn ? 'সক্রিয়' : 'Active' }}</span>
        </div>
        <div class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">
            {{ $is_bn ? 'অফলাইন PWA, বাংলা-প্রথম ইন্টারফেস ও মাল্টি-ট্রেড সাপোর্ট সক্রিয় রয়েছে।' : 'Offline PWA, Bangla-first UI, and multi-trade templates enabled.' }}
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
$(function() {
    var savedMode = localStorage.getItem('dealeros_theme_mode') || (document.documentElement.classList.contains('aura-dark') ? 'dark' : 'light');
    function syncThemeButtons(mode) {
        $('.js-hm-theme-pick').each(function() {
            var m = $(this).data('mode');
            $(this).toggleClass('btn-primary', m === mode).toggleClass('btn-default', m !== mode);
        });
    }
    syncThemeButtons(savedMode);

    $('.js-hm-theme-pick').on('click', function() {
        var mode = $(this).data('mode');
        localStorage.setItem('dealeros_theme_mode', mode);
        var dark = mode === 'dark' || (mode === 'auto' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('aura-dark', dark);
        localStorage.setItem('aura_theme', dark ? 'dark' : 'light');
        syncThemeButtons(mode);
        if (window.toastr) toastr.success({{ $is_bn ? "'থিম পরিবর্তন হয়েছে'" : "'Theme updated'" }});
    });
});
</script>
@endsection
