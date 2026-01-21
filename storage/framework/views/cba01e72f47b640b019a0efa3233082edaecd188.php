<?php $__env->startSection('header'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="<?php echo e(asset('')); ?>admin_assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-body">
            <div class="dataTables_wrapper container-fluid dt-bootstrap4">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-md-3 mb-3 ">
                            <label for="container_in" class="form-label">Order Status</label>
                            <select type="text" class="form-control select-nosearch" id="status" name="status">
                            <option value="">All</option>                            
                            <option value="0" <?php echo e($status =='0'  ? 'selected' : ''); ?>><?php echo e(order_status(0)); ?></option>
                            <option value="1" <?php echo e($status =='1'  ? 'selected' : ''); ?>><?php echo e(order_status(1)); ?></option>
                            <option value="2" <?php echo e($status =='2'  ? 'selected' : ''); ?>><?php echo e(order_status(2)); ?></option>
                            <option value="3" <?php echo e($status =='3'  ? 'selected' : ''); ?>><?php echo e(order_status(3)); ?></option>
                            <option value="4" <?php echo e($status =='4'  ? 'selected' : ''); ?>><?php echo e(order_status(4)); ?></option>
                            <option value="10" <?php echo e($status =='10' ? 'selected' : ''); ?>><?php echo e(order_status(10)); ?></option>
                            <option value="11" <?php echo e($status =='11' ? 'selected' : ''); ?>><?php echo e(order_status(11)); ?></option>
                            </select>
                        </div>

                        <div class="col-md-3 form-group">
                            <label>Date From</label>
                            <input type="text" name="from" class="form-control flatpickr-input" autocomplete="off" value="<?php echo e($from?date('Y-m-d',strtotime($from)):''); ?>">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Date To</label>
                            <input type="text" name="to" class="form-control flatpickr-input" autocomplete="off" value="<?php echo e($to?date('Y-m-d',strtotime($to)):''); ?>">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Search Order No</label>
                            <input type="text" name="order_id" class="form-control" maxlength="18" autocomplete="off" value="<?php echo e($_GET['order_id']??''); ?>">
                        </div>
                        <?php if(isset($_GET['customer'])): ?>
                        <input type="hidden" name="customer" id="customer" value="<?php echo e($_GET['customer']??''); ?>">
                        <?php else: ?>
                        <div class="col-md-3 form-group">
                            <label>Customer Name</label>
                            <input type="text" name="name" class="form-control" autocomplete="off" value="<?php echo e($name); ?>">
                        </div>
                        <?php endif; ?>
                        <div class="col-md-4 form-group mt-4">
                            <button type="submit" class="btn btn-primary mb-4 ml-2 btn-rounded">Search</button>
                            <?php if(isset($_GET['customer'])): ?>
                            <a href="<?php echo e(url('admin/orders')); ?>?customer=<?php echo e($_GET['customer']); ?>" class="btn btn-warning mb-4 ml-2 btn-rounded">Clear</a>
                            <?php else: ?>
                            <a href="<?php echo e(url('admin/orders')); ?>" class="btn btn-warning mb-4 ml-2 btn-rounded">Clear</a>
                            <?php endif; ?>
                        </div>

                    </div>
                </form>
                

                    

                    <div class="row mt-3 d-none">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_length" id="column-filter_length">
                            </div>
                        </div>

                        
                    </div>
                    <div class="table-responsive">
                    <table class="table table-condensed table-striped" id="orders_listing">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order No</th>
                                <!-- <th>Order ID</th> -->
                                <th>Customer </th>
                                
                                 <th>Admin Commission</th>
                                 <th>Vendor Earning</th> 
                                <!-- <th>Shipping Charge</th> -->
                                <th>Total</th>
                                <th>Payment Mode</th> 
                                <th>Order Status</th> 
                                
                                <!-- <th>Created Date</th> -->
                                <th>Booking Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                           
                         <tbody>
                        <?php if($list->total() > 0): ?>
                       

                            <?php $i = $list->perPage() * ($list->currentPage() - 1); ?>
                            <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php   $i++; ?>
                                <tr>
                                    <td><?php echo e($i); ?></td>
                                    <!-- <td> <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($item->created_at))).$item->order_id; ?></td> -->
                                     <td>
                                        <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($item->created_at))).$item->order_id; ?>
                                    </td>

                                    <!-- <td><?php echo e($item->order_id); ?></td> -->
                                    <td><?php echo e($item->customer_name); ?></td>
                                   
                                     <td><?php echo e($item->admin_commission); ?></td>
                                     <td><?php echo e($item->vendor_commission); ?></td> 
                                    <!-- <td>0</td> -->
                                    <td><?php echo e($item->grand_total); ?></td>
                                    <td><?php echo e(payment_mode($item->payment_mode)); ?></td>
                                    <td><?php echo e(order_status($item->status)); ?></td>
                                    <!-- <td><?php echo e(get_date_in_timezone($item->created_at, 'd-M-y H:i A')); ?></td> -->
                                    <td><?php echo e(get_date_in_timezone($item->created_at, 'd-M-y h:i A')); ?></td>
                                    <td class="text-center">
                                        <a href="<?php echo e(url('admin/order_details/' . $item->order_id)); ?>" class="btn btn-info btn-sm"></i> Details</a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                             <?php else: ?>
                             <tr><td colspan="12" align="center" class="pt-2 p-0">
                        
                        <div class="alert alert-warning">
                            <p>No Orders found</p>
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
$('#orders_listing').DataTable({
        "paging": false, 
        "lengthChange": false, 
        "searching": false, 
        "ordering": true, 
        "info": false, 
        "autoWidth": false 
    });    
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/orders/list.blade.php ENDPATH**/ ?>