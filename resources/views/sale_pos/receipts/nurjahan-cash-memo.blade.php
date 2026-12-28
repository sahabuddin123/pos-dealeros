@php
    $meta = \App\Support\NurjahanReceiptHelper::meta($receipt_details);
    $lines = $receipt_details->lines ?? [];
    $minRows = max(10, count($lines));
    $showDiscountCol = !empty($receipt_details->item_discount_label);
    $dp = $meta['date_parts'];
@endphp
@include('sale_pos.receipts.partial.nurjahan_fonts')
<style type="text/css">
.nj-memo-wrap {
    font-family: 'Hind Siliguri', 'Noto Sans Bengali', Arial, sans-serif;
    width: 100%;
    max-width: 760px;
    margin: 0 auto;
    background: #F6EFE6;
    color: #1A1D24;
    border: 1.5px solid #2A3548;
    box-sizing: border-box;
    padding: 0;
}
.nj-memo-wrap * {
    box-sizing: border-box;
}
.nj-memo-head {
    background: linear-gradient(180deg, #ECE25F 0%, #E7D963 62%, #E2CF72 100%);
    padding: 8px 12px 6px;
    position: relative;
}
.nj-memo-bismillah {
    text-align: center;
    font-size: 11px;
    font-weight: 600;
    color: #1F4E29;
    letter-spacing: 0.2px;
    margin-bottom: 2px;
}
.nj-memo-top-grid {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}
.nj-memo-brand {
    flex: 1 1 auto;
    text-align: center;
    padding-top: 2px;
}
.nj-memo-pill {
    display: inline-block;
    background: #FFFFFF;
    color: #1F2937;
    border: 1.5px solid #1E5D34;
    border-radius: 999px;
    padding: 1px 14px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 3px;
}
.nj-memo-title {
    font-size: 27px;
    line-height: 1.12;
    font-weight: 700;
    color: #B91C1C;
    text-shadow: 1px 1px 0 #1B2A4A;
    margin: 2px 0 4px;
}
.nj-memo-prop {
    display: inline-block;
    background: #7A232D;
    color: #FFFFFF;
    border-radius: 999px;
    padding: 2px 16px;
    font-size: 12.5px;
    font-weight: 700;
    margin-bottom: 4px;
}
.nj-memo-phones {
    font-size: 12.5px;
    font-weight: 700;
    color: #172554;
    letter-spacing: 0.2px;
}
.nj-memo-dist-box {
    flex: 0 0 198px;
    background: #F4F5E8;
    border: 1.5px solid #1D6F42;
    border-radius: 8px;
    padding: 4px 8px 5px;
    text-align: left;
}
.nj-memo-dist-head {
    background: #1D6F42;
    color: #FFFFFF;
    text-align: center;
    font-size: 11.5px;
    font-weight: 700;
    border-radius: 999px;
    padding: 1px 8px;
    margin-bottom: 4px;
}
.nj-memo-dist-list {
    list-style: none;
    margin: 0;
    padding: 0;
    font-size: 10.5px;
    line-height: 1.38;
    color: #1E3A5F;
    font-weight: 600;
}
.nj-memo-dist-list li {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.nj-memo-dist-dot {
    color: #C04832;
    margin-right: 4px;
}
.nj-memo-addr-bar {
    background: #1D6F42;
    color: #FFFFFF;
    text-align: center;
    font-size: 13px;
    font-weight: 700;
    padding: 4px 10px;
    letter-spacing: 0.2px;
}
.nj-memo-meta {
    padding: 7px 12px 6px;
    background: #EFE7DC;
}
.nj-memo-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 6px;
}
.nj-memo-serial {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 700;
    color: #1E293B;
}
.nj-memo-serial-num {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    border-bottom: 1px dotted #475569;
    padding: 0 8px;
    min-width: 90px;
}
.nj-memo-date-wrap {
    display: flex;
    align-items: stretch;
    gap: 0;
}
.nj-memo-navy-tag {
    background: #2D3158;
    color: #FFFFFF;
    font-size: 12.5px;
    font-weight: 700;
    padding: 3px 10px;
    display: inline-flex;
    align-items: center;
    min-width: 72px;
}
.nj-memo-date-boxes {
    display: inline-flex;
    border: 1.5px solid #C04832;
    background: #FAF0BF;
}
.nj-memo-date-boxes span {
    min-width: 34px;
    padding: 2px 7px;
    text-align: center;
    font-weight: 700;
    font-size: 13px;
    color: #111827;
    border-right: 1px solid #C04832;
}
.nj-memo-date-boxes span:last-child {
    min-width: 52px;
    border-right: none;
}
.nj-memo-field {
    display: flex;
    align-items: stretch;
    border: 1px solid #94A3B8;
    background: linear-gradient(180deg, #FFFFFF 0%, #ECEEF2 100%);
    margin-bottom: 4px;
    min-height: 26px;
}
.nj-memo-field-val {
    flex: 1;
    padding: 3px 10px;
    font-size: 13px;
    font-weight: 600;
    color: #111827;
}
.nj-memo-body {
    padding: 0 12px 6px;
    background: #EFE7DC;
}
.nj-memo-table-shell {
    position: relative;
    border: 1.5px solid #2D3158;
    background: #F4EFE8;
}
.nj-memo-watermark {
    position: absolute;
    left: 22%;
    top: 46px;
    width: 36%;
    height: calc(100% - 60px);
    pointer-events: none;
    opacity: 0.07;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 0;
}
.nj-memo-table {
    width: 100%;
    border-collapse: collapse;
    position: relative;
    z-index: 1;
    font-variant-numeric: tabular-nums;
}
.nj-memo-table thead th {
    background: #C04832;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    padding: 5px 6px;
    border-right: 1px solid #F6EFE6;
    border-bottom: 1.5px solid #2D3158;
    text-align: center;
}
.nj-memo-table thead th:last-child {
    border-right: none;
}
.nj-memo-table tbody td {
    padding: 4px 7px;
    font-size: 12.5px;
    line-height: 1.32;
    border-right: 1px solid #64748B;
    border-bottom: 1px dashed rgba(100, 116, 139, 0.28);
    vertical-align: top;
}
.nj-memo-table tbody td:last-child {
    border-right: none;
}
.nj-col-sl { width: 7%; text-align: center; background: rgba(255,255,255,0.45); font-weight: 600; }
.nj-col-desc { width: 49%; text-align: left; }
.nj-col-qty { width: 13%; text-align: center; background: rgba(217, 179, 187, 0.38); font-weight: 600; }
.nj-col-rate { width: 13%; text-align: right; background: rgba(240, 224, 152, 0.55); }
.nj-col-total { width: 18%; text-align: right; background: rgba(206, 217, 198, 0.62); font-weight: 700; }
.nj-memo-item-sub {
    display: block;
    font-size: 10.5px;
    color: #475569;
    font-weight: 400;
}
.nj-memo-sum-row td {
    border-top: 1.5px solid #2D3158 !important;
    border-bottom: 1px solid #94A3B8 !important;
    padding: 0 !important;
}
.nj-memo-sum-label {
    background: #2D3158 !important;
    color: #FFFFFF !important;
    font-weight: 700;
    font-size: 13px;
    padding: 4px 10px !important;
    text-align: center;
}
.nj-memo-sum-val {
    background: #E2E7DD !important;
    color: #0F172A;
    font-weight: 700;
    font-size: 13.5px;
    padding: 4px 8px !important;
    text-align: right;
    border-bottom: 1.5px solid #C04832 !important;
}
.nj-memo-sum-due {
    color: #B91C1C;
}
.nj-memo-words-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px 4px;
    font-size: 12.5px;
    font-weight: 600;
    color: #1F2937;
    border-bottom: 1px dotted #94A3B8;
    background: #EFE7DC;
}
.nj-memo-foot {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding: 16px 14px 10px;
    background: #EFE7DC;
}
.nj-memo-sign {
    width: 145px;
    border-top: 1px solid #334155;
    padding-top: 3px;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    color: #1E293B;
}
.nj-memo-thanks {
    background: #1D6F42;
    color: #FFFFFF;
    font-size: 12.5px;
    font-weight: 700;
    padding: 4px 18px;
    border-radius: 999px;
}
.nj-memo-extra {
    padding: 6px 12px;
    background: #F8FAFC;
    border-top: 1px solid #CBD5E1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
    color: #475569;
}
@media print {
    @page { size: A4 portrait; margin: 8mm; }
    .nj-memo-wrap {
        max-width: 100%;
        border: 1.5px solid #2A3548;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .nj-memo-head, .nj-memo-addr-bar, .nj-memo-navy-tag, .nj-memo-table thead th,
    .nj-memo-sum-label, .nj-memo-thanks, .nj-col-qty, .nj-col-rate, .nj-col-total {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>

<div class="nj-memo-wrap">
    @if(!empty($receipt_details->letter_head))
        <img src="{{ $receipt_details->letter_head }}" alt="Letterhead" style="width:100%; display:block;">
    @else
        <div class="nj-memo-head">
            <div class="nj-memo-bismillah">বিসমিল্লাহির রাহমানির রাহীম</div>
            <div class="nj-memo-top-grid">
                <div class="nj-memo-brand">
                    @if(!empty($receipt_details->logo))
                        <img src="{{ $receipt_details->logo }}" alt="Logo" style="max-height:44px; width:auto; margin-bottom:2px;"><br>
                    @endif
                    <span class="nj-memo-pill">{{ $meta['heading'] }}</span>
                    <div class="nj-memo-title">{{ $meta['title'] }}</div>
                    <div class="nj-memo-prop">{{ $meta['proprietor'] }}</div>
                    <div class="nj-memo-phones">Mob: {{ $meta['phones'] }}</div>
                    @if(!empty($receipt_details->header_text))
                        <div style="font-size:11px; color:#1E293B; margin-top:2px;">{!! $receipt_details->header_text !!}</div>
                    @endif
                </div>
                <div class="nj-memo-dist-box">
                    <div class="nj-memo-dist-head">পরিবেশক:-</div>
                    <ul class="nj-memo-dist-list">
                        @foreach($meta['distributors'] as $dist)
                            <li><span class="nj-memo-dist-dot">●</span>{{ $dist }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="nj-memo-addr-bar">{{ $meta['address'] }}</div>
    @endif

    <div class="nj-memo-meta">
        <div class="nj-memo-meta-row">
            <div class="nj-memo-serial">
                <span>ক্রমিক নং-</span>
                <span class="nj-memo-serial-num">{{ $receipt_details->invoice_no }}</span>
                @if(!empty($receipt_details->sales_person))
                    <span style="font-size:11px; font-weight:600; color:#475569;">({{ $receipt_details->sales_person }})</span>
                @endif
            </div>
            <div class="nj-memo-date-wrap">
                <span class="nj-memo-navy-tag" style="min-width:auto;">তারিখঃ</span>
                <div class="nj-memo-date-boxes">
                    @if(!empty($dp['day']))
                        <span>{{ $dp['day'] }}</span>
                        <span>{{ $dp['month'] }}</span>
                        <span>{{ $dp['year'] }}</span>
                    @else
                        <span style="min-width:110px; border-right:none;">{{ $dp['formatted'] }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="nj-memo-field">
            <span class="nj-memo-navy-tag">নামঃ</span>
            <span class="nj-memo-field-val">
                {{ $meta['customer_name'] }}
                @if(!empty($receipt_details->client_id))
                    <small style="color:#475569;">(ID: {{ $receipt_details->client_id }})</small>
                @endif
            </span>
        </div>
        <div class="nj-memo-field" style="margin-bottom:4px;">
            <span class="nj-memo-navy-tag">ঠিকানাঃ</span>
            <span class="nj-memo-field-val">{{ $meta['customer_address'] ?: '—' }}</span>
        </div>
    </div>

    <div class="nj-memo-body">
        <div class="nj-memo-table-shell">
            <div class="nj-memo-watermark" aria-hidden="true">
                <svg viewBox="0 0 200 180" width="170" height="150" fill="#1D6F42">
                    <rect x="26" y="28" width="42" height="58" rx="8"/>
                    <rect x="37" y="16" width="20" height="12" rx="3"/>
                    <rect x="92" y="22" width="46" height="64" rx="10"/>
                    <rect x="105" y="10" width="20" height="12" rx="3"/>
                    <rect x="24" y="100" width="52" height="66" rx="10"/>
                    <rect x="94" y="102" width="60" height="64" rx="6"/>
                    <path d="M164 42 C178 42 186 58 178 76 C168 74 158 60 164 42 Z"/>
                </svg>
            </div>
            <table class="nj-memo-table">
                <thead>
                    <tr>
                        <th style="width:7%;">ক্রঃ নং</th>
                        <th style="width:{{ $showDiscountCol ? '42%' : '49%' }};">{{ $receipt_details->table_product_label ?: 'মালের বিবরণ' }}</th>
                        <th style="width:13%;">{{ $receipt_details->table_qty_label ?: 'পরিমাণ' }}</th>
                        <th style="width:13%;">{{ $receipt_details->table_unit_price_label ?: 'দর' }}</th>
                        @if($showDiscountCol)
                            <th style="width:7%;">ছাড়</th>
                        @endif
                        <th style="width:18%;">{{ $receipt_details->table_subtotal_label ?: 'টাকা' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lines as $idx => $line)
                        <tr>
                            <td class="nj-col-sl">{{ $idx + 1 }}</td>
                            <td class="nj-col-desc">
                                <strong>{{ $line['name'] ?? '' }}</strong>
                                {{ $line['product_variation'] ?? '' }} {{ $line['variation'] ?? '' }}
                                @if(!empty($line['brand']) || !empty($line['sub_sku']) || !empty($line['lot_number']) || !empty($line['product_expiry']))
                                    <span class="nj-memo-item-sub">
                                        @if(!empty($line['brand'])){{ $line['brand'] }}@endif
                                        @if(!empty($line['sub_sku'])) · SKU: {{ $line['sub_sku'] }}@endif
                                        @if(!empty($line['lot_number'])) · ব্যাচ: {{ $line['lot_number'] }}@endif
                                        @if(!empty($line['product_expiry'])) · মেয়াদ: {{ $line['product_expiry'] }}@endif
                                    </span>
                                @endif
                                @if(!empty($line['sell_line_note']))
                                    <span class="nj-memo-item-sub">{{ $line['sell_line_note'] }}</span>
                                @endif
                            </td>
                            <td class="nj-col-qty">{{ $line['quantity'] ?? '' }} {{ $line['units'] ?? '' }}</td>
                            <td class="nj-col-rate">{{ $line['unit_price_before_discount'] ?? ($line['unit_price_inc_tax'] ?? '') }}</td>
                            @if($showDiscountCol)
                                <td class="nj-col-rate">{{ $line['total_line_discount'] ?? '0' }}</td>
                            @endif
                            <td class="nj-col-total">{{ $line['line_total'] ?? '' }}</td>
                        </tr>
                    @endforeach
                    @for($empty = count($lines); $empty < $minRows; $empty++)
                        <tr>
                            <td class="nj-col-sl">&nbsp;</td>
                            <td class="nj-col-desc">&nbsp;</td>
                            <td class="nj-col-qty">&nbsp;</td>
                            <td class="nj-col-rate">&nbsp;</td>
                            @if($showDiscountCol)
                                <td class="nj-col-rate">&nbsp;</td>
                            @endif
                            <td class="nj-col-total">&nbsp;</td>
                        </tr>
                    @endfor
                </tbody>
                <tfoot>
                    @if(!empty($receipt_details->discount) && $receipt_details->discount !== 0)
                        <tr class="nj-memo-sum-row">
                            <td colspan="{{ $showDiscountCol ? 4 : 3 }}" style="border:none; background:transparent;"></td>
                            <td class="nj-memo-sum-label">ছাড়-</td>
                            <td class="nj-memo-sum-val">(-) {{ $receipt_details->discount }}</td>
                        </tr>
                    @endif
                    <tr class="nj-memo-sum-row">
                        <td colspan="{{ $showDiscountCol ? 4 : 3 }}" style="border:none; background:transparent;"></td>
                        <td class="nj-memo-sum-label">মোট-</td>
                        <td class="nj-memo-sum-val">{{ $receipt_details->total ?? '' }}</td>
                    </tr>
                    <tr class="nj-memo-sum-row">
                        <td colspan="{{ $showDiscountCol ? 4 : 3 }}" style="border:none; background:transparent;"></td>
                        <td class="nj-memo-sum-label">অগ্রীম-</td>
                        <td class="nj-memo-sum-val">{{ !empty($receipt_details->total_paid) ? $receipt_details->total_paid : '৳0.00' }}</td>
                    </tr>
                    <tr class="nj-memo-sum-row">
                        <td colspan="{{ $showDiscountCol ? 4 : 3 }}" style="border:none; background:transparent;"></td>
                        <td class="nj-memo-sum-label">বাকী-</td>
                        <td class="nj-memo-sum-val {{ !empty($receipt_details->total_due) ? 'nj-memo-sum-due' : '' }}">
                            {{ !empty($receipt_details->total_due) ? $receipt_details->total_due : '৳0.00' }}
                        </td>
                    </tr>
                    @if(!empty($receipt_details->all_due))
                        <tr class="nj-memo-sum-row">
                            <td colspan="{{ $showDiscountCol ? 4 : 3 }}" style="border:none; background:transparent;"></td>
                            <td class="nj-memo-sum-label" style="font-size:11px;">মোট বকেয়া-</td>
                            <td class="nj-memo-sum-val nj-memo-sum-due">{{ $receipt_details->all_due }}</td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
    </div>

    <div class="nj-memo-words-bar">
        <span><strong>কথায়ঃ</strong></span>
        <span>{{ $meta['in_words'] }}</span>
    </div>

    <div class="nj-memo-foot">
        <div class="nj-memo-sign">ক্রেতার স্বাক্ষর</div>
        <div class="nj-memo-thanks">ধন্যবাদ আবার আসবেন</div>
        <div class="nj-memo-sign">বিক্রেতার স্বাক্ষর</div>
    </div>

    @if(!empty($receipt_details->footer_text) || ($receipt_details->show_barcode ?? false) || ($receipt_details->show_qr_code ?? false && !empty($receipt_details->qr_code_text)))
        <div class="nj-memo-extra">
            <div>{!! $receipt_details->footer_text ?? '' !!}</div>
            <div style="display:flex; align-items:center; gap:10px;">
                @if(!empty($receipt_details->show_barcode))
                    <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($receipt_details->invoice_no, 'C128', 1.6, 30, [20, 20, 20], false) }}" alt="Barcode">
                @endif
                @if(!empty($receipt_details->show_qr_code) && !empty($receipt_details->qr_code_text))
                    <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG($receipt_details->qr_code_text, 'QRCODE', 2.6, 2.6, [20, 20, 20]) }}" alt="QR">
                @endif
            </div>
        </div>
    @endif
</div>
