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
                        <div class="row">
                            <div class="col-lg-3">
                                <label class="w-100">From Date:
                                    <input type="date" name="from_date" class="form-control form-control-sm" id="min_date" placeholder="" aria-controls="column-filter" value="<?php echo e($from); ?>">
                                </label>
                            </div>
                            <div class="col-lg-3">
                                <label class="w-100">To Date:
                                    <input type="date" name="to_date" class="form-control form-control-sm" id="max_date" placeholder="" aria-controls="column-filter" value="<?php echo e($to); ?>">
                                </label>
                            </div>
                            <div class="col-md-6 ">
                                        <label for="container_in" class="form-label mb-0">Order Number</label>
                                        <input type="text" class="form-control" id="order_number" name="order_number" value="<?php echo e($_GET['order_number']??''); ?>"
                                               placeholder="Enter Order Number">
                                    </div>
        
                            <div class="col-lg-6">
                                <div class=" mt-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    
                                    <a href="<?php echo e(url('admin/report/commission')); ?>"  class="btn btn-primary">Clear</a>
                                    <input type="submit" name="excel" value="Export" class="btn btn-success" >
                                </div>
                            </div>
                            
                        </div>
                    
                </div>
                </form>
            </div>  

            
                    <div class="table-responsive">
                    <table class="table table-condensed table-striped display nowrap" id="commission_list">
                      <thead>
                        <tr>
                            <th>SL</th>
                            <th>Order No</th>
                            <!--<th>Vendor</th>-->
                            <th>Admin Share</th>
                            <th>Vendor Share</th>
                            <th>Subtotal</th>
                             <th>Shipping Charge</th>
                            <th>Discount</th>
                            <th>VAT</th>
                            <th>Total</th>
                            <th>Payment Mode</th>
                            <th>Booking Date</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php if($list->count()): ?>
                            <?php $i = ($list->currentPage() - 1) * $list->perPage() + 1; ?>
                            <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($i++); ?></td>
                                    <td><?php echo e($item->order_no); ?></td>
                                    <!--<td><?php echo e($item->vendordata ? $item->vendordata->company_name : ''); ?></td>-->
                    
                                    <td><?php echo e(number_format($item->admin_commission ?? 0, 2)); ?></td>
                                    <td><?php echo e(number_format($item->vendor_commission ?? 0, 2)); ?></td>
                    
                                    <td><?php echo e(number_format($item->total ?? 0, 2)); ?></td>
                                     <td><?php echo e(number_format($item->shipping_charge ?? 0, 2)); ?></td>
                                    <td><?php echo e(number_format($item->discount ?? 0, 2)); ?></td>
                                    <td><?php echo e(number_format($item->vat ?? 0, 2)); ?></td>
                                    <td><?php echo e(number_format($item->grand_total ?? 0, 2)); ?></td>
                    
                                    <td><?php echo e(payment_mode($item->payment_mode)); ?></td>
                                    <td><?php echo e(get_date_in_timezone($item->created_at, 'd-M-y h:i A')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="11" class="text-center">
                                    <div class="alert alert-warning">No Orders found</div>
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
$('#commission_list').DataTable({
      "paging": false,
      "searching": false,
      "ordering": true,
      "info": false,
      "autoWidth": true,
      "responsive": true,
    });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/reports/commission.blade.php ENDPATH**/ ?>