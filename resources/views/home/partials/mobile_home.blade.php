@php
    $mh = $mobile_home_data ?? [];
    $is_bn_mh = $mh['is_bn'] ?? (app()->getLocale() === 'bn');
    $sym_mh = session('currency.symbol', '৳');
    $can_dash_mh = !empty($mh['can_dashboard']);
@endphp

<div class="hm-mobile-home">
    @if($can_dash_mh)
        {{-- OWNER BENTO HOME (PDF Screen #3) --}}
        <div class="hm-home-header">
            <div>
                <h1 class="hm-home-biz-name">{{ $mh['business_name'] ?? Session::get('business.name') }}</h1>
                @if(!empty($mh['location_label']))
                    <p class="hm-home-biz-loc">{{ $mh['location_label'] }}</p>
                @endif
            </div>
            <span class="hm-status-chip js-pwa-status-btn">
                <span class="hm-status-dot"></span>
                <span class="js-pwa-status-label">{{ $is_bn_mh ? 'অনলাইন' : 'Online' }}</span>
            </span>
        </div>

        {{-- Bento KPI Row: Primary Blue Hero + Solid White Due Card --}}
        <div class="hm-bento-row">
            <a href="{{ url('/sells') }}" class="hm-kpi-hero">
                <span class="hm-kpi-hero-label">{{ $is_bn_mh ? 'আজকের বিক্রয়' : "Today's Sales" }}</span>
                <span class="hm-kpi-hero-value display_currency" data-currency_symbol="true">{{ $mh['today_sales'] ?? 0 }}</span>
            </a>
            <a href="{{ url('/contacts?type=customer') }}" class="hm-kpi-due">
                <span class="hm-kpi-due-label">{{ $is_bn_mh ? 'মোট বাকি' : 'Total Due' }}</span>
                <span class="hm-kpi-due-value display_currency" data-currency_symbol="true">{{ $mh['total_due'] ?? 0 }}</span>
            </a>
        </div>

        {{-- Quick Summary Strip --}}
        <div class="hm-mini-strip">
            <a href="{{ url('/reports/sell-payment-report') }}" class="hm-mini-pill">
                <span class="hm-mini-pill-label">{{ $is_bn_mh ? 'আজ আদায়' : 'Collected Today' }}</span>
                <span class="hm-mini-pill-val hm-kpi-blue-value display_currency" data-currency_symbol="true">{{ $mh['today_collected'] ?? 0 }}</span>
            </a>
            <a href="{{ url('/products') }}" class="hm-mini-pill">
                <span class="hm-mini-pill-label">{{ $is_bn_mh ? 'কম স্টক' : 'Low Stock' }}</span>
                <span class="hm-mini-pill-val" style="color: {{ ($mh['low_stock_count'] ?? 0) > 0 ? 'var(--hm-red)' : 'var(--hm-green)' }};">
                    {{ ($mh['low_stock_count'] ?? 0) }}{{ $is_bn_mh ? 'টি পণ্য' : ' items' }}
                </span>
            </a>
        </div>
        @if(in_array($mh['business_type'] ?? '', ['computer_shop', 'electric_shop']))
            <div class="hm-mini-strip" style="margin-top:-4px;">
                <a href="{{ route('mobile.service-jobs') }}" class="hm-mini-pill">
                    <span class="hm-mini-pill-label">{{ $is_bn_mh ? 'সার্ভিস জব' : 'Service Jobs' }}</span>
                    <span class="hm-mini-pill-val hm-kpi-blue-value">{{ $is_bn_mh ? 'দেখুন' : 'Open' }}</span>
                </a>
                <a href="{{ route('mobile.warranty-claims') }}" class="hm-mini-pill">
                    <span class="hm-mini-pill-label">{{ $is_bn_mh ? 'ওয়ারেন্টি ক্লেইম' : 'Warranty Claims' }}</span>
                    <span class="hm-mini-pill-val hm-kpi-blue-value">{{ $is_bn_mh ? 'দেখুন' : 'Open' }}</span>
                </a>
            </div>
        @endif

        {{-- Configurable 4-Col Service Grid --}}
        <div class="hm-sec-head">
            <h2 class="hm-sec-title">{{ $is_bn_mh ? 'সেবা' : 'Services' }}</h2>
            @if(!empty($mh['can_edit_tiles']))
                <button type="button" class="hm-sec-action" data-toggle="modal" data-target="#hmCustomizeTilesModal">
                    <i class="fa fa-pen" style="font-size: 11px;"></i>
                    <span>{{ $is_bn_mh ? 'সাজান' : 'Customize' }}</span>
                </button>
            @endif
        </div>
        <div class="hm-service-grid">
            @foreach(($mh['tiles'] ?? []) as $tile)
                <a href="{{ $tile['url'] }}" class="hm-service-tile">
                    <span class="hm-tile-icon hm-tint-{{ $tile['tint'] ?? 'blue' }}">
                        @include('layouts.partials.mobile_icon', ['name' => $tile['icon'] ?? 'grid', 'class' => 'tw-size-5'])
                    </span>
                    <span class="hm-tile-label">{{ $is_bn_mh ? $tile['label_bn'] : $tile['label_en'] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Low Stock Alert Cards --}}
        <div class="hm-sec-head">
            <h2 class="hm-sec-title">{{ $is_bn_mh ? 'কম স্টক সতর্কতা' : 'Low Stock Alert' }}</h2>
            <a href="{{ url('/reports/stock-report') }}" class="hm-sec-action">{{ $is_bn_mh ? 'সব দেখুন' : 'View All' }}</a>
        </div>
        <div class="hm-card-stack">
            @forelse(($mh['low_stock_items'] ?? []) as $ls)
                <a href="{{ url('/products') }}" class="hm-list-card">
                    <div class="tw-min-w-0">
                        <p class="hm-list-title tw-truncate">{{ $ls->name }}</p>
                        <p class="hm-list-sub">SKU: {{ $ls->sku }}</p>
                    </div>
                    @if((float)$ls->qty_available <= 0)
                        <span class="hm-badge-red"><i class="fa fa-times-circle"></i> {{ $is_bn_mh ? 'স্টক শেষ' : 'Out' }}</span>
                    @else
                        <span class="hm-badge-amber"><i class="fa fa-exclamation-circle"></i> {{ @format_quantity($ls->qty_available) }} {{ $ls->unit_name }} {{ $is_bn_mh ? 'বাকি' : 'left' }}</span>
                    @endif
                </a>
            @empty
                <div class="hm-list-card">
                    <span class="hm-list-sub">{{ $is_bn_mh ? 'সব পণ্যের পর্যাপ্ত স্টক রয়েছে' : 'All products have healthy stock' }}</span>
                    <span style="color: var(--hm-green); font-weight:700; font-size:12px;"><i class="fa fa-check-circle"></i> {{ $is_bn_mh ? 'ঠিক আছে' : 'Healthy' }}</span>
                </div>
            @endforelse
        </div>
    @else
        {{-- CASHIER POS-FIRST HOME (PDF Screen #4) --}}
        <div class="hm-home-header">
            <div>
                <h1 class="hm-home-biz-name">
                    {{ $is_bn_mh ? 'আসসালামু আলাইকুম, ' . auth()->user()->first_name : 'Hello, ' . auth()->user()->first_name }}
                </h1>
                <p class="hm-home-biz-loc">
                    {{ $is_bn_mh ? 'ক্যাশিয়ার · ' . ($mh['register_open'] ? 'রেজিস্টার খোলা' : 'রেজিস্টার বন্ধ') : 'Cashier · ' . ($mh['register_open'] ? 'Register Open' : 'Register Closed') }}
                </p>
            </div>
            <span class="hm-status-chip js-pwa-status-btn">
                <span class="hm-status-dot"></span>
                <span class="js-pwa-status-label">{{ $is_bn_mh ? 'অনলাইন' : 'Online' }}</span>
            </span>
        </div>

        <div class="hm-bento-row">
            <a href="{{ url('/sells') }}" class="hm-kpi-hero">
                <span class="hm-kpi-hero-label">{{ $is_bn_mh ? 'আমার আজকের বিক্রয়' : 'My Sales Today' }}</span>
                <span class="hm-kpi-hero-value display_currency" data-currency_symbol="true">{{ $mh['cashier_today_sales'] ?? 0 }}</span>
            </a>
            <div class="hm-kpi-due">
                <span class="hm-kpi-due-label">{{ $is_bn_mh ? 'বিল সংখ্যা' : 'Bills Today' }}</span>
                <span class="hm-kpi-due-value hm-kpi-blue-value">{{ ($mh['cashier_bill_count'] ?? 0) }}{{ $is_bn_mh ? 'টি' : '' }}</span>
            </div>
        </div>

        <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="hm-cashier-pos-cta">
            @include('layouts.partials.mobile_icon', ['name' => 'cart', 'class' => 'tw-size-5'])
            <span>{{ $is_bn_mh ? 'নতুন বিক্রয় (POS)' : 'New Sale (POS)' }}</span>
        </a>

        <div class="hm-sec-head">
            <h2 class="hm-sec-title">{{ $is_bn_mh ? 'দ্রুত কাজ' : 'Quick Actions' }}</h2>
        </div>
        <div class="hm-service-grid">
            <a href="{{ route('mobile.price-check') }}" class="hm-service-tile">
                <span class="hm-tile-icon hm-tint-blue">@include('layouts.partials.mobile_icon', ['name' => 'search', 'class' => 'tw-size-5'])</span>
                <span class="hm-tile-label">{{ $is_bn_mh ? 'দাম দেখুন' : 'Price Check' }}</span>
            </a>
            <a href="{{ url('/sell-return') }}" class="hm-service-tile">
                <span class="hm-tile-icon hm-tint-red">@include('layouts.partials.mobile_icon', ['name' => 'rotate', 'class' => 'tw-size-5'])</span>
                <span class="hm-tile-label">{{ $is_bn_mh ? 'রিটার্ন' : 'Returns' }}</span>
            </a>
            <a href="{{ url('/contacts?type=customer') }}" class="hm-service-tile">
                <span class="hm-tile-icon hm-tint-blue">@include('layouts.partials.mobile_icon', ['name' => 'users', 'class' => 'tw-size-5'])</span>
                <span class="hm-tile-label">{{ $is_bn_mh ? 'ক্রেতা' : 'Customers' }}</span>
            </a>
            <a href="{{ url('/expenses/create') }}" class="hm-service-tile">
                <span class="hm-tile-icon hm-tint-green">@include('layouts.partials.mobile_icon', ['name' => 'receipt', 'class' => 'tw-size-5'])</span>
                <span class="hm-tile-label">{{ $is_bn_mh ? 'খরচ' : 'Expense' }}</span>
            </a>
        </div>
    @endif

    {{-- Recent Bills (Both Roles) --}}
    <div class="hm-sec-head">
        <h2 class="hm-sec-title">{{ $is_bn_mh ? 'সাম্প্রতিক বিল' : 'Recent Bills' }}</h2>
        <a href="{{ url('/sells') }}" class="hm-sec-action">{{ $is_bn_mh ? 'সকল বিক্রয়' : 'All Sales' }}</a>
    </div>
    <div class="hm-card-stack">
        @forelse(($mh['recent_sales'] ?? []) as $rs)
            <a href="{{ url('/sells') }}" class="hm-list-card">
                <div class="tw-min-w-0">
                    <p class="hm-list-title tw-truncate">#{{ $rs->invoice_no }} · {{ $rs->customer_name ?? 'Walk-In' }}</p>
                    <p class="hm-list-sub">{{ @format_datetime($rs->transaction_date) }}</p>
                </div>
                <span class="display_currency tw-font-bold tw-tabular-nums tw-whitespace-nowrap" style="color: var(--hm-text); font-size: 14px;" data-currency_symbol="true">{{ $rs->final_total }}</span>
            </a>
        @empty
            <div class="hm-list-card">
                <span class="hm-list-sub">{{ $is_bn_mh ? 'আজ এখনো কোনো বিক্রয় হয়নি' : 'No sales recorded yet' }}</span>
                <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="hm-sec-action">{{ $is_bn_mh ? 'বিক্রয় শুরু' : 'Start POS' }}</a>
            </div>
        @endforelse
    </div>
</div>

{{-- Customize Business Type & Service Tiles Modal --}}
@if(!empty($mh['can_edit_tiles']))
<div class="modal fade" id="hmCustomizeTilesModal" tabindex="-1" role="dialog" aria-labelledby="hmCustomizeTilesLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title tw-font-bold" id="hmCustomizeTilesLabel">{{ $is_bn_mh ? 'হোম সেবা ও ব্যবসার ধরন সাজান' : 'Customize Home Services & Business Type' }}</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>{{ $is_bn_mh ? 'ব্যবসার ধরন' : 'Business Type' }}</label>
                    <select id="hm_business_type_select" class="form-control">
                        @foreach(($mh['business_types'] ?? []) as $bt_key => $bt_info)
                            <option value="{{ $bt_key }}" @if(($mh['business_type'] ?? 'general') === $bt_key) selected @endif>
                                {{ ($is_bn_mh ? $bt_info['label_bn'] : $bt_info['label_en']) }} — {{ ($is_bn_mh ? $bt_info['subtitle_bn'] : $bt_info['subtitle_en']) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <label class="tw-block tw-mb-2">{{ $is_bn_mh ? 'হোম স্ক্রিনে যে টাইলগুলো রাখবেন (সর্বোচ্চ ১২টি):' : 'Select tiles for Home grid (max 12):' }}</label>
                <div style="max-height: 260px; overflow-y: auto; border: 1px solid #EAECF0; border-radius: 12px; padding: 10px;">
                    @foreach(($mh['available_tiles'] ?? []) as $t_key => $t_info)
                        <label class="tw-flex tw-items-center tw-justify-between tw-py-1.5 tw-px-2 tw-m-0 tw-border-b tw-border-gray-100 tw-cursor-pointer" style="font-weight: 500;">
                            <span>{{ $is_bn_mh ? $t_info['label_bn'] : $t_info['label_en'] }}</span>
                            <input type="checkbox" class="js-hm-tile-check" value="{{ $t_key }}" @if(in_array($t_key, $mh['selected_tile_keys'] ?? [])) checked @endif>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer tw-flex tw-justify-between">
                <button type="button" id="hm_reset_default_tiles" class="btn btn-default btn-sm">{{ $is_bn_mh ? 'ডিফল্ট রিসেট' : 'Reset Default' }}</button>
                <button type="button" id="hm_save_tiles_btn" class="btn btn-primary">{{ $is_bn_mh ? 'সংরক্ষণ করুন' : 'Save Changes' }}</button>
            </div>
        </div>
    </div>
</div>
@endif
