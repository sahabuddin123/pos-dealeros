@extends('layouts.app')
@section('title', __('lang_v1.notification_templates'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">{{ __('lang_v1.notification_templates')}}</h1>
</section>

<!-- Main content -->
<section class="content">
    {!! Form::open(['url' => action([\App\Http\Controllers\NotificationTemplateController::class, 'store']), 'method' => 'post' ]) !!}

    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => __('lang_v1.notifications') . ':'])
                @include('notification_template.partials.tabs', ['templates' => $general_notifications])
            @endcomponent
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => __('lang_v1.customer_notifications') . ':'])
                @include('notification_template.partials.tabs', ['templates' => $customer_notifications])
            @endcomponent
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => __('lang_v1.supplier_notifications') . ':'])
                @include('notification_template.partials.tabs', ['templates' => $supplier_notifications])

                <div class="callout callout-warning">
                    <p>@lang('lang_v1.logo_not_work_in_sms'):</p>
                </div>
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 text-center">
            <button type="submit" class="tw-dw-btn tw-dw-btn-error tw-dw-btn-lg tw-text-white">@lang('messages.save')</button>
        </div>
    </div>
    {!! Form::close() !!}

</section>
<!-- /.content -->
@stop
@section('javascript')
<script type="text/javascript">
    (function() {
        var lastFocusedTextarea = null;
        $(document).on('focus click', '.tab-pane textarea, form textarea', function() {
            lastFocusedTextarea = this;
        });

        function updateTemplatePreview($src) {
            var $pane = $src.closest('.tab-pane');
            var $preview = $pane.find('.js-tpl-preview-text');
            if ($preview.length) {
                var txt = ($src.val() || '').trim();
                $preview.text(txt || '—');
            }
        }

        $(document).on('input change', '.js-tpl-preview-src', function() {
            updateTemplatePreview($(this));
        });

        $(document).on('click', '.js-insert-template-tag', function(e) {
            e.preventDefault();
            var tag = $(this).data('tag');
            if (!tag) return;

            var $container = $(this).closest('.tab-pane, .box-body, form');
            var target = (lastFocusedTextarea && $.contains($container[0], lastFocusedTextarea))
                ? lastFocusedTextarea
                : $container.find('textarea:visible').first()[0];

            if (!target) {
                target = $container.find('textarea').first()[0];
            }
            if (!target) return;

            var start = typeof target.selectionStart === 'number' ? target.selectionStart : target.value.length;
            var end = typeof target.selectionEnd === 'number' ? target.selectionEnd : start;
            var val = target.value || '';
            target.value = val.slice(0, start) + tag + val.slice(end);
            target.focus();
            var pos = start + tag.length;
            if (typeof target.setSelectionRange === 'function') {
                target.setSelectionRange(pos, pos);
            }
            $(target).trigger('input').trigger('change');
            lastFocusedTextarea = target;
        });
    })();
</script>
@endsection