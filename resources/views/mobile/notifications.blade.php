@extends('layouts.app')
@section('title', $is_bn ? 'নোটিফিকেশন ও সতর্কতা' : 'Notifications & Alerts')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color: var(--hm-text, #0B1526);">
                {{ $is_bn ? 'নোটিফিকেশন ও সতর্কতা' : 'Notifications & Alerts' }}
            </h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color: var(--hm-muted, #5B6B8C);">
                {{ $is_bn ? 'কম স্টক, মেয়াদ শেষ ও সিস্টেম নোটিশ' : 'Low stock, batch expiry & system notices' }}
            </p>
        </div>
        @if($unread_count > 0)
            <form method="POST" action="{{ route('mobile.notifications.read') }}" class="tw-m-0">
                @csrf
                <button type="submit" class="hm-sec-action" style="border:0;background:#EEF4FD;padding:7px 12px;border-radius:999px;">
                    <i class="fa fa-check-double"></i>
                    <span>{{ $is_bn ? 'সব পঠিত করুন' : 'Mark All Read' }}</span>
                </button>
            </form>
        @endif
    </div>

    <div class="hm-stat-grid-2">
        <a href="{{ url('/products?low_stock=1') }}" class="hm-stat-box tw-no-underline">
            <span class="hm-stat-label">{{ $is_bn ? 'কম স্টক / স্টক শেষ' : 'Low / Out of Stock' }}</span>
            <span class="hm-stat-val" style="color: {{ $low_stock_items->count() > 0 ? '#B42318' : '#16A34A' }};">{{ $low_stock_items->count() }}</span>
        </a>
        <a href="{{ url('/reports/stock-expiry') }}" class="hm-stat-box tw-no-underline">
            <span class="hm-stat-label">{{ $is_bn ? '৩০ দিনে মেয়াদ শেষ' : 'Expiring ≤ 30d' }}</span>
            <span class="hm-stat-val" style="color: {{ $expiring_items->count() > 0 ? '#B54708' : '#16A34A' }};">{{ $expiring_items->count() }}</span>
        </a>
    </div>

    {{-- Expiring Lots --}}
    <div class="hm-sec-head">
        <h2 class="hm-sec-title">{{ $is_bn ? 'মেয়াদোত্তীর্ণ ও আসন্ন মেয়াদ (৩০ দিন)' : 'Expiring Batches (≤ 30 Days)' }}</h2>
        <a href="{{ url('/reports/stock-expiry') }}" class="hm-sec-action">{{ $is_bn ? 'রিপোর্ট' : 'Report' }}</a>
    </div>
    <div class="hm-card-stack">
        @forelse($expiring_items as $exp)
            <a href="{{ url('/reports/stock-expiry') }}" class="hm-list-card">
                <div class="tw-min-w-0">
                    <p class="hm-list-title tw-truncate">{{ $exp->product_name }}</p>
                    <p class="hm-list-sub">
                        {{ $is_bn ? 'লট:' : 'Lot:' }} {{ $exp->lot_number ?: '—' }} · {{ $is_bn ? 'অবশিষ্ট:' : 'Rem:' }} {{ @format_quantity($exp->qty_rem) }}
                    </p>
                </div>
                <span class="{{ $exp->days_left < 0 ? 'hm-badge-red' : 'hm-badge-amber' }}">
                    {{ $exp->days_left < 0 ? ($is_bn ? 'মেয়াদ শেষ' : 'Expired') : ($exp->days_left . ($is_bn ? ' দিন' : 'd')) }}
                </span>
            </a>
        @empty
            <div class="hm-card tw-text-center tw-py-4">
                <span class="hm-list-sub">{{ $is_bn ? 'আগামী ৩০ দিনে কোনো ব্যাচের মেয়াদ শেষ হবে না।' : 'No batches expiring in the next 30 days.' }}</span>
            </div>
        @endforelse
    </div>

    {{-- Low Stock --}}
    <div class="hm-sec-head">
        <h2 class="hm-sec-title">{{ $is_bn ? 'কম স্টক তালিকা' : 'Low Stock Items' }}</h2>
        <a href="{{ url('/products?low_stock=1') }}" class="hm-sec-action">{{ $is_bn ? 'সব দেখুন' : 'View All' }}</a>
    </div>
    <div class="hm-card-stack">
        @forelse($low_stock_items as $ls)
            <a href="{{ url('/products?low_stock=1') }}" class="hm-list-card">
                <div class="tw-min-w-0">
                    <p class="hm-list-title tw-truncate">{{ $ls->name }}</p>
                    <p class="hm-list-sub">SKU: {{ $ls->sku }}</p>
                </div>
                @if((float) $ls->qty_available <= 0)
                    <span class="hm-badge-red">{{ $is_bn ? 'স্টক শেষ' : 'Out' }}</span>
                @else
                    <span class="hm-badge-amber">{{ @format_quantity($ls->qty_available) }} {{ $ls->unit_name }}</span>
                @endif
            </a>
        @empty
            <div class="hm-card tw-text-center tw-py-4">
                <span class="hm-list-sub">{{ $is_bn ? 'সব পণ্যের স্টক স্বাভাবিক আছে।' : 'All stock levels are healthy.' }}</span>
            </div>
        @endforelse
    </div>

    {{-- Database Notifications --}}
    <div class="hm-sec-head">
        <h2 class="hm-sec-title">{{ $is_bn ? 'সিস্টেম নোটিশ' : 'System Notices' }}</h2>
    </div>
    <div class="hm-card-stack">
        @forelse($db_notifications as $notif)
            @php
                $ndata = is_array($notif->data) ? $notif->data : [];
                $nmsg = $ndata['msg'] ?? ($ndata['subject'] ?? ($ndata['title'] ?? class_basename($notif->type)));
                $nlink = $ndata['link'] ?? null;
            @endphp
            <div class="hm-card" style="padding:12px 14px; {{ is_null($notif->read_at) ? 'border-color:#93C5FD;' : '' }}">
                <div class="tw-flex tw-items-start tw-justify-between tw-gap-2">
                    <div class="tw-min-w-0">
                        <p class="tw-text-sm tw-font-semibold tw-m-0" style="color:var(--hm-text,#0B1526);">{!! strip_tags((string) $nmsg) !!}</p>
                        <p class="tw-text-xs tw-m-0 tw-mt-1" style="color:var(--hm-muted,#5B6B8C);">{{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}</p>
                    </div>
                    @if(is_null($notif->read_at))
                        <span class="hm-status-badge hm-status-badge--blue">{{ $is_bn ? 'নতুন' : 'New' }}</span>
                    @endif
                </div>
                @if(!empty($nlink))
                    <div class="tw-mt-2">
                        <a href="{{ $nlink }}" class="hm-sec-action">{{ $is_bn ? 'বিস্তারিত দেখুন' : 'Open' }}</a>
                    </div>
                @endif
            </div>
        @empty
            <div class="hm-card tw-text-center tw-py-6">
                <p class="tw-text-sm tw-font-semibold tw-m-0" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'কোনো নোটিফিকেশন নেই' : 'No notifications found' }}</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
