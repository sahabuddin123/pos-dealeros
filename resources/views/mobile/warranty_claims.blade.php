@extends('layouts.app')
@section('title', $is_bn ? 'ওয়ারেন্টি ক্লেইম' : 'Warranty Claims')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color:var(--hm-text,#0B1526);">{{ $is_bn ? 'ওয়ারেন্টি ক্লেইম' : 'Warranty Claims' }}</h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'পণ্য ও সিরিয়াল নম্বরভিত্তিক ওয়ারেন্টি সমাধান' : 'Track and resolve customer warranty claims' }}</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#hmNewWarrantyModal" style="border-radius:12px;background:#185FAD;border-color:#185FAD;font-weight:700;">
            <i class="fa fa-plus"></i> {{ $is_bn ? 'নতুন ক্লেইম' : 'New Claim' }}
        </button>
    </div>

    <div class="hm-pill-tab-strip">
        @foreach(['all' => ($is_bn ? 'সব' : 'All'), 'pending' => ($is_bn ? 'পেন্ডিং' : 'Pending'), 'claimed' => ($is_bn ? 'প্রক্রিয়াধীন' : 'Claimed'), 'resolved' => ($is_bn ? 'সমাধান হয়েছে' : 'Resolved')] as $sk => $sl)
            <a href="{{ route('mobile.warranty-claims', ['status' => $sk]) }}" class="hm-pill-tab {{ $status_filter === $sk ? 'is-active' : '' }}">{{ $sl }}</a>
        @endforeach
    </div>

    <div class="hm-card-stack">
        @forelse($claims as $cl)
            @php
                $badgeCls = ['pending' => 'hm-status-badge--amber', 'claimed' => 'hm-status-badge--blue', 'resolved' => 'hm-status-badge--green'][$cl->status] ?? 'hm-status-badge--amber';
                $labels = ['pending' => ($is_bn ? 'পেন্ডিং' : 'Pending'), 'claimed' => ($is_bn ? 'প্রক্রিয়াধীন' : 'Claimed'), 'resolved' => ($is_bn ? 'সমাধান' : 'Resolved')];
            @endphp
            <div class="hm-card">
                <div class="tw-flex tw-items-start tw-justify-between tw-gap-2">
                    <div class="tw-min-w-0">
                        <div class="tw-text-sm tw-font-bold">{{ $cl->claim_no }} · {{ $cl->product_name }}</div>
                        <div class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">{{ $cl->customer_name }} {{ $cl->serial_no ? '· SN: ' . $cl->serial_no : '' }}</div>
                        @if($cl->problem)
                            <div class="tw-text-xs tw-mt-1">{{ $cl->problem }}</div>
                        @endif
                    </div>
                    <span class="hm-status-badge {{ $badgeCls }}">{{ $labels[$cl->status] ?? $cl->status }}</span>
                </div>
                <form method="POST" action="{{ route('mobile.warranty-claims.status', ['id' => $cl->id]) }}" class="tw-flex tw-gap-1.5 tw-mt-3 tw-m-0">
                    @csrf
                    @foreach($labels as $stK => $stL)
                        <button type="submit" name="status" value="{{ $stK }}" class="btn btn-xs {{ $cl->status === $stK ? 'btn-primary' : 'btn-default' }}" style="border-radius:8px;">{{ $stL }}</button>
                    @endforeach
                </form>
            </div>
        @empty
            <div class="hm-card tw-text-center tw-py-8">
                <p class="tw-text-sm tw-font-semibold tw-m-0" style="color:var(--hm-muted,#5B6B8C);">{{ $is_bn ? 'কোনো ওয়ারেন্টি ক্লেইম নেই।' : 'No warranty claims logged yet.' }}</p>
            </div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="hmNewWarrantyModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('mobile.warranty-claims.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">{{ $is_bn ? 'নতুন ওয়ারেন্টি ক্লেইম' : 'New Warranty Claim' }}</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>{{ $is_bn ? 'ক্রেতার নাম*' : 'Customer Name*' }}</label>
                    <input type="text" name="customer_name" required class="form-control">
                </div>
                <div class="form-group">
                    <label>{{ $is_bn ? 'পণ্যের নাম*' : 'Product Name*' }}</label>
                    <input type="text" name="product_name" required class="form-control">
                </div>
                <div class="row">
                    <div class="col-xs-6">
                        <div class="form-group">
                            <label>{{ $is_bn ? 'সিরিয়াল নম্বর' : 'Serial Number' }}</label>
                            <input type="text" name="serial_no" class="form-control">
                        </div>
                    </div>
                    <div class="col-xs-6">
                        <div class="form-group">
                            <label>{{ $is_bn ? 'ক্রয়ের তারিখ' : 'Purchase Date' }}</label>
                            <input type="date" name="purchase_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>{{ $is_bn ? 'সমস্যার বিবরণ' : 'Issue Description' }}</label>
                    <textarea name="problem" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{ $is_bn ? 'বন্ধ' : 'Cancel' }}</button>
                <button type="submit" class="btn btn-primary" style="background:#185FAD;border-color:#185FAD;">{{ $is_bn ? 'সংরক্ষণ করুন' : 'Save Claim' }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
