<div class="modal fade" id="pwaOfflineQueueModal" tabindex="-1" role="dialog" aria-labelledby="pwaOfflineQueueTitle">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="pwaOfflineQueueTitle">
          <i class="fa fa-cloud-upload-alt text-primary"></i>
          {{ app()->getLocale() === 'bn' ? 'অফলাইন ইআরপি, আয়-ব্যয় ও সিঙ্ক কিউ' : 'Offline ERP, Income/Expense & Sync Queue' }}
        </h4>
      </div>
      <div class="modal-body">
        <div class="tw-flex tw-items-center tw-justify-between tw-gap-3 tw-flex-wrap tw-mb-3 tw-p-3 tw-rounded-xl" style="background: rgba(241, 245, 249, 0.75); border: 1px solid #e2e8f0;">
          <div id="pwa_catalog_sync_info"></div>
          <div class="tw-flex tw-items-center tw-gap-2 tw-flex-wrap">
            <button type="button" id="pwa_toggle_quick_income_btn" class="btn btn-success btn-sm">
              <i class="fa fa-plus-circle"></i> {{ app()->getLocale() === 'bn' ? 'আয় যোগ করুন' : '+ Quick Income' }}
            </button>
            <button type="button" id="pwa_toggle_quick_expense_btn" class="btn btn-warning btn-sm">
              <i class="fa fa-minus-circle"></i> {{ app()->getLocale() === 'bn' ? 'খরচ যোগ করুন' : '+ Quick Expense' }}
            </button>
            <button type="button" id="pwa_refresh_catalog_btn" class="btn btn-default btn-sm">
              <i class="fa fa-database"></i> {{ app()->getLocale() === 'bn' ? 'ডেটা সিঙ্ক' : 'Refresh Offline Data' }}
            </button>
            <button type="button" id="pwa_sync_all_btn" class="btn btn-primary btn-sm">
              <i class="fa fa-sync"></i> {{ app()->getLocale() === 'bn' ? 'সবগুলো সিঙ্ক করুন' : 'Sync All Pending' }}
            </button>
          </div>
        </div>

        {{-- Quick Offline Income Panel --}}
        <div id="pwa_quick_income_panel" class="tw-hidden tw-mb-3 tw-p-3 tw-rounded-xl" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
          <div class="tw-flex tw-items-center tw-justify-between tw-mb-2">
            <strong class="text-success"><i class="fa fa-arrow-down"></i> {{ app()->getLocale() === 'bn' ? 'দ্রুত আয় / জমা (অফলাইন ও অনলাইন)' : 'Quick Income / Deposit (Works Offline & Online)' }}</strong>
            <button type="button" class="btn btn-xs btn-default js-pwa-close-quick-panel">&times;</button>
          </div>
          <form id="pwa_quick_income_form">
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'আয়ের ধরন' : 'Income Type' }}</label>
                  <select name="income_mode" id="pwa_qi_mode" class="form-control input-sm">
                    <option value="account_deposit">{{ app()->getLocale() === 'bn' ? 'অ্যাকাউন্টে জমা (Deposit)' : 'Account Deposit' }}</option>
                    <option value="customer_payment">{{ app()->getLocale() === 'bn' ? 'ক্রেতার বকেয়া আদায় (Due Receive)' : 'Customer Due Payment' }}</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-4 js-pwa-qi-account-wrap">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'জমা অ্যাকাউন্ট*' : 'Deposit To Account*' }}</label>
                  <select name="account_id" id="pwa_qi_account_id" class="form-control input-sm"></select>
                </div>
              </div>
              <div class="col-sm-4 js-pwa-qi-customer-wrap tw-hidden">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'ক্রেতা*' : 'Customer*' }}</label>
                  <select name="contact_id" id="pwa_qi_contact_id" class="form-control input-sm"></select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'পরিমাণ*' : 'Amount*' }}</label>
                  <input type="number" step="any" min="0.01" name="amount" id="pwa_qi_amount" class="form-control input-sm" required placeholder="0.00">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'পদ্ধতি' : 'Method' }}</label>
                  <select name="method" id="pwa_qi_method" class="form-control input-sm">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="card">Card</option>
                    <option value="other">Other</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-8">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'নোট / বিবরণ' : 'Note / Description' }}</label>
                  <input type="text" name="note" id="pwa_qi_note" class="form-control input-sm" placeholder="{{ app()->getLocale() === 'bn' ? 'আয়ের বিবরণ লিখুন...' : 'Income description...' }}">
                </div>
              </div>
            </div>
            <div class="text-right">
              <button type="submit" class="btn btn-success btn-sm">
                <i class="fa fa-check"></i> {{ app()->getLocale() === 'bn' ? 'আয় সংরক্ষণ করুন' : 'Save Income' }}
              </button>
            </div>
          </form>
        </div>

        {{-- Quick Offline Expense Panel --}}
        <div id="pwa_quick_expense_panel" class="tw-hidden tw-mb-3 tw-p-3 tw-rounded-xl" style="background: #fffbeb; border: 1px solid #fde68a;">
          <div class="tw-flex tw-items-center tw-justify-between tw-mb-2">
            <strong class="text-warning"><i class="fa fa-arrow-up"></i> {{ app()->getLocale() === 'bn' ? 'দ্রুত খরচ (অফলাইন ও অনলাইন)' : 'Quick Expense (Works Offline & Online)' }}</strong>
            <button type="button" class="btn btn-xs btn-default js-pwa-close-quick-panel">&times;</button>
          </div>
          <form id="pwa_quick_expense_form">
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'লোকেশন*' : 'Location*' }}</label>
                  <select name="location_id" id="pwa_qe_location_id" class="form-control input-sm" required></select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'খরচের ক্যাটাগরি' : 'Expense Category' }}</label>
                  <select name="expense_category_id" id="pwa_qe_category_id" class="form-control input-sm"></select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'মোট খরচ*' : 'Total Amount*' }}</label>
                  <input type="number" step="any" min="0.01" name="final_total" id="pwa_qe_amount" class="form-control input-sm" required placeholder="0.00">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'পরিশোধের মাধ্যম' : 'Payment Method' }}</label>
                  <select name="payment[0][method]" id="pwa_qe_method" class="form-control input-sm">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="card">Card</option>
                    <option value="other">Other</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'অ্যাকাউন্ট' : 'Account' }}</label>
                  <select name="payment[0][account_id]" id="pwa_qe_account_id" class="form-control input-sm"></select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>{{ app()->getLocale() === 'bn' ? 'খরচের বিবরণ' : 'Expense Note' }}</label>
                  <input type="text" name="additional_notes" id="pwa_qe_note" class="form-control input-sm" placeholder="{{ app()->getLocale() === 'bn' ? 'খরচের বিবরণ...' : 'Expense details...' }}">
                </div>
              </div>
            </div>
            <div class="text-right">
              <button type="submit" class="btn btn-warning btn-sm">
                <i class="fa fa-check"></i> {{ app()->getLocale() === 'bn' ? 'খরচ সংরক্ষণ করুন' : 'Save Expense' }}
              </button>
            </div>
          </form>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>{{ app()->getLocale() === 'bn' ? 'ধরন' : 'Type' }}</th>
                <th>{{ app()->getLocale() === 'bn' ? 'রেফারেন্স নং' : 'Ref No.' }}</th>
                <th>{{ app()->getLocale() === 'bn' ? 'পার্টি / অ্যাকাউন্ট' : 'Party / Account' }}</th>
                <th class="text-right">{{ app()->getLocale() === 'bn' ? 'মোট' : 'Total' }}</th>
                <th>{{ app()->getLocale() === 'bn' ? 'অবস্থা' : 'Status' }}</th>
                <th class="text-right">{{ app()->getLocale() === 'bn' ? 'অ্যাকশন' : 'Action' }}</th>
              </tr>
            </thead>
            <tbody id="pwa_pending_invoices_tbody"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
      </div>
    </div>
  </div>
</div>
