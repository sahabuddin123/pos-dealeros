@extends('layouts.app')
@section('title', $is_bn ? 'সব রিপোর্ট' : 'All Reports')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color: var(--hm-text, #0B1526);">
                {{ $is_bn ? 'সব রিপোর্ট' : 'All Reports' }}
            </h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color: var(--hm-muted, #5B6B8C);">
                {{ $is_bn ? count($reports) . 'টি রিপোর্ট প্রস্তুত' : count($reports) . ' reports available' }}
            </p>
        </div>
        <a href="{{ route('mobile.menu') }}" class="hm-sec-action">
            @include('layouts.partials.mobile_icon', ['name' => 'menu', 'class' => 'tw-size-4'])
            <span>{{ $is_bn ? 'মেনু' : 'Menu' }}</span>
        </a>
    </div>

    <div class="hm-search-pill">
        <span class="hm-search-ico">
            @include('layouts.partials.mobile_icon', ['name' => 'search', 'class' => 'tw-size-4'])
        </span>
        <input type="search" id="hm_report_search" autocomplete="off"
            placeholder="{{ $is_bn ? 'রিপোর্ট খুঁজুন… (যেমন: লাভ-ক্ষতি, স্টক, মেয়াদ, বাকি)' : 'Search reports…' }}">
    </div>

    <div class="hm-hub-group">
        <div class="hm-hub-group-title">{{ $is_bn ? 'ব্যবসায়িক রিপোর্ট তালিকা' : 'Available Reports' }}</div>
        @forelse($reports as $r)
            <a href="{{ $r['url'] }}" class="hm-hub-link js-report-item" data-search="{{ mb_strtolower($r['title'] . ' ' . $r['sub']) }}">
                <span class="hm-hub-link-left">
                    <span class="hm-hub-link-icon hm-tint-{{ $r['tint'] ?? 'blue' }}">
                        @include('layouts.partials.mobile_icon', ['name' => $r['icon'] ?? 'chart', 'class' => 'tw-size-4'])
                    </span>
                    <span class="tw-min-w-0">
                        <span class="tw-block tw-text-sm tw-font-bold">{{ $r['title'] }}</span>
                        <span class="tw-block tw-text-xs" style="color: var(--hm-muted, #5B6B8C);">{{ $r['sub'] }}</span>
                    </span>
                </span>
                <i class="fa fa-chevron-right tw-text-xs" style="color: var(--hm-muted, #5B6B8C);"></i>
            </a>
        @empty
            <div class="tw-p-6 tw-text-center tw-text-sm" style="color: var(--hm-muted, #5B6B8C);">
                {{ $is_bn ? 'রিপোর্ট দেখার অনুমতি নেই' : 'No report permissions assigned' }}
            </div>
        @endforelse
    </div>

    <div id="hm_report_empty" class="tw-hidden tw-text-center tw-py-8">
        <p class="tw-text-sm tw-font-semibold" style="color: var(--hm-muted, #5B6B8C);">
            {{ $is_bn ? 'কোনো রিপোর্ট পাওয়া যায়নি' : 'No matching report found' }}
        </p>
    </div>
</div>
@endsection

@section('javascript')
<script>
$(function() {
    $('#hm_report_search').on('input', function() {
        var q = ($(this).val() || '').toLowerCase().trim();
        var visible = 0;
        $('.js-report-item').each(function() {
            var txt = $(this).data('search') || '';
            var show = !q || txt.indexOf(q) !== -1;
            $(this).toggle(show);
            if (show) visible++;
        });
        $('#hm_report_empty').toggleClass('tw-hidden', visible > 0);
    });
});
</script>
@endsection
