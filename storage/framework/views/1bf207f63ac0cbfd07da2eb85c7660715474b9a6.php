<?php $__env->startSection("header"); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>


<?php $__env->startSection("content"); ?>
<div class="card mb-5">
    <?php if( GetUserPermissions("masters_create") ): ?>
    <div class="card-header"><a href="<?php echo e(url('admin/brand/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Make</a></div>
     <?php endif; ?>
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
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <?php $i++ ?>
                    <tr>
                        <td><?php echo e($i); ?></td>
                        <td>
                            <?php if($brand->logo): ?>
                                <img src="<?php echo e($brand->logo); ?>" alt="<?php echo e($brand->name); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <span class="text-muted">No Logo</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($brand->name); ?></td>
                         <td><?php echo e($brand->name_ar); ?></td>
                        <td><?php echo e($brand->slug); ?></td>
                        <td>
                            <span class="badge badge-info"><?php echo e($brand->models_count ?? 0); ?></span>
                        </td>
                        <td><?php if($brand->active): ?> Active <?php else: ?> Inactive <?php endif; ?></td>
                        <td><?php echo e(get_date_in_timezone($brand->created_at, config('global.datetime_format'))); ?></td>
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    <a class="dropdown-item" href="<?php echo e(url('admin/brand_models/'.$brand->id)); ?>"><i class="flaticon-list-2"></i> Models</a>
                                    <?php if( GetUserPermissions("masters_edit") ): ?>
                                    <a class="dropdown-item" href="<?php echo e(url('admin/brand/'.$brand->id.'/edit')); ?>"><i class="flaticon-pencil-1"></i> Edit</a>
                                     <?php endif; ?>
                                     <?php if( GetUserPermissions("masters_delete") ): ?>
                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this brand?"
                                    href="<?php echo e(url('admin/brand/' . $brand->id)); ?>"><i
                                        class="flaticon-delete-1"></i> Delete</a>
                                        <?php endif; ?>

                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.js"></script>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/brand/list.blade.php ENDPATH**/ ?>