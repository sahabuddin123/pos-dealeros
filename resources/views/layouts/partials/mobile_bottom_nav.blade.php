@inject('request', 'Illuminate\Http\Request')
@php
    $is_bn = app()->getLocale() === 'bn';
    $seg1 = $request->segment(1);
    $seg2 = $request->segment(2);
    $is_home = ($seg1 === 'home' || empty($seg1));
    $is_products = ($seg1 === 'products' || $seg1 === 'brands' || $seg1 === 'categories' || $seg1 === 'units' || $seg1 === 'warranties');
    $is_pos = ($seg1 === 'pos' || $seg1 === 'sells');
    $is_reports = ($seg1 === 'reports' || ($seg1 === 'mobile' && ($seg2 === 'reports' || $seg2 === 'analytics')));
    $is_menu = ($seg1 === 'mobile' && in_array($seg2, ['menu', 'sync', 'notifications', 'profile', 'service-jobs', 'warranty-claims', 'setup-wizard', 'security-lock']));
@endphp
<nav class="aura-mobile-bottom-nav no-print lg:tw-hidden" aria-label="Mobile Navigation">
    <a href="{{ route('home') }}" class="aura-mbnav-item {{ $is_home ? 'is-active' : '' }}">
        <span class="hm-nav-icon-pill">
            @include('layouts.partials.mobile_icon', ['name' => 'home', 'class' => 'tw-size-5'])
        </span>
        <span>{{ $is_bn ? 'হোম' : 'Home' }}</span>
    </a>

    @if(auth()->user()->can('product.view'))
        <a href="{{ action([\App\Http\Controllers\ProductController::class, 'index']) }}" class="aura-mbnav-item {{ $is_products ? 'is-active' : '' }}">
            <span class="hm-nav-icon-pill">
                @include('layouts.partials.mobile_icon', ['name' => 'box', 'class' => 'tw-size-5'])
            </span>
            <span>{{ $is_bn ? 'পণ্য' : 'Products' }}</span>
        </a>
    @elseif(auth()->user()->can('customer.view') || auth()->user()->can('customer.view_own'))
        <a href="{{ url('/contacts?type=customer') }}" class="aura-mbnav-item {{ $seg1 === 'contacts' ? 'is-active' : '' }}">
            <span class="hm-nav-icon-pill">
                @include('layouts.partials.mobile_icon', ['name' => 'users', 'class' => 'tw-size-5'])
            </span>
            <span>{{ $is_bn ? 'ক্রেতা' : 'Customers' }}</span>
        </a>
    @endif

    @if(in_array('pos_sale', $enabled_modules ?? []) && auth()->user()->can('sell.create'))
        <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="aura-mbnav-fab {{ $is_pos ? 'is-active' : '' }}" aria-label="POS">
            <span class="aura-mbnav-fab-circle">
                @include('layouts.partials.mobile_icon', ['name' => 'cart', 'class' => 'tw-size-5'])
            </span>
            <span class="aura-mbnav-fab-label">POS</span>
        </a>
    @endif

    @if(auth()->user()->can('profit_loss_report.view') || auth()->user()->can('stock_report.view') || auth()->user()->can('purchase_n_sell_report.view') || auth()->user()->can('contacts_report.view'))
        <a href="{{ route('mobile.reports') }}" class="aura-mbnav-item {{ $is_reports ? 'is-active' : '' }}">
            <span class="hm-nav-icon-pill">
                @include('layouts.partials.mobile_icon', ['name' => 'chart', 'class' => 'tw-size-5'])
            </span>
            <span>{{ $is_bn ? 'রিপোর্ট' : 'Reports' }}</span>
        </a>
    @elseif(auth()->user()->can('expense.add'))
        <a href="{{ action([\App\Http\Controllers\ExpenseController::class, 'create']) }}" class="aura-mbnav-item {{ $seg1 === 'expenses' ? 'is-active' : '' }}">
            <span class="hm-nav-icon-pill">
                @include('layouts.partials.mobile_icon', ['name' => 'receipt', 'class' => 'tw-size-5'])
            </span>
            <span>{{ $is_bn ? 'খরচ' : 'Expense' }}</span>
        </a>
    @endif

    <a href="{{ route('mobile.menu') }}" class="aura-mbnav-item {{ $is_menu ? 'is-active' : '' }}" aria-label="Menu">
        <span class="hm-nav-icon-pill">
            @include('layouts.partials.mobile_icon', ['name' => 'menu', 'class' => 'tw-size-5'])
        </span>
        <span>{{ $is_bn ? 'মেনু' : 'Menu' }}</span>
    </a>
</nav>
