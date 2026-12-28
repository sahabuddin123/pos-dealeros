@extends('layouts.app')
@section('title', $is_bn ? 'সব মডিউল' : 'All Modules')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color: var(--hm-text, #0B1526);">
                {{ $is_bn ? 'সব মডিউল' : 'All Modules' }}
            </h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color: var(--hm-muted, #5B6B8C);">
                {{ $is_bn ? 'ডেস্কটপের প্রতিটি ফিচার মোবাইলেও' : 'Every desktop module accessible on mobile' }}
                @if(!empty($business_type_label))
                    · {{ $business_type_label }}
                @endif
            </p>
        </div>
        <a href="{{ route('home') }}" class="hm-sec-action">
            @include('layouts.partials.mobile_icon', ['name' => 'home', 'class' => 'tw-size-4'])
            <span>{{ $is_bn ? 'হোম' : 'Home' }}</span>
        </a>
    </div>

    <div class="hm-search-pill">
        <span class="hm-search-ico">
            @include('layouts.partials.mobile_icon', ['name' => 'search', 'class' => 'tw-size-4'])
        </span>
        <input type="search" id="hm_menu_search" autocomplete="off"
            placeholder="{{ $is_bn ? 'মডিউল খুঁজুন… (যেমন: ক্রয়, বাকি, রিপোর্ট, সেটিংস)' : 'Search modules…' }}">
    </div>

    @foreach($groups as $group)
        <div class="hm-hub-group js-hub-group">
            <div class="hm-hub-group-title">{{ $group['title'] }}</div>
            @foreach($group['items'] as $item)
                <a href="{{ $item['url'] }}" class="hm-hub-link js-hub-item" data-search="{{ mb_strtolower($item['label'] . ' ' . $item['sub']) }}">
                    <span class="hm-hub-link-left">
                        <span class="hm-hub-link-icon hm-tint-{{ $item['tint'] ?? 'blue' }}">
                            @include('layouts.partials.mobile_icon', ['name' => $item['icon'] ?? 'grid', 'class' => 'tw-size-4'])
                        </span>
                        <span class="tw-min-w-0">
                            <span class="tw-block tw-text-sm tw-font-bold">{{ $item['label'] }}</span>
                            <span class="tw-block tw-text-xs" style="color: var(--hm-muted, #5B6B8C);">{{ $item['sub'] }}</span>
                        </span>
                    </span>
                    <i class="fa fa-chevron-right tw-text-xs" style="color: var(--hm-muted, #5B6B8C);"></i>
                </a>
            @endforeach
        </div>
    @endforeach

    <div id="hm_menu_empty" class="tw-hidden tw-text-center tw-py-8">
        <p class="tw-text-sm tw-font-semibold" style="color: var(--hm-muted, #5B6B8C);">
            {{ $is_bn ? 'কোনো মডিউল খুঁজে পাওয়া যায়নি' : 'No matching module found' }}
        </p>
    </div>
</div>
@endsection

@section('javascript')
<script>
$(function() {
    $('#hm_menu_search').on('input', function() {
        var q = ($(this).val() || '').toLowerCase().trim();
        var visibleCount = 0;
        $('.js-hub-group').each(function() {
            var $grp = $(this);
            var grpVisible = 0;
            $grp.find('.js-hub-item').each(function() {
                var txt = $(this).data('search') || '';
                var show = !q || txt.indexOf(q) !== -1;
                $(this).toggle(show);
                if (show) grpVisible++;
            });
            $grp.toggle(grpVisible > 0);
            visibleCount += grpVisible;
        });
        $('#hm_menu_empty').toggleClass('tw-hidden', visibleCount > 0);
    });
});
</script>
@endsection
