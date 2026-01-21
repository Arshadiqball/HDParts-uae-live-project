<?php $__env->startSection("header"); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>


<?php $__env->startSection("content"); ?>

<style>
    #example2_info{
        display: none
    }
    /* .switch input {
        display: block;
        margin: 0 auto;
    } */
</style>
<div class="card mb-5">
    
    <div class="card-header">
        <?php if( GetUserPermissions("customers_create") ): ?>
        <a href="<?php echo e(url('admin/customers/create')); ?>" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Customer</a>
         <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th style="text-align: center;width:100px;">Image</th>
                <th>E-mail</th>
                <th>Phone</th>
                <th>Active</th>
                <!--<th>Wallet</th>-->
                <!--<th>Orders</th>-->
                <th>Updated</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                <?php $__currentLoopData = $datamain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $datarow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <?php $i++ ?>
                    <tr>
                        <td><?php echo e($i); ?></td>
                        <td>
                            <a href="#" class="yellow-color"><?php echo e($datarow->first_name . ' '. $datarow->last_name); ?></a>
                            <br><?php echo e($datarow->is_social ? 'Social login' : ''); ?>

                            
                        </td>
                        <td style="width:100px; text-align: center;">
                                <span>
                                    <?php if($datarow->user_image): ?>
                                    <img src="<?php echo e(($datarow->user_image)); ?>" style="width:60px;height:60px;object-fit:cover;" class="rounded-circle" alt="User">
                                    <?php endif; ?>
                                </span>
                        </td>
                        <td><?php echo e($datarow->email); ?></td>
                        <td>+<?php echo e(str_replace('+', '', $datarow->dial_code)); ?> <?php echo e($datarow->phone); ?></td>
                        
                        <td>
                            <label class="switch s-icons s-outline  s-outline-warning mb-2 mt-2 mr-2">
                                        <input type="checkbox" class="change_status" data-id="<?php echo e($datarow->id); ?>"
                                            data-url="<?php echo e(url('admin/customers/change_status')); ?>"
                                            <?php if($datarow->active): ?> checked <?php endif; ?>>
                                        <span class="slider round"></span>
                            </label>
                        </td>
                        <!--<td><?php echo e($datarow->wallet_amount); ?></td>-->
                        <!--<td>0</td>-->
                        <td><?php echo e(get_date_in_timezone($datarow->updated_at, config('global.datetime_format'))); ?></td>
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    <!-- <a href="<?php echo e(route('admin.customers.show', [$datarow->id])); ?>" class="dropdown-item" userid="<?php echo e($datarow->id); ?>" data-role="view"><i class="flaticon-dollar-coin"></i> View </a> -->
                                    <a class="dropdown-item" href="<?php echo e(url('admin/customers/'.$datarow->id.'/edit')); ?>"><i class="flaticon-pencil-1"></i> Edit</a>
                                     <?php if($datarow->email_verified != 1): ?><a class="dropdown-item" userid="<?php echo e($datarow->id); ?>" data-role="change_password" ><i class="flaticon-plus"></i> Change Password</a><?php endif; ?>
                                     <!--<a class="dropdown-item" href="<?php echo e(url('admin/user/ref_history/'.$datarow->id)); ?>"><i class="flaticon-credit-card"></i> Referal Code History</a>-->
                                     <!--<a class="dropdown-item" href="<?php echo e(url('admin/user/wallet_history/'.$datarow->id)); ?>"><i class="flaticon-credit-card"></i> Wallet History</a>-->
                                    <!--<a class="dropdown-item" userid="<?php echo e($datarow->id); ?>" data-role="add wallet balance" data-toggle="modal" data-target="#exampleModal" onclick="set_id(<?php echo e($datarow->id); ?>)"><i class="flaticon-dollar-coin"></i> Add Wallet Balance </a>-->

                                    <!--<a class="dropdown-item" href="<?php echo e(url('admin/orders?customer='.$datarow->id)); ?>" userid="<?php echo e($datarow->id); ?>" data-role="View orders"><i class="flaticon-dollar-coin"></i> Orders(0) </a>-->
                                    <?php if( GetUserPermissions("orders_view") ): ?>
                                    <a class="dropdown-item" href="<?php echo e(url('admin/orders?customer='.$datarow->id)); ?>" data-role="View orders"><i class="flaticon-dollar-coin"></i> Orders </a>
                                   <?php endif; ?>
                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this Customer?"
                                    href="<?php echo e(url('admin/customers/' . $datarow->id)); ?>"><i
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

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"> Recharge Wallet </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form name="recharge_wallet" id="recharge_wallet" method="post" action="<?php echo e(url('admin/customers/add_wallet_balance')); ?>">
                <div class="modal-body">

                    <input class="form-control" type="number" required name="wallet_balance" id="wallet_balance" placeholder="0.00">
                    <input type="hidden" id="customer_id" name="customer_id">
                    <?php echo csrf_field(); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection("script"); ?>
<script src="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.js"></script>
<script>
    
    function set_id( id ) {
        $("#customer_id").val(id);
    }
    
$('#example2').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": true,
        "responsive": true,
        // "columnDefs": [
        //     //{ "orderable": false, "targets": [0,2,3,4,5,7] },
        //     { "orderable": true, "targets": [1, 8] }
        // ]
    });
    </script>
    <script>
        App.initFormView();
        $('body').off('click', '#recharge_wallet');
        $('body').on('submit', '#recharge_wallet', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                timeout: 600000,
                success: function(res) {
                    App.loading(false);

                    if (res['status'] == 0) {
                        if (typeof res['errors'] !== 'undefined') {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function(e_field, e_message) {
                                if (e_message != '') {
                                    $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                                    $('<div class="invalid-feedback">' + e_message + '</div>')
                                        .insertAfter($('[name="' + e_field + '"]').eq(0));
                                    if (error_index == 0) {
                                        error_def.resolve();
                                    }
                                    error_index++;
                                }
                            });
                            error_def.done(function() {
                                var error = $form.find('.is-invalid').eq(0);
                                $('html, body').animate({
                                    scrollTop: (error.offset().top - 100),
                                }, 500);
                            });
                        } else {
                            var m = res['message'];
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message']);
                        setTimeout(function() {
                            window.location.href = App.siteUrl('/admin/customers');
                        }, 1500);
                    }

                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });


    </script>
    <script>
$(window).on('load', function() {
    var placeholderImg = "<?php echo e(asset('admin-assets/assets/img/user-dummy-img.jpg')); ?>";
    $('img.rounded-circle').each(function() {
        if (!this.complete || typeof this.naturalWidth == "undefined" || this.naturalWidth == 0) {
            this.src = placeholderImg;
        }
    });
});
</script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/customer/list.blade.php ENDPATH**/ ?>