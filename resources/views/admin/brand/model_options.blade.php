@extends("admin.template.layout")

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop

@section('content')
<div class="card mb-3">
    <div class="card-header">
        <span id="subtitle">Create Model Option</span> - {{ $datamain['brand_name'] }} > {{ $datamain['model_name'] }}
        <a href="{{url('admin/brand_models/'.$datamain['brand_id'])}}" class="btn btn-sm btn-secondary float-right">
            <i class="fa fa-arrow-left"></i> Back to Models
        </a>
    </div>

    <div class="card-body">
        <form action="{{ url('/admin/model_option_save') }}" method="post" id="admin-form">
            @csrf
            <div class="row">
                <div class="col-sm-6 col-md-6">
                    <select name="model_id" class="form-control" id="model_id">
                        <option value="{{ $datamain['model_id'] }}">{{ $datamain['model_name'] }}</option>
                    </select>
                </div>
            </div>
            <br/>
            <div class="row">
                <div class="col-sm-6 col-md-6">
                    <input type="text" name="option_name" id="option_name" class="form-control" placeholder="Option Name" required>
                </div>
                <div class="col-sm-6 col-md-6">
                    <input type="text" name="option_name_ar" id="option_name_ar" class="form-control text-end" dir="rtl" placeholder="Option Name (Arabic)" required>
                </div>
            </div>
            <br/>
            <div class="row">
                <input type="hidden" name="option_id" value="0" id="option_id">
                <div class="col-sm-6 col-md-6">
                    <input type="submit" name="Save" value="Save" class="btn btn-warning mb-2 mr-2 btn-rounded">
                    <button type="button" id="reset-form" class="btn btn-secondary mb-2 mr-2 btn-rounded">Reset</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mb-5">
    <div class="card-body">
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Brand Name</th>
                    <th>Model Name</th>
                    <th>Option Name</th>
                    <th>Option Name (Arabic)</th>
                    <th>Action</th>
                </tr>
            </thead>
            @if (count($list) > 0)
            <tbody>
                <?php $i = 0; ?>
                @foreach ($list as $item)
                    <?php $i++; ?>
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ $item->brand_name }}</td>
                        <td>{{ $item->model_name }}</td>
                        <td>{{ $item->option_name }}</td>
                        <td>{{ $item->option_name_ar }}</td>
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    <a class="dropdown-item edit_option" href="#" optionid="{{ $item->option_id }}">
                                        <i class="flaticon-pencil-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item" data-role="unlink"
                                        data-message="Do you want to remove this option?"
                                        href="{{ url('admin/model_options/delete/' . $item->option_id) }}">
                                        <i class="flaticon-delete-1"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            @else
            <tbody>
                <tr>
                    <td colspan="6" align="center" class="p-0">
                        <div class="alert alert-warning mt-2">
                            <p class="mb-0">No options found for this model</p>
                        </div>
                    </td>
                </tr>
            </tbody>
            @endif
        </table>
    </div>

    <div class="col-sm-12 col-md-12 pull-right">
        <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
            {!! $list->links('admin.template.pagination') !!}
        </div>
    </div>
</div>

@stop

@section('script')
    <script src="{{ asset('') }}admin-assets/plugins/table/datatable/datatables.js"></script>
    <script>
        $('#example2').DataTable({
            "paging": false,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
    <script>
        App.initFormView();

        // Reset form
        $('#reset-form').on('click', function() {
            $('#option_id').val('0');
            $('#option_name').val('');
            $('#option_name_ar').val('');
            $('#subtitle').html('Create Model Option');
            $('#admin-form').find('input[type="submit"]').val('Save');
        });

        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            $('.invalid-feedback').remove();
            var formData = new FormData(this);

            App.loading(true);
            $form.find('input[type="submit"]')
                .val('Saving')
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
                                    scrollTop: (error.offset().top - 100),
                                }, 500);
                            });
                        } else {
                            var m = res['message'];
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message']);
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    }

                    $form.find('input[type="submit"]')
                        .val('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('input[type="submit"]')
                        .val('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });

        $('.edit_option').on('click', function() {
            var id = $(this).attr('optionid');
            $.ajax({
                type: "get",
                enctype: 'multipart/form-data',
                url: "{{ url('admin/model_options_edit/')}}/"+id,
                data: {},
                dataType: 'json',
                success: function(res) {
                    $.each(res, function(index) {
                        $('#option_name').val(res[index].option_name);
                        $('#option_name_ar').val(res[index].option_name_ar);
                        $('#option_id').val(res[index].option_id);
                        $('#subtitle').html('Edit Model Option');
                        $('#admin-form').find('input[type="submit"]').val('Update');
                    });
                }
            })
        });
    </script>
@stop