@extends('admin.template.layout')

@section('content')
    <div class="card mb-5">
        <div class="card-body">
            
            <form method="post" id="admin-form" action="{{ url('admin/brand') }}" enctype="multipart/form-data" data-parsley-validate="true">
                    <input type="hidden" name="id" value="{{ $id }}">
                    @csrf()
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Make Name<b class="text-danger">*</b></label>
                                <input type="text" name="name" class="form-control" required
                                    data-parsley-required-message="Enter Make Name" value="{{ $name }}">
                            </div>
                        </div>
                          <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Make Name (Arabic)<b class="text-danger">*</b></label>
                                <input type="text" name="name_ar" class="form-control text-end" dir="rtl"
                                    data-parsley-required-message="أدخل اسم العلامة التجارية بالعربية"
                                    value="{{ $name_ar ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Slug<b class="text-danger">*</b></label>
                                <input type="text" name="slug" class="form-control" required
                                    data-parsley-required-message="Enter Slug" value="{{ $slug }}">
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Make Logo</label>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                @if($mode == 'edit' && !empty($logo))
                                    <div class="mt-2">
                                        <img src="{{ $logo }}" alt="Current Logo" style="max-width: 100px; height: auto;">
                                        <p class="small text-muted">Current Logo</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control">
                                    <option <?= $active == 1 ? 'selected' : '' ?> value="1">Active</option>
                                    <option <?= $active == 0 ? 'selected' : '' ?> value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                    
                    
                    

                    
                    
            </form>

            <div class="col-xs-12 col-sm-6">

            </div>
        </div>
    </div>
@stop
@section('script')
    <script>
        App.initFormView();
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                timeout: 600000,
                success: function(res) {
                    App.loading(false);

                    if (res['status'] == 0) {
                        if (typeof res['errors'] !== 'undefined') {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function(e_field, e_message) {
                                if (e_message != '') {
                                    $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                                    $('<div class="invalid-feedback">' + e_message + '</div>')
                                        .insertAfter($('[name="' + e_field + '"]').eq(0));
                                    if (error_index == 0) {
                                        error_def.resolve();
                                    }
                                    error_index++;
                                }
                            });
                            error_def.done(function() {
                                var error = $form.find('.is-invalid').eq(0);
                                $('html, body').animate({
                                    scrollTop: (error.offset().top - 100)
                                }, 500);
                            });
                        } else {
                            $form.prepend('<div class="alert alert-warning">' + res['message'] + '</div>');
                        }
                    } else {
                        App.alert(res['message'], 'Success');
                        setTimeout(function() {
                            window.location.href = "{{ url('admin/brand') }}";
                        }, 1500);

                    }

                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]').text('Submit').attr('disabled', false);
                    App.alert('Something went wrong, please try again.', 'Sorry!');
                },
                complete: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]').text('Submit').attr('disabled', false);
                }
            });
        });
    </script>
@stop
