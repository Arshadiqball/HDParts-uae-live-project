<?php $__env->startSection('header'); ?>
    <link href="<?php echo e(asset('')); ?>admin-assets/plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet"
        type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
    $id = isset($id) ? $id : '';
    ?>
    <div class="card card-custom">
        <div class="card-body">
            <form method="post" id="createMeasurement" action="<?php echo e(url('admin/product_measurement/save')); ?>"
                enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo e($id); ?>">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Measurement Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?php echo e($name); ?>"
                                placeholder="Enter measurement name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Measurement Name (Arabic) <span class="text-danger">*</span></label>
                            <input type="text"
                                name="name_arabic"
                                class="form-control text-end"
                                dir="rtl"
                                value="<?php echo e($name_arabic); ?>"
                                placeholder="أدخل اسم القياس"
                                required>
                        </div>
                    </div>

                    <div class="col-md-6 d-none">
                        <div class="form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?php echo e($sort_order); ?>"
                                placeholder="Enter sort order">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="active">
                                <option value="1" <?php if($active == '1'): ?> selected <?php endif; ?>>Active</option>
                                <option value="0" <?php if($active == '0'): ?> selected <?php endif; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row d-none">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Enter description"><?php echo e($description); ?></textarea>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <button type="submit" class="btn-custom btn">Save</button>
                            <a href="<?php echo e(url('admin/product_measurement')); ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        $(function() {
            $('body').off('submit', '#createMeasurement');
            $('body').on('submit', '#createMeasurement', function(e) {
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
                                window.location.href = "<?php echo e(url('admin/product_measurement')); ?>";
                            }, 1500);
                        } else {
                            if (res['errors']) {
                                $.each(res['errors'], function(key, value) {
                                    $form.find('[name="' + key + '"]').addClass('is-invalid');
                                    $(
                                        '<div class="invalid-feedback" style="display: block;">' +
                                        value + '</div>').insertAfter($form.find('[name="' +
                                        key + '"]'));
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
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product_measurement/create.blade.php ENDPATH**/ ?>