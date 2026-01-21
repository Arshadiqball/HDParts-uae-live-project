<?php $__env->startSection('header'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
    <div class="card mb-5">
        <div class="card-body">
            <div class="row">
           
                <form action="" method="get" class="col-sm-12 col-md-12">
                    <div id="column-filter_filter" class="dataTables_filter">
                        <input type="hidden" name="activity"  value="<?php echo e(request()->activity); ?>">
                        <div class="row">
                            <div class="col-lg-3">
                                <label class="w-100">From Date:
                                    <input type="date" name="from_date" class="form-control form-control-sm " id="min_date" placeholder="" aria-controls="column-filter" value="<?php echo e($from); ?>">
                                </label>
                            </div>
                            <div class="col-lg-3">
                                <label class="w-100">To Date:
                                    <input type="date" name="to_date" class="form-control form-control-sm " id="max_date" placeholder="" aria-controls="column-filter" value="<?php echo e($to); ?>">
                                </label>
                            </div>
                            <div class="col-md-6">
                                        <label for="container_in" class="form-label mb-0">Order Number</label>
                                        <input type="text" class="form-control" id="order_number" name="order_number" value="<?php echo e($_GET['order_number']??''); ?>"
                                               placeholder="Enter Order Number">
                                    </div>
        
                            <div class="col-lg-6">
                                <div class=" mt-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    
                                    <a href="<?php echo e(url('admin/report/orders')); ?>?activity=<?php echo e(request()->activity); ?>"  class="btn btn-primary">Clear</a>
                                    <input type="submit" name="excel" value="Export" class="btn btn-success" >
                                </div>
                            </div>
                            
                        </div>
                    
                </div>
                </form>
            </div>    
                   
                    <div class="table-responsive">
                    <table class="table table-condensed table-striped" id="orders_report_listing1">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Order No</th>
                                
                                <th>Customer</th>
                                <!-- <th>Vendor Name</th> -->
                               
                               
                                <th>Subtotal</th>
                                <th>Discount</th>
                                <th>Grand Total</th>
                                <th>VAT</th>
                                <!-- <th>Admin Share</th>
                                <th>Vendor Share</th> -->
                                
                               
                             
                               
                                
                                <th>Payment Mode</th> 
                                 
                                <th>Order Status</th>  
                                <!-- <th>Created Date</th> -->
                                <th>Booking Date</th>
                            </tr>
                        </thead>
                         <tbody>
                        <?php if($list->total() > 0): ?>
                       

                            <?php $i = $list->perPage() * ($list->currentPage() - 1); ?>
                            <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           
                                <?php     $i++; ?>
                                <tr>
                                    <td><?php echo e($i); ?></td>
                                    <!-- <td><?php echo e($item->order_id); ?></td> -->
                                    <!-- <td> <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($item->created_at))).$item->order_id; ?></td> -->
                                     <td>
                                         <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($item->created_at))).$item->order_id; ?>
                                    </td>
                                    <td><?php echo e($item->customer_name); ?> <br> <?php echo e($item->customer_mobile); ?></td>
                                   
                                 
                                   
                                    <td><?php echo e($item->total + $item->vat_amount); ?></td>
                                    <td><?php echo e($item->discount); ?></td>
                                    <td><?php echo e($item->grand_total); ?></td>
                                    <td><?php echo e($item->vat); ?></td>
                                    
                                    
                                  
                                  
                                   
                                    <td><?php echo e(payment_mode($item->payment_mode)); ?></td>
                                    
                                     <td><?php echo e(order_status($item->status)); ?></td>
                                    <!-- <td><?php echo e(get_date_in_timezone($item->created_at, 'd-M-y h:i A')); ?></td> -->
                                    <td><?php echo e(get_date_in_timezone($item->created_at, 'd-M-y h:i A')); ?></td>
                                    <!-- <td class="text-center">
                                        <a href="<?php echo e(url('admin/order_details/' . $item->order_id)); ?>" class="btn btn-info btn-sm"></i> Details</a>
                                    </td> -->
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            
                             <?php else: ?>
                             <tr><td colspan="12" align="center" class="pt-2 p-0">
                        
                        <div class="alert alert-warning">
                            <p>No Record Found</p>
                        </div>
                    </td>
                </tr>
                    <?php endif; ?>
                        </tbody>
                       
                    </table>
                </div>


                    <div class="col-sm-12 col-md-12 pull-right">
                        <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
                            <?php echo $list->links('admin.template.pagination'); ?>

                        </div>
                    </div>

                
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
 <script src="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.js"></script>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
<script>
    document.getElementById("min_date").onchange = function () {
        $('#max_date').val(' ');
        var input = document.getElementById("max_date");
        input.setAttribute("min", this.value);
    }
$('#orders_report_listing1').DataTable({
        "paging": false, 
        "lengthChange": false, 
        "searching": false, 
        "ordering": true, 
        "info": false, 
        "autoWidth": false 
    });  


</script><?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/reports/orders.blade.php ENDPATH**/ ?>