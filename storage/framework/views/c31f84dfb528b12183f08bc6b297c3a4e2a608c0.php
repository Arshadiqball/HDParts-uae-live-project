<?php $__env->startSection("header"); ?>

<?php $__env->stopSection(); ?>


<?php $__env->startSection("content"); ?>
<div class="card">

    <div class="card-body">
      <div class="row">
        <form method="get" action='' class="col-sm-12 col-md-12">
            <div id="column-filter_filter" class="dataTables_filter">
                <div class="row">
                    <div class="col-lg-3">
                        <label class="w-100">From Date:
                            <input type="date" name="from_date" class="form-control form-control-sm" id="min_date"  placeholder="" aria-controls="column-filter" value="<?php echo e($from_date); ?>">
                        </label>
                    </div>
                    <div class="col-lg-3">
                        <label class="w-100">To Date:
                            <input type="date" name="to_date" class="form-control form-control-sm" id="max_date"  placeholder="" aria-controls="column-filter" value="<?php echo e($to_date); ?>">
                        </label>
                    </div>

                    <div class="col-lg-6">
                        <div class=" mt-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="<?php echo e(url('admin/report/activities')); ?>"  class="btn btn-primary">Clear</a>
                            
                           
                        </div>
                    </div>
                    
                </div>
                
               
                
                
                
            </div>
        </form>
      </div>
        <div class="table-responsive">
        <table class="table table-condensed table-striped" id="customers_listing">
            <thead>
                <tr>
                <th>#</th>
                <th>User</th>
                <th>Activity</th>
                <th>IP Address</th>
                <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = $logs->perPage() * ($logs->currentPage() - 1); ?>
                <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $datarow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $i++ ?>
                    <tr>
                        <td><?php echo e($i); ?></td>
                        <td><?php echo e($datarow->user->name?? "Guest"); ?></td>
                            <td><?php echo e($datarow->activity); ?></td>
                            <td><?php echo e($datarow->ip_address); ?></td>
                        
                       
                        <td><?php echo e(date( 'd-m-Y h:i A', strtotime($datarow->created_at))); ?></td>


                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <span>Total <?php echo e($logs->total()); ?> entries</span>

            <div class="col-sm-12 col-md-12 pull-right">
                <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
                
                <?php echo $logs->appends(request()->input())->links('admin.template.pagination'); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection("script"); ?>
 <script src="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
<script>
    document.getElementById("min_date").onchange = function () {
        $('#max_date').val(' ');
        var input = document.getElementById("max_date");
        input.setAttribute("min", this.value);
    }
$('#customers_listing').DataTable({
        "paging": false, 
        "lengthChange": false, 
        "searching": false, 
        "ordering": true, 
        "info": false, 
        "autoWidth": false 
    });    
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/reports/activity_list.blade.php ENDPATH**/ ?>