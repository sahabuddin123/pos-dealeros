@extends('layouts.app')
@section('title', $is_bn ? 'দাম দেখুন (Price Check)' : 'Price Check')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color: var(--hm-text, #0B1526);">
                {{ $is_bn ? 'দাম দেখুন (Price Check)' : 'Price Check' }}
            </h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color: var(--hm-muted, #5B6B8C);">
                {{ $is_bn ? 'রেজিস্টার খোলা ছাড়াই Retail / Wholesale / Dealer দাম ও স্টক দেখুন' : 'Check price tiers & live stock without opening register' }}
            </p>
        </div>
        <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}" class="hm-sec-action">
            @include('layouts.partials.mobile_icon', ['name' => 'cart', 'class' => 'tw-size-4'])
            <span>POS</span>
        </a>
    </div>

    <div class="hm-search-pill">
        <span class="hm-search-ico">
            @include('layouts.partials.mobile_icon', ['name' => 'search', 'class' => 'tw-size-4'])
        </span>
        <input type="search" id="hm_pc_search" autocomplete="off" autofocus
            placeholder="{{ $is_bn ? 'বারকোড, SKU বা পণ্যের নাম লিখুন…' : 'Search product name, SKU, barcode…' }}">
    </div>

    <div id="hm_pc_results" class="hm-card-stack">
        @foreach($products as $item)
            @include('mobile.partials.price_check_card', ['item' => $item, 'is_bn' => $is_bn])
        @endforeach
    </div>

    <div id="hm_pc_empty" class="tw-hidden tw-text-center tw-py-8">
        <p class="tw-text-sm tw-font-semibold" style="color: var(--hm-muted, #5B6B8C);">
            {{ $is_bn ? 'কোনো পণ্য খুঁজে পাওয়া যায়নি' : 'No matching product found' }}
        </p>
    </div>
</div>
@endsection

@section('javascript')
<script>
$(function() {
    var pcTimer = null;
    $('#hm_pc_search').on('input', function() {
        clearTimeout(pcTimer);
        var q = ($(this).val() || '').trim();
        pcTimer = setTimeout(function() {
            $.get("{{ route('mobile.price-check.search') }}", { q: q }, function(res) {
                if (res && res.html !== undefined) {
                    $('#hm_pc_results').html(res.html);
                    $('#hm_pc_empty').toggleClass('tw-hidden', (res.count || 0) > 0);
                    if (typeof __currency_convert_recursively === 'function') {
                        __currency_convert_recursively($('#hm_pc_results'));
                    }
                }
            });
        }, 240);
    });
});
</script>
@endsection
