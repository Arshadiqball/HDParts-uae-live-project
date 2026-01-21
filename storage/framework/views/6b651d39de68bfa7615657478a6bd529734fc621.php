<?php $__env->startSection("header"); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>


<?php $__env->startSection("content"); ?>
<div class="card mb-5">
    <div class="card-header"><a href="<?php echo e(url('admin/page/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Page</a></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-condensed table-striped" id="cms_pages">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                     <th>Title (AR)</th>
                    <!-- <th>User Type</th> -->
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $cms_pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($key +1); ?></td>
                    <td><?php echo e($policy->title_en); ?></td>
                    <td><?php echo e($policy->title_ar); ?></td>
                     <!-- <td><?php echo e($policy->user_type == 1 ? 'Vendor' : 'Customer'); ?></td> -->
                    <td><?php echo e($policy->status == 1 ? "Active" : "In Active"); ?></td>
                    <td><?php echo e(date('d-m-Y ',strtotime($policy->created_at))); ?></td>
                    <td class="align-center">
                        <div class="dropdown custom-dropdown">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                <i class="flaticon-dot-three"></i>
                            </a>

                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                <a class="dropdown-item" href="<?php echo e(route('admin.cms_pages.edit', ['id' => $policy->id])); ?>"><i class="flaticon-pencil-1"></i>Edit</a>
                                <a class="dropdown-item" data-role="unlink"
                                data-message="Do you want to remove this page?"
                                href="<?php echo e(url('admin/page/delete/' . $policy->id)); ?>"><i
                                    class="flaticon-delete-1"></i> Delete</a>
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

<?php $__env->startSection("script"); ?>
<script src="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
<script> 
$('#cms_pages').DataTable({
      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
    </script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/cms_pages/index.blade.php ENDPATH**/ ?>