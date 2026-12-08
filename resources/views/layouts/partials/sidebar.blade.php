<!-- Left side column. contains the logo and sidebar -->
<aside class="side-bar tw-relative tw-hidden tw-h-full tw-w-64 xl:tw-w-64 lg:tw-flex lg:tw-flex-col tw-shrink-0">

    <!-- Brand Header -->
    <a href="{{ route('home') }}" class="aura-sidebar-brand tw-shrink-0">
        <span class="tw-flex tw-items-center tw-gap-2.5 tw-min-w-0">
            <span class="aura-brand-mark">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M17 17h-11v-14h-2" />
                    <path d="M6 5l14 1l-1 7h-13" />
                </svg>
            </span>
            <span class="aura-brand-name side-bar-heading tw-truncate">
                {{ Session::get('business.name', config('app.name', 'Dealer OS')) }}
            </span>
        </span>
        <span class="aura-brand-dot" title="Online"></span>
    </a>

    <!-- Sidebar Search -->
    <div class="aura-sidebar-search-wrap tw-shrink-0">
        <div class="aura-sidebar-search">
            <svg class="tw-size-4 tw-shrink-0" style="color: var(--aura-text-muted);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                <path d="M21 21l-6 -6"/>
            </svg>
            <input type="text" id="sidebar-search" placeholder="Search..."
                class="tw-grow tw-min-w-0 !tw-bg-transparent !tw-outline-none !tw-border-none !tw-shadow-none !tw-p-0"
                autocomplete="off" />
            <span class="aura-kbd-badge">⌘K</span>
            <button id="sidebar-search-clear" type="button" aria-label="Clear search"
                class="tw-hidden tw-shrink-0 tw-text-gray-400 hover:tw-text-gray-600 tw-transition-colors tw-duration-200">
                <svg class="aura-icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M18 6l-12 12"/>
                    <path d="M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Sidebar Menu -->
    {!! Menu::render('admin-sidebar-menu', 'adminltecustom') !!}

    <!-- No results message -->
    <p id="sidebar-no-results" class="tw-hidden tw-px-4 tw-py-3 tw-text-xs tw-text-center" style="color: var(--aura-text-muted);">
        No menu items found.
    </p>

    <!-- Bottom Utilities & Profile Card (Matching Reference Sidebar Footer) -->
    <div class="aura-sidebar-footer">
        @can('business_settings.access')
            <a href="{{ action([\App\Http\Controllers\BusinessController::class, 'getBusinessSettings']) }}" class="aura-sidebar-util-row">
                <span class="tw-flex tw-items-center tw-gap-2.5">
                    <svg class="tw-size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                        <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                    </svg>
                    <span>@lang('business.settings')</span>
                </span>
            </a>
        @endcan

        <div class="aura-sidebar-util-row" id="aura-dark-mode-row" role="button" tabindex="0" aria-label="Toggle Dark Mode">
            <span class="tw-flex tw-items-center tw-gap-2.5">
                <svg class="tw-size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                </svg>
                <span>Dark Mode</span>
            </span>
            <button type="button" id="aura-dark-mode-toggle" class="aura-switch" aria-label="Dark Mode Switch"></button>
        </div>

        @auth
            @php
                $__sb_user = Auth::user();
                $__sb_media = $__sb_user->media;
                $__sb_initials = strtoupper(substr((string) $__sb_user->first_name, 0, 1) . substr((string) $__sb_user->last_name, 0, 1)) ?: 'U';
            @endphp
            <a href="{{ action([\App\Http\Controllers\UserController::class, 'getProfile']) }}" class="aura-sidebar-profile">
                <span class="aura-avatar-circle">
                    @if (!empty($__sb_media))
                        <img src="{{ $__sb_media->display_url }}" alt="{{ $__sb_user->first_name }}" />
                    @else
                        {{ $__sb_initials }}
                    @endif
                </span>
                <span class="tw-min-w-0 tw-flex-1">
                    <span class="tw-block tw-text-xs tw-font-bold tw-truncate" style="color: var(--aura-text);">
                        {{ $__sb_user->first_name }} {{ $__sb_user->last_name }}
                    </span>
                    <span class="tw-block aura-subtext-xs tw-truncate" style="color: var(--aura-text-muted);">
                        {{ $__sb_user->email ?: $__sb_user->username }}
                    </span>
                </span>
                <svg class="tw-size-4 tw-shrink-0" style="color: var(--aura-text-muted);" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 6l6 6l-6 6" />
                </svg>
            </a>
        @endauth
    </div>
</aside>

<script>
    (function () {
        function toggleAuraDarkMode() {
            var isDark = document.documentElement.classList.toggle('aura-dark');
            localStorage.setItem('aura_theme_mode', isDark ? 'dark' : 'light');
        }
        var row = document.getElementById('aura-dark-mode-row');
        if (row) {
            row.addEventListener('click', function (e) {
                e.preventDefault();
                toggleAuraDarkMode();
            });
            row.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleAuraDarkMode();
                }
            });
        }
        document.addEventListener('keydown', function (e) {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                var input = document.getElementById('sidebar-search');
                if (input) {
                    e.preventDefault();
                    input.focus();
                    input.select();
                }
            }
        });
    })();
</script>
