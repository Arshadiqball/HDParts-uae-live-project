<?php $__env->startSection("header"); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>


<?php $__env->startSection("content"); ?>

<style>
    .dataTables_filter, .dataTables_length{
        margin-bottom: 5px !important;
    }
</style>
<div class="card mb-5">
    <div class="card-header d-flex justify-content-end"><a href="<?php echo e(url('admin/coupons/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Promocode</a></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                <th>#</th>
                <th>Code</th>
                <th>Title</th>
                <th>Amount</th>
                <th>Expiry Date</th>
                <th>Users per Coupon</th>
                <th>Total Users used</th>
                <th>Applied To</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                <?php $__currentLoopData = $datamain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <?php $i++ ?>
                    <tr>
                        <td><?php echo e($i); ?></td>
                        <td><?php echo e($data->coupon_code); ?></td>
                        <td><?php echo e($data->coupon_title); ?></td>
                        <td><?php echo e($data->coupon_amount); ?> <?php if($data->name == "%"): ?><?php echo e($data->name); ?> <?php endif; ?></td>
                        <td><?php echo e(date('Y-m-d', strtotime($data->coupon_end_date))); ?></td>
                        <td><?php echo e($data->coupon_usage_percoupon); ?></td>
                        <td><?php echo e($data->coupon_usage_peruser); ?></td>
                        <td><?php if($data->applied_to == 3): ?> Service <?php endif; ?> <?php if($data->applied_to == 2): ?> Product <?php endif; ?> <?php if($data->applied_to == 1): ?> Category <?php endif; ?></td>
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    <a class="dropdown-item" href="<?php echo e(url('admin/coupons/'.$data->id.'/edit')); ?>"><i class="flaticon-pencil-1"></i> Edit</a>

                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this coupon?"
                                    href="<?php echo e(url('admin/coupons/delete/' . $data->id)); ?>"><i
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
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/coupons/list.blade.php ENDPATH**/ ?>