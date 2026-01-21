@extends('admin.template.layout')

@section('header')
    <style>
        .form-control {
            margin-bottom: 10px;
        }
    </style>
@stop

@section('content')
    <form action="{{ url('admin/product_manufacturer/save') }}" method="POST" id="createManufacturer">
        @csrf
        <input type="hidden" name="id" value="{{ $id }}">

        <div class="card mb-5">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="mb-4">{{ $mode == 'create' ? 'Create' : 'Edit' }} Product Manufacturer</h5>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Manufacturer Name <b class="text-danger">*</b></label>
                        <input type="text" name="name" class="form-control jqv-input"
                            placeholder="Enter manufacturer name"
                            value="{{ $name }}"
                            data-jqv-required="true"
                            data-parsley-required-message="Manufacturer name is required">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Manufacturer Name (Arabic) <b class="text-danger">*</b></label>
                        <input type="text" name="name_ar" required class="form-control jqv-input text-end" dir="rtl"
                            placeholder="أدخل اسم الشركة المصنعة بالعربية"
                            value="{{ $name_ar ?? '' }}"
                            data-jqv-required="true"
                            data-parsley-required-message="Manufacturer name in Arabic is required">
                    </div>

                    <div class="col-md-6 form-group d-none">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" class="form-control"
                            placeholder="Enter sort order"
                            value="{{ $sort_order }}"
                            min="0">
                    </div>

                    <div class="col-md-12 form-group d-none">
                        <label>Description</label>
                        <textarea name="description" class="form-control"
                            rows="4"
                            placeholder="Enter description">{{ $description }}</textarea>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Status</label>
                        <select name="active" class="form-control">
                            <option value="1" {{ $active == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $active == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="fa fa-save"></i> {{ $mode == 'create' ? 'Create' : 'Update' }}
                        </button>
                        <a href="{{ url('admin/product_manufacturer') }}" class="btn btn-secondary mt-3">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('script')
    <script>
        App.initFormView();

        $('body').off('submit', '#createManufacturer');
        $('body').on('submit', '#createManufacturer', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);
            $(".invalid-feedback").remove();
            $form.find('.is-invalid').removeClass('is-invalid');

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            $.ajax({
                type: 'POST',
                url: $form.attr('action'),
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(res) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);

                    if (res['status'] == '1') {
                        App.alert(res['message'], 'Success!');
                        setTimeout(function() {
                            window.location.href = "{{ url('admin/product_manufacturer') }}";
                        }, 1500);
                    } else {
                        if (res['errors']) {
                            $.each(res['errors'], function(key, value) {
                                $form.find('[name="' + key + '"]').addClass('is-invalid');
                                $('<div class="invalid-feedback" style="display: block;">' + value + '</div>')
                                    .insertAfter($form.find('[name="' + key + '"]'));
                            });
                        }
                        App.alert(res['message'] || 'Something went wrong', 'Oops!');
                    }
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });
    </script>
@stop
