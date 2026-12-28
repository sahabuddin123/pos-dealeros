@forelse($products as $product)
	@php
		$isOutOfStock = $product->enable_stock && $product->qty_available <= 0;
	@endphp
	<div class="col-md-3 col-xs-4 no-print !tw-px-[4px] tw-mb-2">
		<div class="product_box tw-w-full tw-h-full tw-text-center tw-cursor-pointer tw-bg-white tw-rounded-xl tw-p-2 tw-border tw-border-slate-200/90 tw-shadow-[0_2px_6px_rgba(15,23,42,0.05)] tw-transition-all tw-duration-150 hover:-tw-translate-y-0.5 hover:tw-shadow-[0_8px_18px_rgba(37,99,235,0.14)] active:tw-scale-[0.98] @if($isOutOfStock) product_out_of_stock @endif"
			data-variation_id="{{$product->id}}"
			title="{{$product->name}} @if($product->type == 'variable')- {{$product->variation}} @endif {{ '(' . $product->sub_sku . ')'}} @if(!empty($show_prices)) @lang('lang_v1.default') - @format_currency($product->selling_price) @foreach($product->group_prices as $group_price) @if(array_key_exists($group_price->price_group_id, $allowed_group_prices)) {{$allowed_group_prices[$group_price->price_group_id]}} - @format_currency($group_price->price_inc_tax) @endif @endforeach @endif">

			<div class="image-container tw-h-[64px] tw-mx-auto tw-w-full tw-mb-1.5 tw-rounded-lg tw-bg-slate-50/90 tw-border tw-border-slate-100"
				style="background-image: url(
						@if(count($product->media) > 0)
							{{$product->media->first()->display_url}}
						@elseif(!empty($product->product_image))
							{{asset('/uploads/img/' . rawurlencode($product->product_image))}}
						@else
							{{asset('/img/default.png')}}
						@endif
					);
				background-repeat: no-repeat; background-position: center;
				background-size: contain;">
			</div>

			<div class="text_div tw-flex tw-flex-col tw-items-center tw-gap-0.5">
				<small class="text tw-w-full tw-line-clamp-2 tw-font-semibold !tw-text-[11.5px] !tw-leading-[15px] tw-text-slate-800" style="min-height: 30px;">{{$product->name}}@if($product->type == 'variable') - {{$product->variation}}@endif</small>

				<small class="tw-text-[10px] tw-text-slate-500 tw-font-mono tw-truncate tw-w-full">
					{{$product->sub_sku}}
				</small>

				<span class="tw-inline-flex tw-items-center tw-justify-center tw-rounded-full tw-px-2 tw-py-0.5 tw-text-[10px] tw-font-semibold tw-mt-0.5 {{ $isOutOfStock ? 'tw-bg-rose-50 tw-text-rose-600' : 'tw-bg-emerald-50 tw-text-emerald-700' }}"
					style="background: {{ $isOutOfStock ? '#fff1f2' : '#ecfdf5' }}; color: {{ $isOutOfStock ? '#be123c' : '#047857' }};">
					@if($product->enable_stock)
						{{ @num_format($product->qty_available) }} {{$product->unit}}
					@else
						@lang('lang_v1.service')
					@endif
				</span>

				@if(!empty($show_prices))
					<span class="product_price !tw-text-[12px] tw-font-bold tw-text-blue-600 tw-mt-0.5 tw-whitespace-nowrap tw-overflow-hidden tw-text-ellipsis" style="color: #1d4ed8 !important;">@format_currency($product->selling_price)</span>
				@endif
			</div>
		</div>
	</div>
@empty
	<input type="hidden" id="no_products_found">
	<div class="col-md-12">
		<h4 class="text-center tw-text-slate-500 tw-py-8">
			@lang('lang_v1.no_products_to_display')
		</h4>
	</div>
@endforelse
