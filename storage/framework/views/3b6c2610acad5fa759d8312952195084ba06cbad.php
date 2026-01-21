<?php $__env->startSection('header'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
<script src="https://cdn.jsdelivr.net/npm/tinymce@5.9.1/tinymce.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="card mb-5">
        <div class="card-body">
            <div class="">
                <form method="post" id="admin-form" action="<?php echo e(url('admin/webbanners/save')); ?>" enctype="multipart/form-data"
                    data-parsley-validate="true">
                    <input type="hidden" name="id" id="cid" value="<?php echo e($id); ?>">
                    <?php echo csrf_field(); ?> 

                    <div class="row">

                        <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Title<b class="text-danger">*</b></label>
                                    <input type="text" name="name" class="form-control" required
                                        data-parsley-required-message="Enter Name" value="<?php if($testimonial!=null): ?><?php echo e($testimonial->name); ?><?php endif; ?>">
                                </div>
                        </div>

                     
                      

                        <div class="col-lg-6 d-none">
                                <div class="form-group">
                                    <label>Description<b class="text-danger">*</b></label>
                                    <!--  -->
                                    <textarea   id="description" name="description" class="form-control description" ><?php if($testimonial!=null): ?><?php echo e($testimonial->description); ?><?php endif; ?></textarea>
                                </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Image <small class="text-muted">(Preferred dimensions: 1080px × 342px)</small></label><br>
                                <input type="file" name="image" class="form-control" <?php if(empty($id)): ?> required <?php endif; ?> data-role="file-image" data-preview="image-preview" data-parsley-trigger="change"
                                    data-parsley-fileextension="jpg,png,gif,jpeg"
                                    data-parsley-fileextension-message="Only files with type jpg,png,gif,jpeg are supported">
                                    

                                    <img id="image-preview" style="width:90px; height:90px; object-fit: cover;" class="img-fluid rounded-circle mt-2"
                                    src="<?php if($testimonial!=null): ?><?php echo e($testimonial->banner_image); ?><?php else: ?><?php echo e(asset('admin-assets/assets/img/placeholder.jpg')); ?><?php endif; ?>">
                          </div>
                        </div>
                        <div class="col-md-6 d-none">
                            <div class="form-group">
                                <label>Button Link</label>
                                <input type="url" name="button_link" class="form-control"
                                    value="<?php if($testimonial!=null): ?><?php echo e($testimonial->button_link); ?><?php endif; ?>">
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <label>Applies To *</label>
                            <select name="applies_to" id="applies_to" class="form-control" required>
                                <option value="0">None</option>
                                <option value="1" <?php echo e(($testimonial && $testimonial->applies_to==1) ? 'selected' : ''); ?>>Category</option>
                                <option value="2" <?php echo e(($testimonial && $testimonial->applies_to==2) ? 'selected' : ''); ?>>Product</option>

                            </select>
                        </div>
                        <div id="browse_category" class="form-group col-md-6" style="display:none;">
                            <label>Category *</label>
                            <select name="category_id" class="form-control select2">
                                <option value="">Select a category</option>
                                <?php $__currentLoopData = $category_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($id); ?>" <?php echo e(($testimonial && $testimonial->category_id==$id) ? 'selected' : ''); ?>><?php echo e($name); ?></option>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div id="browse_product" class="form-group col-md-6" style="display:none;">
                            <label>Product *</label>
                            <select name="product_id" class="form-control select2">
                                <option value="">Select a product</option>
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($product->id); ?>" <?php echo e(($testimonial && $testimonial->product_id==$product->id) ? 'selected' : ''); ?>><?php echo e($product->product_name); ?></option>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control">
                                    <option <?= ($testimonial!=null &&  $testimonial->active== 1) ? 'selected' : '' ?> value="1">Active</option>
                                    <option <?= ($testimonial!=null &&  $testimonial->active== 0) ? 'selected' : '' ?> value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12 mt-2">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            <div class="col-xs-12 col-sm-6">
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
    <script>
        App.initFormView();
        // $(document).ready(function() {
        //     if (!$("#cid").val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     }
        // });
        // $(".parent_cat").change(function() {
        //     if (!$(this).val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     } else {
        //         $(".b_img_div").addClass("d-none");
        //     }
        // });
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            tinymce.triggerSave();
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
                timeout: 600000,
                dataType: 'json',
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
                            var m = res['message'] ||
                            'Unable to save category. Please try again later.';
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message'], 'Success!');
                                setTimeout(function(){
                                    window.location.href = App.siteUrl('/admin/webbanners');
                                },1500);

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
        $(function () {

            $("#rateYo").rateYo({
                starWidth: "30px",
                rating: $('#rating').val(),
                spacing: "5px",
                ratedFill: "#ed5636",
                halfStar: true,
                onChange: function (rating, rateYoInstance) {

                  $('#rating').val(rating);
                }
            });

        });
    </script>
    <script>
$(function(){
    $('.select2').select2();

    function toggleAppliesTo(){
        $('#browse_category, #browse_product').hide();
        if($('#applies_to').val()==1) $('#browse_category').show();
        else if($('#applies_to').val()==2) $('#browse_product').show();
    }
    $('#applies_to').on('change',toggleAppliesTo);
    toggleAppliesTo();
});
</script>

    
<script>
    $(document).ready(function() {
     tinymce.init({
        selector: 'textarea.description',
        plugins: 'code',
        toolbar: 'undo redo | formatselect | bold italic | code',
        height: 300,
        setup: function (editor) {
            editor.ui.registry.addButton('code', {
                icon: 'sourcecode',
                tooltip: 'Insert Code',
                onAction: function (_) {
                    editor.windowManager.open({
                        title: 'Insert Code',
                        body: {
                            type: 'panel',
                            items: [
                            {
                                type: 'textarea',
                                name: 'code',
                                label: 'Code',
                                multiline: true,
                                minHeight: 200
                            }
                            ]
                        },
                        buttons: [
                        {
                            type: 'cancel',
                            text: 'Cancel'
                        },
                        {
                            type: 'submit',
                            text: 'Insert',
                            primary: true
                        }
                        ],
                        onSubmit: function (api) {
                            var code = api.getData().code;
                            editor.insertContent('<pre><code>' + code + '</code></pre>');
                            api.close();
                        }
                    });
                }
            });
        }
    });

 });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.template.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/webbanners/create.blade.php ENDPATH**/ ?>