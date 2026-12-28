@extends('layouts.app')
@section('title',  __('cash_register.open_cash_register'))

@section('content')
<style type="text/css">



</style>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">@lang('cash_register.open_cash_register')</h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
{!! Form::open(['url' => action([\App\Http\Controllers\CashRegisterController::class, 'store']), 'method' => 'post', 
'id' => 'add_cash_register_form' ]) !!}
  <div class="box box-solid">
    <div class="box-body">
    <input type="hidden" name="sub_type" value="{{$sub_type}}">
      <div class="row">
        @if($business_locations->count() > 0)
        @php
            $is_bn_cr = app()->getLocale() === 'bn';
            $default_loc_id = array_key_first($business_locations->toArray());
        @endphp
        <div class="col-sm-8 col-sm-offset-2">
          <div class="aura-soft-banner tw-p-3.5 tw-rounded-xl tw-mb-4 tw-grid tw-grid-cols-1 sm:tw-grid-cols-3 tw-gap-3">
            <div>
              <div class="tw-text-xs" style="color: var(--aura-text-muted);">{{ $is_bn_cr ? 'ক্যাশিয়ার' : 'Cashier' }}</div>
              <div class="tw-text-sm tw-font-bold" style="color: var(--aura-text);">{{ $cashier_name ?? auth()->user()->first_name }}</div>
            </div>
            <div>
              <div class="tw-text-xs" style="color: var(--aura-text-muted);">{{ __('business.business_location') }}</div>
              <div class="tw-text-sm tw-font-bold" style="color: var(--aura-text);">{{ $business_locations->first() }}</div>
            </div>
            <div>
              <div class="tw-text-xs" style="color: var(--aura-text-muted);">{{ $is_bn_cr ? 'তারিখ ও সময়' : 'Date & Time' }}</div>
              <div class="tw-text-sm tw-font-bold" style="color: var(--aura-text);">{{ $current_datetime ?? @format_datetime('now') }}</div>
            </div>
          </div>
        </div>
        <div class="col-sm-8 col-sm-offset-2">
          <div class="form-group">
            {!! Form::label('amount', __('cash_register.cash_in_hand') . ':*') !!}
            {!! Form::text('amount', isset($last_closing_amount) ? @num_format($last_closing_amount) : 0, ['class' => 'form-control input_number',
              'placeholder' => __('cash_register.enter_amount'), 'required']); !!}
            <p class="help-block tw-text-xs">{{ $is_bn_cr ? 'শেষ ক্লোজিং ক্যাশ থেকে স্বয়ংক্রিয়ভাবে পূরণ করা হয়েছে' : 'Prefilled from last register closing balance' }}</p>
          </div>
        </div>
        @if(count($business_locations) > 1)
        <div class="clearfix"></div>
        <div class="col-sm-8 col-sm-offset-2">
          <div class="form-group">
            {!! Form::label('location_id', __('business.business_location') . ':') !!}
              {!! Form::select('location_id', $business_locations, $default_loc_id, ['class' => 'form-control select2',
              'placeholder' => __('lang_v1.select_location')]); !!}
          </div>
        </div>
        @else
          {!! Form::hidden('location_id', $default_loc_id ); !!}
        @endif
        <div class="col-sm-8 col-sm-offset-2 tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-3 tw-pt-2">
          <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create'], ['sub_type' => $sub_type]) }}" class="btn btn-default">
            <i class="fa fa-search"></i> {{ $is_bn_cr ? 'রেজিস্টার ছাড়া মূল্য দেখুন (Browse POS)' : 'Browse / Price Check Without Register' }}
          </a>
          <button type="submit" class="btn btn-primary btn-lg">@lang('cash_register.open_register')</button>
        </div>
        @else
        <div class="col-sm-8 col-sm-offset-2 text-center">
          <h3>@lang('lang_v1.no_location_access_found')</h3>
        </div>
      @endif
      </div>
    </div>
  </div>
  {!! Form::close() !!}
</section>
<!-- /.content -->
@endsection