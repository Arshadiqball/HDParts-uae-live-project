@extends('admin.template.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop

@section('content')
    <div class="card mb-5">
        @if ( GetUserPermissions("masters_create") )
        <div class="card-header">
            <a href="{{ url('admin/product_measurement/create') }}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Product Measurement</a>
            <a href="{{ url('admin/product_measurement/sort') }}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-arrow-up-wide-short"></i> Sort</a>
        </div>
        @endif
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-condensed table-striped" id="example2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Measurement Name</th>
                            <th>Measurement Name (AR)</th>
                            <th>Is Active</th>
                            <th>Created Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($measurements as $measurement)
                            <?php $i++; ?>
                            <tr>
                                <td>{{ $i }}</td>
                                <td>
                                    <a href="#" class="yellow-text">{{ $measurement->name }}</a>
                                </td>
                                 <td>
                                    <a href="#" class="yellow-text">{{ $measurement->name_arabic }}</a>
                                </td>
                                <td>
                                    <label class="switch s-icons s-outline  s-outline-warning mt-2 mb-2 mr-2">
                                        <input type="checkbox" class="change_status" data-id="{{ $measurement->id }}"
                                            data-url="{{ url('admin/product_measurement/change_status') }}"
                                            @if ($measurement->active) checked @endif>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>{{ get_date_in_timezone($measurement->created_at, config('global.datetime_format')) }}</td>
                                <td class="text-center">
                                    <div class="dropdown custom-dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="flaticon-dot-three"></i>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                            @if ( GetUserPermissions("masters_edit") )
                                            <a class="dropdown-item"
                                                href="{{ url('admin/product_measurement/edit/' . $measurement->id) }}"><i
                                                    class="flaticon-pencil-1"></i> Edit</a>
                                                    @endif
                                                    @if ( GetUserPermissions("masters_delete") )
                                            <a class="dropdown-item" data-role="unlink"
                                                data-message="Do you want to remove this measurement?"
                                                href="{{ url('admin/product_measurement/delete/' . $measurement->id) }}"><i
                                                    class="flaticon-delete-1"></i> Delete</a>
                                                    @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('script')
    <script src="{{ asset('') }}admin-assets/plugins/table/datatable/datatables.js"></script>
    <script>
        $('#example2').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
@stop
