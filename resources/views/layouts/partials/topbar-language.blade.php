@php
    $all_langs = config('constants.langs', []);
    $active_lang = session()->get('user.language', config('app.locale', 'en'));
    if (! array_key_exists($active_lang, $all_langs)) {
        $active_lang = 'en';
    }
    $is_rtl_dir = in_array($active_lang, config('constants.langs_rtl', []));
    $ordered_langs = [];
    foreach (['en', 'bn'] as $priority_key) {
        if (isset($all_langs[$priority_key])) {
            $ordered_langs[$priority_key] = $all_langs[$priority_key];
        }
    }
    foreach ($all_langs as $k => $v) {
        if (! isset($ordered_langs[$k])) {
            $ordered_langs[$k] = $v;
        }
    }
    $pos_mode = ! empty($is_pos_header);
@endphp

<form method="POST" action="{{ route('user.switchLanguage') }}" class="tw-m-0 tw-p-0 tw-inline-block">
    @csrf
    <input type="hidden" name="language" value="{{ $active_lang }}">
    <details class="tw-dw-dropdown tw-relative tw-inline-block tw-text-left">
        <summary
            class="{{ $pos_mode ? 'tw-shadow-[rgba(17,_17,_26,_0.1)_0px_0px_16px] tw-bg-white hover:tw-bg-white/60 tw-cursor-pointer tw-border-2 tw-flex tw-items-center tw-justify-center tw-gap-1.5 tw-rounded-md tw-px-2.5 tw-h-10 tw-text-gray-600 active:tw-scale-95 tw-transition-transform' : 'aura-glass-btn' }}"
            style="list-style: none;"
            title="@lang('business.language'): {{ $all_langs[$active_lang]['full_name'] ?? 'English' }}"
            aria-label="@lang('business.language')">
            <svg aria-hidden="true" class="tw-size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                stroke-width="1.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                <path d="M3.6 9h16.8" />
                <path d="M3.6 15h16.8" />
                <path d="M11.5 3a17 17 0 0 0 0 18" />
                <path d="M12.5 3a17 17 0 0 1 0 18" />
            </svg>
            <span class="tw-text-xs tw-font-bold tw-uppercase">{{ $active_lang === 'bn' ? 'বাংলা' : strtoupper($active_lang) }}</span>
            <svg aria-hidden="true" class="aura-icon-sm tw-hidden sm:tw-inline" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M6 9l6 6l6 -6" />
            </svg>
        </summary>

        <ul class="tw-dw-dropdown-content aura-dropdown-panel tw-p-2 tw-w-52 tw-absolute {{ $is_rtl_dir ? 'tw-left-0' : 'tw-right-0' }} tw-mt-2 focus:tw-outline-none"
            style="max-height: 320px; overflow-y: auto; background: #ffffff; z-index: 1050; border-radius: 14px; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14);"
            role="menu">
            <li class="tw-px-2.5 tw-py-1.5 tw-mb-1 tw-list-none" style="border-bottom: 1px solid #e2e8f0;" role="presentation">
                <span class="tw-text-xs tw-font-semibold tw-uppercase tw-tracking-wider" style="color: #64748b;">
                    @lang('business.language')
                </span>
            </li>
            @foreach ($ordered_langs as $key => $val)
                @php $is_current = ($active_lang === $key); @endphp
                <li class="tw-list-none tw-m-0 tw-p-0" role="none">
                    <button type="button" role="menuitem"
                        onclick="var f = this.closest('form'); f.querySelector('input[name=language]').value = '{{ $key }}'; f.submit();"
                        class="tw-w-full tw-flex tw-items-center tw-justify-between tw-gap-2 tw-px-3 tw-py-2 tw-text-sm tw-rounded-lg tw-border-0 tw-cursor-pointer tw-text-left {{ $is_current ? 'tw-font-semibold' : 'tw-font-medium hover:tw-bg-slate-100' }}"
                        style="color: {{ $is_current ? '#1d4ed8' : '#334155' }}; background-color: {{ $is_current ? '#eff6ff' : 'transparent' }};">
                        <span class="tw-truncate">{{ $val['full_name'] }}</span>
                        @if ($is_current)
                            <svg aria-hidden="true" class="tw-size-4 tw-shrink-0" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                        @endif
                    </button>
                </li>
            @endforeach
        </ul>
    </details>
</form>
