<?php $__env->startSection("header"); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>


<?php $__env->startSection("content"); ?>
<div class="card mb-5">
    <?php if( GetUserPermissions("masters_create") ): ?>
    <div class="card-header"><a href="<?php echo e(url('admin/country/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Country</a></div>
      <?php endif; ?>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Name (AR)</th>
                <th>Code</th>
                <th>Dial Code</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <?php $i++ ?>
                    <tr>
                        <td><?php echo e($i); ?></td>
                        <td><?php echo e($country->name); ?></td>
                        <td><?php echo e($country->name_ar); ?></td>
                        <td><?php echo e($country->prefix); ?></td>
                        <td><?php echo e($country->dial_code); ?></td>
                        <td><?php if($country->active): ?> Active <?php else: ?> Inactive <?php endif; ?></td>
                        <td><?php echo e(get_date_in_timezone($country->created_at, config('global.datetime_format'))); ?></td>
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    <?php if( GetUserPermissions("masters_edit") ): ?>
                                    <a class="dropdown-item" href="<?php echo e(url('admin/country/'.$country->id.'/edit')); ?>"><i class="flaticon-pencil-1"></i> Edit</a>
                                     <?php endif; ?>
                                     <?php if( GetUserPermissions("masters_delete") ): ?>
                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this country?"
                                    href="<?php echo e(url('admin/country/' . $country->id)); ?>"><i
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
      "columnDefs": [
        { "orderable": false, "targets": [0,6] },
      ]
    });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/country/list.blade.php ENDPATH**/ ?>