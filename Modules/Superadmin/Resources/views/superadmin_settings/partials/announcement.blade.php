<div class="pos-tab-content">
    <div class="row">
        <div class="col-xs-12">
            <p class="help-block">@lang('superadmin::lang.announcement_help')</p>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                <label>
                    {!! Form::checkbox('enable_announcement', 1, !empty($settings['enable_announcement']), ['class' => 'input-icheck']); !!}
                    {{ __('superadmin::lang.enable_announcement') }}
                </label>
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                <label>
                    {!! Form::checkbox('announcement_dismissible', 1, !empty($settings['announcement_dismissible']), ['class' => 'input-icheck']); !!}
                    {{ __('superadmin::lang.announcement_dismissible') }}
                </label>
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('announcement_show_again', __('superadmin::lang.announcement_show_again') . ':') !!}
                {!! Form::select('announcement_show_again', [
                    'message_change' => __('superadmin::lang.announcement_show_again_message_change'),
                    'every_login' => __('superadmin::lang.announcement_show_again_every_login'),
                ], $settings['announcement_show_again'] ?? 'message_change', ['class' => 'form-control']); !!}
                <p class="help-block">@lang('superadmin::lang.announcement_show_again_help')</p>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('announcement_type', __('superadmin::lang.announcement_type') . ':') !!}
                {!! Form::select('announcement_type', [
                    'info' => __('superadmin::lang.announcement_type_info'),
                    'success' => __('superadmin::lang.announcement_type_success'),
                    'warning' => __('superadmin::lang.announcement_type_warning'),
                    'danger' => __('superadmin::lang.announcement_type_danger'),
                ], $settings['announcement_type'] ?? 'info', ['class' => 'form-control']); !!}
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('announcement_start_date', __('superadmin::lang.announcement_start_date') . ':') !!}
                {!! Form::date('announcement_start_date', $settings['announcement_start_date'] ?? null, ['class' => 'form-control']); !!}
                <p class="help-block">@lang('superadmin::lang.announcement_date_help')</p>
            </div>
        </div>
        <div class="col-xs-4">
            <div class="form-group">
                {!! Form::label('announcement_end_date', __('superadmin::lang.announcement_end_date') . ':') !!}
                {!! Form::date('announcement_end_date', $settings['announcement_end_date'] ?? null, ['class' => 'form-control']); !!}
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-xs-12">
            <div class="form-group">
                {!! Form::label('announcement_message', __('superadmin::lang.announcement_message') . ':') !!}
                {!! Form::textarea('announcement_message', $settings['announcement_message'] ?? '', ['class' => 'form-control', 'id' => 'announcement_message', 'rows' => 4]); !!}
            </div>
        </div>
    </div>
</div>
