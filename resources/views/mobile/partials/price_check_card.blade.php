<div class="hm-hub-group" style="padding: 14px 16px; margin-bottom: 10px;">
    <div class="tw-flex tw-items-start tw-justify-between tw-gap-3 tw-mb-2.5">
        <div class="tw-min-w-0">
            <h3 class="tw-text-sm tw-font-bold tw-m-0" style="color: var(--hm-text, #0B1526);">{{ $item['name'] }}</h3>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color: var(--hm-muted, #5B6B8C);">
                {{ $item['brand'] ?: '-' }} · SKU: {{ $item['sku'] }}
                @if(!empty($item['generic_name'])) · {{ $item['generic_name'] }} @endif
            </p>
        </div>
        @if($item['stock'] <= 0)
            <span class="hm-badge-red"><i class="fa fa-times-circle"></i> {{ $is_bn ? 'স্টক শেষ' : 'Out' }}</span>
        @elseif($item['alert_qty'] > 0 && $item['stock'] <= $item['alert_qty'])
            <span class="hm-badge-amber"><i class="fa fa-exclamation-circle"></i> {{ @format_quantity($item['stock']) }} {{ $item['unit'] }}</span>
        @else
            <span class="tw-text-xs tw-font-bold tw-px-2.5 tw-py-1 tw-rounded-full tw-whitespace-nowrap" style="background: rgba(22,163,74,0.1); color: #16A34A;">
                {{ $is_bn ? 'স্টক' : 'Stock' }}: {{ @format_quantity($item['stock']) }} {{ $item['unit'] }}
            </span>
        @endif
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(105px, 1fr)); gap: 8px; padding-top: 8px; border-top: 1px dashed var(--hm-border, #EAECF0);">
        <div style="background: rgba(24,95,173,0.06); border-radius: 10px; padding: 7px 10px;">
            <span class="tw-block tw-text-[11px] tw-font-semibold" style="color: var(--hm-muted, #5B6B8C);">{{ $is_bn ? 'খুচরা (Retail)' : 'Retail' }}</span>
            <span class="display_currency tw-text-sm tw-font-bold tw-tabular-nums" style="color: var(--hm-primary, #185FAD);" data-currency_symbol="true">{{ $item['retail_price'] }}</span>
        </div>
        @foreach($item['group_prices'] as $gp)
            <div style="background: rgba(11,21,38,0.035); border-radius: 10px; padding: 7px 10px;">
                <span class="tw-block tw-text-[11px] tw-font-semibold" style="color: var(--hm-muted, #5B6B8C);">{{ $gp['name'] }}</span>
                <span class="display_currency tw-text-sm tw-font-bold tw-tabular-nums" style="color: var(--hm-text, #0B1526);" data-currency_symbol="true">{{ $gp['price'] }}</span>
            </div>
        @endforeach
    </div>
</div>
