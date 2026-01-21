<?php $__env->startSection("header"); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection("content"); ?>
<div class="card mb-5">
    <div class="card-header">
        
        <?php if(GetUserPermissions('notification_create')): ?>
        <a href="<?php echo e(route('admin.notifications.add')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Add New</a>
        <?php endif; ?>
    </div>
    <div class="card-body">

        <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing p-0">
            <?php if( session('message')): ?>
            <div class="alert alert-success alert-dismissable custom-success-box" style="margin: 15px;">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                <strong> <?php echo e(session('message')); ?> </strong>
            </div>
            <?php endif; ?>
            <div class="statbox widget box box-shadow">
                 <div class="table-responsive">
                           <table class="table table-condensed table-striped" id="notificaton_list">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>User Type</th>
                                    <th style="text-align: center">Image</th>
                                    <th>Created Date</th>
                                     <th>Actions</th> 
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $notification_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>

                                    <td><?php echo e($key  + 1); ?></td>
                                    <td><?php echo e($list->title); ?></td>
                                    <td><?php echo e($list->description); ?></td>
                                    <td><?php if($list->user_type == 0): ?> All <?php elseif($list->user_type == 2): ?> User <?php else: ?> Vendor <?php endif; ?></td>
                                    <?php if($list->image): ?>
                                    <td style="text-align: center"><img src="<?php echo e($list->image); ?>" style="width: 60px;height: 60px;border-radius: 50%; object-fit: cover;" /></td>                                    
                                    <?php else: ?>
                                    <td></td>
                                    <?php endif; ?>
                                    <td><?php echo e(get_date_in_timezone($list->created_at, config('global.datetime_format'))); ?></td>
                                     <td>
                                        <?php if(GetUserPermissions('notification_delete')): ?>
                                        <ul class="table-controls">
                                            <li>
                                              <a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this notification?" href="<?php echo e(url('admin/notifications/delete/'.$list->id)); ?>"><i class="flaticon-delete-1"></i></a>
                                            </li>
                                        </ul>
                                        <?php endif; ?>
                                    </td> 
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


     <?php $__env->stopSection(); ?>

<?php $__env->startSection('footerJs'); ?>
        <?php $__env->stopSection(); ?>

        <?php $__env->startSection("script"); ?>
<script src="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
<script> 
$('#notificaton_list').DataTable({
      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
    </script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/notifications/index.blade.php ENDPATH**/ ?>