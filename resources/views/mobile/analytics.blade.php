@extends('layouts.app')
@section('title', $is_bn ? 'ব্যবসায়িক বিশ্লেষণ ও টার্গেট' : 'Business Analytics & Targets')

@section('content')
@php
    $sym = session('currency.symbol', '৳');
    $pct = $monthly_target > 0 ? min(100, round(($month_sales / $monthly_target) * 100, 1)) : 0;
    $maxDaySale = max(1, (float) collect($weekly_days)->max('sales'));
@endphp
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color:var(--hm-text,#0B1526);">{{ $is_bn ? 'ড্যাশবোর্ড অ্যানালিটিক্স' : 'Analytics & Targets' }}</h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'সাপ্তাহিক, মাসিক, পেমেন্ট ও রিঅর্ডার হিসাব' : 'Weekly, monthly, payment mix & target progress' }}</p>
        </div>
        <div class="tw-flex tw-gap-2">
            <button type="button" id="hm_share_analytics_btn" class="hm-sec-action" style="border:0;background:#EEF4FD;padding:7px 12px;border-radius:999px;">
                <i class="fa fa-share-alt"></i>
                <span>{{ $is_bn ? 'শেয়ার' : 'Share' }}</span>
            </button>
            <a href="{{ route('mobile.reports') }}" class="hm-sec-action">{{ $is_bn ? 'সব রিপোর্ট' : 'All Reports' }}</a>
        </div>
    </div>

    <div class="hm-pill-tab-strip">
        <a href="{{ route('mobile.analytics', ['tab' => 'weekly']) }}" class="hm-pill-tab {{ $tab === 'weekly' ? 'is-active' : '' }}">{{ $is_bn ? 'সাপ্তাহিক' : 'Weekly' }}</a>
        <a href="{{ route('mobile.analytics', ['tab' => 'monthly']) }}" class="hm-pill-tab {{ $tab === 'monthly' ? 'is-active' : '' }}">{{ $is_bn ? 'মাসিক ও টার্গেট' : 'Monthly & Target' }}</a>
        <a href="{{ route('mobile.analytics', ['tab' => 'collections']) }}" class="hm-pill-tab {{ $tab === 'collections' ? 'is-active' : '' }}">{{ $is_bn ? 'আজকের আদায়' : 'Collections' }}</a>
        <a href="{{ route('mobile.analytics', ['tab' => 'payments']) }}" class="hm-pill-tab {{ $tab === 'payments' ? 'is-active' : '' }}">{{ $is_bn ? 'পেমেন্ট মাধ্যম' : 'Payments' }}</a>
        <a href="{{ route('mobile.analytics', ['tab' => 'reorder']) }}" class="hm-pill-tab {{ $tab === 'reorder' ? 'is-active' : '' }}">{{ $is_bn ? 'রিঅর্ডার তালিকা' : 'Reorder' }}</a>
    </div>

    {{-- Weekly 7-Day Card --}}
    @if($tab === 'weekly')
        <div class="hm-stat-grid-2">
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? '৭ দিনের বিক্রয়' : '7-Day Sales' }}</span>
                <span class="hm-stat-val display_currency" data-currency_symbol="true">{{ $week_sales_total }}</span>
            </div>
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? '৭ দিনের ক্রয়' : '7-Day Purchases' }}</span>
                <span class="hm-stat-val display_currency" data-currency_symbol="true">{{ $week_purchase_total }}</span>
            </div>
        </div>
        <div class="hm-card">
            <div class="tw-text-sm tw-font-bold tw-mb-2">{{ $is_bn ? 'গত ৭ দিনের বিক্রয় চার্ট' : 'Last 7 Days Sales' }}</div>
            <div class="hm-chart-bars">
                @foreach($weekly_days as $day)
                    @php $h = max(6, round(($day['sales'] / $maxDaySale) * 100)); @endphp
                    <div class="hm-bar-col" title="{{ $day['label'] }}: {{ $sym }} {{ number_format($day['sales'], 0) }}">
                        <div class="hm-bar-fill" style="height: {{ $h }}%;"></div>
                        <span class="hm-bar-label">{{ $day['short'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Monthly Summary & Sales Target --}}
    @if($tab === 'monthly')
        <div class="hm-stat-grid-2">
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? 'চলতি মাসের বিক্রয়' : 'This Month Sales' }}</span>
                <span class="hm-stat-val display_currency" data-currency_symbol="true" style="color:#185FAD;">{{ $month_sales }}</span>
            </div>
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? 'চলতি মাসের ক্রয়' : 'This Month Purchase' }}</span>
                <span class="hm-stat-val display_currency" data-currency_symbol="true">{{ $month_purchase }}</span>
            </div>
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? 'মাসের খরচ' : 'Month Expenses' }}</span>
                <span class="hm-stat-val display_currency" data-currency_symbol="true" style="color:#B42318;">{{ $month_expense }}</span>
            </div>
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? 'মাসিক টার্গেট অর্জন' : 'Target Achieved' }}</span>
                <span class="hm-stat-val" style="color:#16A34A;">{{ $pct }}%</span>
            </div>
        </div>

        <div class="hm-card">
            <div class="tw-flex tw-items-center tw-justify-between tw-mb-2">
                <span class="tw-text-sm tw-font-bold">{{ $is_bn ? 'মাসিক বিক্রয় টার্গেট সেটআপ' : 'Monthly Sales Target' }}</span>
                <span class="tw-text-xs tw-font-bold" style="color:#185FAD;">{{ $pct }}%</span>
            </div>
            <div class="hm-prog-track tw-mb-3">
                <div class="hm-prog-fill hm-prog-fill--green" style="width: {{ $pct }}%;"></div>
            </div>
            @if(auth()->user()->can('business_settings.access'))
                <form method="POST" action="{{ route('mobile.save-target') }}" class="tw-flex tw-gap-2 tw-items-center tw-m-0">
                    @csrf
                    <input type="number" step="0.01" min="0" name="monthly_sales_target" value="{{ (float) $monthly_target }}"
                        class="form-control" style="border-radius:12px;" placeholder="{{ $is_bn ? 'টার্গেট পরিমাণ (৳)' : 'Target amount' }}">
                    <button type="submit" class="btn btn-primary" style="border-radius:12px;background:#185FAD;border-color:#185FAD;font-weight:700;">
                        {{ $is_bn ? 'সেভ' : 'Save' }}
                    </button>
                </form>
            @endif
        </div>
    @endif

    {{-- Collections & Overdue Reminders --}}
    @if($tab === 'collections')
        <div class="hm-stat-grid-2">
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? 'আজকের নগদ আদায়' : "Today's Collections" }}</span>
                <span class="hm-stat-val display_currency" data-currency_symbol="true" style="color:#16A34A;">{{ $today_collections }}</span>
            </div>
            <div class="hm-stat-box">
                <span class="hm-stat-label">{{ $is_bn ? 'শীর্ষ বাকি ক্রেতা' : 'Top Due Accounts' }}</span>
                <span class="hm-stat-val" style="color:#B42318;">{{ $top_due_customers->count() }}</span>
            </div>
        </div>
        <div class="hm-card-stack">
            @forelse($top_due_customers as $dc)
                <a href="{{ url('/contacts/' . $dc->id . '?view=ledger') }}" class="hm-list-card">
                    <div class="tw-min-w-0">
                        <p class="hm-list-title tw-truncate">{{ $dc->name }}</p>
                        <p class="hm-list-sub">{{ $dc->mobile ?: '—' }}</p>
                    </div>
                    <span class="hm-badge-red display_currency" data-currency_symbol="true">{{ $dc->total_due }}</span>
                </a>
            @empty
                <div class="hm-card tw-text-center tw-py-6"><span class="hm-list-sub">{{ $is_bn ? 'কোনো বকেয়া ক্রেতা নেই।' : 'No customer dues.' }}</span></div>
            @endforelse
        </div>
    @endif

    {{-- Payment Mix --}}
    @if($tab === 'payments')
        @php $maxPay = max(1, (float) collect($payment_mix)->sum('total')); @endphp
        <div class="hm-card">
            <div class="tw-text-sm tw-font-bold tw-mb-3">{{ $is_bn ? 'গত ৩০ দিনের পেমেন্ট মাধ্যম বিভাজন' : '30-Day Payment Breakdown' }}</div>
            @forelse($payment_mix as $pm)
                @php $w = round(($pm['total'] / $maxPay) * 100); @endphp
                <div class="tw-mb-3">
                    <div class="tw-flex tw-justify-between tw-text-xs tw-font-bold tw-mb-1">
                        <span>{{ $pm['label'] }}</span>
                        <span class="display_currency" data-currency_symbol="true">{{ $pm['total'] }}</span>
                    </div>
                    <div class="hm-prog-track"><div class="hm-prog-fill" style="width: {{ max(3, $w) }}%;"></div></div>
                </div>
            @empty
                <p class="tw-text-xs tw-text-center tw-m-0" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'এই সময়ে কোনো পেমেন্ট ডেটা নেই।' : 'No payments in this period.' }}</p>
            @endforelse
        </div>
    @endif

    {{-- Reorder Urgent List --}}
    @if($tab === 'reorder')
        <div class="hm-card-stack">
            @forelse($reorder_items as $ri)
                <a href="{{ url('/purchases/create') }}" class="hm-list-card">
                    <div class="tw-min-w-0">
                        <p class="hm-list-title tw-truncate">{{ $ri->name }}</p>
                        <p class="hm-list-sub">SKU: {{ $ri->sku }} · {{ $is_bn ? 'সতর্কতা:' : 'Alert:' }} {{ @format_quantity($ri->alert_quantity) }}</p>
                    </div>
                    <span class="{{ (float)$ri->qty_available <= 0 ? 'hm-badge-red' : 'hm-badge-amber' }}">
                        {{ @format_quantity($ri->qty_available) }} {{ $ri->unit_name }}
                    </span>
                </a>
            @empty
                <div class="hm-card tw-text-center tw-py-6"><span class="hm-list-sub">{{ $is_bn ? 'সব পণ্যের পর্যাপ্ত স্টক রয়েছে।' : 'No products need reorder right now.' }}</span></div>
            @endforelse
        </div>
    @endif
</div>
@endsection

@section('javascript')
<script>
$(function() {
    $('#hm_share_analytics_btn').on('click', function() {
        var text = {{ json_encode(($is_bn ? 'মাসিক বিক্রয়: ' : 'Month Sales: ') . $sym . ' ' . number_format($month_sales, 2) . ' | ' . ($is_bn ? 'আজকের আদায়: ' : 'Today Collections: ') . $sym . ' ' . number_format($today_collections, 2)) }};
        if (navigator.share) {
            navigator.share({ title: document.title, text: text, url: window.location.href }).catch(function(){});
        } else if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text + ' — ' + window.location.href).then(function() {
                if (window.toastr) toastr.success({{ $is_bn ? "'রিপোর্ট সারাংশ কপি হয়েছে'" : "'Summary copied to clipboard'" }});
            });
        }
    });
});
</script>
@endsection
