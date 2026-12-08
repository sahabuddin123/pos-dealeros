@extends('layouts.auth2')
@section('title', config('app.name', 'Dealer OS'))
@inject('request', 'Illuminate\Http\Request')
@section('content')
<div class="aura-welcome-wrap">
    <div class="aura-auth-card aura-welcome-card">
        <div class="aura-welcome-badge">
            <span class="aura-brand-dot"></span>
            <span>Modern Cloud POS &amp; Inventory Suite</span>
        </div>

        <h1 style="font-size: clamp(2.1rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.03em; margin: 0 0 14px 0; color: var(--aura-text);">
            {{ config('app.name', 'Dealer OS') }}
        </h1>

        <p style="font-size: 1rem; line-height: 1.6; max-width: 460px; margin: 0 auto 30px auto; color: var(--aura-text-muted); font-weight: 500;">
            {{ env('APP_TITLE') ?: 'Manage sales, inventory, orders, invoices, and real-time analytics from one unified workspace.' }}
        </p>

        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 12px;">
            <a href="{{ route('login') }}" class="aura-primary-cta" style="height: 46px; padding: 0 28px; font-size: 14.5px !important;">
                {{ __('business.sign_in') }}
            </a>
            @if (config('constants.allow_registration'))
                <a href="{{ route('business.getRegister') }}" class="aura-glass-btn" style="height: 46px; padding: 0 26px; font-size: 14.5px !important;">
                    {{ __('business.register') }}
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
