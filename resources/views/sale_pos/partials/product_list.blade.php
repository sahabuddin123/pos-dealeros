@forelse($products as $product)
	@php
		$isOutOfStock = $product->enable_stock && $product->qty_available <= 0;
		if (count($product->media) > 0) {
			$product_img_url = $product->media->first()->display_url;
		} elseif (!empty($product->product_image)) {
			$product_img_url = asset('/uploads/img/' . rawurlencode($product->product_image));
		} else {
			$product_img_url = asset('/img/default.png');
		}
	@endphp
	<div class="col-md-3 col-xs-4 no-print pos-product-col">
		<div class="product_box tw-w-full tw-h-full tw-text-center tw-cursor-pointer tw-bg-white @if($isOutOfStock) product_out_of_stock @endif"
			data-variation_id="{{$product->id}}"
			title="{{$product->name}} @if($product->type == 'variable')- {{$product->variation}} @endif {{ '(' . $product->sub_sku . ')'}} @if(!empty($show_prices)) @lang('lang_v1.default') - @format_currency($product->selling_price) @foreach($product->group_prices as $group_price) @if(array_key_exists($group_price->price_group_id, $allowed_group_prices)) {{$allowed_group_prices[$group_price->price_group_id]}} - @format_currency($group_price->price_inc_tax) @endif @endforeach @endif">

			<div class="image-container pos-product-img"
				style="height: 64px; width: 100%; background-image: url('{{ e($product_img_url) }}'); background-repeat: no-repeat; background-position: center; background-size: contain;">
			</div>

			<div class="text_div pos-product-body">
				<small class="text pos-product-title">{{$product->name}}@if($product->type == 'variable') - {{$product->variation}}@endif</small>

				<small class="pos-product-sku">
					{{$product->sub_sku}}
				</small>

				<span class="pos-stock-pill {{ $isOutOfStock ? 'pos-stock-pill--out' : 'pos-stock-pill--in' }}">
					@if($product->enable_stock)
						{{ @num_format($product->qty_available) }} {{$product->unit}}
					@else
						@lang('lang_v1.service')
					@endif
				</span>

				@if(!empty($show_prices))
					<span class="product_price pos-product-price">@format_currency($product->selling_price)</span>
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
