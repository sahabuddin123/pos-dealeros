@extends('layouts.app')

@section('title', __('sale.pos_sale'))

@section('content')
    <section class="content no-print">
        <input type="hidden" id="amount_rounding_method" value="{{ $pos_settings['amount_rounding_method'] ?? '' }}">
        @if (!empty($pos_settings['allow_overselling']))
            <input type="hidden" id="is_overselling_allowed">
        @endif
        @if (session('business.enable_rp') == 1)
            <input type="hidden" id="reward_point_enabled">
        @endif
        @php
            $is_discount_enabled = $pos_settings['disable_discount'] != 1 ? true : false;
            $is_rp_enabled = session('business.enable_rp') == 1 ? true : false;
        @endphp
        @if (isset($register_is_open) && !$register_is_open)
            <div class="alert alert-info tw-flex tw-items-center tw-justify-between tw-gap-2 tw-flex-wrap tw-py-2 tw-px-3 tw-mb-2 tw-rounded-xl">
                <span class="tw-text-xs sm:tw-text-sm tw-font-medium">
                    <i class="fa fa-info-circle"></i>
                    {{ app()->getLocale() === 'bn' ? 'ব্রাউজ / মূল্য যাচাই মোড: ক্যাশ রেজিস্টার খোলা নেই। চূড়ান্ত বিক্রয় করতে ক্যাশ রেজিস্টার খুলুন।' : 'Browse / Price-Check Mode: Cash register is not open. Open register to complete final checkout.' }}
                </span>
                <div class="tw-flex tw-items-center tw-gap-2">
                    <a href="{{ route('mobile.price-check') }}" class="btn btn-default btn-xs">
                        <i class="fa fa-search"></i> {{ app()->getLocale() === 'bn' ? 'দাম দেখুন' : 'Price Check' }}
                    </a>
                    <a href="{{ action([\App\Http\Controllers\CashRegisterController::class, 'create'], ['sub_type' => $sub_type ?? null]) }}" class="btn btn-primary btn-xs">
                        <i class="fa fa-cash-register"></i> @lang('cash_register.open_register')
                    </a>
                </div>
            </div>
        @endif
        <div class="hm-pos-mobile-tabs no-print">
            <button type="button" class="hm-pos-tab-btn is-active js-hm-pos-tab" data-pos-tab="catalog">
                <i class="fa fa-th-large"></i> {{ app()->getLocale() === 'bn' ? 'পণ্য গ্রিড' : 'Products' }}
            </button>
            <button type="button" class="hm-pos-tab-btn js-hm-pos-tab" data-pos-tab="cart">
                <i class="fa fa-shopping-cart"></i> {{ app()->getLocale() === 'bn' ? 'কার্ট' : 'Cart' }}
                (<span class="hm-pos-tab-qty">0</span>)
            </button>
        </div>
        {!! Form::open([
            'url' => action([\App\Http\Controllers\SellPosController::class, 'store']),
            'method' => 'post',
            'id' => 'add_pos_sell_form',
        ]) !!}
        <div class="row" style="margin:0;">
            <div class="col-md-12" style="padding:0;">
                <div class="row tw-flex lg:tw-flex-row md:tw-flex-col sm:tw-flex-col tw-flex-col tw-items-stretch" style="gap: 4px; margin: 0; padding: 0;">
                    {{-- <div class="@if (empty($pos_settings['hide_product_suggestion'])) col-md-7 @else col-md-10 col-md-offset-1 @endif no-padding pr-12"> --}}
                    <div class="tw-w-full @if(empty($pos_settings['hide_product_suggestion'])) lg:tw-w-[60%]  @else lg:tw-w-[100%] @endif" style="padding:0;">

                        <div class="tw-shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] tw-rounded-2xl tw-bg-white" style="padding:0;overflow:hidden;height:100%;">

                            {{-- <div class="box box-solid mb-12 @if (!isMobile()) mb-40 @endif"> --}}
                                <div class="box-body pb-0">
                                    {!! Form::hidden('location_id', $default_location->id ?? null, [
                                        'id' => 'location_id',
                                        'data-receipt_printer_type' => !empty($default_location->receipt_printer_type)
                                            ? $default_location->receipt_printer_type
                                            : 'browser',
                                        'data-default_payment_accounts' => $default_location->default_payment_accounts ?? '',
                                    ]) !!}
                                    <!-- sub_type -->
                                    {!! Form::hidden('sub_type', isset($sub_type) ? $sub_type : null) !!}
                                    <input type="hidden" id="item_addition_method"
                                        value="{{ $business_details->item_addition_method }}">
                                    @include('sale_pos.partials.pos_form')

                                    @include('sale_pos.partials.pos_form_totals')

                                    @include('sale_pos.partials.payment_modal')

                                    @if (empty($pos_settings['disable_suspend']))
                                        @include('sale_pos.partials.suspend_note_modal')
                                    @endif

                                    @if (empty($pos_settings['disable_recurring_invoice']))
                                        @include('sale_pos.partials.recurring_invoice_modal')
                                    @endif
                                </div>
                            {{-- </div> --}}
                        </div>
                    </div>
                    @if (empty($pos_settings['hide_product_suggestion']))
                        <div class="tw-w-full lg:tw-w-[40%] hm-pos-catalog-section" style="padding:0;" id="pos_sidebar_wrap">
                            @include('sale_pos.partials.pos_sidebar')
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @include('sale_pos.partials.pos_form_actions')
        <div class="hm-pos-sticky-bar no-print">
            <button type="button" class="hm-pos-sticky-info js-hm-pos-tab" data-pos-tab="cart">
                <span class="hm-pos-sticky-badge"><span class="hm-pos-tab-qty">0</span>{{ app()->getLocale() === 'bn' ? 'টি পণ্য' : ' items' }}</span>
                <span class="hm-pos-sticky-total" id="hm_mobile_cart_total">৳0.00</span>
            </button>
            <button type="button" class="hm-pos-sticky-pay" id="hm_mobile_pay_btn">
                <span>{{ app()->getLocale() === 'bn' ? 'পেমেন্ট →' : 'Pay →' }}</span>
            </button>
        </div>
        {!! Form::close() !!}
    </section>

    <!-- This will be printed -->
    <section class="invoice print_section" id="receipt_section">
    </section>
    <div class="modal fade contact_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
        @include('contact.create', ['quick_add' => true])
    </div>
    @if (empty($pos_settings['hide_product_suggestion']) && isMobile())
        @include('sale_pos.partials.mobile_product_suggestions')
    @endif
    <!-- /.content -->
    <div class="modal fade register_details_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade close_register_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <!-- quick product modal -->
    <div class="modal fade quick_add_product_modal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"></div>

    <div class="modal fade" id="expense_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
    <div class="modal fade" id="pos_pay_contact_due_modal" tabindex="-1" role="dialog">
    </div>

    @include('sale_pos.partials.configure_search_modal')

    @include('sale_pos.partials.recent_transactions_modal')

    @include('sale_pos.partials.weighing_scale_modal')

@stop
@section('css')
    <!-- include module css -->
    @if (!empty($pos_module_data))
        @foreach ($pos_module_data as $key => $value)
            @if (!empty($value['module_css_path']))
                @includeIf($value['module_css_path'])
            @endif
        @endforeach
    @endif
@stop
@section('javascript')
    <script src="{{ asset('js/pos.js?v=' . $asset_v . '_6') }}"></script>
    <script src="{{ asset('js/printer.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
    <script src="{{ asset('js/opening_stock.js?v=' . $asset_v) }}"></script>
    @include('sale_pos.partials.keyboard_shortcuts')

    <!-- Call restaurant module if defined -->
    @if (in_array('tables', $enabled_modules) ||
            in_array('modifiers', $enabled_modules) ||
            in_array('service_staff', $enabled_modules))
        <script src="{{ asset('js/restaurant.js?v=' . $asset_v) }}"></script>
    @endif
    <!-- include module js -->
    @if (!empty($pos_module_data))
        @foreach ($pos_module_data as $key => $value)
            @if (!empty($value['module_js_path']))
                @includeIf($value['module_js_path'], ['view_data' => $value['view_data']])
            @endif
        @endforeach
    @endif
    @include('sale_pos.partials.pos_layout_script', ['form_id' => 'add_pos_sell_form'])
    <script>
        $(function() {
            if (!document.body.getAttribute('data-hm-pos-tab')) {
                document.body.setAttribute('data-hm-pos-tab', 'catalog');
            }
            $(document).on('click', '.js-hm-pos-tab', function() {
                var tab = $(this).data('pos-tab') || 'catalog';
                document.body.setAttribute('data-hm-pos-tab', tab);
                $('.hm-pos-tab-btn').removeClass('is-active');
                $('.hm-pos-tab-btn[data-pos-tab="' + tab + '"]').addClass('is-active');
            });
            $(document).on('click', '#hm_mobile_pay_btn', function() {
                var $btn = $('.pos-finalize:not(.hide)').first();
                if ($btn.length) {
                    $btn.trigger('click');
                } else {
                    document.body.setAttribute('data-hm-pos-tab', 'cart');
                    $('.hm-pos-tab-btn').removeClass('is-active');
                    $('.hm-pos-tab-btn[data-pos-tab="cart"]').addClass('is-active');
                }
            });
            function syncMobileCartBar() {
                var qty = $('.total_quantity').first().text().trim() || '0';
                var total = $('#total_payable').first().text().trim() || '0';
                $('.hm-pos-tab-qty').text(qty);
                $('#hm_mobile_cart_total').text(total);
            }
            setInterval(syncMobileCartBar, 500);
        });
    </script>
@endsection
