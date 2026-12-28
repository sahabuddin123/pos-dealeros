/* Dealer OS PWA & Offline POS Billing Engine (Service Worker + IndexedDB + Queue Sync) */
(function (window, $) {
  'use strict';

  var DB_NAME = 'dealeros_offline_pos_v1';
  var DB_VERSION = 1;
  var STORE_CATALOGS = 'catalogs';
  var STORE_INVOICES = 'pending_invoices';

  var _dbPromise = null;
  var _activeCatalog = null;
  var _variationsMap = {};
  var _deferredPrompt = null;
  var _isSyncingQueue = false;
  var _isSyncingCatalog = false;

  function getBusinessId() {
    var m = document.querySelector('meta[name="pwa-business-id"]');
    return m && m.content ? String(m.content) : '0';
  }

  function getLocationId() {
    var el = document.getElementById('location_id');
    if (el && el.value) return String(el.value);
    var sel = document.getElementById('select_location_id');
    if (sel && sel.value) return String(sel.value);
    var meta = document.querySelector('meta[name="pwa-default-location-id"]');
    if (meta && meta.content) return String(meta.content);
    if (_activeCatalog && _activeCatalog.location && _activeCatalog.location.id) {
      return String(_activeCatalog.location.id);
    }
    return '0';
  }

  function getTimezone() {
    var m = document.querySelector('meta[name="pwa-timezone"]');
    return m && m.content ? String(m.content) : 'Asia/Dhaka';
  }

  function formatSyncTimestamp(iso) {
    if (!iso) return '';
    try {
      return new Date(iso).toLocaleString('en-GB', {
        timeZone: getTimezone(),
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

  function getFormattedNow() {
    if (window.moment) {
      var df = window.moment_date_format || 'YYYY-MM-DD';
      var tf = window.moment_time_format || 'HH:mm';
      return window.moment().format(df + ' ' + tf);
    }
    return new Date().toISOString().slice(0, 19).replace('T', ' ');
  }

  function isBnLocale() {
    var lang = (document.documentElement.getAttribute('lang') || 'en').toLowerCase();
    return lang === 'bn';
  }

  function t(en, bn) {
    return isBnLocale() ? bn : en;
  }

  function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function openDb() {
    if (_dbPromise) return _dbPromise;
    _dbPromise = new Promise(function (resolve, reject) {
      if (!window.indexedDB) {
        reject(new Error('IndexedDB not supported'));
        return;
      }
      var req = window.indexedDB.open(DB_NAME, DB_VERSION);
      req.onupgradeneeded = function (e) {
        var db = e.target.result;
        if (!db.objectStoreNames.contains(STORE_CATALOGS)) {
          db.createObjectStore(STORE_CATALOGS, { keyPath: 'key' });
        }
        if (!db.objectStoreNames.contains(STORE_INVOICES)) {
          var inv = db.createObjectStore(STORE_INVOICES, { keyPath: 'offline_client_id' });
          inv.createIndex('business_id', 'business_id', { unique: false });
          inv.createIndex('created_at', 'created_at', { unique: false });
        }
      };
      req.onsuccess = function (e) { resolve(e.target.result); };
      req.onerror = function (e) { reject(e.target.error); };
    });
    return _dbPromise;
  }

  function idbGet(storeName, key) {
    return openDb().then(function (db) {
      return new Promise(function (resolve, reject) {
        var tx = db.transaction(storeName, 'readonly');
        var req = tx.objectStore(storeName).get(key);
        req.onsuccess = function () { resolve(req.result || null); };
        req.onerror = function () { reject(req.error); };
      });
    });
  }

  function idbPut(storeName, value) {
    return openDb().then(function (db) {
      return new Promise(function (resolve, reject) {
        var tx = db.transaction(storeName, 'readwrite');
        var req = tx.objectStore(storeName).put(value);
        req.onsuccess = function () { resolve(value); };
        req.onerror = function () { reject(req.error); };
      });
    });
  }

  function idbDelete(storeName, key) {
    return openDb().then(function (db) {
      return new Promise(function (resolve, reject) {
        var tx = db.transaction(storeName, 'readwrite');
        var req = tx.objectStore(storeName).delete(key);
        req.onsuccess = function () { resolve(true); };
        req.onerror = function () { reject(req.error); };
      });
    });
  }

  function idbGetAll(storeName) {
    return openDb().then(function (db) {
      return new Promise(function (resolve, reject) {
        var tx = db.transaction(storeName, 'readonly');
        var req = tx.objectStore(storeName).getAll();
        req.onsuccess = function () { resolve(req.result || []); };
        req.onerror = function () { reject(req.error); };
      });
    });
  }

  function catalogKey(bizId, locId) {
    return 'biz_' + bizId + '_loc_' + locId;
  }

  function setMemoryCatalog(record) {
    _activeCatalog = record;
    _variationsMap = {};
    if (record && Array.isArray(record.products)) {
      for (var i = 0; i < record.products.length; i++) {
        _variationsMap[String(record.products[i].variation_id)] = record.products[i];
      }
    }
  }

  function loadCachedCatalog() {
    var bizId = getBusinessId();
    var locId = getLocationId();
    if (bizId === '0') return Promise.resolve(null);
    var trySpecific = locId !== '0'
      ? idbGet(STORE_CATALOGS, catalogKey(bizId, locId))
      : Promise.resolve(null);

    return trySpecific.then(function (rec) {
      if (rec) return rec;
      return idbGetAll(STORE_CATALOGS).then(function (all) {
        var found = null;
        (all || []).forEach(function (item) {
          if (String(item.business_id) === bizId) {
            if (!found || (item.synced_at && (!found.synced_at || item.synced_at > found.synced_at))) {
              found = item;
            }
          }
        });
        return found;
      });
    }).then(function (rec) {
      if (rec) {
        setMemoryCatalog(rec);
        populateQuickModalSelects(rec);
      }
      return rec;
    }).catch(function () { return null; });
  }

  function syncCatalog(force) {
    var bizId = getBusinessId();
    var locId = getLocationId();
    if (bizId === '0' || !navigator.onLine || _isSyncingCatalog) {
      return Promise.resolve(_activeCatalog);
    }

    var key = locId !== '0' ? catalogKey(bizId, locId) : null;
    var checkExisting = key ? idbGet(STORE_CATALOGS, key) : loadCachedCatalog();

    return checkExisting.then(function (existing) {
      if (!force && existing && existing.synced_at) {
        var ageMs = Date.now() - new Date(existing.synced_at).getTime();
        if (ageMs < 120000) {
          setMemoryCatalog(existing);
          populateQuickModalSelects(existing);
          updateStatusUI();
          return existing;
        }
      }

      _isSyncingCatalog = true;
      return new Promise(function (resolve) {
        var reqData = {};
        if (locId && locId !== '0') {
          reqData.location_id = locId;
        }
        $.ajax({
          method: 'GET',
          url: '/sells/pos/offline-catalog',
          data: reqData,
          dataType: 'json',
          timeout: 25000,
          success: function (res) {
            if (res && res.success) {
              var resolvedLocId = (res.location && res.location.id) ? String(res.location.id) : locId;
              var finalKey = catalogKey(bizId, resolvedLocId || '0');
              var rec = {
                key: finalKey,
                business_id: bizId,
                location_id: resolvedLocId || '0',
                business: res.business,
                location: res.location,
                locations: res.locations || [],
                tax_rates: res.tax_rates || {},
                taxes: res.taxes || [],
                products: res.products || [],
                customers: res.customers || [],
                suppliers: res.suppliers || [],
                expense_categories: res.expense_categories || [],
                accounts: res.accounts || [],
                synced_at: res.synced_at || new Date().toISOString()
              };
              idbPut(STORE_CATALOGS, rec).then(function () {
                setMemoryCatalog(rec);
                populateQuickModalSelects(rec);
                updateStatusUI();
                resolve(rec);
              }).catch(function () { resolve(rec); });
            } else {
              resolve(existing || null);
            }
          },
          error: function () {
            resolve(existing || null);
          },
          complete: function () {
            _isSyncingCatalog = false;
          }
        });
      });
    });
  }

  function getPendingInvoices() {
    var bizId = getBusinessId();
    return idbGetAll(STORE_INVOICES).then(function (all) {
      return all.filter(function (inv) {
        return bizId === '0' || String(inv.business_id) === bizId;
      }).sort(function (a, b) {
        return (a.created_at || '') < (b.created_at || '') ? 1 : -1;
      });
    }).catch(function () { return []; });
  }

  function updateStatusUI() {
    getPendingInvoices().then(function (list) {
      var pendingCount = list.length;
      var online = navigator.onLine;
      var $btns = $('.js-pwa-status-btn');
      $btns.each(function () {
        var $b = $(this);
        $b.removeClass('pwa-pill--online pwa-pill--offline pwa-pill--pending');
        var text = '';
        if (!online) {
          $b.addClass('pwa-pill--offline');
          text = pendingCount > 0
            ? t('Offline (' + pendingCount + ')', 'অফলাইন (' + pendingCount + ')')
            : t('Offline Mode', 'অফলাইন');
        } else if (pendingCount > 0) {
          $b.addClass('pwa-pill--pending');
          text = t('Sync (' + pendingCount + ')', 'সিঙ্ক (' + pendingCount + ')');
        } else {
          $b.addClass('pwa-pill--online');
          text = t('Online', 'অনলাইন');
        }
        $b.find('.js-pwa-status-label').text(text);
      });

      if ($('#pwaOfflineQueueModal').hasClass('in') || $('#pwaOfflineQueueModal').hasClass('show')) {
        renderQueueModalBody(list);
      }
    });
  }

  function formatMoney(num) {
    var sym = (_activeCatalog && _activeCatalog.business && _activeCatalog.business.currency_symbol)
      ? _activeCatalog.business.currency_symbol
      : (document.getElementById('__symbol') ? document.getElementById('__symbol').value : '৳');
    var n = parseFloat(num || 0);
    if (isNaN(n)) n = 0;
    return sym + ' ' + n.toFixed(2);
  }

  function txTypeBadge(txType) {
    if (txType === 'purchase') {
      return '<span class="label label-primary">' + t('Purchase', 'ক্রয়') + '</span>';
    }
    if (txType === 'income') {
      return '<span class="label label-info">' + t('Income', 'আয়') + '</span>';
    }
    if (txType === 'expense') {
      return '<span class="label label-warning">' + t('Expense', 'খরচ') + '</span>';
    }
    return '<span class="label label-success">' + t('Sale', 'বিক্রয়') + '</span>';
  }

  function renderQueueModalBody(list) {
    var $info = $('#pwa_catalog_sync_info');
    if ($info.length) {
      if (_activeCatalog && _activeCatalog.synced_at) {
        var variationsList = _activeCatalog.products || [];
        var uniqueProdIds = {};
        for (var ui = 0; ui < variationsList.length; ui++) {
          if (variationsList[ui] && variationsList[ui].product_id) {
            uniqueProdIds[String(variationsList[ui].product_id)] = true;
          }
        }
        var uniqueProdCount = Object.keys(uniqueProdIds).length;
        var varCount = variationsList.length;
        var custCount = (_activeCatalog.customers || []).length;
        var supCount = (_activeCatalog.suppliers || []).length;
        var accCount = (_activeCatalog.accounts || []).length;
        var bizName = (_activeCatalog.business && _activeCatalog.business.name) ? _activeCatalog.business.name : '';
        var dt = formatSyncTimestamp(_activeCatalog.synced_at);
        $info.html(
          '<div class="tw-text-xs tw-text-slate-600">' +
            (bizName ? '<span class="tw-font-semibold tw-text-slate-800">' + escapeHtml(bizName) + '</span> — ' : '') +
            t('Offline Data Ready: ', 'অফলাইন ডেটা প্রস্তুত: ') +
            '<strong>' + uniqueProdCount + '</strong> ' + t('products', 'পণ্য') +
            (varCount !== uniqueProdCount ? ' (' + varCount + ' ' + t('SKUs/variations', 'ভ্যারিয়েশন') + ')' : '') + ', ' +
            '<strong>' + custCount + '</strong> ' + t('customers', 'ক্রেতা') + ', ' +
            '<strong>' + supCount + '</strong> ' + t('suppliers', 'সরবরাহকারী') + ', ' +
            '<strong>' + accCount + '</strong> ' + t('accounts', 'অ্যাকাউন্ট') +
            '<br><span class="tw-text-slate-400">' + t('Last synced: ', 'সর্বশেষ সিঙ্ক: ') + escapeHtml(dt) + '</span>' +
          '</div>'
        );
      } else {
        $info.html('<div class="tw-text-xs tw-text-amber-700">' + t('Offline data not synced yet. Click Refresh Offline Data while online.', 'অফলাইন ডেটা এখনো সিঙ্ক হয়নি। অনলাইনে থেকে ডেটা সিঙ্ক ক্লিক করুন।') + '</div>');
      }
    }

    var $tbody = $('#pwa_pending_invoices_tbody');
    if (!$tbody.length) return;
    $tbody.empty();

    if (!list || list.length === 0) {
      $tbody.html(
        '<tr><td colspan="6" class="text-center tw-py-6 tw-text-slate-500">' +
          t('No pending offline transactions.', 'কোনো পেন্ডিং অফলাইন লেনদেন নেই।') +
        '</td></tr>'
      );
      $('#pwa_sync_all_btn').prop('disabled', true);
      return;
    }

    $('#pwa_sync_all_btn').prop('disabled', !navigator.onLine || _isSyncingQueue);

    list.forEach(function (inv) {
      var s = inv.summary || {};
      var txType = inv.tx_type || 'sale';
      var statusBadge = inv.status === 'failed'
        ? '<span class="label label-danger">' + t('Failed', 'ব্যর্থ') + '</span>' +
          (inv.error_msg ? '<div class="tw-text-[11px] tw-text-red-600 tw-mt-1">' + escapeHtml(inv.error_msg) + '</div>' : '')
        : '<span class="label label-warning">' + t('Pending', 'পেন্ডিং') + '</span>';

      var printBtn = (txType === 'sale')
        ? '<button type="button" class="btn btn-xs btn-info js-pwa-print-offline" data-id="' + escapeHtml(inv.offline_client_id) + '" title="Print"><i class="fa fa-print"></i></button> '
        : '';

      var tr = '<tr>' +
        '<td>' + txTypeBadge(txType) + '</td>' +
        '<td><strong>' + escapeHtml(inv.receipt_no || inv.offline_client_id) + '</strong><br><small class="text-muted">' + escapeHtml(s.created_at_display || '') + '</small></td>' +
        '<td>' + escapeHtml(s.customer_name || '-') + '</td>' +
        '<td class="text-right"><strong>' + formatMoney(s.final_total || 0) + '</strong><br><small class="text-muted">' + escapeHtml(s.status_label || '') + '</small></td>' +
        '<td>' + statusBadge + '</td>' +
        '<td class="text-right" style="white-space:nowrap;">' +
          printBtn +
          '<button type="button" class="btn btn-xs btn-primary js-pwa-sync-one" data-id="' + escapeHtml(inv.offline_client_id) + '"' + (!navigator.onLine ? ' disabled' : '') + ' title="Sync"><i class="fa fa-sync"></i></button> ' +
          '<button type="button" class="btn btn-xs btn-danger js-pwa-delete-offline" data-id="' + escapeHtml(inv.offline_client_id) + '" title="Delete"><i class="fa fa-trash"></i></button>' +
        '</td>' +
      '</tr>';
      $tbody.append(tr);
    });
  }

  function openQueueModal() {
    loadCachedCatalog().then(function (rec) {
      populateQuickModalSelects(rec);
      return getPendingInvoices();
    }).then(function (list) {
      renderQueueModalBody(list);
      $('#pwaOfflineQueueModal').modal('show');
    });
  }

  function refreshCsrfToken() {
    return new Promise(function (resolve) {
      $.ajax({
        method: 'GET',
        url: '/sells/pos/offline-csrf',
        dataType: 'json',
        timeout: 10000,
        success: function (r) {
          if (r && r.csrf_token) {
            $('meta[name="csrf-token"]').attr('content', r.csrf_token);
            $('input[name="_token"]').val(r.csrf_token);
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': r.csrf_token } });
            resolve(r.csrf_token);
          } else {
            resolve($('meta[name="csrf-token"]').attr('content') || '');
          }
        },
        error: function () {
          resolve($('meta[name="csrf-token"]').attr('content') || '');
        }
      });
    });
  }

  function syncSingleInvoice(inv, token) {
    return new Promise(function (resolve) {
      var payload = inv.serialized_payload || '';
      if (token) {
        if (/(^|&)_token=/.test(payload)) {
          payload = payload.replace(/((?:^|&)_token=)[^&]*/, '$1' + encodeURIComponent(token));
        } else {
          payload = '_token=' + encodeURIComponent(token) + (payload ? '&' + payload : '');
        }
      }
      if (!/(^|&)offline_client_id=/.test(payload)) {
        payload += '&offline_client_id=' + encodeURIComponent(inv.offline_client_id);
      }

      $.ajax({
        method: 'POST',
        url: inv.action_url || '/pos',
        data: payload,
        dataType: 'json',
        timeout: 25000,
        success: function (res) {
          var isOk = res && (res.success === 1 || res.success === true || res.success == 1);
          if (isOk) {
            idbDelete(STORE_INVOICES, inv.offline_client_id).then(function () {
              resolve({ ok: true, res: res });
            });
          } else {
            inv.status = 'failed';
            inv.error_msg = (res && res.msg) ? res.msg : t('Sync rejected by server', 'সার্ভার সিঙ্ক প্রত্যাখ্যান করেছে');
            idbPut(STORE_INVOICES, inv).then(function () {
              resolve({ ok: false, msg: inv.error_msg });
            });
          }
        },
        error: function (jqXHR) {
          var errMsg = t('Network unreachable', 'নেটওয়ার্ক পাওয়া যায়নি');
          if (jqXHR && jqXHR.status === 419) {
            errMsg = t('Session expired. Please login again to sync.', 'সেশন শেষ হয়েছে। সিঙ্ক করতে আবার লগইন করুন।');
          } else if (jqXHR && jqXHR.responseJSON && (jqXHR.responseJSON.msg || jqXHR.responseJSON.message)) {
            errMsg = jqXHR.responseJSON.msg || jqXHR.responseJSON.message;
          }
          inv.status = 'failed';
          inv.error_msg = errMsg;
          idbPut(STORE_INVOICES, inv).then(function () {
            resolve({ ok: false, msg: errMsg });
          });
        }
      });
    });
  }

  function syncPendingInvoices(targetId) {
    if (!navigator.onLine || _isSyncingQueue) return Promise.resolve(0);
    _isSyncingQueue = true;
    $('#pwa_sync_all_btn').prop('disabled', true);

    return getPendingInvoices().then(function (list) {
      var queue = targetId
        ? list.filter(function (x) { return x.offline_client_id === targetId; })
        : list;
      if (queue.length === 0) {
        _isSyncingQueue = false;
        updateStatusUI();
        return 0;
      }

      return refreshCsrfToken().then(function (token) {
        var syncedCount = 0;
        var failedCount = 0;
        var seq = Promise.resolve();
        queue.forEach(function (inv) {
          seq = seq.then(function () {
            return syncSingleInvoice(inv, token).then(function (r) {
              if (r.ok) syncedCount++;
              else failedCount++;
            });
          });
        });

        return seq.then(function () {
          _isSyncingQueue = false;
          updateStatusUI();
          if (syncedCount > 0) {
            if (window.toastr) {
              toastr.success(
                t(
                  syncedCount + ' offline invoice(s) synced successfully!',
                  syncedCount + 'টি অফলাইন বিল সফলভাবে সিঙ্ক হয়েছে!'
                )
              );
            }
            syncCatalog(true);
          }
          if (failedCount > 0 && window.toastr) {
            toastr.warning(
              t(
                failedCount + ' offline invoice(s) could not sync. Check Offline Queue.',
                failedCount + 'টি অফলাইন বিল সিঙ্ক হয়নি। অফলাইন কিউ দেখুন।'
              )
            );
          }
          return syncedCount;
        });
      });
    }).catch(function () {
      _isSyncingQueue = false;
      updateStatusUI();
      return 0;
    });
  }

  function resolveVariationPrice(product, priceGroupId) {
    var sellPriceInc = parseFloat(product.sell_price_inc_tax || 0);
    var defaultSell = parseFloat(product.default_sell_price || 0);
    if (priceGroupId && product.group_prices && product.group_prices[String(priceGroupId)] !== undefined) {
      sellPriceInc = parseFloat(product.group_prices[String(priceGroupId)]);
      defaultSell = sellPriceInc;
    }
    return {
      sell_price_inc_tax: sellPriceInc,
      default_sell_price: defaultSell
    };
  }

  function buildProductRowHtml(product, rowCount, initialQty, options) {
    options = options || {};
    var isBrandBulk = !!options.isBrandBulk;
    var qtyVal = isBrandBulk ? 0 : (parseFloat(initialQty || 1) || 1);
    var priceGroupId = options.priceGroupId || '';
    var prices = resolveVariationPrice(product, priceGroupId);
    var allowOversell = _activeCatalog && _activeCatalog.business && _activeCatalog.business.allow_overselling == 1;
    var isSalesOrder = !!options.isSalesOrder;
    var subtotalEditable = _activeCatalog && _activeCatalog.business && _activeCatalog.business.is_pos_subtotal_editable == 1;
    var hideTax = (_activeCatalog && _activeCatalog.business && _activeCatalog.business.enable_inline_tax == 1) ? '' : 'hide';
    var unitPriceInc = hideTax === 'hide' ? prices.default_sell_price : prices.sell_price_inc_tax;
    var lineTotal = qtyVal * unitPriceInc;
    var skuBrand = escapeHtml(product.sub_sku || '');
    if (product.brand_name) skuBrand += ' · ' + escapeHtml(product.brand_name);
    var stockMeta = product.enable_stock
      ? ' &nbsp;·&nbsp; ' + Number(product.qty_available || 0).toFixed(2) + ' ' + escapeHtml(product.unit || '')
      : '';

    var subUnitsObj = product.sub_units || {};
    var subUnitKeys = Object.keys(subUnitsObj);
    var unitHtml = '';
    if (subUnitKeys.length > 1) {
      unitHtml += '<select name="products[' + rowCount + '][sub_unit_id]" class="form-control input-sm sub_unit">';
      subUnitKeys.forEach(function (k) {
        var su = subUnitsObj[k];
        unitHtml += '<option value="' + escapeHtml(k) + '" data-multiplier="' + escapeHtml(su.multiplier || 1) + '" data-unit_name="' + escapeHtml(su.name || '') + '" data-allow_decimal="' + escapeHtml(su.allow_decimal || 0) + '">' + escapeHtml(su.name || '') + '</option>';
      });
      unitHtml += '</select>';
    } else if (subUnitKeys.length === 1) {
      var k0 = subUnitKeys[0];
      unitHtml = '<input type="hidden" name="products[' + rowCount + '][sub_unit_id]" value="' + escapeHtml(k0) + '">' +
        '<span class="pos-unit-label tw-inline-block tw-text-[11px] tw-font-medium tw-text-[#64748b] tw-mt-0.5 tw-leading-[1.2] tw-whitespace-nowrap">' + escapeHtml(subUnitsObj[k0].name || product.unit || '') + '</span>';
    } else {
      unitHtml = '<span class="pos-unit-label tw-inline-block tw-text-[11px] tw-font-medium tw-text-[#64748b] tw-mt-0.5 tw-leading-[1.2] tw-whitespace-nowrap">' + escapeHtml(product.unit || '') + '</span>';
    }

    var decimalAttrs = product.unit_allow_decimal == 1
      ? 'data-decimal="1"'
      : 'data-decimal="0" data-rule-abs_digit="true" data-msg-abs_digit="' + escapeHtml(t('Decimal value not allowed', 'দশমিক মান অনুমোদিত নয়')) + '"';

    var maxAttrs = '';
    if (product.enable_stock && !allowOversell && !isSalesOrder) {
      var qAvail = parseFloat(product.qty_available || 0);
      var qMsg = t('Quantity ' + qAvail.toFixed(2) + ' available', 'পরিমাণ ' + qAvail.toFixed(2) + ' স্টকে আছে');
      maxAttrs = 'data-rule-max-value="' + qAvail + '" data-qty_available="' + qAvail + '" data-msg-max-value="' + escapeHtml(qMsg) + '" data-msg_max_default="' + escapeHtml(qMsg) + '"';
    }

    var zeroClass = qtyVal <= 0 ? ' pos-row-zero-qty' : '';
    var imgSrc = escapeHtml(product.image_url || '/img/default.png');

    return '<tr class="product_row' + zeroClass + '" data-row_index="' + rowCount + '" data-brand_bulk="' + (isBrandBulk ? '1' : '0') + '">' +
      '<td>' +
        '<div style="display:flex;align-items:flex-start;gap:6px;">' +
          '<img src="' + imgSrc + '" alt="product-img" loading="lazy" style="width:36px;height:36px;flex-shrink:0;border-radius:4px;object-fit:cover;align-self:flex-start;margin-top:1px;" onerror="this.style.display=\'none\'">' +
          '<div style="min-width:0;flex:1;">' +
            '<span class="tw-font-semibold tw-text-[13px] tw-leading-snug tw-block" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">' + escapeHtml(product.product_name) + '</span>' +
            '<div class="tw-text-[11px] tw-text-slate-400 tw-leading-[1.3] tw-truncate">' + skuBrand + stockMeta + '</div>' +
          '</div>' +
        '</div>' +
        '<input type="hidden" class="enable_sr_no" value="' + escapeHtml(product.enable_sr_no || 0) + '">' +
        '<input type="hidden" class="product_type" name="products[' + rowCount + '][product_type]" value="' + escapeHtml(product.product_type || 'single') + '">' +
        '<div class="modal fade row_edit_product_price_model" id="row_edit_product_price_modal_' + rowCount + '" tabindex="-1" role="dialog">' +
          '<input type="hidden" name="products[' + rowCount + '][unit_price]" class="form-control pos_unit_price input_number" value="' + prices.default_sell_price.toFixed(2) + '">' +
          '<input type="hidden" class="row_discount_amount" name="products[' + rowCount + '][line_discount_amount]" value="0.00">' +
          '<select class="row_discount_type hide" name="products[' + rowCount + '][line_discount_type]"><option value="fixed" selected>Fixed</option></select>' +
          '<input class="item_tax" name="products[' + rowCount + '][item_tax]" type="hidden" value="0.00">' +
          '<select class="tax_id hide" name="products[' + rowCount + '][tax_id]"><option value="' + escapeHtml(product.tax_id || '') + '" data-rate="' + escapeHtml(product.tax_rate || 0) + '" selected></option></select>' +
        '</div>' +
      '</td>' +
      '<td class="v-center">' +
        '<input type="hidden" name="products[' + rowCount + '][product_id]" class="form-control product_id" value="' + escapeHtml(product.product_id) + '">' +
        '<input type="hidden" value="' + escapeHtml(product.variation_id) + '" name="products[' + rowCount + '][variation_id]" class="row_variation_id">' +
        '<input type="hidden" value="' + escapeHtml(product.enable_stock || 0) + '" name="products[' + rowCount + '][enable_stock]">' +
        '<div class="input-group input-number">' +
          '<span class="input-group-btn !tw-hidden md:!tw-table-cell"><button type="button" class="btn quantity-down !tw-text-red-600 active:tw-scale-95 tw-transition-transform !tw-border-slate-300 !tw-px-3 tw-inline-flex tw-items-center tw-justify-center tw-leading-none"><i class="fa fa-minus"></i></button></span>' +
          '<input type="text" data-min="' + (isBrandBulk ? '0' : '1') + '" class="form-control pos_quantity input_number mousetrap input_quantity tw-text-center tw-font-bold !tw-w-full md:!tw-w-auto" value="' + qtyVal + '" name="products[' + rowCount + '][quantity]" data-allow-overselling="' + (allowOversell ? 'true' : 'false') + '" ' + decimalAttrs + ' data-rule-required="true" ' + maxAttrs + '>' +
          '<span class="input-group-btn !tw-hidden md:!tw-table-cell"><button type="button" class="btn quantity-up !tw-text-emerald-600 active:tw-scale-95 tw-transition-transform !tw-border-slate-300 !tw-px-3 tw-inline-flex tw-items-center tw-justify-center tw-leading-none"><i class="fa fa-plus"></i></button></span>' +
        '</div>' +
        '<input type="hidden" name="products[' + rowCount + '][product_unit_id]" value="' + escapeHtml(product.unit_id) + '">' +
        unitHtml +
        '<input type="hidden" class="base_unit_multiplier" name="products[' + rowCount + '][base_unit_multiplier]" value="1">' +
        '<input type="hidden" class="hidden_base_unit_sell_price" value="' + prices.default_sell_price + '">' +
      '</td>' +
      '<td class="' + hideTax + '">' +
        '<input type="text" style="width: auto" name="products[' + rowCount + '][unit_price_inc_tax]" class="form-control pos_unit_price_inc_tax input_number" value="' + unitPriceInc.toFixed(2) + '" readonly>' +
      '</td>' +
      '<td class="text-center">' +
        '<input style="width: auto" type="' + (subtotalEditable ? 'text' : 'hidden') + '" class="form-control pos_line_total" value="' + lineTotal.toFixed(2) + '">' +
        '<span class="display_currency pos_line_total_text' + (subtotalEditable ? ' hide' : '') + '" data-currency_symbol="true">' + lineTotal.toFixed(2) + '</span>' +
      '</td>' +
      '<td class="text-center v-center">' +
        '<button type="button" class="pos_remove_row tw-w-9 tw-h-9 tw-rounded-full tw-bg-red-100 tw-text-red-600 hover:tw-bg-red-200 active:tw-scale-95 tw-transition-transform tw-inline-flex tw-items-center tw-justify-center tw-border-0 tw-cursor-pointer tw-mx-auto" aria-label="Remove item">' +
          '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>' +
        '</button>' +
      '</td>' +
    '</tr>';
  }

  function renderOfflineSuggestionGrid(categoryId, brandId, page) {
    if (!_activeCatalog || !Array.isArray(_activeCatalog.products)) {
      return '<input type="hidden" id="no_products_found">';
    }
    var list = _activeCatalog.products.filter(function (p) {
      if (categoryId && categoryId !== 'all') {
        if (String(p.category_id) !== String(categoryId) && String(p.sub_category_id) !== String(categoryId)) return false;
      }
      if (brandId && brandId !== 'all') {
        if (String(p.brand_id) !== String(brandId)) return false;
      }
      return true;
    });

    var perPage = 50;
    var pIdx = Math.max(1, parseInt(page || 1, 10));
    var slice = list.slice((pIdx - 1) * perPage, pIdx * perPage);
    if (slice.length === 0) {
      return '<input type="hidden" id="no_products_found">' +
        (pIdx === 1 ? '<div class="col-md-12 text-center tw-py-6 tw-text-slate-500">' + escapeHtml(t('No Products to display', 'দেখানোর মতো কোনো পণ্য নেই')) + '</div>' : '');
    }

    var html = '';
    slice.forEach(function (p) {
      var isOut = p.enable_stock && parseFloat(p.qty_available || 0) <= 0;
      var stockText = p.enable_stock
        ? Number(p.qty_available || 0).toFixed(2) + ' ' + escapeHtml(p.unit || '')
        : escapeHtml(t('Service', 'সার্ভিস'));
      html += '<div class="col-md-3 col-xs-4 no-print pos-product-col">' +
        '<div class="product_box tw-w-full tw-h-full tw-text-center tw-cursor-pointer tw-bg-white' + (isOut ? ' product_out_of_stock' : '') + '" data-variation_id="' + escapeHtml(p.variation_id) + '">' +
          '<div class="image-container pos-product-img" style="height: 64px; width: 100%; background-image: url(\'' + escapeHtml(p.image_url || '/img/default.png') + '\'); background-repeat: no-repeat; background-position: center; background-size: contain;"></div>' +
          '<div class="text_div pos-product-body">' +
            '<small class="text pos-product-title">' + escapeHtml(p.product_name) + '</small>' +
            '<small class="pos-product-sku">' + escapeHtml(p.sub_sku) + '</small>' +
            '<span class="pos-stock-pill ' + (isOut ? 'pos-stock-pill--out' : 'pos-stock-pill--in') + '">' + stockText + '</span>' +
            '<span class="product_price pos-product-price">' + escapeHtml(formatMoney(p.default_sell_price)) + '</span>' +
          '</div>' +
        '</div>' +
      '</div>';
    });
    return html;
  }

  function searchOfflineProducts(term, priceGroupId) {
    if (!_activeCatalog || !Array.isArray(_activeCatalog.products)) return [];
    var q = String(term || '').trim().toLowerCase();
    if (!q) return [];
    var matches = [];
    for (var i = 0; i < _activeCatalog.products.length; i++) {
      var p = _activeCatalog.products[i];
      var n = (p.product_name || '').toLowerCase();
      var sku = (p.sub_sku || '').toLowerCase();
      if (sku === q || n.indexOf(q) !== -1 || sku.indexOf(q) !== -1) {
        var prices = resolveVariationPrice(p, priceGroupId);
        matches.push({
          variation_id: p.variation_id,
          product_id: p.product_id,
          name: p.raw_name || p.product_name,
          variation: p.is_dummy ? '' : p.variation_name,
          sub_sku: p.sub_sku,
          type: p.is_dummy ? 'single' : 'variable',
          enable_stock: p.enable_stock,
          qty_available: p.qty_available,
          selling_price: prices.default_sell_price,
          unit: p.unit,
          exact_sku: sku === q
        });
        if (matches.length >= 25) break;
      }
    }
    return matches;
  }

  function buildOfflineThermalReceiptHtml(inv) {
    var biz = (_activeCatalog && _activeCatalog.business) ? _activeCatalog.business : {};
    var loc = (_activeCatalog && _activeCatalog.location) ? _activeCatalog.location : {};
    var s = inv.summary || {};
    var itemsHtml = '';
    (s.items || []).forEach(function (it) {
      itemsHtml += '<tr>' +
        '<td style="padding:4px 0;">' + escapeHtml(it.name) + '</td>' +
        '<td style="text-align:center;padding:4px 6px;">' + escapeHtml(it.qty) + '</td>' +
        '<td style="text-align:right;padding:4px 6px;">' + escapeHtml(formatMoney(it.unit_price)) + '</td>' +
        '<td style="text-align:right;padding:4px 0;">' + escapeHtml(formatMoney(it.line_total)) + '</td>' +
      '</tr>';
    });

    var addrParts = [loc.landmark, loc.city, loc.state].filter(Boolean).join(', ');
    return '<div style="max-width:320px;margin:0 auto;font-family:Arial,sans-serif;font-size:12px;color:#000;padding:8px;">' +
      '<div style="text-align:center;border-bottom:1px dashed #333;padding-bottom:8px;margin-bottom:8px;">' +
        '<h3 style="margin:0 0 2px;font-size:16px;">' + escapeHtml(biz.name || 'Dealer OS') + '</h3>' +
        (loc.name ? '<div>' + escapeHtml(loc.name) + '</div>' : '') +
        (addrParts ? '<div style="font-size:11px;">' + escapeHtml(addrParts) + '</div>' : '') +
        (loc.mobile ? '<div style="font-size:11px;">Tel: ' + escapeHtml(loc.mobile) + '</div>' : '') +
        '<div style="margin-top:4px;font-weight:bold;">' + escapeHtml(t('OFFLINE RECEIPT (PENDING SYNC)', 'অফলাইন রিসিট (সিঙ্ক বাকি)')) + '</div>' +
      '</div>' +
      '<div style="font-size:11px;margin-bottom:8px;">' +
        '<div><strong>' + escapeHtml(t('Ref:', 'নং:')) + '</strong> ' + escapeHtml(inv.receipt_no) + '</div>' +
        '<div><strong>' + escapeHtml(t('Date:', 'তারিখ:')) + '</strong> ' + escapeHtml(s.created_at_display || '') + '</div>' +
        '<div><strong>' + escapeHtml(t('Customer:', 'ক্রেতা:')) + '</strong> ' + escapeHtml(s.customer_name || 'Walk-In Customer') + '</div>' +
      '</div>' +
      '<table style="width:100%;border-collapse:collapse;border-top:1px dashed #333;border-bottom:1px dashed #333;">' +
        '<thead><tr style="border-bottom:1px solid #ccc;font-size:11px;"><th style="text-align:left;padding:4px 0;">Item</th><th style="text-align:center;padding:4px 6px;">Qty</th><th style="text-align:right;padding:4px 6px;">Rate</th><th style="text-align:right;padding:4px 0;">Total</th></tr></thead>' +
        '<tbody>' + itemsHtml + '</tbody>' +
      '</table>' +
      '<div style="margin-top:8px;text-align:right;font-size:13px;">' +
        '<div><strong>' + escapeHtml(t('Total:', 'মোট:')) + ' ' + escapeHtml(formatMoney(s.final_total || 0)) + '</strong></div>' +
      '</div>' +
    '</div>';
  }

  function printOfflineReceipt(inv) {
    var html = buildOfflineThermalReceiptHtml(inv);
    if ($('#receipt_section').length && typeof window.__print_receipt === 'function') {
      $('#receipt_section').html(html);
      window.__print_receipt('receipt_section');
    } else {
      var w = window.open('', '_blank', 'width=400,height=600');
      if (w) {
        w.document.write('<html><head><title>' + escapeHtml(inv.receipt_no) + '</title></head><body>' + html + '<script>window.print();</script></body></html>');
        w.document.close();
      }
    }
  }

  function captureInvoiceSummary($form, statusLabel) {
    var items = [];
    var totalQty = 0;
    $form.find('table#pos_table tbody tr.product_row').each(function () {
      var $r = $(this);
      var qty = typeof window.__read_number === 'function'
        ? window.__read_number($r.find('input.pos_quantity'))
        : parseFloat($r.find('input.pos_quantity').val() || 0);
      if (!isNaN(qty) && qty > 0) {
        totalQty += qty;
        var vid = $r.find('.row_variation_id').val();
        var name = $r.find('td:first .tw-font-semibold').first().text().trim() || ('Item #' + vid);
        var up = typeof window.__read_number === 'function'
          ? window.__read_number($r.find('input.pos_unit_price_inc_tax'))
          : parseFloat($r.find('input.pos_unit_price_inc_tax').val() || 0);
        var lt = typeof window.__read_number === 'function'
          ? window.__read_number($r.find('input.pos_line_total'))
          : parseFloat($r.find('input.pos_line_total').val() || (qty * up));
        items.push({ variation_id: vid, name: name, qty: qty, unit_price: up, line_total: lt });
      }
    });

    var custText = $form.find('#customer_id option:selected').text().trim() || 'Walk-In Customer';
    var finalTotal = typeof window.__read_number === 'function'
      ? window.__read_number($('#final_total_input'))
      : parseFloat($('#final_total_input').val() || 0);

    return {
      customer_name: custText,
      total_qty: totalQty,
      final_total: finalTotal || 0,
      status_label: statusLabel,
      items: items,
      created_at_display: new Date().toLocaleString()
    };
  }

  function adjustLocalStock(items, sign) {
    if (!_activeCatalog || !Array.isArray(items) || items.length === 0 || !sign) return Promise.resolve();
    items.forEach(function (it) {
      var prod = _variationsMap[String(it.variation_id)];
      if (prod && prod.enable_stock) {
        var nextQty = parseFloat(prod.qty_available || 0) + (sign * parseFloat(it.qty || 0));
        prod.qty_available = sign < 0 ? Math.max(0, nextQty) : nextQty;
      }
    });
    return idbPut(STORE_CATALOGS, _activeCatalog).catch(function () {});
  }

  function makeOfflineRef(prefix) {
    var now = new Date();
    var pad2 = function (n) { return (n < 10 ? '0' : '') + n; };
    return {
      clientId: 'off-' + Date.now() + '-' + Math.random().toString(36).slice(2, 8),
      receiptNo: (prefix || 'OFF') + '-' + now.getFullYear() + pad2(now.getMonth() + 1) + pad2(now.getDate()) + '-' + pad2(now.getHours()) + pad2(now.getMinutes()) + pad2(now.getSeconds()),
      createdAt: now.toISOString()
    };
  }

  function queueTransaction(opts) {
    var txType = opts.txType || 'sale';
    var prefixMap = { sale: 'OFF', purchase: 'PUR', income: 'INC', expense: 'EXP' };
    var ref = makeOfflineRef(opts.receiptPrefix || prefixMap[txType] || 'OFF');

    var payload = opts.serializedPayload || '';
    var tok = $('meta[name="csrf-token"]').attr('content') || '';
    if (tok && !/(^|&)_token=/.test(payload)) {
      payload = '_token=' + encodeURIComponent(tok) + (payload ? '&' + payload : '');
    }
    if (!/(^|&)offline_client_id=/.test(payload)) {
      payload += (payload ? '&' : '') + 'offline_client_id=' + encodeURIComponent(ref.clientId);
    }

    var record = {
      offline_client_id: ref.clientId,
      receipt_no: ref.receiptNo,
      tx_type: txType,
      business_id: getBusinessId(),
      location_id: opts.locationId || getLocationId(),
      action_url: opts.actionUrl || '/pos',
      serialized_payload: payload,
      summary: opts.summary || {
        customer_name: '-',
        final_total: 0,
        status_label: txType,
        items: [],
        created_at_display: new Date().toLocaleString()
      },
      status: 'pending',
      error_msg: null,
      created_at: ref.createdAt
    };

    var stockSign = opts.stockDeltaSign || 0;
    return idbPut(STORE_INVOICES, record).then(function () {
      return adjustLocalStock(record.summary.items, stockSign);
    }).then(function () {
      updateStatusUI();
      if ('serviceWorker' in navigator && 'SyncManager' in window) {
        navigator.serviceWorker.ready.then(function (reg) {
          return reg.sync.register('dealeros-offline-sync');
        }).catch(function () {});
      }
      if (opts.printReceipt) {
        printOfflineReceipt(record);
      }
      return record;
    });
  }

  function formHasAttachment($form) {
    var hasFile = false;
    $form.find('input[type="file"]').each(function () {
      if (this.files && this.files.length > 0) hasFile = true;
    });
    return hasFile;
  }

  function queueOfflineSale(opts) {
    var $form = $(opts.formObj);
    var statusLabel = opts.statusParam === 'draft'
      ? t('Draft', 'খসড়া')
      : (opts.statusParam === 'quotation' ? t('Quotation', 'কোটেশন') : t('Final', 'বিক্রয়'));
    var summary = captureInvoiceSummary($form, statusLabel);
    var payload = opts.serializedPayload || '';
    if (opts.statusParam && !/(^|&)status=/.test(payload)) {
      payload += '&status=' + encodeURIComponent(opts.statusParam);
    }
    return queueTransaction({
      txType: 'sale',
      actionUrl: opts.actionUrl || $form.attr('action') || '/pos',
      serializedPayload: payload,
      summary: summary,
      stockDeltaSign: -1,
      printReceipt: (opts.statusParam === 'final' || opts.statusParam === 'quotation')
    });
  }

  function queueDirectSellForm($form) {
    if (formHasAttachment($form)) {
      if (window.toastr) toastr.error(t('File attachments cannot be uploaded offline. Remove attachment or connect online.', 'অফলাইনে ফাইল আপলোড করা যাবে না। ফাইল সরান অথবা অনলাইনে চেষ্টা করুন।'));
      return Promise.resolve(null);
    }
    var statusVal = $form.find('#status, [name="status"]').first().val() || 'final';
    var statusLabel = statusVal === 'draft' ? t('Draft', 'খসড়া') : (statusVal === 'quotation' ? t('Quotation', 'কোটেশন') : t('Direct Sale', 'সরাসরি বিক্রয়'));
    var summary = captureInvoiceSummary($form, statusLabel);
    return queueTransaction({
      txType: 'sale',
      actionUrl: $form.attr('action') || '/pos',
      serializedPayload: $form.serialize(),
      locationId: $form.find('[name="location_id"]').val() || getLocationId(),
      summary: summary,
      stockDeltaSign: statusVal === 'final' ? -1 : 0,
      printReceipt: false
    });
  }

  function queuePurchaseForm($form) {
    if (formHasAttachment($form)) {
      if (window.toastr) toastr.error(t('File attachments cannot be uploaded offline. Remove attachment or connect online.', 'অফলাইনে ফাইল আপলোড করা যাবে না। ফাইল সরান অথবা অনলাইনে চেষ্টা করুন।'));
      return Promise.resolve(null);
    }
    var items = [];
    $('#purchase_entry_table tbody tr').each(function () {
      var $tr = $(this);
      var vid = $tr.find('.hidden_variation_id').val();
      var qty = parseFloat($tr.find('.purchase_quantity').val() || 0);
      if (vid && qty > 0) {
        items.push({ variation_id: vid, qty: qty });
      }
    });
    var supText = $form.find('#supplier_id option:selected').text() || t('Supplier', 'সরবরাহকারী');
    var totalVal = parseFloat($form.find('#grand_total_hidden').val() || $form.find('#final_total').val() || 0);
    var statusVal = $form.find('#status').val() || 'received';
    return queueTransaction({
      txType: 'purchase',
      actionUrl: $form.attr('action') || '/purchases',
      serializedPayload: $form.serialize(),
      locationId: $form.find('#location_id').val() || getLocationId(),
      summary: {
        customer_name: $.trim(supText),
        final_total: isNaN(totalVal) ? 0 : totalVal,
        status_label: statusVal,
        items: items,
        created_at_display: new Date().toLocaleString()
      },
      stockDeltaSign: statusVal === 'received' ? 1 : 0,
      printReceipt: false
    });
  }

  function buildPurchaseRowHtml(prod, rowCount) {
    var rc = parseInt(rowCount || 0, 10);
    var $ths = $('#purchase_entry_table thead th');
    var hideTax = (_activeCatalog && _activeCatalog.business && !_activeCatalog.business.enable_inline_tax) ? 'hide' : '';
    var hideProfit = ($ths.eq(10).length && $ths.eq(10).hasClass('hide')) ? 'hide' : '';
    var hasLot = $ths.filter(function () { return $(this).text().toLowerCase().indexOf('lot') !== -1; }).length > 0;
    var hasExp = $ths.filter(function () { return $(this).text().toLowerCase().indexOf('exp') !== -1; }).length > 0;

    var dpp = parseFloat(prod.default_purchase_price || 0);
    var dppInc = parseFloat(prod.dpp_inc_tax || dpp || 0);
    var sellPrice = parseFloat(prod.default_sell_price || prod.sell_price_inc_tax || 0);
    var profitPct = parseFloat(prod.profit_percent || 0);

    var subUnitOptions = '';
    if (prod.sub_units && typeof prod.sub_units === 'object') {
      Object.keys(prod.sub_units).forEach(function (uid) {
        var u = prod.sub_units[uid];
        subUnitOptions += '<option value="' + escapeHtml(uid) + '" data-multiplier="' + escapeHtml(u.multiplier || 1) + '">' + escapeHtml(u.name || prod.unit || '') + '</option>';
      });
    }
    if (!subUnitOptions) {
      subUnitOptions = '<option value="' + escapeHtml(prod.unit_id) + '" data-multiplier="1">' + escapeHtml(prod.unit || 'Pc(s)') + '</option>';
    }

    var taxOptions = '<option value="" data-tax_amount="0">None</option>';
    var taxes = (_activeCatalog && Array.isArray(_activeCatalog.taxes)) ? _activeCatalog.taxes : [];
    taxes.forEach(function (tx) {
      var sel = (prod.tax_id && String(prod.tax_id) === String(tx.id)) ? ' selected' : '';
      taxOptions += '<option value="' + escapeHtml(tx.id) + '" data-tax_amount="' + escapeHtml(tx.amount) + '"' + sel + '>' + escapeHtml(tx.name) + '</option>';
    });

    var tr = '<tr>' +
      '<td><span class="sr_number"></span></td>' +
      '<td>' + escapeHtml(prod.product_name) + ' (' + escapeHtml(prod.sub_sku || '') + ')' +
        '<input type="hidden" name="purchases[' + rc + '][product_id]" value="' + escapeHtml(prod.product_id) + '">' +
        '<input type="hidden" name="purchases[' + rc + '][variation_id]" value="' + escapeHtml(prod.variation_id) + '" class="hidden_variation_id">' +
      '</td>' +
      '<td>' +
        '<input type="text" name="purchases[' + rc + '][quantity]" value="1" class="form-control input-sm purchase_quantity input_number mousetrap" required data-rule-abs_digit="' + (!prod.unit_allow_decimal ? 'true' : 'false') + '">' +
        '<input type="hidden" class="base_unit_cost" value="' + dpp.toFixed(2) + '">' +
        '<input type="hidden" class="base_unit_selling_price" value="' + sellPrice.toFixed(2) + '">' +
        '<input type="hidden" name="purchases[' + rc + '][product_unit_id]" value="' + escapeHtml(prod.unit_id) + '">' +
        '<select name="purchases[' + rc + '][sub_unit_id]" class="form-control input-sm sub_unit">' + subUnitOptions + '</select>' +
      '</td>' +
      '<td class="add_without_price_hide"><input type="text" name="purchases[' + rc + '][pp_without_discount]" value="' + dpp.toFixed(2) + '" class="form-control input-sm purchase_unit_cost_without_discount input_number" required></td>' +
      '<td class="add_without_price_hide"><input type="text" name="purchases[' + rc + '][discount_percent]" value="0" class="form-control input-sm inline_discounts input_number" required></td>' +
      '<td class="add_without_price_hide"><input type="text" name="purchases[' + rc + '][purchase_price]" value="' + dpp.toFixed(2) + '" class="form-control input-sm purchase_unit_cost input_number" required></td>' +
      '<td class="' + hideTax + ' add_without_price_hide"><span class="row_subtotal_before_tax display_currency">' + dpp.toFixed(2) + '</span><input type="hidden" class="row_subtotal_before_tax_hidden" value="' + dpp.toFixed(2) + '"></td>' +
      '<td class="' + hideTax + ' add_without_price_hide"><div class="input-group"><select name="purchases[' + rc + '][purchase_line_tax_id]" class="form-control select2 input-sm purchase_line_tax_id" placeholder="Please Select">' + taxOptions + '</select><span class="input-group-addon purchase_product_unit_tax_text">0.00</span><input type="hidden" name="purchases[' + rc + '][item_tax]" value="0" class="purchase_product_unit_tax"></div></td>' +
      '<td class="' + hideTax + ' add_without_price_hide"><input type="text" name="purchases[' + rc + '][purchase_price_inc_tax]" value="' + dppInc.toFixed(2) + '" class="form-control input-sm purchase_unit_cost_after_tax input_number" required></td>' +
      '<td class="add_without_price_hide"><span class="row_subtotal_after_tax display_currency">' + dppInc.toFixed(2) + '</span><input type="hidden" class="row_subtotal_after_tax_hidden" value="' + dppInc.toFixed(2) + '"></td>' +
      '<td class="add_without_price_hide ' + hideProfit + '"><input type="text" name="purchases[' + rc + '][profit_percent]" value="' + profitPct.toFixed(2) + '" class="form-control input-sm input_number profit_percent" required></td>' +
      '<td class="add_without_price_hide"><input type="text" name="purchases[' + rc + '][default_sell_price]" value="' + sellPrice.toFixed(2) + '" class="form-control input-sm input_number default_sell_price" required></td>' +
      (hasLot ? '<td><input type="text" name="purchases[' + rc + '][lot_number]" value="" class="form-control input-sm"></td>' : '') +
      (hasExp ? '<td><input type="text" name="purchases[' + rc + '][mfg_date]" value="" class="form-control input-sm"><input type="text" name="purchases[' + rc + '][exp_date]" value="" class="form-control input-sm"></td>' : '') +
      '<td><i class="fa fa-times remove_purchase_entry_row text-danger" title="Remove" style="cursor:pointer;"></i></td>' +
    '</tr>';

    return '<table><tbody>' + tr + '</tbody></table>';
  }

  function populateQuickModalSelects(rec) {
    var data = rec || _activeCatalog;
    if (!data) return;

    var locs = Array.isArray(data.locations) && data.locations.length ? data.locations : (data.location ? [data.location] : []);
    var $qeLoc = $('#pwa_qe_location_id');
    if ($qeLoc.length) {
      var curLoc = $qeLoc.val() || getLocationId();
      $qeLoc.empty();
      locs.forEach(function (l) {
        $qeLoc.append('<option value="' + escapeHtml(l.id) + '">' + escapeHtml(l.name) + '</option>');
      });
      if (curLoc && curLoc !== '0') $qeLoc.val(curLoc);
    }

    var $qeCat = $('#pwa_qe_category_id');
    if ($qeCat.length) {
      $qeCat.empty().append('<option value="">' + t('Please Select', 'নির্বাচন করুন') + '</option>');
      (data.expense_categories || []).forEach(function (c) {
        $qeCat.append('<option value="' + escapeHtml(c.id) + '">' + escapeHtml(c.name) + '</option>');
      });
    }

    var accOpts = '<option value="">' + t('None / Cash Drawer', 'কোনটি নয় / নগদ') + '</option>';
    (data.accounts || []).forEach(function (a) {
      accOpts += '<option value="' + escapeHtml(a.id) + '">' + escapeHtml(a.name) + (a.account_number ? ' (' + escapeHtml(a.account_number) + ')' : '') + '</option>';
    });
    if ($('#pwa_qe_account_id').length) $('#pwa_qe_account_id').html(accOpts);

    var $qiAcc = $('#pwa_qi_account_id');
    if ($qiAcc.length) {
      if ((data.accounts || []).length) {
        $qiAcc.empty();
        data.accounts.forEach(function (a) {
          $qiAcc.append('<option value="' + escapeHtml(a.id) + '">' + escapeHtml(a.name) + (a.account_number ? ' (' + escapeHtml(a.account_number) + ')' : '') + '</option>');
        });
      } else {
        $qiAcc.html('<option value="">' + t('No accounts synced', 'অ্যাকাউন্ট নেই') + '</option>');
      }
    }

    var $qiCust = $('#pwa_qi_contact_id');
    if ($qiCust.length) {
      $qiCust.empty();
      (data.customers || []).slice(0, 300).forEach(function (c) {
        $qiCust.append('<option value="' + escapeHtml(c.id) + '">' + escapeHtml(c.text) + (c.mobile ? ' - ' + escapeHtml(c.mobile) : '') + '</option>');
      });
    }
  }

  function buildOfflineExpenseModalHtml() {
    var rec = _activeCatalog || {};
    var locId = getLocationId();
    var locOpts = '';
    (rec.locations || (rec.location ? [rec.location] : [])).forEach(function (l) {
      locOpts += '<option value="' + escapeHtml(l.id) + '"' + (String(l.id) === String(locId) ? ' selected' : '') + '>' + escapeHtml(l.name) + '</option>';
    });
    var catOpts = '<option value="">' + t('Please Select', 'নির্বাচন করুন') + '</option>';
    (rec.expense_categories || []).forEach(function (c) {
      catOpts += '<option value="' + escapeHtml(c.id) + '">' + escapeHtml(c.name) + '</option>';
    });
    var accOpts = '<option value="">' + t('None', 'কোনটি নয়') + '</option>';
    (rec.accounts || []).forEach(function (a) {
      accOpts += '<option value="' + escapeHtml(a.id) + '">' + escapeHtml(a.name) + '</option>';
    });
    var nowStr = getFormattedNow();
    return '<div class="modal-dialog" role="document"><div class="modal-content">' +
      '<form id="add_expense_modal_form" method="POST" action="/expenses">' +
        '<div class="modal-header">' +
          '<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>' +
          '<h4 class="modal-title">' + t('Add Expense (Offline Mode)', 'খরচ যোগ করুন (অফলাইন)') + '</h4>' +
        '</div>' +
        '<div class="modal-body"><div class="row">' +
          '<div class="col-sm-6"><div class="form-group"><label>' + t('Location*', 'লোকেশন*') + '</label><select name="location_id" class="form-control" required>' + locOpts + '</select></div></div>' +
          '<div class="col-sm-6"><div class="form-group"><label>' + t('Expense Category', 'খরচের ক্যাটাগরি') + '</label><select name="expense_category_id" class="form-control">' + catOpts + '</select></div></div>' +
          '<div class="col-sm-6"><div class="form-group"><label>' + t('Date*', 'তারিখ*') + '</label><input type="text" name="transaction_date" class="form-control" value="' + escapeHtml(nowStr) + '" readonly></div></div>' +
          '<div class="col-sm-6"><div class="form-group"><label>' + t('Total Amount*', 'মোট খরচ*') + '</label><input type="number" step="any" min="0.01" name="final_total" class="form-control input_number" required id="offline_exp_final_total"></div></div>' +
          '<div class="col-sm-6"><div class="form-group"><label>' + t('Payment Method', 'পরিশোধের মাধ্যম') + '</label><select name="payment[0][method]" class="form-control"><option value="cash">Cash</option><option value="bank_transfer">Bank Transfer</option><option value="card">Card</option></select></div></div>' +
          '<div class="col-sm-6"><div class="form-group"><label>' + t('Account', 'অ্যাকাউন্ট') + '</label><select name="payment[0][account_id]" class="form-control">' + accOpts + '</select></div></div>' +
          '<div class="col-sm-12"><div class="form-group"><label>' + t('Expense Note', 'বিবরণ') + '</label><textarea name="additional_notes" class="form-control" rows="2"></textarea></div></div>' +
          '<input type="hidden" name="payment[0][amount]" id="offline_exp_pay_amount" value="0">' +
          '<input type="hidden" name="payment[0][paid_on]" value="' + escapeHtml(nowStr) + '">' +
        '</div></div>' +
        '<div class="modal-footer">' +
          '<button type="submit" class="btn btn-primary">' + t('Save Expense Offline', 'অফলাইনে সংরক্ষণ করুন') + '</button>' +
          '<button type="button" class="btn btn-default" data-dismiss="modal">' + t('Close', 'বন্ধ করুন') + '</button>' +
        '</div>' +
      '</form>' +
    '</div></div>';
  }

  function registerServiceWorker() {
    if (!('serviceWorker' in navigator)) return;
    navigator.serviceWorker.addEventListener('message', function (event) {
      if (event.data && event.data.type === 'TRIGGER_OFFLINE_SYNC' && navigator.onLine) {
        syncPendingInvoices();
      }
    });
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('/sw.js?v=9', { scope: '/' }).then(function (reg) {
        var urlsToWarm = [];
        document.querySelectorAll('link[rel="stylesheet"][href^="' + window.location.origin + '"], script[src^="' + window.location.origin + '"]').forEach(function (el) {
          var u = el.href || el.src;
          if (u) urlsToWarm.push(u);
        });
        if (getBusinessId() !== '0') {
          ['/home', '/pos/create', '/sells/create', '/purchases/create', '/expenses/create', '/account/account'].forEach(function (p) {
            urlsToWarm.push(p);
          });
        }
        var worker = reg.active || reg.waiting || reg.installing;
        if (worker && urlsToWarm.length > 0) {
          worker.postMessage({ type: 'CACHE_APP_ASSETS', urls: urlsToWarm });
        }
      }).catch(function () {});
    });
  }

  function initInstallPrompt() {
    window.addEventListener('beforeinstallprompt', function (e) {
      e.preventDefault();
      _deferredPrompt = e;
      $('.js-pwa-install-btn').removeClass('tw-hidden hide').show();
    });

    window.addEventListener('appinstalled', function () {
      _deferredPrompt = null;
      $('.js-pwa-install-btn').addClass('tw-hidden').hide();
      if (window.toastr) {
        toastr.success(t('Dealer OS app installed!', 'Dealer OS অ্যাপ ইনস্টল হয়েছে!'));
      }
    });

    $(document).on('click', '.js-pwa-install-btn', function () {
      if (!_deferredPrompt) return;
      _deferredPrompt.prompt();
      _deferredPrompt.userChoice.then(function () {
        _deferredPrompt = null;
        $('.js-pwa-install-btn').addClass('tw-hidden').hide();
      });
    });
  }

  $(document).ready(function () {
    registerServiceWorker();
    initInstallPrompt();

    loadCachedCatalog().then(function () {
      updateStatusUI();
      if (navigator.onLine) {
        syncCatalog(false).then(function () {
          syncPendingInvoices();
        });
      }
    });

    setInterval(function () {
      if (navigator.onLine && document.visibilityState !== 'hidden') {
        getPendingInvoices().then(function (list) {
          if (list && list.length > 0) {
            syncPendingInvoices();
          }
        });
      }
    }, 30000);

    window.addEventListener('online', function () {
      updateStatusUI();
      if (window.toastr) {
        toastr.info(t('Back online! Syncing offline data...', 'ইন্টারনেট ফিরে এসেছে! অফলাইন ডেটা সিঙ্ক হচ্ছে...'));
      }
      syncPendingInvoices().then(function () {
        syncCatalog(true);
      });
    });

    window.addEventListener('offline', function () {
      updateStatusUI();
      if (window.toastr) {
        toastr.warning(t('You are offline. Offline mode active for Sales, Purchases, Income & Expenses.', 'আপনি অফলাইনে আছেন। বিক্রয়, ক্রয়, আয় এবং খরচ অফলাইনে করা যাবে।'));
      }
    });

    $(document).on('click', '.js-pwa-status-btn', function () {
      openQueueModal();
    });

    $(document).on('click', '#pwa_toggle_quick_income_btn', function () {
      $('#pwa_quick_expense_panel').addClass('tw-hidden');
      $('#pwa_quick_income_panel').toggleClass('tw-hidden');
      populateQuickModalSelects();
    });

    $(document).on('click', '#pwa_toggle_quick_expense_btn', function () {
      $('#pwa_quick_income_panel').addClass('tw-hidden');
      $('#pwa_quick_expense_panel').toggleClass('tw-hidden');
      populateQuickModalSelects();
    });

    $(document).on('click', '.js-pwa-close-quick-panel', function () {
      $('#pwa_quick_income_panel, #pwa_quick_expense_panel').addClass('tw-hidden');
    });

    $(document).on('change', '#pwa_qi_mode', function () {
      var mode = $(this).val();
      if (mode === 'customer_payment') {
        $('.js-pwa-qi-account-wrap').addClass('tw-hidden');
        $('.js-pwa-qi-customer-wrap').removeClass('tw-hidden');
      } else {
        $('.js-pwa-qi-customer-wrap').addClass('tw-hidden');
        $('.js-pwa-qi-account-wrap').removeClass('tw-hidden');
      }
    });

    $(document).on('input', '#offline_exp_final_total', function () {
      $('#offline_exp_pay_amount').val($(this).val() || 0);
    });

    // Quick Income submit (works online & offline)
    $(document).on('submit', '#pwa_quick_income_form', function (e) {
      e.preventDefault();
      var mode = $('#pwa_qi_mode').val();
      var amount = parseFloat($('#pwa_qi_amount').val() || 0);
      if (!(amount > 0)) {
        toastr.error(t('Please enter a valid amount.', 'সঠিক পরিমাণ লিখুন।'));
        return;
      }
      var nowStr = getFormattedNow();
      var note = $('#pwa_qi_note').val() || '';
      var method = $('#pwa_qi_method').val() || 'cash';
      var actionUrl = mode === 'customer_payment' ? '/payments/pay-contact-due' : '/deposit';
      var payloadObj = {};
      var partyLabel = '';

      if (mode === 'customer_payment') {
        var custId = $('#pwa_qi_contact_id').val();
        if (!custId) {
          toastr.error(t('Select a customer.', 'ক্রেতা নির্বাচন করুন।'));
          return;
        }
        partyLabel = $('#pwa_qi_contact_id option:selected').text() || 'Customer';
        payloadObj = {
          contact_id: custId,
          due_payment_type: 'sell',
          amount: amount,
          method: method,
          paid_on: nowStr,
          note: note,
          from_pos: 1
        };
      } else {
        var accId = $('#pwa_qi_account_id').val();
        if (!accId) {
          toastr.error(t('Select an account.', 'অ্যাকাউন্ট নির্বাচন করুন।'));
          return;
        }
        partyLabel = $('#pwa_qi_account_id option:selected').text() || 'Account';
        payloadObj = {
          account_id: accId,
          amount: amount,
          operation_date: nowStr,
          note: note + (method ? ' [' + method + ']' : '')
        };
      }

      var serialized = $.param(payloadObj);
      var queueFallback = function () {
        queueTransaction({
          txType: 'income',
          actionUrl: actionUrl,
          serializedPayload: serialized,
          summary: {
            customer_name: $.trim(partyLabel),
            final_total: amount,
            status_label: mode === 'customer_payment' ? t('Due Receive', 'বকেয়া আদায়') : t('Deposit', 'জমা'),
            items: [],
            created_at_display: new Date().toLocaleString()
          }
        }).then(function () {
          $('#pwa_quick_income_form')[0].reset();
          $('#pwa_quick_income_panel').addClass('tw-hidden');
          getPendingInvoices().then(renderQueueModalBody);
          toastr.success(t('Income saved offline. Will auto-sync online.', 'আয় অফলাইনে সংরক্ষিত হয়েছে। অনলাইনে অটো-সিঙ্ক হবে।'));
        });
      };

      if (!navigator.onLine) {
        queueFallback();
        return;
      }

      var tok = $('meta[name="csrf-token"]').attr('content') || '';
      $.ajax({
        method: 'POST',
        url: actionUrl,
        data: serialized + '&_token=' + encodeURIComponent(tok),
        dataType: 'json',
        success: function (res) {
          if (res && (res.success === 1 || res.success === true || res.success == 1)) {
            $('#pwa_quick_income_form')[0].reset();
            $('#pwa_quick_income_panel').addClass('tw-hidden');
            toastr.success(res.msg || t('Income saved!', 'আয় সংরক্ষিত হয়েছে!'));
          } else {
            toastr.error((res && res.msg) || t('Failed to save income.', 'আয় সংরক্ষণ ব্যর্থ হয়েছে।'));
          }
        },
        error: function (jqXHR) {
          if (jqXHR && jqXHR.status === 0) queueFallback();
          else toastr.error(t('Failed to save income.', 'আয় সংরক্ষণ ব্যর্থ হয়েছে।'));
        }
      });
    });

    // Quick Expense submit (works online & offline)
    $(document).on('submit', '#pwa_quick_expense_form', function (e) {
      e.preventDefault();
      var locId = $('#pwa_qe_location_id').val();
      var amount = parseFloat($('#pwa_qe_amount').val() || 0);
      if (!locId || !(amount > 0)) {
        toastr.error(t('Location and amount are required.', 'লোকেশন ও পরিমাণ আবশ্যক।'));
        return;
      }
      var nowStr = getFormattedNow();
      var catLabel = $('#pwa_qe_category_id option:selected').text() || t('Expense', 'খরচ');
      var payloadObj = {
        location_id: locId,
        expense_category_id: $('#pwa_qe_category_id').val() || '',
        transaction_date: nowStr,
        final_total: amount,
        additional_notes: $('#pwa_qe_note').val() || '',
        'payment[0][amount]': amount,
        'payment[0][method]': $('#pwa_qe_method').val() || 'cash',
        'payment[0][account_id]': $('#pwa_qe_account_id').val() || '',
        'payment[0][paid_on]': nowStr
      };
      var serialized = $.param(payloadObj);
      var queueFallback = function () {
        queueTransaction({
          txType: 'expense',
          actionUrl: '/expenses',
          serializedPayload: serialized,
          locationId: locId,
          summary: {
            customer_name: $.trim(catLabel),
            final_total: amount,
            status_label: t('Expense', 'খরচ'),
            items: [],
            created_at_display: new Date().toLocaleString()
          }
        }).then(function () {
          $('#pwa_quick_expense_form')[0].reset();
          $('#pwa_quick_expense_panel').addClass('tw-hidden');
          getPendingInvoices().then(renderQueueModalBody);
          toastr.success(t('Expense saved offline. Will auto-sync online.', 'খরচ অফলাইনে সংরক্ষিত হয়েছে। অনলাইনে অটো-সিঙ্ক হবে।'));
        });
      };

      if (!navigator.onLine) {
        queueFallback();
        return;
      }

      var tok = $('meta[name="csrf-token"]').attr('content') || '';
      $.ajax({
        method: 'POST',
        url: '/expenses',
        data: serialized + '&_token=' + encodeURIComponent(tok),
        dataType: 'json',
        success: function (res) {
          if (res && (res.success === 1 || res.success === true || res.success == 1)) {
            $('#pwa_quick_expense_form')[0].reset();
            $('#pwa_quick_expense_panel').addClass('tw-hidden');
            toastr.success(res.msg || t('Expense added!', 'খরচ সংরক্ষিত হয়েছে!'));
          } else {
            toastr.error((res && res.msg) || t('Failed to save expense.', 'খরচ সংরক্ষণ ব্যর্থ হয়েছে।'));
          }
        },
        error: function (jqXHR) {
          if (jqXHR && jqXHR.status === 0) queueFallback();
          else toastr.error(t('Failed to save expense.', 'খরচ সংরক্ষণ ব্যর্থ হয়েছে।'));
        }
      });
    });

    // Global offline intercept for Full Expense Form (/expenses/create)
    $(document).on('submit', 'form#add_expense_form', function (e) {
      if (navigator.onLine) return true;
      e.preventDefault();
      var $form = $(this);
      if (formHasAttachment($form)) {
        toastr.error(t('File attachments cannot be uploaded offline.', 'অফলাইনে ফাইল আপলোড করা যাবে না।'));
        return false;
      }
      var catText = $form.find('#expense_category_id option:selected').text() || t('Expense', 'খরচ');
      var totalVal = parseFloat($form.find('#final_total').val() || 0);
      queueTransaction({
        txType: 'expense',
        actionUrl: $form.attr('action') || '/expenses',
        serializedPayload: $form.serialize(),
        locationId: $form.find('#location_id').val() || getLocationId(),
        summary: {
          customer_name: $.trim(catText),
          final_total: isNaN(totalVal) ? 0 : totalVal,
          status_label: t('Expense', 'খরচ'),
          items: [],
          created_at_display: new Date().toLocaleString()
        }
      }).then(function () {
        $form[0].reset();
        $form.find('.select2').trigger('change');
        $form.find('button[type="submit"]').prop('disabled', false);
        toastr.success(t('Expense saved offline! Will auto-sync when online.', 'খরচ অফলাইনে সংরক্ষিত হয়েছে! অনলাইনে অটো-সিঙ্ক হবে।'));
      });
      return false;
    });

    // Global offline intercept for Account Deposit Form (/account/account -> deposit modal)
    $(document).on('submit', 'form#deposit_form', function (e) {
      if (navigator.onLine) return true;
      e.preventDefault();
      e.stopImmediatePropagation();
      var $form = $(this);
      var amount = parseFloat($form.find('[name="amount"]').val() || 0);
      var accText = $form.find('[name="account_id"] option:selected').text() || 'Account Deposit';
      queueTransaction({
        txType: 'income',
        actionUrl: $form.attr('action') || '/deposit',
        serializedPayload: $form.serialize(),
        summary: {
          customer_name: $.trim(accText),
          final_total: isNaN(amount) ? 0 : amount,
          status_label: t('Deposit', 'জমা'),
          items: [],
          created_at_display: new Date().toLocaleString()
        }
      }).then(function () {
        $form.closest('.modal').modal('hide');
        toastr.success(t('Deposit saved offline! Will auto-sync when online.', 'জমা অফলাইনে সংরক্ষিত হয়েছে! অনলাইনে অটো-সিঙ্ক হবে।'));
      });
      return false;
    });

    // Global offline intercept for Contact Due Payment Form (when opened from contacts/sales/purchases)
    $(document).on('submit', 'form#pay_contact_due_form', function (e) {
      if (navigator.onLine) return true;
      e.preventDefault();
      e.stopImmediatePropagation();
      var $form = $(this);
      var amount = parseFloat($form.find('.payment_amount, [name="amount"]').first().val() || 0);
      var dueType = $form.find('[name="due_payment_type"]').val() || 'sell';
      var isExpense = (dueType === 'purchase' || dueType === 'sell_return');
      queueTransaction({
        txType: isExpense ? 'expense' : 'income',
        actionUrl: $form.attr('action') || '/payments/pay-contact-due',
        serializedPayload: $form.serialize(),
        summary: {
          customer_name: (isExpense ? t('Supplier Payment', 'সরবরাহকারী পেমেন্ট') : t('Due Receive', 'বকেয়া আদায়')),
          final_total: isNaN(amount) ? 0 : amount,
          status_label: dueType,
          items: [],
          created_at_display: new Date().toLocaleString()
        }
      }).then(function () {
        $form.closest('.modal').modal('hide');
        toastr.success(t('Payment saved offline! Will auto-sync when online.', 'পেমেন্ট অফলাইনে সংরক্ষিত হয়েছে! অনলাইনে অটো-সিঙ্ক হবে।'));
      });
      return false;
    });

    $(document).on('click', '#pwa_sync_all_btn', function () {
      syncPendingInvoices();
    });

    $(document).on('click', '#pwa_refresh_catalog_btn', function () {
      var $btn = $(this).prop('disabled', true);
      syncCatalog(true).then(function (rec) {
        $btn.prop('disabled', false);
        getPendingInvoices().then(renderQueueModalBody);
        if (rec && window.toastr) {
          toastr.success(t('Offline data updated.', 'অফলাইন ডেটা আপডেট হয়েছে।'));
        }
      });
    });

    $(document).on('click', '.js-pwa-sync-one', function () {
      syncPendingInvoices($(this).data('id'));
    });

    $(document).on('click', '.js-pwa-delete-offline', function () {
      var id = $(this).data('id');
      idbDelete(STORE_INVOICES, id).then(function () {
        updateStatusUI();
        getPendingInvoices().then(renderQueueModalBody);
      });
    });

    $(document).on('click', '.js-pwa-print-offline', function () {
      var id = $(this).data('id');
      idbGet(STORE_INVOICES, id).then(function (inv) {
        if (inv) printOfflineReceipt(inv);
      });
    });
  });

  window.DealerOfflinePOS = {
    isOffline: function () { return !navigator.onLine; },
    hasCatalog: function () { return !!(_activeCatalog && Array.isArray(_activeCatalog.products) && _activeCatalog.products.length > 0); },
    getProduct: function (variationId) { return _variationsMap[String(variationId)] || null; },
    getCustomers: function (term) {
      if (!_activeCatalog || !Array.isArray(_activeCatalog.customers)) return [];
      var q = String(term || '').trim().toLowerCase();
      return _activeCatalog.customers.filter(function (c) {
        if (!q) return true;
        return ((c.text || '').toLowerCase().indexOf(q) !== -1) ||
          ((c.mobile || '').toLowerCase().indexOf(q) !== -1) ||
          ((c.supplier_business_name || '').toLowerCase().indexOf(q) !== -1);
      }).slice(0, 30);
    },
    getSuppliers: function (term) {
      if (!_activeCatalog || !Array.isArray(_activeCatalog.suppliers)) return [];
      var q = String(term || '').trim().toLowerCase();
      return _activeCatalog.suppliers.filter(function (s) {
        if (!q) return true;
        return ((s.text || '').toLowerCase().indexOf(q) !== -1) ||
          ((s.business_name || '').toLowerCase().indexOf(q) !== -1) ||
          ((s.contact_id || '').toLowerCase().indexOf(q) !== -1) ||
          ((s.mobile || '').toLowerCase().indexOf(q) !== -1);
      }).slice(0, 30);
    },
    searchProducts: searchOfflineProducts,
    searchProductsForPurchase: function (term) {
      var matches = searchOfflineProducts(term, '');
      return matches.map(function (m, idx) {
        return {
          id: idx + 1,
          text: m.name + (m.sub_sku ? ' - ' + m.sub_sku : ''),
          product_id: m.product_id,
          variation_id: m.variation_id
        };
      });
    },
    renderSuggestionGrid: renderOfflineSuggestionGrid,
    buildProductRowHtml: buildProductRowHtml,
    buildPurchaseRowHtml: buildPurchaseRowHtml,
    buildOfflineExpenseModalHtml: buildOfflineExpenseModalHtml,
    getBrandBulkRows: function (brandId, existingIds, startRowCount, priceGroupId) {
      if (!_activeCatalog || !Array.isArray(_activeCatalog.products)) return null;
      var existingSet = {};
      (existingIds || []).forEach(function (id) { existingSet[String(id)] = true; });
      var rowCount = parseInt(startRowCount || 0, 10);
      var html = '';
      var count = 0;
      _activeCatalog.products.forEach(function (p) {
        if (String(p.brand_id) === String(brandId) && !existingSet[String(p.variation_id)]) {
          rowCount++;
          html += buildProductRowHtml(p, rowCount, 0, { isBrandBulk: true, priceGroupId: priceGroupId });
          count++;
        }
      });
      return { success: true, html_content: html, count: count, next_row_count: rowCount };
    },
    queueTransaction: queueTransaction,
    queueOfflineSale: queueOfflineSale,
    queueDirectSellForm: queueDirectSellForm,
    queuePurchaseForm: queuePurchaseForm,
    syncCatalog: syncCatalog,
    loadCachedCatalog: loadCachedCatalog,
    getActiveCatalog: function () { return _activeCatalog; },
    getPendingInvoices: getPendingInvoices,
    deletePendingInvoice: function (id) { return idbDelete(STORE_INVOICES, id); },
    syncSingleId: function (id) { return syncPendingInvoices(id); },
    syncPendingInvoices: syncPendingInvoices,
    openQueueModal: openQueueModal,
    updateStatusUI: updateStatusUI
  };

  // Phase 5: Mobile Pull-to-Refresh & Subtle Touch Haptics (<= 991px)
  $(function () {
    if (window.matchMedia && !window.matchMedia('(max-width: 991px)').matches) {
      return;
    }

    $(document).on('click', '.aura-mbnav-item, .aura-mbnav-fab, .hm-service-tile', function () {
      if (navigator.vibrate) {
        try { navigator.vibrate(8); } catch (e) {}
      }
    });

    var startY = 0;
    var pulling = false;
    var triggered = false;
    var $pill = $('<div id="hm_pull_refresh_pill" class="hm-pull-refresh-pill" style="display:none;"><i class="fa fa-sync"></i> <span>' + t('Pull to refresh…', 'রিফ্রেশ করতে টানুন…') + '</span></div>');
    $('body').append($pill);

    function topScrollY() {
      var sc = document.getElementById('scrollable-container');
      var elTop = sc ? sc.scrollTop : 0;
      return Math.max(window.scrollY || 0, elTop);
    }

    document.addEventListener('touchstart', function (e) {
      if (!e.touches || e.touches.length !== 1) return;
      if ($('.modal.in, .modal.show').length) return;
      if (topScrollY() <= 2) {
        startY = e.touches[0].clientY;
        pulling = true;
        triggered = false;
      }
    }, { passive: true });

    document.addEventListener('touchmove', function (e) {
      if (!pulling || !e.touches || e.touches.length !== 1) return;
      var dy = e.touches[0].clientY - startY;
      if (dy > 38 && topScrollY() <= 2) {
        $pill.show();
        if (dy >= 84) {
          triggered = true;
          $pill.addClass('is-ready').find('span').text(t('Release to refresh', 'রিফ্রেশ করতে ছেড়ে দিন'));
        } else {
          triggered = false;
          $pill.removeClass('is-ready').find('span').text(t('Pull to refresh…', 'রিফ্রেশ করতে টানুন…'));
        }
      } else if (dy < 0) {
        pulling = false;
        $pill.hide();
      }
    }, { passive: true });

    document.addEventListener('touchend', function () {
      if (pulling && triggered && navigator.onLine) {
        if (navigator.vibrate) {
          try { navigator.vibrate(12); } catch (e) {}
        }
        $pill.find('i').addClass('fa-spin');
        window.location.reload();
      } else {
        $pill.hide().removeClass('is-ready');
      }
      pulling = false;
    }, { passive: true });
  });
})(window, window.jQuery);
