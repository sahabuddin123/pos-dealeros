@foreach($tags as $tag)
<p class="help-block">
	<div class="tw-flex tw-flex-wrap tw-gap-1.5 tw-items-center tw-mt-1">
    <span class="tw-text-xs tw-text-gray-500 tw-mr-1"><i class="fa fa-tags"></i> ট্যাগ যোগ করুন:</span>
    @foreach($tags as $tag)
        @if(!empty($tag) && is_array($tag))
            @foreach($tag as $single_tag)
                <button type="button"
                    class="btn btn-xs btn-default js-insert-template-tag tw-rounded-md tw-border tw-border-gray-300 tw-bg-white hover:tw-bg-blue-50 hover:tw-text-blue-700 tw-text-xs tw-px-2 tw-py-0.5"
                    data-tag="{{ $single_tag }}"
                    title="কার্সার পজিশনে {{ $single_tag }} যোগ করুন">
                    <code>{{ $single_tag }}</code>
                </button>
            @endforeach
        @elseif(!empty($tag))
            <button type="button"
                class="btn btn-xs btn-default js-insert-template-tag tw-rounded-md tw-border tw-border-gray-300 tw-bg-white hover:tw-bg-blue-50 hover:tw-text-blue-700 tw-text-xs tw-px-2 tw-py-0.5"
                data-tag="{{ $tag }}"
                title="কার্সার পজিশনে {{ $tag }} যোগ করুন">
                <code>{{ $tag }}</code>
            </button>
        @endif
    @endforeach
</div>
</p>
@endforeach