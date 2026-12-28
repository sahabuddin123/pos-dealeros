@extends('layouts.app')
@section('title', $is_bn ? 'সিঙ্ক কিউ ও অফলাইন স্ট্যাটাস' : 'Sync Queue & Offline Status')

@section('content')
<div class="hm-hub-page">
    <div class="tw-flex tw-items-center tw-justify-between tw-mb-3">
        <div>
            <h1 class="tw-text-xl tw-font-bold tw-m-0" style="color: var(--hm-text, #0B1526);">
                {{ $is_bn ? 'অফলাইন সিঙ্ক কিউ' : 'Offline Sync Queue' }}
            </h1>
            <p class="tw-text-xs tw-m-0 tw-mt-0.5" style="color: var(--hm-muted, #5B6B8C);">
                {{ $is_bn ? 'লোকাল ক্যাশ, পেন্ডিং বিল ও অটো সিঙ্ক অবস্থা' : 'Local catalog cache, pending bills & auto sync' }}
            </p>
        </div>
        <a href="{{ route('home') }}" class="hm-sec-action">
            @include('layouts.partials.mobile_icon', ['name' => 'home', 'class' => 'tw-size-4'])
            <span>{{ $is_bn ? 'হোম' : 'Home' }}</span>
        </a>
    </div>

    <div class="hm-stat-grid-2">
        <div class="hm-stat-box">
            <span class="hm-stat-label">{{ $is_bn ? 'নেটওয়ার্ক স্ট্যাটাস' : 'Connection' }}</span>
            <span class="hm-stat-val" id="hm_sync_net_state" style="font-size:15px;">
                {{ $is_bn ? 'যাচাই হচ্ছে...' : 'Checking...' }}
            </span>
        </div>
        <div class="hm-stat-box">
            <span class="hm-stat-label">{{ $is_bn ? 'পেন্ডিং লেনদেন' : 'Pending Queue' }}</span>
            <span class="hm-stat-val" id="hm_sync_pending_count" style="color:#185FAD;">0</span>
        </div>
        <div class="hm-stat-box">
            <span class="hm-stat-label">{{ $is_bn ? 'ক্যাশড পণ্য' : 'Cached Products' }}</span>
            <span class="hm-stat-val" id="hm_sync_catalog_prods">0</span>
        </div>
        <div class="hm-stat-box">
            <span class="hm-stat-label">{{ $is_bn ? 'সর্বশেষ সিঙ্ক' : 'Last Synced' }}</span>
            <span class="hm-stat-val" id="hm_sync_last_time" style="font-size:12px;line-height:1.35;">—</span>
        </div>
    </div>

    <div class="hm-card">
        <div class="tw-flex tw-flex-wrap tw-gap-2">
            <button type="button" id="hm_sync_all_trigger" class="btn btn-primary" style="border-radius:12px;font-weight:700;background:#185FAD;border-color:#185FAD;">
                <i class="fa fa-sync"></i> {{ $is_bn ? 'সবগুলো সিঙ্ক করুন' : 'Sync All Now' }}
            </button>
            <button type="button" id="hm_refresh_catalog_trigger" class="btn btn-default" style="border-radius:12px;font-weight:700;">
                <i class="fa fa-download"></i> {{ $is_bn ? 'অফলাইন ডেটা রিফ্রেশ' : 'Refresh Offline Data' }}
            </button>
        </div>
    </div>

    <div class="hm-sec-head">
        <h2 class="hm-sec-title">{{ $is_bn ? 'পেন্ডিং লেনদেনের তালিকা' : 'Pending Transactions' }}</h2>
    </div>
    <div id="hm_sync_list" class="hm-card-stack">
        <div class="hm-skeleton-card">
            <span class="hm-skeleton hm-sk-line-lg"></span>
            <span class="hm-skeleton hm-sk-line-sm"></span>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
$(function() {
    var isBn = {{ $is_bn ? 'true' : 'false' }};

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function renderSyncPage() {
        var online = navigator.onLine;
        $('#hm_sync_net_state').html(
            online
                ? '<span style="color:#16A34A;"><i class="fa fa-check-circle"></i> ' + (isBn ? 'অনলাইন' : 'Online') + '</span>'
                : '<span style="color:#B42318;"><i class="fa fa-wifi"></i> ' + (isBn ? 'অফলাইন' : 'Offline') + '</span>'
        );

        if (!window.DealerOfflinePOS) {
            $('#hm_sync_list').html('<div class="hm-card tw-text-center tw-text-xs">' + (isBn ? 'অফলাইন ইঞ্জিন লোড হচ্ছে…' : 'Offline engine loading…') + '</div>');
            return;
        }

        function formatDhakaTime(iso) {
            if (!iso) return '—';
            var tzMeta = document.querySelector('meta[name="pwa-timezone"]');
            var tz = (tzMeta && tzMeta.content) ? tzMeta.content : 'Asia/Dhaka';
            try {
                return new Date(iso).toLocaleString('en-GB', {
                    timeZone: tz,
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                });
            } catch (e) {
                return new Date(iso).toLocaleString();
            }
        }

        window.DealerOfflinePOS.loadCachedCatalog().then(function(cat) {
            if (cat && Array.isArray(cat.products)) {
                var uniq = {};
                cat.products.forEach(function(p) { if (p && p.product_id) uniq[String(p.product_id)] = true; });
                $('#hm_sync_catalog_prods').text(Object.keys(uniq).length);
                $('#hm_sync_last_time').text(cat.synced_at ? formatDhakaTime(cat.synced_at) : '—');
            } else {
                $('#hm_sync_catalog_prods').text('0');
                $('#hm_sync_last_time').text(isBn ? 'এখনো সিঙ্ক হয়নি' : 'Not synced yet');
            }
        });

        window.DealerOfflinePOS.getPendingInvoices().then(function(list) {
            list = list || [];
            $('#hm_sync_pending_count').text(list.length);
            $('#hm_sync_all_trigger').prop('disabled', !online || list.length === 0);

            if (list.length === 0) {
                $('#hm_sync_list').html(
                    '<div class="hm-card tw-text-center tw-py-8">' +
                        '<div style="font-size:32px;color:#16A34A;margin-bottom:8px;"><i class="fa fa-check-circle"></i></div>' +
                        '<p class="tw-text-sm tw-font-bold tw-m-0">' + (isBn ? 'সব লেনদেন সার্ভারের সাথে সিঙ্ক করা আছে' : 'All transactions are synced') + '</p>' +
                        '<p class="tw-text-xs tw-mt-1 tw-m-0" style="color:var(--hm-muted,#5B6B8C);">' + (isBn ? 'অফলাইনে করা বিক্রয়, ক্রয় বা খরচ এখানে জমা থাকবে।' : 'Offline sales, purchases and expenses will queue here automatically.') + '</p>' +
                    '</div>'
                );
                return;
            }

            var html = '';
            list.forEach(function(inv) {
                var s = inv.summary || {};
                var id = esc(inv.offline_client_id || '');
                var statusCls = inv.status === 'failed' ? 'hm-status-badge--red' : 'hm-status-badge--amber';
                var statusLbl = inv.status === 'failed' ? (isBn ? 'ব্যর্থ' : 'Failed') : (isBn ? 'পেন্ডিং' : 'Pending');
                html += '<div class="hm-card">' +
                    '<div class="tw-flex tw-items-start tw-justify-between tw-gap-2">' +
                        '<div class="tw-min-w-0">' +
                            '<div class="tw-text-sm tw-font-bold">' + esc(inv.receipt_no || inv.offline_client_id) + '</div>' +
                            '<div class="tw-text-xs" style="color:var(--hm-muted,#5B6B8C);">' + esc(s.customer_name || '-') + ' · ' + esc(s.created_at_display || '') + '</div>' +
                            (inv.error_msg ? '<div class="tw-text-xs tw-mt-1" style="color:#B42318;">' + esc(inv.error_msg) + '</div>' : '') +
                        '</div>' +
                        '<div class="tw-text-right tw-shrink-0">' +
                            '<div class="tw-text-sm tw-font-extrabold">৳ ' + Number(s.final_total || 0).toFixed(2) + '</div>' +
                            '<span class="hm-status-badge ' + statusCls + '">' + statusLbl + '</span>' +
                        '</div>' +
                    '</div>' +
                    '<div class="tw-flex tw-gap-2 tw-mt-3">' +
                        '<button type="button" class="btn btn-xs btn-primary js-sync-card-one" data-id="' + id + '" ' + (!online ? 'disabled' : '') + ' style="border-radius:10px;background:#185FAD;border-color:#185FAD;">' +
                            '<i class="fa fa-sync"></i> ' + (isBn ? 'সিঙ্ক' : 'Sync') +
                        '</button>' +
                        '<button type="button" class="btn btn-xs btn-danger js-sync-card-del" data-id="' + id + '" style="border-radius:10px;">' +
                            '<i class="fa fa-trash"></i> ' + (isBn ? 'মুছুন' : 'Delete') +
                        '</button>' +
                    '</div>' +
                '</div>';
            });
            $('#hm_sync_list').html(html);
        });
    }

    $('#hm_sync_all_trigger').on('click', function() {
        if (!window.DealerOfflinePOS) return;
        $(this).prop('disabled', true);
        window.DealerOfflinePOS.syncPendingInvoices().then(function() { renderSyncPage(); });
    });

    $('#hm_refresh_catalog_trigger').on('click', function() {
        if (!window.DealerOfflinePOS) return;
        var $b = $(this).prop('disabled', true);
        window.DealerOfflinePOS.syncCatalog(true).then(function() {
            $b.prop('disabled', false);
            if (window.toastr) toastr.success(isBn ? 'অফলাইন ক্যাটালগ আপডেট হয়েছে।' : 'Offline catalog updated.');
            renderSyncPage();
        });
    });

    $(document).on('click', '.js-sync-card-one', function() {
        var id = $(this).data('id');
        if (window.DealerOfflinePOS && id) {
            window.DealerOfflinePOS.syncSingleId(id).then(function() { renderSyncPage(); });
        }
    });

    $(document).on('click', '.js-sync-card-del', function() {
        var id = $(this).data('id');
        if (window.DealerOfflinePOS && id) {
            window.DealerOfflinePOS.deletePendingInvoice(id).then(function() {
                window.DealerOfflinePOS.updateStatusUI();
                renderSyncPage();
            });
        }
    });

    window.addEventListener('online', renderSyncPage);
    window.addEventListener('offline', renderSyncPage);
    renderSyncPage();
});
</script>
@endsection
