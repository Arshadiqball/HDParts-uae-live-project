<?php $__env->startSection('header'); ?>
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/custom_dt_customer.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-3">
    <div class="card-header">
        <span id="subtitle">Create Brand Model</span> - <?php echo e($datamain['name']); ?>

        <a href="<?php echo e(url('admin/brand')); ?>" class="btn btn-sm btn-secondary float-right">
            <i class="fa fa-arrow-left"></i> Back to Brands
        </a>
    </div>

    <div class="card-body">
        <form action="<?php echo e(url('/admin/brand_model_save')); ?>" method="post" id="admin-form">
            <?php echo csrf_field(); ?>
            <div class="row">
                <div class="col-sm-6 col-md-6">
                    <select name="brand_id" class="form-control" id="brand_id">
                        <option value="<?php echo e($datamain['id']); ?>"><?php echo e($datamain['name']); ?></option>
                    </select>
                </div>
            </div>
            <br/>
            <div class="row">
                <div class="col-sm-6 col-md-6">
                    <input type="text" name="model_name" id="model_name" class="form-control" placeholder="Model Name" required>
                </div>
                <div class="col-sm-6 col-md-6">
                    <input type="text" name="model_name_arabic" id="model_name_arabic" class="form-control text-end" dir="rtl" placeholder="Model Name (Arabic)" required>
                </div>
            </div>
            <br/>
            <div class="row">
                <input type="hidden" name="model_id" value="0" id="model_id">
                <div class="col-sm-6 col-md-6">
                    <input type="submit" name="Save" value="Save" class="btn btn-warning mb-2 mr-2 btn-rounded">
                    <button type="button" id="reset-form" class="btn btn-secondary mb-2 mr-2 btn-rounded">Reset</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card mb-5">
    <div class="card-body">
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Brand Name</th>
                    <th>Model Name</th>
                    <th>Model Name (Arabic)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <?php if(count($list) > 0): ?>
            <tbody>
                <?php $i = 0; ?>
                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $i++; ?>
                    <tr>
                        <td><?php echo e($i); ?></td>
                        <td><?php echo e($item->brand_name); ?></td>
                        <td><?php echo e($item->model_name); ?></td>
                        <td><?php echo e($item->model_name_arabic); ?></td>
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    <a class="dropdown-item" href="<?php echo e(url('admin/model_options/'.$item->model_id)); ?>">
                                        <i class="flaticon-list-2"></i> Options
                                    </a>
                                    <a class="dropdown-item edit_model" href="#" modelid="<?php echo e($item->model_id); ?>">
                                        <i class="flaticon-pencil-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item" data-role="unlink"
                                        data-message="Do you want to remove this model?"
                                        href="<?php echo e(url('admin/brand_models/delete/' . $item->model_id)); ?>">
                                        <i class="flaticon-delete-1"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <?php else: ?>
            <tbody>
                <tr>
                    <td colspan="5" align="center" class="p-0">
                        <div class="alert alert-warning mt-2">
                            <p class="mb-0">No models found for this brand</p>
                        </div>
                    </td>
                </tr>
            </tbody>
            <?php endif; ?>
        </table>
    </div>

    <div class="col-sm-12 col-md-12 pull-right">
        <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
            <?php echo $list->links('admin.template.pagination'); ?>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script src="<?php echo e(asset('')); ?>admin-assets/plugins/table/datatable/datatables.js"></script>
    <script>
        $('#example2').DataTable({
            "paging": false,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
    <script>
        App.initFormView();

        // Reset form
        $('#reset-form').on('click', function() {
            $('#model_id').val('0');
            $('#model_name').val('');
            $('#model_name_arabic').val('');
            $('#subtitle').html('Create Brand Model');
            $('#admin-form').find('input[type="submit"]').val('Save');
        });

        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            $('.invalid-feedback').remove();
            var formData = new FormData(this);

            App.loading(true);
            $form.find('input[type="submit"]')
                .val('Saving')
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
                            window.location.reload();
                        }, 1500);
                    }

                    $form.find('input[type="submit"]')
                        .val('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('input[type="submit"]')
                        .val('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });

        $('.edit_model').on('click', function() {
            var id = $(this).attr('modelid');
            $.ajax({
                type: "get",
                enctype: 'multipart/form-data',
                url: "<?php echo e(url('admin/brand_models_edit/')); ?>/"+id,
                data: {},
                dataType: 'json',
                success: function(res) {
                    $.each(res, function(index) {
                        $('#model_name').val(res[index].model_name);
                        $('#model_name_arabic').val(res[index].model_name_arabic);
                        $('#model_id').val(res[index].model_id);
                        $('#subtitle').html('Edit Brand Model');
                        $('#admin-form').find('input[type="submit"]').val('Update');
                    });
                }
            })
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/brand/brand_models.blade.php ENDPATH**/ ?>