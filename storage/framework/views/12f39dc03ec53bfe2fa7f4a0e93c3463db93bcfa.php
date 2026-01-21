<?php $__env->startSection('header'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card mb-5">
        <?php if( GetUserPermissions("masters_create") ): ?>
        <div class="card-header">
            <a href="<?php echo e(url('admin/product_measurement/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Product Measurement</a>
            <a href="<?php echo e(url('admin/product_measurement/sort')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-arrow-up-wide-short"></i> Sort</a>
        </div>
        <?php endif; ?>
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
                        <?php $__currentLoopData = $measurements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $measurement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $i++; ?>
                            <tr>
                                <td><?php echo e($i); ?></td>
                                <td>
                                    <a href="#" class="yellow-text"><?php echo e($measurement->name); ?></a>
                                </td>
                                 <td>
                                    <a href="#" class="yellow-text"><?php echo e($measurement->name_arabic); ?></a>
                                </td>
                                <td>
                                    <label class="switch s-icons s-outline  s-outline-warning mt-2 mb-2 mr-2">
                                        <input type="checkbox" class="change_status" data-id="<?php echo e($measurement->id); ?>"
                                            data-url="<?php echo e(url('admin/product_measurement/change_status')); ?>"
                                            <?php if($measurement->active): ?> checked <?php endif; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td><?php echo e(get_date_in_timezone($measurement->created_at, config('global.datetime_format'))); ?></td>
                                <td class="text-center">
                                    <div class="dropdown custom-dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="flaticon-dot-three"></i>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                            <?php if( GetUserPermissions("masters_edit") ): ?>
                                            <a class="dropdown-item"
                                                href="<?php echo e(url('admin/product_measurement/edit/' . $measurement->id)); ?>"><i
                                                    class="flaticon-pencil-1"></i> Edit</a>
                                                    <?php endif; ?>
                                                    <?php if( GetUserPermissions("masters_delete") ): ?>
                                            <a class="dropdown-item" data-role="unlink"
                                                data-message="Do you want to remove this measurement?"
                                                href="<?php echo e(url('admin/product_measurement/delete/' . $measurement->id)); ?>"><i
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
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product_measurement/list.blade.php ENDPATH**/ ?>