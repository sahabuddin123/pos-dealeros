@php
    $announcement = \Modules\Superadmin\Http\Controllers\DataController::getActiveAnnouncement();
    $announcement_icons = [
        'info' => 'fa-bullhorn',
        'success' => 'fa-bullhorn',
        'warning' => 'fa-exclamation-triangle',
        'danger' => 'fa-exclamation-circle',
    ];
@endphp
@if (!empty($announcement))
    <div id="superadmin_announcement" class="sa-announce sa-announce--{{ $announcement['type'] }} no-print"
        role="region" aria-label="@lang('superadmin::lang.announcement')">
        <div class="sa-announce__inner">
            <div class="sa-announce__content">
                <span class="sa-announce__icon" aria-hidden="true">
                    <i class="fas {{ $announcement_icons[$announcement['type']] }}"></i>
                </span>
                <div class="sa-announce__message">{!! cleanHtml($announcement['message']) !!}</div>
            </div>
            @if ($announcement['dismissible'])
                <button type="button" class="sa-announce__close" id="superadmin_announcement_close"
                    aria-label="@lang('messages.close')">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            @endif
        </div>
    </div>

    <style>
        /* Slides down and pushes the page content (grid row 0fr -> 1fr) */
        .sa-announce {
            display: grid;
            grid-template-rows: 0fr;
            flex-shrink: 0;
            width: 100%;
            transition: grid-template-rows 500ms cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            z-index: 30;
        }
        .sa-announce.is-open {
            grid-template-rows: 1fr;
        }
        .sa-announce__inner {
            min-height: 0;
            overflow: hidden;
            position: relative;
        }
        .sa-announce__content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 46px;
            padding: 9px 60px;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.5;
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 350ms ease 150ms, transform 450ms cubic-bezier(0.22, 1, 0.36, 1) 100ms;
        }
        .sa-announce.is-open .sa-announce__content {
            opacity: 1;
            transform: none;
        }
        .sa-announce.is-instant,
        .sa-announce.is-instant .sa-announce__content {
            transition: none;
        }
        .sa-announce__icon {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.18);
            font-size: 13px;
        }
        .sa-announce__message p {
            margin: 0;
        }
        .sa-announce__message p + p {
            margin-top: 2px;
        }
        .sa-announce__message strong,
        .sa-announce__message b {
            font-weight: 700;
        }
        /* Secondary text, e.g. "Trusted by 10,000+ users worldwide" */
        .sa-announce__message {
            text-align: center;
        }
        .sa-announce__message small {
            display: inline-block;
            margin-left: 6px;
            font-size: 12px;
            font-weight: 400;
            opacity: 0.85;
        }
        /* On its own line (after a line break) */
        .sa-announce__message br + small {
            margin-left: 0;
            margin-top: 2px;
        }

        /* Links in the message look like a call-to-action button */
        #superadmin_announcement .sa-announce__message a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0 4px;
            padding: 3px 12px;
            border-radius: 9999px;
            background: #fff;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.12);
            transition: transform 150ms ease, box-shadow 150ms ease;
        }
        #superadmin_announcement .sa-announce__message a::after {
            content: "\2192";
            transition: transform 150ms ease;
        }
        #superadmin_announcement .sa-announce__message a:hover,
        #superadmin_announcement .sa-announce__message a:focus {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
        }
        #superadmin_announcement .sa-announce__message a:hover::after {
            transform: translateX(3px);
        }

        .sa-announce__close {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            padding: 0;
            border: 0;
            border-radius: 9999px;
            background: transparent;
            color: inherit;
            opacity: 0.8;
            cursor: pointer;
            transition: background 150ms ease, opacity 150ms ease;
        }
        /* Fixed icon sizes: some global button/icon styles enlarge them otherwise */
        #superadmin_announcement .sa-announce__close i {
            font-size: 15px;
            line-height: 1;
        }
        #superadmin_announcement .sa-announce__icon i {
            font-size: 13px;
            line-height: 1;
        }
        .sa-announce__close:hover,
        .sa-announce__close:focus {
            opacity: 1;
            background: rgba(255, 255, 255, 0.2);
            outline: none;
        }

        /* Styles */
        .sa-announce--info {
            background: linear-gradient(90deg, #4338ca 0%, #2563eb 50%, #0891b2 100%);
            color: #fff;
        }
        .sa-announce--info .sa-announce__message a { color: #1d4ed8 !important; }

        .sa-announce--success {
            background: linear-gradient(90deg, #047857 0%, #059669 50%, #0d9488 100%);
            color: #fff;
        }
        .sa-announce--success .sa-announce__message a { color: #047857 !important; }

        .sa-announce--danger {
            background: linear-gradient(90deg, #be123c 0%, #e11d48 50%, #db2777 100%);
            color: #fff;
        }
        .sa-announce--danger .sa-announce__message a { color: #be123c !important; }

        .sa-announce--warning {
            background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%);
            color: #422006;
        }
        .sa-announce--warning .sa-announce__icon { background: rgba(66, 32, 6, 0.12); }
        .sa-announce--warning .sa-announce__close:hover,
        .sa-announce--warning .sa-announce__close:focus { background: rgba(66, 32, 6, 0.12); }
        #superadmin_announcement.sa-announce--warning .sa-announce__message a {
            background: #422006;
            color: #fef3c7 !important;
        }

        @media (max-width: 767px) {
            .sa-announce__content {
                justify-content: flex-start;
                padding: 8px 48px 8px 14px;
                font-size: 13px;
            }
            .sa-announce__icon {
                display: none;
            }
            .sa-announce__message {
                text-align: left;
            }
            .sa-announce__close {
                right: 8px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sa-announce,
            .sa-announce__content {
                transition: none !important;
            }
        }

    </style>

    <script type="text/javascript">
        (function () {
            var banner = document.getElementById('superadmin_announcement');
            var key = @json($announcement['key']);
            var prefix = @json($announcement['key_prefix']);
            var dismissible = @json($announcement['dismissible']);
            var seenKey = 'upos_announcement_seen_' + key;

            function storage(type) {
                try { return window[type]; } catch (e) { return null; }
            }
            var local = storage('localStorage');
            var session = storage('sessionStorage');

            // Closed earlier: don't show at all
            if (dismissible && local && local.getItem(key) == '1') {
                banner.parentNode.removeChild(banner);
                return;
            }

            // Slide in only on the first page this session shows the message, then just show it
            // (sliding on every page change would be distracting).
            if (session && session.getItem(seenKey) == '1') {
                banner.classList.add('is-instant', 'is-open');
            } else {
                try { session && session.setItem(seenKey, '1'); } catch (e) {}
                setTimeout(function () {
                    banner.classList.add('is-open');
                }, 400);
            }

            if (dismissible) {
                document.getElementById('superadmin_announcement_close').addEventListener('click', function () {
                    try {
                        // Keep only the current key; remove keys of older messages / earlier logins
                        for (var i = local.length - 1; i >= 0; i--) {
                            var k = local.key(i);
                            if (k && k.indexOf(prefix) === 0 && k !== key) {
                                local.removeItem(k);
                            }
                        }
                        local.setItem(key, '1');
                    } catch (e) {}

                    // Slide up, then remove
                    banner.classList.remove('is-instant', 'is-open');
                    setTimeout(function () {
                        if (banner.parentNode) {
                            banner.parentNode.removeChild(banner);
                        }
                    }, 550);
                });
            }
        })();
    </script>
@endif
