<?php $__env->startSection('header'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card mb-5">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Total: <b class="primary-color"><?php echo e($subscriberemails->count()); ?></b> Contact Us Queries</h3>
            <!-- <a href="<?php echo e(url('admin/subscriberemailsexport')); ?>" class="btn btn-primary">Export</a>  -->
        </div>
        
        <div class="card-body">
            <div class="row">
       
      </div>
            <!-- <p>Total: <?php echo e($subscriberemails->count()); ?> Testimonials</p> -->
            <div class="table-responsive">
                <table class="table table-condensed table-striped table-bordered" id="example2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <!-- <th>Phone</th>
                            <th>Subject</th> -->
                            <th>Message</th>

                            <th>Created Date</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        <?php $__currentLoopData = $subscriberemails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $i++; ?>
                            <tr>
                                <td><?php echo e($i); ?></td>
                             
                                <td><?php echo e($category->name); ?></td>
                                <td><?php echo e($category->email); ?></td>
                                <!-- <td><?php echo e($category->mobile_number); ?></td>
                                <td><?php echo e($category->subject); ?></td> -->
                                <td><?php echo e($category->message); ?></td>
                               
                                  
                                <td><?php echo e(web_date_in_timezone($category->created_at,config('global.datetime_format'))); ?></td>
                         

                           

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
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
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

<?php echo $__env->make('admin.template.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/subscriber_email/contactus.blade.php ENDPATH**/ ?>