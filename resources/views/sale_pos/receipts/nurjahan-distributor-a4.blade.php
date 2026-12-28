@php
    $meta = \App\Support\NurjahanReceiptHelper::meta($receipt_details);
    $lines = $receipt_details->lines ?? [];
    $isDue = !empty($receipt_details->total_due);
    $isPaid = !$isDue && !empty($receipt_details->total_paid);
@endphp
@include('sale_pos.receipts.partial.nurjahan_fonts')
<style type="text/css">
.nj-a4pro {
    font-family: 'Hind Siliguri', 'Noto Sans Bengali', Arial, sans-serif;
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
    background: #FFFFFF;
    color: #0F172A;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    overflow: hidden;
    box-sizing: border-box;
    font-variant-numeric: tabular-nums;
}
.nj-a4pro * { box-sizing: border-box; }
.nj-a4-topband {
    height: 6px;
    background: linear-gradient(90deg, #166534 0%, #185FAD 100%);
}
.nj-a4-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    padding: 14px 18px 12px;
    border-bottom: 1.5px solid #E2E8F0;
}
.nj-a4-biz h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    color: #0F3D2E;
    line-height: 1.15;
}
.nj-a4-prop {
    margin-top: 2px;
    font-size: 12.5px;
    font-weight: 700;
    color: #185FAD;
}
.nj-a4-sub {
    margin-top: 3px;
    font-size: 12px;
    color: #334155;
    line-height: 1.45;
}
.nj-a4-inv-box {
    text-align: right;
    min-width: 220px;
}
.nj-a4-inv-badge {
    display: inline-block;
    background: #185FAD;
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 6px;
    margin-bottom: 6px;
}
.nj-a4-status {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 999px;
    margin-left: 6px;
}
.nj-a4-status.paid { background: #DCFCE7; color: #166534; }
.nj-a4-status.due { background: #FEE2E2; color: #B42318; }
.nj-a4-meta-lines {
    font-size: 12px;
    line-height: 1.5;
    color: #1E293B;
}
.nj-a4-dist-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    padding: 7px 18px;
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    align-items: center;
    font-size: 11px;
}
.nj-a4-dist-chip {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #1E293B;
    border-radius: 999px;
    padding: 1px 9px;
    font-weight: 600;
}
.nj-a4-cards {
    display: flex;
    gap: 12px;
    padding: 12px 18px;
}
.nj-a4-card {
    flex: 1;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    padding: 8px 12px;
    background: #FFFFFF;
}
.nj-a4-card h4 {
    margin: 0 0 4px;
    font-size: 11.5px;
    font-weight: 700;
    color: #185FAD;
    text-transform: uppercase;
    border-bottom: 1px solid #E2E8F0;
    padding-bottom: 3px;
}
.nj-a4-card p {
    margin: 0;
    font-size: 12px;
    line-height: 1.45;
    color: #1E293B;
}
.nj-a4-table-wrap {
    padding: 0 18px;
}
.nj-a4-table {
    width: 100%;
    border-collapse: collapse;
}
.nj-a4-table thead th {
    background: #166534;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 700;
    padding: 7px 8px;
    text-align: left;
    border: 1px solid #14532D;
}
.nj-a4-table thead th.num, .nj-a4-table tbody td.num {
    text-align: right;
}
.nj-a4-table thead th.ctr, .nj-a4-table tbody td.ctr {
    text-align: center;
}
.nj-a4-table tbody td {
    padding: 6px 8px;
    font-size: 12px;
    border: 1px solid #E2E8F0;
    vertical-align: top;
}
.nj-a4-table tbody tr:nth-child(even) {
    background: #F8FAFC;
}
.nj-a4-subnote {
    display: block;
    font-size: 10.5px;
    color: #475569;
    margin-top: 1px;
}
.nj-a4-bottom {
    display: flex;
    gap: 16px;
    padding: 12px 18px;
    align-items: flex-start;
}
.nj-a4-left-panel {
    flex: 1.25;
}
.nj-a4-right-panel {
    flex: 0.9;
}
.nj-a4-words {
    background: #EFF6FF;
    border-left: 3px solid #185FAD;
    padding: 7px 10px;
    font-size: 12px;
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 10px;
}
.nj-a4-paytable, .nj-a4-totaltable {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
.nj-a4-paytable th, .nj-a4-paytable td {
    border: 1px solid #E2E8F0;
    padding: 4px 8px;
}
.nj-a4-paytable th {
    background: #F1F5F9;
    font-weight: 700;
}
.nj-a4-totaltable td {
    padding: 5px 8px;
    border-bottom: 1px solid #E2E8F0;
}
.nj-a4-totaltable td:last-child {
    text-align: right;
    font-weight: 700;
}
.nj-a4-grand td {
    background: #185FAD;
    color: #FFFFFF;
    font-weight: 700;
    font-size: 13.5px;
    border: none !important;
}
.nj-a4-due td {
    background: #FEF2F2;
    color: #B42318;
    font-weight: 700;
}
.nj-a4-footer {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    padding: 20px 18px 14px;
    border-top: 1px dashed #CBD5E1;
}
.nj-a4-sign {
    width: 190px;
    border-top: 1px solid #334155;
    padding-top: 4px;
    text-align: center;
    font-size: 11.5px;
    font-weight: 700;
    color: #334155;
}
@media print {
    @page { size: A4 portrait; margin: 10mm; }
    .nj-a4pro { border: 1px solid #CBD5E1; max-width: 100%; }
    .nj-a4-topband, .nj-a4-inv-badge, .nj-a4-table thead th, .nj-a4-grand td,
    .nj-a4-due td, .nj-a4-words, .nj-a4-dist-strip, .nj-a4-status {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>

<div class="nj-a4pro">
    <div class="nj-a4-topband"></div>
    @if(!empty($receipt_details->letter_head))
        <img src="{{ $receipt_details->letter_head }}" alt="Letterhead" style="width:100%; display:block;">
    @else
        <div class="nj-a4-header">
            <div class="nj-a4-biz">
                <div style="font-size:10.5px; color:#166534; font-weight:600; margin-bottom:2px;">বিসমিল্লাহির রাহমানির রাহীম</div>
                <div style="display:flex; align-items:center; gap:10px;">
                    @if(!empty($receipt_details->logo))
                        <img src="{{ $receipt_details->logo }}" alt="Logo" style="max-height:48px; width:auto;">
                    @endif
                    <div>
                        <h1>{{ $meta['title'] }}</h1>
                        <div class="nj-a4-prop">{{ $meta['proprietor'] }}</div>
                    </div>
                </div>
                <div class="nj-a4-sub">
                    <strong>ঠিকানা:</strong> {{ $meta['address'] }}<br>
                    <strong>মোবাইল:</strong> {{ $meta['phones'] }}
                    @if(!empty($receipt_details->tax_info1))
                        · <strong>{{ $receipt_details->tax_label1 }}</strong> {{ $receipt_details->tax_info1 }}
                    @endif
                </div>
            </div>

            <div class="nj-a4-inv-box">
                <div>
                    <span class="nj-a4-inv-badge">বিক্রয় চালান · INVOICE</span>
                    @if($isDue)
                        <span class="nj-a4-status due">বাকী</span>
                    @elseif($isPaid)
                        <span class="nj-a4-status paid">পরিশোধিত</span>
                    @endif
                </div>
                <div class="nj-a4-meta-lines">
                    <div><strong>চালান নং:</strong> {{ $receipt_details->invoice_no }}</div>
                    <div><strong>তারিখ:</strong> {{ $receipt_details->invoice_date }}</div>
                    @if(!empty($receipt_details->due_date))
                        <div><strong>পরিশোধের তারিখ:</strong> {{ $receipt_details->due_date }}</div>
                    @endif
                    @if(!empty($receipt_details->sales_person))
                        <div><strong>বিক্রয়কর্মী:</strong> {{ $receipt_details->sales_person }}</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="nj-a4-dist-strip">
            <strong style="color:#166534;">পরিবেশক:</strong>
            @foreach($meta['distributors'] as $dist)
                <span class="nj-a4-dist-chip">{{ $dist }}</span>
            @endforeach
        </div>
    @endif

    <div class="nj-a4-cards">
        <div class="nj-a4-card">
            <h4>ক্রেতা / ডিলার বিবরণ</h4>
            <p>
                <strong>{{ $meta['customer_name'] }}</strong>
                @if(!empty($receipt_details->client_id))
                    <span style="color:#475569;">(ID: {{ $receipt_details->client_id }})</span>
                @endif
                <br>
                {{ $meta['customer_address'] ?: 'ঠিকানা নির্ধারিত নয়' }}
                @if(!empty($receipt_details->customer_tax_number))
                    <br>{{ $receipt_details->customer_tax_label }}: {{ $receipt_details->customer_tax_number }}
                @endif
            </p>
        </div>
        <div class="nj-a4-card">
            <h4>ডেলিভারি ও বিল তথ্য</h4>
            <p>
                <strong>লোকেশন:</strong> {{ $receipt_details->location_name ?: $meta['title'] }}<br>
                @if(!empty($receipt_details->shipping_address))
                    <strong>ডেলিভারি ঠিকানা:</strong> {!! $receipt_details->shipping_address !!}<br>
                @endif
                @if(!empty($receipt_details->delivered_to))
                    <strong>গ্রহণকারী:</strong> {{ $receipt_details->delivered_to }}<br>
                @endif
                <strong>মোট আইটেম:</strong> {{ count($lines) }} টি
                @if(!empty($receipt_details->total_quantity))
                    · <strong>মোট পরিমাণ:</strong> {{ $receipt_details->total_quantity }}
                @endif
            </p>
        </div>
    </div>

    <div class="nj-a4-table-wrap">
        <table class="nj-a4-table">
            <thead>
                <tr>
                    <th class="ctr" style="width:6%;">ক্রঃ</th>
                    <th style="width:42%;">পণ্যের বিবরণ (SKU / ব্র্যান্ড / ব্যাচ-মেয়াদ)</th>
                    <th class="ctr" style="width:13%;">পরিমাণ</th>
                    <th class="num" style="width:13%;">একক দর</th>
                    <th class="num" style="width:10%;">ছাড়</th>
                    <th class="num" style="width:16%;">মোট টাকা</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lines as $idx => $line)
                    <tr>
                        <td class="ctr">{{ $idx + 1 }}</td>
                        <td>
                            <strong>{{ $line['name'] ?? '' }}</strong> {{ $line['product_variation'] ?? '' }} {{ $line['variation'] ?? '' }}
                            @if(!empty($line['sub_sku']) || !empty($line['brand']) || !empty($line['lot_number']) || !empty($line['product_expiry']))
                                <span class="nj-a4-subnote">
                                    @if(!empty($line['sub_sku']))SKU: {{ $line['sub_sku'] }}@endif
                                    @if(!empty($line['brand'])) · ব্র্যান্ড: {{ $line['brand'] }}@endif
                                    @if(!empty($line['lot_number'])) · ব্যাচ: {{ $line['lot_number'] }}@endif
                                    @if(!empty($line['product_expiry'])) · মেয়াদ: {{ $line['product_expiry'] }}@endif
                                </span>
                            @endif
                            @if(!empty($line['sell_line_note']))
                                <span class="nj-a4-subnote">নোট: {{ $line['sell_line_note'] }}</span>
                            @endif
                        </td>
                        <td class="ctr">{{ $line['quantity'] ?? '' }} {{ $line['units'] ?? '' }}</td>
                        <td class="num">{{ $line['unit_price_before_discount'] ?? ($line['unit_price_inc_tax'] ?? '') }}</td>
                        <td class="num">{{ $line['total_line_discount'] ?? '0' }}</td>
                        <td class="num"><strong>{{ $line['line_total'] ?? '' }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="ctr">কোনো পণ্য যুক্ত নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="nj-a4-bottom">
        <div class="nj-a4-left-panel">
            <div class="nj-a4-words">
                <strong>কথায়:</strong> {{ $meta['in_words'] }}
            </div>
            @if(!empty($receipt_details->payments))
                <table class="nj-a4-paytable">
                    <thead>
                        <tr>
                            <th>পেমেন্ট মাধ্যম</th>
                            <th style="text-align:right;">পরিমাণ</th>
                            <th style="text-align:right;">তারিখ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($receipt_details->payments as $pay)
                            <tr>
                                <td>{{ $pay['method'] }}</td>
                                <td style="text-align:right; font-weight:700;">{{ $pay['amount'] }}</td>
                                <td style="text-align:right;">{{ $pay['date'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
            @if(!empty($receipt_details->footer_text))
                <div style="margin-top:8px; font-size:11px; color:#475569;">{!! $receipt_details->footer_text !!}</div>
            @endif
        </div>

        <div class="nj-a4-right-panel">
            <table class="nj-a4-totaltable">
                <tr>
                    <td>উপমোট (Subtotal)</td>
                    <td>{{ $receipt_details->subtotal ?? ($receipt_details->total ?? '') }}</td>
                </tr>
                @if(!empty($receipt_details->discount) && $receipt_details->discount !== 0)
                    <tr>
                        <td>মোট ছাড়</td>
                        <td>(-) {{ $receipt_details->discount }}</td>
                    </tr>
                @endif
                @if(!empty($receipt_details->tax) && $receipt_details->tax !== 0)
                    <tr>
                        <td>ভ্যাট / কর</td>
                        <td>(+) {{ $receipt_details->tax }}</td>
                    </tr>
                @endif
                @if(!empty($receipt_details->shipping_charges) && $receipt_details->shipping_charges !== 0)
                    <tr>
                        <td>পরিবহন চার্জ</td>
                        <td>(+) {{ $receipt_details->shipping_charges }}</td>
                    </tr>
                @endif
                <tr class="nj-a4-grand">
                    <td>সর্বমোট বিল</td>
                    <td>{{ $receipt_details->total ?? '' }}</td>
                </tr>
                <tr>
                    <td>মোট জমা (Paid)</td>
                    <td>{{ !empty($receipt_details->total_paid) ? $receipt_details->total_paid : '৳0.00' }}</td>
                </tr>
                <tr class="{{ $isDue ? 'nj-a4-due' : '' }}">
                    <td>চলতি বাকী (Due)</td>
                    <td>{{ !empty($receipt_details->total_due) ? $receipt_details->total_due : '৳0.00' }}</td>
                </tr>
                @if(!empty($receipt_details->total_previous_due))
                    <tr>
                        <td>পূর্বের বাকী</td>
                        <td>{{ $receipt_details->total_previous_due }}</td>
                    </tr>
                @endif
                @if(!empty($receipt_details->all_due))
                    <tr class="nj-a4-due">
                        <td>সর্বমোট বকেয়া</td>
                        <td>{{ $receipt_details->all_due }}</td>
                    </tr>
                @endif
            </table>
        </div>
    </div>

    <div class="nj-a4-footer">
        <div class="nj-a4-sign">ক্রেতা / ডিলারের স্বাক্ষর</div>
        <div style="text-align:center;">
            @if(!empty($receipt_details->show_barcode))
                <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($receipt_details->invoice_no, 'C128', 1.6, 28, [20, 20, 20], false) }}" alt="Barcode" style="margin-bottom:4px;"><br>
            @endif
            @if(!empty($receipt_details->show_qr_code) && !empty($receipt_details->qr_code_text))
                <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG($receipt_details->qr_code_text, 'QRCODE', 2.4, 2.4, [20, 20, 20]) }}" alt="QR" style="margin-bottom:4px;"><br>
            @endif
            <span style="font-size:11px; color:#166534; font-weight:700;">ধন্যবাদ, আবার আসবেন · {{ $meta['title'] }}</span>
        </div>
        <div class="nj-a4-sign">কর্তৃপক্ষের স্বাক্ষর</div>
    </div>
</div>
