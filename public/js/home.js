$(document).ready(function() {
    if ($('#dashboard_date_filter').length == 1) {
        dateRangeSettings.startDate = moment();
        dateRangeSettings.endDate = moment();
        $('#dashboard_date_filter').daterangepicker(dateRangeSettings, function(start, end) {
            $('#dashboard_date_filter span').html(
                start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format)
            );
            update_statistics(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
            if ($('#quotation_table').length && $('#dashboard_location').length) {
                quotation_datatable.ajax.reload();
            }
        });

        update_statistics(moment().format('YYYY-MM-DD'), moment().format('YYYY-MM-DD'));
    }

    $('#dashboard_location').change( function(e) {
        var start = $('#dashboard_date_filter')
                    .data('daterangepicker')
                    .startDate.format('YYYY-MM-DD');

        var end = $('#dashboard_date_filter')
                    .data('daterangepicker')
                    .endDate.format('YYYY-MM-DD');

        update_statistics(start, end);
    });

    //atock alert datatables
    var stock_alert_table = $('#stock_alert_table').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        searching: false,
        scrollY:        "75vh",
        scrollX:        true,
        scrollCollapse: true,
        fixedHeader: false,
        dom: 'Btirp',
        ajax: {
            "url": '/home/product-stock-alert',
            "data": function ( d ) {
                if ($('#stock_alert_location').length > 0) {
                    d.location_id = $('#stock_alert_location').val();
                }
            }
        },
        fnDrawCallback: function(oSettings) {
            __currency_convert_recursively($('#stock_alert_table'));
        },
    });

    $('#stock_alert_location').change( function(){
        stock_alert_table.ajax.reload();
    });
    //payment dues datatables
    purchase_payment_dues_table = $('#purchase_payment_dues_table').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        searching: false,
        scrollY:        "75vh",
        scrollX:        true,
        scrollCollapse: true,
        fixedHeader: false,
        dom: 'Btirp',
        ajax: {
            "url": '/home/purchase-payment-dues',
            "data": function ( d ) {
                if ($('#purchase_payment_dues_location').length > 0) {
                    d.location_id = $('#purchase_payment_dues_location').val();
                }
            }
        },
        fnDrawCallback: function(oSettings) {
            __currency_convert_recursively($('#purchase_payment_dues_table'));
        },
    });

    $('#purchase_payment_dues_location').change( function(){
        purchase_payment_dues_table.ajax.reload();
    });

    //Sales dues datatables
    sales_payment_dues_table = $('#sales_payment_dues_table').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        searching: false,
        scrollY:        "75vh",
        scrollX:        true,
        scrollCollapse: true,
        fixedHeader: false,
        dom: 'Btirp',
        ajax: {
            "url": '/home/sales-payment-dues',
            "data": function ( d ) {
                if ($('#sales_payment_dues_location').length > 0) {
                    d.location_id = $('#sales_payment_dues_location').val();
                }
            }
        },
        fnDrawCallback: function(oSettings) {
            __currency_convert_recursively($('#sales_payment_dues_table'));
        },
    });

    $('#sales_payment_dues_location').change( function(){
        sales_payment_dues_table.ajax.reload();
    });

    //Stock expiry report table
    stock_expiry_alert_table = $('#stock_expiry_alert_table').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        scrollY:        "75vh",
        scrollX:        true,
        scrollCollapse: true,
        fixedHeader: false,
        dom: 'Btirp',
        ajax: {
            url: '/reports/stock-expiry',
            data: function(d) {
                d.exp_date_filter = $('#stock_expiry_alert_days').val();
            },
        },
        order: [[3, 'asc']],
        columns: [
            { data: 'product', name: 'p.name' },
            { data: 'location', name: 'l.name' },
            { data: 'stock_left', name: 'stock_left' },
            { data: 'exp_date', name: 'exp_date' },
        ],
        fnDrawCallback: function(oSettings) {
            __show_date_diff_for_human($('#stock_expiry_alert_table'));
            __currency_convert_recursively($('#stock_expiry_alert_table'));
        },
    });

    $(document).on('click', '.js-expiry-days-btn', function () {
        var $btn = $(this);
        var expDate = $btn.data('exp-date');
        if (!expDate) return;
        $('#stock_expiry_alert_days').val(expDate);
        $btn.closest('.js-expiry-range-group').find('.js-expiry-days-btn')
            .removeClass('btn-primary active')
            .addClass('btn-default');
        $btn.removeClass('btn-default').addClass('btn-primary active');
        if (typeof stock_expiry_alert_table !== 'undefined' && stock_expiry_alert_table) {
            stock_expiry_alert_table.ajax.reload();
        }
    });

    if ($('#quotation_table').length) {
        quotation_datatable = $('#quotation_table').DataTable({
            processing: true,
            serverSide: true,
            fixedHeader:false,
            aaSorting: [[0, 'desc']],
            "ajax": {
                "url": '/sells/draft-dt?is_quotation=1',
                "data": function ( d ) {
                    if ($('#dashboard_location').length > 0) {
                        d.location_id = $('#dashboard_location').val();
                    }
                }
            },
            columnDefs: [ {
                "targets": 4,
                "orderable": false,
                "searchable": false
            } ],
            columns: [
                { data: 'transaction_date', name: 'transaction_date'  },
                { data: 'invoice_no', name: 'invoice_no'},
                { data: 'name', name: 'contacts.name'},
                { data: 'business_location', name: 'bl.name'},
                { data: 'action', name: 'action'}
            ]            
        });
    }
    $(document).on('click', '.aura-kpi-card[data-href]', function(e) {
        if ($(e.target).closest('.hover-q, a, button').length) return;
        var href = $(this).data('href');
        if (href) {
            window.location.href = href;
        }
    });
    $(document).on('keydown', '.aura-kpi-card[data-href]', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            var href = $(this).data('href');
            if (href) {
                window.location.href = href;
            }
        }
    });
});

function setKpiZeroState(selector, numericVal) {
    var $el = $(selector);
    if (!$el.length) return;
    var $card = $el.closest('.aura-kpi-card');
    var $sub = $card.find('.aura-kpi-sub');
    var $spark = $card.find('.aura-sparkline');
    if ($sub.length && !$sub.data('orig-sub')) {
        $sub.data('orig-sub', $sub.text());
        $sub.data('orig-class', $sub.attr('class'));
    }
    var val = parseFloat(numericVal || 0);
    var isZero = isNaN(val) || Math.abs(val) < 0.001;
    var isBn = (document.documentElement.getAttribute('lang') || 'en').toLowerCase() === 'bn';
    if (isZero) {
        $spark.addClass('tw-hidden').hide();
        if ($sub.length) {
            $sub.attr('class', 'aura-kpi-sub aura-kpi-sub--empty')
                .text(isBn ? 'এই সময়ে কোনো ডেটা নেই' : 'No data for this period');
        }
    } else {
        $spark.removeClass('tw-hidden').show();
        if ($sub.length && $sub.data('orig-sub')) {
            $sub.attr('class', $sub.data('orig-class')).text($sub.data('orig-sub'));
        }
    }
}

function update_statistics(start, end) {
    var location_id = '';
    if ($('#dashboard_location').length > 0) {
        location_id = $('#dashboard_location').val();
    }
    var data = { start: start, end: end, location_id: location_id };
    //get purchase details
    var loader = '<i class="fas fa-sync fa-spin fa-fw margin-bottom"></i>';
    $('.total_purchase').html(loader);
    $('.purchase_due').html(loader);
    $('.total_sell').html(loader);
    $('.invoice_due').html(loader);
    $('.total_expense').html(loader);
    $('.total_purchase_return').html(loader);
    $('.total_sell_return').html(loader);
    $('.net').html(loader);
    $('.stock_value_by_pp').html(loader);
    $('.stock_value_by_sp').html(loader);
    $.ajax({
        method: 'get',
        url: '/home/get-totals',
        dataType: 'json',
        data: data,
        success: function(data) {
            //purchase details
            $('.total_purchase').html(__currency_trans_from_en(data.total_purchase, true));
            $('.purchase_due').html(__currency_trans_from_en(data.purchase_due, true));

            //sell details
            $('.total_sell').html(__currency_trans_from_en(data.total_sell, true));
            $('.invoice_due').html(__currency_trans_from_en(data.invoice_due, true));
            //expense details
            $('.total_expense').html(__currency_trans_from_en(data.total_expense, true));
            var total_purchase_return = data.total_purchase_return - data.total_purchase_return_paid;
            $('.total_purchase_return').html(__currency_trans_from_en(total_purchase_return, true));
            var total_sell_return_due = data.total_sell_return - data.total_sell_return_paid;
            $('.total_sell_return').html(__currency_trans_from_en(total_sell_return_due, true));
            $('.total_sr').html(__currency_trans_from_en(data.total_sell_return, true));
            $('.total_srp').html(__currency_trans_from_en(data.total_sell_return_paid, true));
            $('.total_pr').html(__currency_trans_from_en(data.total_purchase_return, true));
            $('.total_prp').html(__currency_trans_from_en(data.total_purchase_return_paid, true));
            $('.net').html(__currency_trans_from_en(data.net, true));
            $('.stock_value_by_pp').html(__currency_trans_from_en(data.stock_value_by_pp || 0, true));
            $('.stock_value_by_sp').html(__currency_trans_from_en(data.stock_value_by_sp || 0, true));
            $('.low_stock_badge_count').text(data.low_stock_count || 0);

            setKpiZeroState('.total_purchase', data.total_purchase);
            setKpiZeroState('.purchase_due', data.purchase_due);
            setKpiZeroState('.total_sell', data.total_sell);
            setKpiZeroState('.invoice_due', data.invoice_due);
            setKpiZeroState('.total_expense', data.total_expense);
            setKpiZeroState('.total_purchase_return', total_purchase_return);
            setKpiZeroState('.total_sell_return', total_sell_return_due);
            setKpiZeroState('.net', data.net);
            setKpiZeroState('.stock_value_by_pp', data.stock_value_by_pp || 0);
            setKpiZeroState('.stock_value_by_sp', data.stock_value_by_sp || 0);

            // assign tooltip total_sell_return 
            var lang = $('#total_srp').data('value');
            var splitlang = lang.split('-');
            
            var newContent = "<p class='mb-0 text-muted fs-10 mt-5'>" + splitlang[0] + ": <span class=''>" + __currency_trans_from_en(data.total_sell_return, true) + "</span><br>" + splitlang[1] + ": <span class=''>" + __currency_trans_from_en(data.total_sell_return_paid, true) + "</span></p>";
            $('#total_srp').attr('data-content', newContent)
            // assign tooltip total_purchase_return 
            var lang = $('#total_prp').data('value');
            var splitlang = lang.split('-');
            
            var newContent = "<p class='mb-0 text-muted fs-10 mt-5'>" + splitlang[0] + ": <span class=''>" + __currency_trans_from_en(data.total_purchase_return, true) + "</span><br>" + splitlang[1] + ": <span class=''>" + __currency_trans_from_en(data.total_purchase_return_paid, true) + "</span></p>";
            
            $('#total_prp').attr('data-content', newContent);

        },
    });
}

$(document).on('click', '#hm_save_tiles_btn', function () {
    var $btn = $(this);
    var tiles = [];
    $('.js-hm-tile-check:checked').each(function () {
        tiles.push($(this).val());
    });
    if (tiles.length === 0) {
        toastr.warning('অন্তত একটি সেবা নির্বাচন করুন');
        return;
    }
    $btn.prop('disabled', true);
    $.ajax({
        method: 'POST',
        url: '/mobile/save-home-tiles',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            business_type: $('#hm_business_type_select').val(),
            tiles: tiles,
        },
        success: function (res) {
            if (res && res.success) {
                toastr.success(res.msg);
                window.location.reload();
            } else {
                toastr.error((res && res.msg) || 'Error');
            }
        },
        error: function () {
            toastr.error('সংরক্ষণ করা যায়নি');
        },
        complete: function () {
            $btn.prop('disabled', false);
        },
    });
});

$(document).on('click', '#hm_reset_default_tiles', function () {
    var $btn = $(this);
    $btn.prop('disabled', true);
    $.ajax({
        method: 'POST',
        url: '/mobile/save-home-tiles',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            business_type: $('#hm_business_type_select').val(),
            reset_default: 1,
        },
        success: function (res) {
            if (res && res.success) {
                toastr.success(res.msg);
                window.location.reload();
            }
        },
        complete: function () {
            $btn.prop('disabled', false);
        },
    });
});
