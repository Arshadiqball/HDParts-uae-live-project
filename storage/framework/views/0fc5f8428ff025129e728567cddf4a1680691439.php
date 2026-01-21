<?php $__env->startSection('header'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card mb-5">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Total: <b class="primary-color"><?php echo e($testimonial->count()); ?></b>  Banners</h5>
        <?php if(GetUserPermissions('testimonials_view')): ?>
            <a href="<?php echo e(url('admin/webbanners/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create  Banner</a>
        
        <?php endif; ?>
        </div>
        <div class="card-body">
            <!-- <p>Total: <?php echo e($testimonial->count()); ?> Testimonials</p> -->
            <div class="table-responsive">
                <table class="table table-condensed table-striped table-bordered" id="example2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                     

                            <th>Created Date</th>
                            <th data-orderable="false">Status</th>
                            <th data-orderable="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        <?php $__currentLoopData = $testimonial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $i++; ?>
                            <tr>
                                <td><?php echo e($i); ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span>

                                            <img id="image-preview" style="width:120px; height:60px;"
                                                class="img-responsive mb-2" data-image="<?php echo e($category->banner_image); ?>"
                                                src="<?php echo e($category->banner_image); ?>">

                                        </span>

                                    </div>
                                </td>
                                <td><?php echo e($category->name); ?></td>
                                  
                                <td><?php echo e(web_date_in_timezone($category->created_at,config('global.datetime_format'))); ?></td>
                                <td>
                                    <label class="switch s-icons s-outline  s-outline-warning mt-2 mb-2">
                                        <input type="checkbox" class="change_status" data-id="<?php echo e($category->id); ?>"
                                            data-url="<?php echo e(url('admin/webbanners/change_status')); ?>"
                                            <?php if($category->active): ?> checked <?php endif; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>

                                <td class="text-center">
                                    <div class="dropdown custom-dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="flaticon-dot-three"></i>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                            <?php if(GetUserPermissions('testimonials_view')): ?>
                                            <a class="dropdown-item"
                                                href="<?php echo e(url('admin/webbanners/edit/' . $category->id)); ?>"><i
                                                    class="fal fa-edit"></i> Edit</a>
                                            <?php endif; ?>
                                            <?php if(GetUserPermissions('testimonials_view')): ?>
                                            <a class="dropdown-item" data-role="unlink"
                                                data-message="Do you want to remove this Banner?"
                                                href="<?php echo e(url('admin/webbanners/delete/' . $category->id)); ?>"><i
                                                    class="fal fa-trash"></i> Delete</a>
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
            "iDisplayLength": <?php echo e(config('global.admin_per_pageitems')); ?>,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/webbanners/list.blade.php ENDPATH**/ ?>