@php
    $transaction_types = [];
    if(in_array($contact->type, ['both', 'supplier'])){
        $transaction_types['purchase'] = __('lang_v1.purchase');
        $transaction_types['purchase_return'] = __('lang_v1.purchase_return');
    }

    if(in_array($contact->type, ['both', 'customer'])){
        $transaction_types['sell'] = __('sale.sale');
        $transaction_types['sell_return'] = __('lang_v1.sell_return');
    }

    $transaction_types['opening_balance'] = __('lang_v1.opening_balance');
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('ledger_date_range', __('report.date_range') . ':') !!}
                {!! Form::text('ledger_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
            </div>
        </div>
        @php $is_bn_lt = app()->getLocale() === 'bn'; @endphp
        <div class="col-md-5">
            <div class="form-group">
                <label>@lang('lang_v1.ledger_format')</label>
            <div class="btn-group btn-group-sm" data-toggle="buttons">
                <label class="btn btn-default active">
                    <input type="radio" name="ledger_format" value="format_1" checked> {{ $is_bn_lt ? 'বিস্তারিত' : 'Detailed' }}
                </label>
                <label class="btn btn-default">
                    <input type="radio" name="ledger_format" value="format_2"> {{ $is_bn_lt ? 'এজিং স্টেটমেন্ট' : 'Aging' }}
                </label>
                <label class="btn btn-default">
                    <input type="radio" name="ledger_format" value="format_3"> {{ $is_bn_lt ? 'সম্মিলিত' : 'Consolidated' }}
                </label>
                <label class="btn btn-default">
                    <input type="radio" name="ledger_format" value="format_4"> {{ $is_bn_lt ? 'চালান সহ' : 'With Invoices' }}
                </label>
            </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                {!! Form::label('ledger_location', __('purchase.business_location') . ':') !!}
                {!! Form::select('ledger_location', $business_locations, null , ['class' => 'form-control select2', 'id' => 'ledger_location']); !!}
            </div>
        </div>
        <div class="col-md-2 text-right tw-pt-5">
            <button data-href="{{action([\App\Http\Controllers\ContactController::class, 'getLedger'])}}?contact_id={{$contact->id}}&action=pdf" class="btn btn-default btn-xs" id="print_ledger_pdf" title="PDF"><i class="fas fa-file-pdf"></i> PDF</button>

            <button type="button" class="btn btn-primary btn-xs" id="send_ledger"><i class="fas fa-paper-plane"></i> {{ $is_bn_lt ? 'রিমাইন্ডার পাঠান' : 'Send Reminder' }}</button>
        </div>
    </div>
    <div id="contact_ledger_div"></div>
</div>