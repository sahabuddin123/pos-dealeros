@php
    $all_notifications = auth()->user()->notifications;
    $unread_notifications = $all_notifications->where('read_at', null);
    $total_unread = count($unread_notifications);
    $is_rtl = in_array(session()->get('user.language', config('app.locale')), config('constants.langs_rtl'));
    $is_bn_notif = app()->getLocale() === 'bn';
@endphp
<!-- Notifications: style can be found in dropdown.less -->
<li class="dropdown notifications-menu tw-list-none">
    <a type="button"
        class="dropdown-toggle load_notifications aura-glass-btn aura-glass-btn--icon tw-relative"
        data-toggle="dropdown" id="show_unread_notifications" data-loaded="false" title="{{ $is_bn_notif ? 'নোটিফিকেশন' : 'Notifications' }}" aria-label="Notifications">
        <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.75"
            stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
            <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
        </svg>
        <span class="label label-warning notifications_count {{ empty($total_unread) ? 'hide' : '' }}" style="position:absolute;top:-3px;right:-3px;padding:2px 5px !important;font-size:10px !important;border-radius:999px;">@if (!empty($total_unread)){{$total_unread}}@endif</span>
    </a>
    <ul class="dropdown-menu aura-dropdown-panel !tw-p-0 !tw-w-80 tw-absolute {{ $is_rtl ? '!tw-left-0' : '!tw-right-0' }} !tw-z-10 !tw-mt-2 !tw-origin-top-right !tw-rounded-xl !tw-shadow-lg !focus:tw-outline-none" style="{{ $is_rtl ? 'right: auto !important;' : 'left: auto !important;' }} min-width: 300px; max-height: 75vh; overflow-y: auto; overflow-x: hidden;">
        <li class="tw-flex tw-items-center tw-justify-between tw-px-3.5 tw-py-2.5" style="border-bottom: 1px solid var(--aura-divider);">
            <span class="tw-flex tw-items-center tw-gap-2 tw-text-sm tw-font-bold" style="color: var(--aura-text);">
                <span>{{ $is_bn_notif ? 'নোটিফিকেশন' : 'Notifications' }}</span>
                <span class="badge" style="background: var(--aura-primary-soft); color: var(--aura-primary); font-size: 11px;">{{ $total_unread }}</span>
            </span>
            <button type="button" class="js-close-notifications-btn tw-border-0 tw-bg-transparent tw-text-base tw-leading-none tw-px-1.5 tw-py-0.5 tw-rounded" style="color: var(--aura-text-muted);" aria-label="Close">&times;</button>
        </li>
        <li>
            <ul class="menu tw-p-2" id="notifications_list" style="list-style: none; margin: 0;">
                <li class="text-center no-notification notification-li tw-py-5 tw-text-xs" style="color: var(--aura-text-muted);">
                    {{ $is_bn_notif ? 'কোনো নোটিফিকেশন নেই' : __('lang_v1.no_notifications_found') }}
                </li>
            </ul>
        </li>

        @if (count($all_notifications) > 10)
            <li class="footer load_more_li tw-text-center tw-py-2" style="border-top: 1px solid var(--aura-divider);">
                <a href="#" class="load_more_notifications tw-text-xs tw-font-semibold">@lang('lang_v1.load_more')</a>
            </li>
        @endif
        <li class="tw-text-center tw-py-2" style="border-top: 1px solid var(--aura-divider);">
            <a href="{{ route('mobile.notifications') }}" class="tw-text-xs tw-font-bold" style="color: var(--aura-primary);">
                {{ $is_bn_notif ? 'সব নোটিফিকেশন ও সতর্কতা দেখুন' : 'View All Alerts & Expiry' }}
            </a>
        </li>
    </ul>
</li>

<input type="hidden" id="notification_page" value="1">
