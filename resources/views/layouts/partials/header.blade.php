@inject('request', 'Illuminate\Http\Request')
@php
    $is_rtl = in_array(session()->get('user.language', config('app.locale')), config('constants.langs_rtl'));
    $__profile_media = Auth::user()->media;
    $__user_initials = strtoupper(substr((string) Auth::user()->first_name, 0, 1) . substr((string) Auth::user()->last_name, 0, 1)) ?: 'U';
@endphp
<!-- Floating Airy Glass Header -->
<div class="aura-topbar tw-shrink-0 no-print">
    <div class="tw-w-full tw-flex tw-items-center tw-justify-between tw-gap-4">
        <!-- Left: Sidebar Toggle + Greeting -->
        <div class="tw-flex tw-items-center tw-gap-3 tw-min-w-0">
            <button type="button"
                class="small-view-button lg:tw-hidden aura-glass-btn aura-glass-btn--icon"
                aria-label="Sidebar Menu">
                <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    stroke-width="1.75" stroke="currentColor" fill="none" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 6l16 0" />
                    <path d="M4 12l16 0" />
                    <path d="M4 18l16 0" />
                </svg>
            </button>

            <button type="button"
                class="side-bar-collapse tw-hidden lg:tw-inline-flex aura-glass-btn aura-glass-btn--icon"
                title="Toggle Sidebar" aria-label="Collapse Sidebar">
                <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    stroke-width="1.75" stroke="currentColor" fill="none" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                    <path d="M9 4v16" />
                </svg>
            </button>

            <div class="aura-topbar-greeting tw-hidden sm:tw-block tw-min-w-0">
                <h2 class="tw-truncate">{{ app()->getLocale() === 'bn' ? 'হ্যালো, ' . Auth::user()->first_name : 'Hi, ' . Auth::user()->first_name }}</h2>
                <p class="tw-truncate">{{ app()->getLocale() === 'bn' ? Session::get('business.name', config('app.name', 'Dealer OS')) . '-এ স্বাগতম' : 'Welcome back to ' . Session::get('business.name', config('app.name', 'Dealer OS')) }}</p>
            </div>
            <div class="sm:tw-hidden tw-min-w-0 tw-max-w-[140px]">
                <span class="tw-block tw-text-sm tw-font-bold tw-truncate" style="color: var(--aura-text);">{{ Session::get('business.name', config('app.name', 'Dealer OS')) }}</span>
            </div>
        </div>

        {{-- Showing active package for SaaS Superadmin --}}
        @if(Module::has('Superadmin'))
            <div class="tw-hidden lg:tw-flex">
                @includeIf('superadmin::layouts.partials.active_subscription')
            </div>
        @endif

        {{-- When using superadmin, this button is used to switch users --}}
        @if(!empty(session('previous_user_id')) && !empty(session('previous_username')))
            <a href="{{ route('sign-in-as-user', session('previous_user_id')) }}" class="btn btn-danger btn-sm">
                <i class="fas fa-undo"></i> @lang('lang_v1.back_to_username', ['username' => session('previous_username')])
            </a>
        @endif

        <!-- Right: Frosted Action Pills + Primary POS CTA -->
        <div class="tw-flex tw-flex-nowrap lg:tw-flex-wrap tw-items-center tw-justify-end tw-gap-1.5 lg:tw-gap-2.5">
            @if (Module::has('Essentials'))
                @includeIf('essentials::layouts.partials.header_part')
            @endif

            <!-- Quick Shortcuts Dropdown -->
            <details class="tw-dw-dropdown tw-relative tw-hidden lg:tw-inline-block tw-text-left">
                <summary class="aura-glass-btn aura-glass-btn--icon" title="Quick Actions" aria-label="Quick Actions">
                    <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        stroke-width="1.75" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 5l0 14" />
                        <path d="M5 12l14 0" />
                    </svg>
                </summary>
                <ul class="tw-dw-menu tw-dw-dropdown-content aura-dropdown-panel tw-w-48 tw-absolute {{ $is_rtl ? 'tw-left-0' : 'tw-right-0' }} tw-mt-2 tw-p-2 focus:tw-outline-none"
                    role="menu" tabindex="-1">
                    <div role="none">
                        <a href="{{ route('calendar') }}"
                            class="tw-flex tw-items-center tw-gap-2.5 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-rounded-lg hover:tw-bg-blue-50"
                            style="color: var(--aura-text-secondary);" role="menuitem" tabindex="-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="tw-size-4" viewBox="0 0 24 24" stroke-width="1.75"
                                stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <rect x="4" y="5" width="16" height="16" rx="2" />
                                <line x1="16" y1="3" x2="16" y2="7" />
                                <line x1="8" y1="3" x2="8" y2="7" />
                                <line x1="4" y1="11" x2="20" y2="11" />
                            </svg>
                            @lang('lang_v1.calendar')
                        </a>
                        @if (Module::has('Essentials'))
                            <a href="#"
                                data-href="{{ action([\Modules\Essentials\Http\Controllers\ToDoController::class, 'create']) }}"
                                data-container="#task_modal"
                                class="btn-modal tw-flex tw-items-center tw-gap-2.5 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-rounded-lg hover:tw-bg-blue-50"
                                style="color: var(--aura-text-secondary);" role="menuitem" tabindex="-1">
                                <svg aria-hidden="true" class="tw-size-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 3m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                                    <path d="M9 12l2 2l4 -4" />
                                </svg>
                                @lang('essentials::lang.add_to_do')
                            </a>
                        @endif
                        @if (auth()->user()->hasRole('Admin#' . auth()->user()->business_id))
                            <a href="#" id="start_tour"
                                class="tw-flex tw-items-center tw-gap-2.5 tw-px-3 tw-py-2 tw-text-sm tw-font-medium tw-rounded-lg hover:tw-bg-blue-50"
                                style="color: var(--aura-text-secondary);" role="menuitem" tabindex="-1">
                                <svg aria-hidden="true" class="tw-size-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M12 17l0 .01" />
                                    <path d="M12 13.5a1.5 1.5 0 0 1 1 -1.5a2.6 2.6 0 1 0 -3 -4" />
                                </svg>
                                @lang('lang_v1.application_tour')
                            </a>
                        @endif
                    </div>
                </ul>
            </details>

            <!-- Calculator -->
            <button id="btnCalculator" title="@lang('lang_v1.calculator')" data-content='@include('layouts.partials.calculator')'
                type="button" data-container="body" data-trigger="click" data-html="true" data-placement="bottom"
                class="tw-hidden md:tw-inline-flex aura-glass-btn aura-glass-btn--icon" aria-label="Calculator">
                <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    stroke-width="1.75" stroke="currentColor" fill="none" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 3m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                    <path d="M8 7m0 1a1 1 0 0 1 1 -1h6a1 1 0 0 1 1 1v1a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1 -1z" />
                    <path d="M8 14l0 .01" /><path d="M12 14l0 .01" /><path d="M16 14l0 .01" />
                    <path d="M8 17l0 .01" /><path d="M12 17l0 .01" /><path d="M16 17l0 .01" />
                </svg>
            </button>

            @if (Module::has('Repair'))
                @includeIf('repair::layouts.partials.header')
            @endif

            @can('profit_loss_report.view')
                <button type="button" id="view_todays_profit" title="{{ __('home.todays_profit') }}"
                    data-toggle="tooltip" data-placement="bottom"
                    class="tw-hidden sm:tw-inline-flex aura-glass-btn aura-glass-btn--icon" aria-label="Today's Profit">
                    <svg aria-hidden="true" class="tw-size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        stroke-width="1.75" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                        <path d="M3 6m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                        <path d="M18 12l.01 0" /><path d="M6 12l.01 0" />
                    </svg>
                </button>
            @endcan

            @include('layouts.partials.header-notifications')

            <button type="button" id="pwa_status_btn" title="{{ app()->getLocale() === 'bn' ? 'অফলাইন বিলিং ও সিঙ্ক' : 'Offline Billing & Sync' }}"
                class="js-pwa-status-btn pwa-pill pwa-pill--online aura-glass-btn">
                <span class="pwa-status-dot"></span>
                <span class="js-pwa-status-label">{{ app()->getLocale() === 'bn' ? 'অনলাইন' : 'Online' }}</span>
            </button>

            <button type="button" id="pwa_install_btn" title="{{ app()->getLocale() === 'bn' ? 'অ্যাপ ইনস্টল করুন' : 'Install App' }}"
                class="js-pwa-install-btn tw-hidden aura-glass-btn">
                <i class="fa fa-download" aria-hidden="true"></i>
                <span>{{ app()->getLocale() === 'bn' ? 'অ্যাপ ইনস্টল' : 'Install App' }}</span>
            </button>

            <button type="button" title="{{ app()->getLocale() === 'bn' ? 'লাইট / ডার্ক মোড' : 'Light / Dark Mode' }}"
                class="js-aura-theme-toggle aura-glass-btn aura-glass-btn--icon" aria-label="Toggle Theme">
                <svg aria-hidden="true" class="aura-theme-icon-moon tw-size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                </svg>
                <svg aria-hidden="true" class="aura-theme-icon-sun tw-size-4 tw-hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                </svg>
            </button>

            @include('layouts.partials.topbar-language')

            <!-- Date Pill -->
            <span class="tw-hidden xl:tw-inline-flex aura-glass-btn" style="cursor: default; font-variant-numeric: tabular-nums;">
                <svg aria-hidden="true" class="tw-size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                    <path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" />
                </svg>
                {{ @format_date('now') }}
            </span>

            <!-- Signature Primary Blue CTA (Desktop; Mobile uses Bottom Nav POS FAB) -->
            @if (in_array('pos_sale', $enabled_modules))
                @can('sell.create')
                    <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}"
                        class="aura-primary-cta tw-hidden lg:tw-inline-flex">
                        <svg aria-hidden="true" class="tw-size-4" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        <span>@lang('sale.pos_sale')</span>
                    </a>
                @endcan
            @endif

            <!-- Profile Dropdown -->
            <details class="tw-dw-dropdown tw-relative tw-inline-block tw-text-left">
                <summary data-toggle="popover" class="aura-glass-btn" style="padding: 0 10px 0 6px;">
                    <span class="aura-avatar-circle" style="width: 26px; height: 26px; font-size: 11px;">
                        @if (!empty($__profile_media))
                            <img src="{{ $__profile_media->display_url }}" alt="{{ Auth::User()->first_name }}">
                        @else
                            {{ $__user_initials }}
                        @endif
                    </span>
                    <span class="tw-hidden md:tw-inline aura-profile-name-truncate">{{ Auth::User()->first_name }}</span>
                    <svg aria-hidden="true" class="aura-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M6 9l6 6l6 -6" />
                    </svg>
                </summary>

                <ul class="tw-dw-dropdown-content aura-dropdown-panel tw-p-2 tw-w-52 tw-absolute {{ $is_rtl ? 'tw-left-0' : 'tw-right-0' }} tw-mt-2 tw-origin-top-right focus:tw-outline-none"
                    role="menu" tabindex="-1">
                    <div class="tw-px-3 tw-py-2 tw-mb-1" style="border-bottom: 1px solid var(--aura-divider);" role="none">
                        <p class="aura-subtext-xs tw-m-0" style="color: var(--aura-text-muted);">@lang('lang_v1.signed_in_as')</p>
                        <p class="tw-text-sm tw-font-bold tw-truncate tw-m-0" style="color: var(--aura-text);">
                            {{ Auth::User()->first_name }} {{ Auth::User()->last_name }}
                        </p>
                    </div>
                    <li>
                        <a href="{{ action([\App\Http\Controllers\UserController::class, 'getProfile']) }}"
                            class="tw-flex tw-items-center tw-gap-2" role="menuitem" tabindex="-1">
                            <svg aria-hidden="true" class="tw-size-4" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" />
                            </svg>
                            @lang('lang_v1.profile')
                        </a>
                    </li>
                    <li>
                        <a href="{{ action([\App\Http\Controllers\Auth\LoginController::class, 'logout']) }}"
                            class="tw-flex tw-items-center tw-gap-2" style="color: var(--aura-danger) !important;" role="menuitem" tabindex="-1">
                            <svg aria-hidden="true" class="tw-size-4" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                                <path d="M9 12h12l-3 -3" /><path d="M18 15l3 -3" />
                            </svg>
                            @lang('lang_v1.sign_out')
                        </a>
                    </li>
                </ul>
            </details>
        </div>
    </div>
</div>
