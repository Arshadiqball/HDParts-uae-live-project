<?php $__env->startSection('header'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card mb-5">
        <?php if( GetUserPermissions("masters_create") ): ?>
        <div class="card-header">
            <a href="<?php echo e(url('admin/category/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Category</a>
            <a href="<?php echo e(url('admin/category/sort')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-arrow-up-wide-short"></i> Sort</a>
        </div>
        <?php endif; ?>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-condensed table-striped" id="example2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <!-- <th>Activity</th> -->
                            <th>Category Details</th>
                             <th>Category Name (AR)</th>
                            <th>Parent Category</th>
                            <th>Parent Sub Category</th>
                            <th>Level</th>
                            <th>Is Active</th>
                            <th>Created Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $i++; ?>
                            <tr>
                                <td><?php echo e($i); ?></td>
                                <!-- <td><?php echo e($category->activity->name ?? ''); ?></td> -->

                                <td>
                                    <div class="d-flex align-items-center">
                                        <span>
                                        <?php if($category->image != ''): ?>
                                            <img id="image-preview" style="width:100px; height:90px;"
                                                class="img-responsive mb-2" data-image="<?php echo e(asset($category->image)); ?>"
                                                src="<?php echo e(asset($category->image)); ?>">
                                        <?php endif; ?>
                                        </span>
                                        <span class="ml-2">
                                            <a href="#" class="yellow-text"><?php echo e($category->name); ?></a>
                                        </span>
                                    </div>
                                </td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                        
                                       <?php echo e($category->name_ar); ?>

                                    </div>
                                </td>
                                <td>
                                    <?php if($category->parent_category): ?>
                                        <?php echo e($category->parent_category); ?>

                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($category->sub_category): ?>
                                        <?php echo e($category->sub_category); ?>

                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($category->hierarchy_level == 0): ?>
                                        <span class="badge badge-success">Level 1</span>
                                    <?php elseif($category->hierarchy_level == 1): ?>
                                        <span class="badge badge-info">Level 2</span>
                                    <?php elseif($category->hierarchy_level == 2): ?>
                                        <span class="badge badge-warning">Level 3</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Level <?php echo e($category->hierarchy_level + 1); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <label class="switch s-icons s-outline  s-outline-warning mt-2 mb-2 mr-2">
                                        <input type="checkbox" class="change_status" data-id="<?php echo e($category->id); ?>"
                                            data-url="<?php echo e(url('admin/category/change_status')); ?>"
                                            <?php if($category->active): ?> checked <?php endif; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td><?php echo e(get_date_in_timezone($category->created_at, config('global.datetime_format'))); ?></td>
                                <td class="text-center">
                                    <div class="dropdown custom-dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="flaticon-dot-three"></i>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                            <?php if( GetUserPermissions("masters_edit") ): ?>
                                            <a class="dropdown-item"
                                                href="<?php echo e(url('admin/category/edit/' . $category->id)); ?>"><i
                                                    class="flaticon-pencil-1"></i> Edit</a>
                                                    <?php endif; ?>
                                            <?php if(!in_array(strtolower(str_replace(' ', '', $category->name)) ,['dinein','pickup','delivery'])): ?>
                                            <?php if( GetUserPermissions("masters_delete") ): ?>
                                            <a class="dropdown-item" data-role="unlink"
                                                data-message="Do you want to remove this category?"
                                                href="<?php echo e(url('admin/category/delete/' . $category->id)); ?>"><i
                                                    class="flaticon-delete-1"></i> Delete</a>
                                                    <?php endif; ?>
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

<?php echo $__env->make('admin.template.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/category/list.blade.php ENDPATH**/ ?>