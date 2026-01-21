@extends("admin.template.layout")

@section("header")
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop


@section("content")
<div class="card mb-5">
    @if ( GetUserPermissions("masters_create") )
    <div class="card-header"><a href="{{url('admin/brand/create')}}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Make</a></div>
     @endif
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                <th>#</th>
                <th>Logo</th>
                <th>Name</th>
                <th>Name (AR)</th>
                <th>Slug</th>
                <th>Total Models</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                @foreach($brands as $brand) 
                    <?php $i++ ?>
                    <tr>
                        <td>{{$i}}</td>
                        <td>
                            @if($brand->logo)
                                <img src="{{ $brand->logo }}" alt="{{$brand->name}}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            @else
                                <span class="text-muted">No Logo</span>
                            @endif
                        </td>
                        <td>{{$brand->name}}</td>
                         <td>{{$brand->name_ar}}</td>
                        <td>{{$brand->slug}}</td>
                        <td>
                            <span class="badge badge-info">{{ $brand->models_count ?? 0 }}</span>
                        </td>
                        <td>@if($brand->active) Active @else Inactive @endif</td>
                        <td>{{ get_date_in_timezone($brand->created_at, config('global.datetime_format')) }}</td>
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    <a class="dropdown-item" href="{{url('admin/brand_models/'.$brand->id)}}"><i class="flaticon-list-2"></i> Models</a>
                                    @if ( GetUserPermissions("masters_edit") )
                                    <a class="dropdown-item" href="{{url('admin/brand/'.$brand->id.'/edit')}}"><i class="flaticon-pencil-1"></i> Edit</a>
                                     @endif
                                     @if ( GetUserPermissions("masters_delete") )
                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this brand?"
                                    href="{{ url('admin/brand/' . $brand->id) }}"><i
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
<script src="{{asset('')}}admin-assets/plugins/table/datatable/datatables.js"></script>
<script>
$('#example2').DataTable({
    "oLanguage": {
        "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12,19 5,12 12,5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12,5 19,12 12,19"></polyline></svg>' },
        "sInfo": "Showing page _PAGE_ of _PAGES_",
        "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>',
        "sSearchPlaceholder": "Search...",
       "sLengthMenu": "Results :  _MENU_",
    },
    "stripeClasses": [],
    "lengthChange": false,
    "pageLength": 10
});
</script>
@stop
