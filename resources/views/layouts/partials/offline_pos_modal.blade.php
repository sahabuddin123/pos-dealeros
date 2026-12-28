<div class="modal fade" id="pwaOfflineQueueModal" tabindex="-1" role="dialog" aria-labelledby="pwaOfflineQueueTitle">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="pwaOfflineQueueTitle">
          <i class="fa fa-cloud-upload-alt text-primary"></i>
          {{ app()->getLocale() === 'bn' ? 'অফলাইন বিলিং ও সিঙ্ক কিউ' : 'Offline Billing & Sync Queue' }}
        </h4>
      </div>
      <div class="modal-body">
        <div class="tw-flex tw-items-center tw-justify-between tw-gap-3 tw-flex-wrap tw-mb-3 tw-p-3 tw-rounded-xl" style="background: rgba(241, 245, 249, 0.75); border: 1px solid #e2e8f0;">
          <div id="pwa_catalog_sync_info"></div>
          <div class="tw-flex tw-items-center tw-gap-2">
            <button type="button" id="pwa_refresh_catalog_btn" class="btn btn-default btn-sm">
              <i class="fa fa-database"></i> {{ app()->getLocale() === 'bn' ? 'ক্যাটালগ সিঙ্ক' : 'Refresh Offline Data' }}
            </button>
            <button type="button" id="pwa_sync_all_btn" class="btn btn-primary btn-sm">
              <i class="fa fa-sync"></i> {{ app()->getLocale() === 'bn' ? 'সবগুলো সিঙ্ক করুন' : 'Sync All Pending' }}
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>{{ app()->getLocale() === 'bn' ? 'রেফারেন্স নং' : 'Ref No.' }}</th>
                <th>{{ app()->getLocale() === 'bn' ? 'ক্রেতা' : 'Customer' }}</th>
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
