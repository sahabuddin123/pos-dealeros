@inject('request', 'Illuminate\Http\Request')
@php
    $is_bn = app()->getLocale() === 'bn';
    $seg1 = $request->segment(1);
    $is_home = ($seg1 === 'home' || empty($seg1));
    $is_purchase = ($seg1 === 'purchases');
    $is_pos = ($seg1 === 'pos' || $seg1 === 'sells');
    $is_expense = ($seg1 === 'expenses');
@endphp
<nav class="aura-mobile-bottom-nav no-print lg:tw-hidden" aria-label="Mobile Navigation">
    <a href="{{ route('home') }}" class="aura-mbnav-item {{ $is_home ? 'is-active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-5" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
            <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
            <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
        </svg>
        <span>{{ $is_bn ? 'হোম' : 'Home' }}</span>
    </a>

    @if(auth()->user()->can('purchase.create'))
        <a href="{{ action([\App\Http\Controllers\PurchaseController::class, 'create']) }}" class="aura-mbnav-item {{ $is_purchase ? 'is-active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-5" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 3v12" /><path d="M16 11l-4 4l-4 -4" />
                <path d="M3 12a9 9 0 0 0 18 0" />
            </svg>
            <span>{{ $is_bn ? 'ক্রয়' : 'Purchase' }}</span>
        </a>
    @elseif(auth()->user()->can('product.view'))
        <a href="{{ action([\App\Http\Controllers\ProductController::class, 'index']) }}" class="aura-mbnav-item {{ $seg1 === 'products' ? 'is-active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-5" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                <path d="M12 12l8 -4.5" /><path d="M12 12l0 9" /><path d="M12 12l-8 -4.5" />
            </svg>
            <span>{{ $is_bn ? 'পণ্য' : 'Products' }}</span>
        </a>
    @endif

    @if(in_array('pos_sale', $enabled_modules ?? []) && auth()->user()->can('sell.create'))
        <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="aura-mbnav-fab {{ $is_pos ? 'is-active' : '' }}" aria-label="POS">
            <span class="aura-mbnav-fab-circle">
                <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-6" viewBox="0 0 24 24" stroke-width="2.1" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 17h-11v-14h-2" /><path d="M6 5l14 1l-1 7h-13" />
                </svg>
            </span>
            <span class="aura-mbnav-fab-label">POS</span>
        </a>
    @endif

    @if(auth()->user()->can('expense.add'))
        <a href="{{ action([\App\Http\Controllers\ExpenseController::class, 'create']) }}" class="aura-mbnav-item {{ $is_expense ? 'is-active' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-5" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16l-3 -2l-2 2l-2 -2l-2 2l-2 -2l-3 2" />
                <path d="M12 7v6" /><path d="M9 10h6" />
            </svg>
            <span>{{ $is_bn ? 'খরচ' : 'Expense' }}</span>
        </a>
    @else
        <button type="button" class="aura-mbnav-item js-pwa-status-btn">
            <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-5" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M7 18a4.6 4.4 0 0 1 0 -9a5 4.5 0 0 1 11 2h1a3.5 3.5 0 0 1 0 7h-1" />
                <path d="M9 15l3 -3l3 3" /><path d="M12 12l0 9" />
            </svg>
            <span>{{ $is_bn ? 'সিঙ্ক' : 'Sync' }}</span>
        </button>
    @endif

    <button type="button" class="aura-mbnav-item small-view-button" aria-label="Menu">
        <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-5" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M4 4h6v6h-6z" /><path d="M14 4h6v6h-6z" />
            <path d="M4 14h6v6h-6z" /><path d="M14 14h6v6h-6z" />
        </svg>
        <span>{{ $is_bn ? 'মেনু' : 'Menu' }}</span>
    </button>
</nav>
