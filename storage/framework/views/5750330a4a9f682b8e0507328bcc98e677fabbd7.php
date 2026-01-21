<?php $__env->startSection('header'); ?>
    <style>
        .form-control {
            margin-bottom: 10px;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <form action="<?php echo e(url('admin/product_manufacturer/save')); ?>" method="POST" id="createManufacturer">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo e($id); ?>">

        <div class="card mb-5">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="mb-4"><?php echo e($mode == 'create' ? 'Create' : 'Edit'); ?> Product Manufacturer</h5>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Manufacturer Name <b class="text-danger">*</b></label>
                        <input type="text" name="name" class="form-control jqv-input"
                            placeholder="Enter manufacturer name"
                            value="<?php echo e($name); ?>"
                            data-jqv-required="true"
                            data-parsley-required-message="Manufacturer name is required">
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Manufacturer Name (Arabic) <b class="text-danger">*</b></label>
                        <input type="text" name="name_ar" required class="form-control jqv-input text-end" dir="rtl"
                            placeholder="أدخل اسم الشركة المصنعة بالعربية"
                            value="<?php echo e($name_ar ?? ''); ?>"
                            data-jqv-required="true"
                            data-parsley-required-message="Manufacturer name in Arabic is required">
                    </div>

                    <div class="col-md-6 form-group d-none">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" class="form-control"
                            placeholder="Enter sort order"
                            value="<?php echo e($sort_order); ?>"
                            min="0">
                    </div>

                    <div class="col-md-12 form-group d-none">
                        <label>Description</label>
                        <textarea name="description" class="form-control"
                            rows="4"
                            placeholder="Enter description"><?php echo e($description); ?></textarea>
                    </div>

                    <div class="col-md-6 form-group">
                        <label>Status</label>
                        <select name="active" class="form-control">
                            <option value="1" <?php echo e($active == '1' ? 'selected' : ''); ?>>Active</option>
                            <option value="0" <?php echo e($active == '0' ? 'selected' : ''); ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="fa fa-save"></i> <?php echo e($mode == 'create' ? 'Create' : 'Update'); ?>

                        </button>
                        <a href="<?php echo e(url('admin/product_manufacturer')); ?>" class="btn btn-secondary mt-3">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        App.initFormView();

        $('body').off('submit', '#createManufacturer');
        $('body').on('submit', '#createManufacturer', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);
            $(".invalid-feedback").remove();
            $form.find('.is-invalid').removeClass('is-invalid');

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            $.ajax({
                type: 'POST',
                url: $form.attr('action'),
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(res) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);

                    if (res['status'] == '1') {
                        App.alert(res['message'], 'Success!');
                        setTimeout(function() {
                            window.location.href = "<?php echo e(url('admin/product_manufacturer')); ?>";
                        }, 1500);
                    } else {
                        if (res['errors']) {
                            $.each(res['errors'], function(key, value) {
                                $form.find('[name="' + key + '"]').addClass('is-invalid');
                                $('<div class="invalid-feedback" style="display: block;">' + value + '</div>')
                                    .insertAfter($form.find('[name="' + key + '"]'));
                            });
                        }
                        App.alert(res['message'] || 'Something went wrong', 'Oops!');
                    }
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product_manufacturer/create.blade.php ENDPATH**/ ?>