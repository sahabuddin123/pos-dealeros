@extends('layouts.app')
@section('title', $is_bn ? 'সার্ভিস জব কার্ড' : 'Service Job Cards')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color:var(--hm-text,#0B1526);">{{ $is_bn ? 'সার্ভিস জব কার্ড' : 'Service Job Cards' }}</h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'ডিভাইস মেরামত, সিরিয়াল/IMEI ও ডেলিভারি ট্র্যাকিং' : 'Device repairs, serial/IMEI & delivery status' }}</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#hmNewJobModal" style="border-radius:12px;background:#185FAD;border-color:#185FAD;font-weight:700;">
            <i class="fa fa-plus"></i> {{ $is_bn ? 'নতুন জব' : 'New Job' }}
        </button>
    </div>

    <div class="hm-pill-tab-strip">
        @foreach(['all' => ($is_bn ? 'সব' : 'All'), 'pending' => ($is_bn ? 'পেন্ডিং' : 'Pending'), 'testing' => ($is_bn ? 'টেস্টিং' : 'Testing'), 'ready' => ($is_bn ? 'প্রস্তুত' : 'Ready'), 'delivered' => ($is_bn ? 'ডেলিভার্ড' : 'Delivered')] as $sk => $sl)
            <a href="{{ route('mobile.service-jobs', ['status' => $sk]) }}" class="hm-pill-tab {{ $status_filter === $sk ? 'is-active' : '' }}">{{ $sl }}</a>
        @endforeach
    </div>

    <div class="hm-card-stack">
        @forelse($jobs as $job)
            @php
                $badgeCls = ['pending' => 'hm-status-badge--amber', 'testing' => 'hm-status-badge--blue', 'ready' => 'hm-status-badge--green', 'delivered' => 'hm-status-badge--blue'][$job->status] ?? 'hm-status-badge--amber';
                $statusLabels = ['pending' => ($is_bn ? 'পেন্ডিং' : 'Pending'), 'testing' => ($is_bn ? 'টেস্টিং' : 'Testing'), 'ready' => ($is_bn ? 'প্রস্তুত' : 'Ready'), 'delivered' => ($is_bn ? 'ডেলিভার্ড' : 'Delivered')];
            @endphp
            <div class="hm-card">
                <div class="tw-flex tw-items-start tw-justify-between tw-gap-2">
                    <div class="tw-min-w-0">
                        <div class="tw-text-sm tw-font-bold">{{ $job->job_no }} · {{ $job->device_name }}</div>
                        <div class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">
                            {{ $job->customer_name }} {{ $job->customer_mobile ? '· ' . $job->customer_mobile : '' }}
                        </div>
                        @if($job->serial_imei)
                            <div class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">SN/IMEI: {{ $job->serial_imei }}</div>
                        @endif
                        @if($job->problem_description)
                            <div class="tw-text-xs tw-mt-1">{{ $job->problem_description }}</div>
                        @endif
                    </div>
                    <div class="tw-text-right tw-shrink-0">
                        <div class="tw-text-sm tw-font-extrabold display_currency" data-currency_symbol="true">{{ $job->estimated_cost }}</div>
                        <span class="hm-status-badge {{ $badgeCls }}">{{ $statusLabels[$job->status] ?? $job->status }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('mobile.service-jobs.status', ['id' => $job->id]) }}" class="tw-flex tw-flex-wrap tw-gap-1.5 tw-mt-3 tw-m-0">
                    @csrf
                    @foreach($statusLabels as $stKey => $stText)
                        <button type="submit" name="status" value="{{ $stKey }}"
                            class="btn btn-xs {{ $job->status === $stKey ? 'btn-primary' : 'btn-default' }}"
                            style="border-radius:8px;">{{ $stText }}</button>
                    @endforeach
                </form>
            </div>
        @empty
            <div class="hm-card tw-text-center tw-py-8">
                <p class="tw-text-sm tw-font-semibold tw-m-0" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'কোনো সার্ভিস জব কার্ড নেই।' : 'No service job cards yet.' }}</p>
            </div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="hmNewJobModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('mobile.service-jobs.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">{{ $is_bn ? 'নতুন সার্ভিস জব কার্ড' : 'New Service Job Card' }}</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>{{ $is_bn ? 'ক্রেতার নাম*' : 'Customer Name*' }}</label>
                    <input type="text" name="customer_name" required class="form-control">
                </div>
                <div class="form-group">
                    <label>{{ $is_bn ? 'মোবাইল নম্বর' : 'Mobile' }}</label>
                    <input type="text" name="customer_mobile" class="form-control">
                </div>
                <div class="form-group">
                    <label>{{ $is_bn ? 'ডিভাইস / পণ্যের নাম*' : 'Device / Item Name*' }}</label>
                    <input type="text" name="device_name" required class="form-control" placeholder="e.g. HP Laptop / Water Pump">
                </div>
                <div class="form-group">
                    <label>{{ $is_bn ? 'সিরিয়াল / IMEI' : 'Serial / IMEI' }}</label>
                    <input type="text" name="serial_imei" class="form-control">
                </div>
                <div class="form-group">
                    <label>{{ $is_bn ? 'সমস্যার বিবরণ' : 'Problem Description' }}</label>
                    <textarea name="problem_description" rows="2" class="form-control"></textarea>
                </div>
                <div class="row">
                    <div class="col-xs-6">
                        <div class="form-group">
                            <label>{{ $is_bn ? 'আনুমানিক খরচ (৳)' : 'Estimated Cost' }}</label>
                            <input type="number" step="0.01" min="0" name="estimated_cost" value="0" class="form-control">
                        </div>
                    </div>
                    <div class="col-xs-6">
                        <div class="form-group">
                            <label>{{ $is_bn ? 'ডেলিভারি তারিখ' : 'Delivery Date' }}</label>
                            <input type="date" name="delivery_date" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{ $is_bn ? 'বন্ধ' : 'Cancel' }}</button>
                <button type="submit" class="btn btn-primary" style="background:#185FAD;border-color:#185FAD;">{{ $is_bn ? 'সংরক্ষণ করুন' : 'Save Job Card' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
