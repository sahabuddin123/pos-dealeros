@extends('layouts.app')
@section('title',  __('cash_register.open_cash_register'))

@section('content')
@php
    $is_bn_cr = app()->getLocale() === 'bn';
    $currency_sym = session('currency.symbol', '৳');
    $prefill_amount = isset($last_closing_amount) ? $last_closing_amount : 0;
@endphp

<section class="content">
  <div class="aura-register-shell">
    {!! Form::open(['url' => action([\App\Http\Controllers\CashRegisterController::class, 'store']), 'method' => 'post', 'id' => 'add_cash_register_form']) !!}
      <input type="hidden" name="sub_type" value="{{$sub_type}}">

      <div class="aura-register-card">
        {{-- Card Header --}}
        <div class="aura-register-header">
          <div class="aura-register-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M4 18h16v2a1 1 0 0 1 -1 1h-14a1 1 0 0 1 -1 -1v-2z" />
              <path d="M5 18l1.2 -7.2a2 2 0 0 1 2 -1.8h7.6a2 2 0 0 1 2 1.8l1.2 7.2" />
              <path d="M9 13h.01" /><path d="M12 13h.01" /><path d="M15 13h.01" />
              <path d="M9 5h6v4h-6z" />
            </svg>
          </div>
          <div>
            <h1 class="aura-register-title">@lang('cash_register.open_cash_register')</h1>
            <p class="aura-register-subtitle">
              {{ $is_bn_cr ? 'POS বিক্রয় শুরু করার আগে আজকের ওপেনিং ক্যাশ নিশ্চিত করুন' : 'Confirm today\'s opening cash drawer balance before billing' }}
            </p>
          </div>
        </div>

        @if($business_locations->count() > 0)
          @php
              $default_loc_id = array_key_first($business_locations->toArray());
          @endphp

          {{-- 3-Column Session Metadata Grid --}}
          <div class="aura-register-meta">
            <div class="aura-register-meta-item">
              <span class="aura-register-meta-label">
                <i class="fa fa-user-circle"></i> {{ $is_bn_cr ? 'ক্যাশিয়ার' : 'Cashier' }}
              </span>
              <span class="aura-register-meta-value">{{ $cashier_name ?? auth()->user()->first_name }}</span>
            </div>

            <div class="aura-register-meta-item">
              <span class="aura-register-meta-label">
                <i class="fa fa-map-marker-alt"></i> {{ __('business.business_location') }}
              </span>
              <span class="aura-register-meta-value">{{ $business_locations->first() }}</span>
            </div>

            <div class="aura-register-meta-item">
              <span class="aura-register-meta-label">
                <i class="fa fa-clock"></i> {{ $is_bn_cr ? 'তারিখ ও সময়' : 'Date & Time' }}
              </span>
              <span class="aura-register-meta-value tw-tabular-nums">{{ $current_datetime ?? @format_datetime('now') }}</span>
            </div>
          </div>

          @if(count($business_locations) > 1)
            <div class="form-group tw-mb-4">
              {!! Form::label('location_id', __('business.business_location') . ':', ['class' => 'aura-register-field-label']) !!}
              {!! Form::select('location_id', $business_locations, $default_loc_id, ['class' => 'form-control select2', 'placeholder' => __('lang_v1.select_location')]); !!}
            </div>
          @else
            {!! Form::hidden('location_id', $default_loc_id ); !!}
          @endif

          {{-- Opening Cash Input & Quick Chips --}}
          <div class="aura-register-amount-box">
            {!! Form::label('amount', __('cash_register.cash_in_hand') . ':*', ['class' => 'aura-register-field-label']) !!}
            <div class="aura-register-input-wrap">
              <span class="aura-register-currency">{{ $currency_sym }}</span>
              {!! Form::text('amount', @num_format($prefill_amount), [
                'class' => 'form-control input_number aura-register-amount-input',
                'id' => 'amount',
                'placeholder' => '0.00',
                'required',
                'autofocus'
              ]); !!}
            </div>
            <div class="aura-register-chips" aria-label="Quick amount presets">
              @foreach([0, 500, 1000, 2000, 5000] as $preset_amt)
                <button type="button" class="aura-register-chip js-register-preset" data-amount="{{ $preset_amt }}">
                  {{ $currency_sym }} {{ number_format($preset_amt, 0) }}
                </button>
              @endforeach
            </div>
            <p class="aura-register-hint">
              <i class="fa fa-info-circle"></i>
              {{ $is_bn_cr ? 'শেষ ক্লোজিং ক্যাশ থেকে স্বয়ংক্রিয়ভাবে পূরণ করা হয়েছে' : 'Prefilled automatically from the last register closing cash' }}
            </p>
          </div>

          {{-- Actions Footer --}}
          <div class="aura-register-actions">
            <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create'], ['sub_type' => $sub_type]) }}" class="btn aura-register-btn-secondary">
              <i class="fa fa-search"></i>
              <span>{{ $is_bn_cr ? 'রেজিস্টার ছাড়া মূল্য দেখুন' : 'Browse / Price Check' }}</span>
            </a>
            <button type="submit" class="btn aura-register-btn-primary">
              <i class="fa fa-check-circle"></i>
              <span>@lang('cash_register.open_register')</span>
            </button>
          </div>
        @else
          <div class="aura-register-empty">
            <i class="fa fa-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
            <h3>@lang('lang_v1.no_location_access_found')</h3>
          </div>
        @endif
      </div>
    {!! Form::close() !!}
  </div>
</section>
@endsection

@section('javascript')
<script type="text/javascript">
  $(document).ready(function() {
    $(document).on('click', '.js-register-preset', function() {
      var val = parseFloat($(this).data('amount')) || 0;
      var formatted = (typeof __currency_trans_from_en === 'function') ? __currency_trans_from_en(val, false) : val.toFixed(2);
      $('#amount').val(formatted).trigger('change').focus();
    });
  });
</script>
@endsection