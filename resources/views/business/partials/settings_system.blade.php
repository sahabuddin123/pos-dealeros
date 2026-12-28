<div class="pos-tab-content">
     <div class="row">
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('theme_color', __('lang_v1.theme_color')); !!}
                {!! Form::select('theme_color', $theme_colors,   $business->theme_color, 
                    ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'style' => 'width: 100%;']); !!}
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                @php
                    $page_entries = [25 => 25, 50 => 50, 100 => 100, 200 => 200, 500 => 500, 1000 => 1000, -1 => __('lang_v1.all')];
                @endphp
                {!! Form::label('default_datatable_page_entries', __('lang_v1.default_datatable_page_entries')); !!}
                {!! Form::select('common_settings[default_datatable_page_entries]', $page_entries, !empty($common_settings['default_datatable_page_entries']) ? $common_settings['default_datatable_page_entries'] : 25 , 
                    ['class' => 'form-control select2', 'style' => 'width: 100%;', 'id' => 'default_datatable_page_entries']); !!}
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                  <label>
                    {!! Form::checkbox('enable_tooltip', 1, $business->enable_tooltip , 
                    [ 'class' => 'input-icheck']); !!} {{ __( 'business.show_help_text' ) }}
                  </label>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <h4><i class="fa fa-shield-alt text-primary"></i> {{ app()->getLocale() === 'bn' ? 'লগইন নিরাপত্তা — Cloudflare Turnstile ক্যাপচা' : 'Login Security — Cloudflare Turnstile Captcha' }}</h4>
    <input type="hidden" name="turnstile_settings_present" value="1">
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                    <label>
                        {!! Form::checkbox('enable_turnstile', 1, !empty($turnstile_settings['enable_turnstile']), ['class' => 'input-icheck']) !!}
                        <strong>{{ app()->getLocale() === 'bn' ? 'লগইনে Cloudflare Turnstile চালু করুন' : 'Enable Cloudflare Turnstile on Login' }}</strong>
                    </label>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('cloudflare_turnstile_site_key', 'Turnstile Site Key:') !!}
                {!! Form::text('cloudflare_turnstile_site_key', $turnstile_settings['site_key'] ?? '', ['class' => 'form-control', 'placeholder' => '0x4AAAAAA...']) !!}
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                {!! Form::label('cloudflare_turnstile_secret_key', 'Turnstile Secret Key:') !!}
                {!! Form::password('cloudflare_turnstile_secret_key', ['class' => 'form-control', 'placeholder' => !empty($turnstile_settings['has_secret']) ? '•••••••• (saved — leave blank to keep)' : '0x4AAAAAA...']) !!}
            </div>
        </div>
    </div>
</div>