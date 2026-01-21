<?php $__env->startSection('header'); ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.js"></script>
<?php $__env->stopSection(); ?>
<?php
$vendorid = $_GET['vendor'] ?? '';
$inactive = 0;
if(!empty($vendorid))
{
    $seller_user_id = $vendorid;
    $inactive = 1;
}


?>

<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('admin.product.createProductComponents.styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="mb-5">
      <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
        <div class="">
            <form method="post" action="<?php echo e(url('/admin/product/add_product')); ?>" id="admin-form" enctype="multipart/form-data" data-parsley-validate="true">
                <input type="hidden" name="id" value="<?php echo e($id); ?>">
                <?php echo csrf_field(); ?>

                <div class="card mb-2">
                    <div class="card-body">
                        <div class="row justify-content-between align-items-center">
                            <input type="hidden" name="is_activity" value="<?php echo e(request()->activity_id); ?>">

                            <?php echo $__env->make('admin.product.createProductComponents.category-fields', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo $__env->make('admin.product.createProductComponents.brand-model-fields', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <div class="col-md-6 form-group">
                            <label><?php echo e($p_name); ?> Name<b class="text-danger">*</b></label>
                            <input type="text" name="product_name" required placeholder="Enter <?php echo e($p_name); ?> Name" class="form-control jqv-input" data-jqv-required="true" value="<?php echo e($name); ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label><?php echo e($p_name); ?> Name (Arabic)<b class="text-danger">*</b></label>
                            <input type="text" name="product_name_ar" required placeholder="أدخل اسم المنتج بالعربية" class="form-control jqv-input text-end" dir="rtl" data-jqv-required="true" value="<?php echo e($product_name_ar ?? ''); ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label><?php echo e($p_name); ?> Part Number<b class="text-danger">*</b></label>
                            <input type="text" name="product_part_number" required placeholder="Enter Part Number" class="form-control jqv-input" data-jqv-required="true" value="<?php echo e($product_part_number ?? ''); ?>">
                        </div>
                        <div class="col-md-6 form-group ">
                            <label>Status</label>
                            <select name="active" class="form-control">
                                <option <?= $active == 0 ? 'selected' : '' ?> value="0">Inactive</option>
                                <option <?= $active == 1 ? 'selected' : '' ?> value="1">Active</option>
                            </select>
                        </div>

                        
                        <input type="hidden" name="product_type" value="2">

                         <?php echo $__env->make('admin.product.createProductComponents.descriptions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo $__env->make('admin.product.createProductComponents.metadata-fields', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                        <?php echo $__env->make('admin.product.createProductComponents.shipping-dimensions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                      <div class="col-md-3 form-group d-none">
                            <label>No of Box</label>
                            <input type="text" name="boxcount" value="<?php if(!empty($product->boxcount)): ?><?php echo e($product->boxcount); ?> <?php else: ?> 0 <?php endif; ?>" class="form-control" 
                                data-parsley-required-message="Enter No of Box">
                              
                        </div>

                        </div>
                    </div>
                </div>


                <?php echo $__env->make('admin.product.createProductComponents.variant-fields', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <?php echo $__env->make('admin.product.createProductComponents.product-images', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <?php echo $__env->make('admin.product.createProductComponents.feature-tags-fields', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                <!-- Submit Button -->
                <div class="col-md-12 text-center mt-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                </div>
                
                
                
                


                

            
            </form>
        </div>
    </div>
    
    

    <div class="modal fade" id="crop_modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
       <div class="modal-content">
          <div class="modal-header">
             <h5 class="modal-title" id="modalLabel">Crop Image</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
             </button>
          </div>
          <div class="modal-body">
             <div class="img-container">
                <div class="row">
                   <div class="col-md-8">
                      <img id="image_crop_section" src="">
                   </div>
                   
                </div>
             </div>
          </div>
          <div class="modal-footer">
             <button type="button" class="btn btn-primary" id="crop">Crop</button>
          </div>
       </div>
    </div>
 </div>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('script'); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script> 
        $('.form-control').on("click", function (e) {
    $(this).closest('div.form-group').find(".invalid-feedback").html("");
    $(this).closest('div.form-group').find(".invalid-feedback").remove('invalid-feedback');
    $(this).closest('div.form-group').find(".is-invalid").removeClass("is-invalid");

});
$('.form-control').on("change", function (e) {
    $(this).closest('div.form-group').find(".invalid-feedback").html("");
    $(this).closest('div.form-group').find(".invalid-feedback").remove('invalid-feedback');
    $(this).closest('div.form-group').find(".is-invalid").removeClass("is-invalid");

});

$('body').off('keyup','[data-role="regular-price"]');
        $('body').on('keyup','[data-role="regular-price"]',function(){
            let itemHolder = $(this);
            itemHolder.parent().parent().parent().find('[data-role="sale-price"]').val(itemHolder.val());
        });
$('body').off('change','[data-role="sale-price"]');
$('body').on('change', '[data-role="sale-price"]', function () {
    let itemHolder = $(this);
     let reg_price = parseFloat(itemHolder.parent().parent().parent().find('[data-role="regular-price"]').val());
    let sale_price = parseFloat(itemHolder.val());

    console.log(sale_price, reg_price); // for debugging

    if (sale_price > reg_price) {
        App.alert("Sale price cannot be greater than regular price");
        itemHolder.val(reg_price);
    }
});
var validNumber = new RegExp(/^\d*\.?\d*$/);
var lastValid = 0;
function validateNumber(elem) {
  if (validNumber.test(elem.value)) {
    lastValid = elem.value;
  } else {
    elem.value = lastValid;
  }
}
</script>
    <script>
        App.initFormView();
        
        
        $(document).ready(function() {
            $('.select2').select2();
        });
        $('body').on("click", '[data-role="remove-item"]', function() {
            $(this).parent().parent().remove();
        });
        const allFeatures = <?php echo json_encode($all_features); ?>;
    const url = "<?php echo url('admin/sellers_by_categories'); ?>";
    $('[data-role="add-item"]').click(function() {
    let itemCounter = parseInt($("#item_counter").val(), 10); // Ensure it's parsed as an integer
    itemCounter++;

    const url = $('#item-holder').data('url'); // Ensure `url` is dynamically fetched if needed
    const allFeatures = <?php echo json_encode($all_features); ?>; // Embed all features from PHP

    let features_html = `<select class="form-control jqv-input product_catd select2" 
                name="item[${itemCounter}][feature_ids]" 
                data-url="${url}" 
                data-role="select2" 
                data-placeholder="Select Feature"
                data-allow-clear="true" 
                data-parsley-required-message="Select Feature">`;

    // Add options dynamically
    allFeatures.forEach(feature => {
        features_html += `<option value="${feature.id}">${feature.name}</option>`;
    });

    features_html += `</select>`;

    const html = `
        <div class="row">
            <div class="col-md-3 form-group">
                <input type="text" name="item[${itemCounter}][name]" placeholder="Name"
                    class="form-control jqv-input" data-jqv-required="true">
            </div>
             <div class="col-md-3 form-group">
                <input type="text" name="item[${itemCounter}][name_ar]" placeholder="Name (AR)"
                    class="form-control jqv-input text-right">
            </div>
            <div class="col-md-5 form-group">
                ${features_html}
            </div>
            <div class="col-md-2 form-group">
                <button type="button" class="btn btn-danger" data-role="remove-item">
                    <i class="flaticon-minus-2"></i>
                </button>
            </div>
        </div>`;

    $("#item_counter").val(itemCounter); // Update counter value
    $('#item-holder').append(html); // Append new HTML

    // Reinitialize select2 for dynamically added select
    $('.select2').select2();
});

        var form_uploaded_images = {};
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);
            var i = 0;

            $.each(form_uploaded_images, function (k, v) {
                    if ( k == 'product-simple-image' ) {
                        formData.delete('product_simple_image[]');
                        i = 0;
                        $.each(v, function (k1, v1) {
                            formData.append('product_simple_image_'+i, v1);
                            i++;
                        });
                    } else {
                        var k_idx = k.split(/\s*\-\s*/g);
                        k_idx = k_idx[k_idx.length-1];
                        formData.delete('product_variant_image_'+k_idx+'[]');
                        i = 0;
                        $.each(v, function (k1, v1) {
                            formData.append('product_variant_image_'+k_idx+'_'+i, v1);
                             i++;
                        });
                    }
                });

                // Process gallery images - get directly from file input like feature image
                var galleryInput = document.getElementById('gallery-images-input');
                if (galleryInput && galleryInput.files.length > 0) {
                    // Remove the default gallery_images[] field
                    formData.delete('gallery_images[]');

                    // Add each file with indexed naming
                    for (var gi = 0; gi < galleryInput.files.length; gi++) {
                        formData.append('gallery_images_' + gi, galleryInput.files[gi]);
                        console.log('Appending gallery_images_' + gi + ':', galleryInput.files[gi].name, galleryInput.files[gi].size + ' bytes');
                    }
                    // Set the counter
                    formData.set('gallery_image_counter', galleryInput.files.length);
                    console.log('Submitting ' + galleryInput.files.length + ' gallery images');
                } else {
                    console.log('No gallery images selected in input');
                }

                var videoInput = document.getElementById('product-video-input');
                if (videoInput && videoInput.files.length > 0) {
                    formData.append('product_video', videoInput.files[0]);
                }

                // Collect Model Options with Years from ALL brand/model sections
                var modelOptionsData = [];
                var allBrandModelIds = []; // Collect all brand-model combinations

                $('.model-options-body tr[data-option-id]').each(function() {
                    var $row = $(this);
                    var optionId = $row.data('option-id');
                    var modelId = $row.data('model-id');
                    var brandId = $row.data('brand-id');
                    var startYear = parseInt($row.find('.start-year-input').val()) || null;
                    var endYear = parseInt($row.find('.end-year-input').val()) || null;
                    var yearsCell = $row.find('.years-included-cell');
                    var years = yearsCell.data('years') || [];

                    // Only include options that have years selected
                    if(years.length > 0) {
                        modelOptionsData.push({
                            option_id: optionId,
                            model_id: modelId,
                            brand_id: brandId,
                            start_year: startYear,
                            end_year: endYear,
                            years: years
                        });
                    }

                    // Track brand-model pairs
                    var pairKey = brandId + '-' + modelId;
                    if(allBrandModelIds.indexOf(pairKey) === -1) {
                        allBrandModelIds.push(pairKey);
                    }
                });

                // Collect all model IDs from all brands
                var allModelIds = [];
                $('.brand-models-select').each(function() {
                    var selectedModels = $(this).val() || [];
                    selectedModels.forEach(function(modelId) {
                        if(allModelIds.indexOf(modelId) === -1) {
                            allModelIds.push(modelId);
                        }
                    });
                });

                // Add to formData
                if(modelOptionsData.length > 0) {
                    formData.set('model_option_ids', JSON.stringify(modelOptionsData));
                    console.log('Model Options Data being sent (from multiple brands/models):', modelOptionsData);
                } else {
                    formData.delete('model_option_ids');
                }

                // Set brand_model_ids as the collected model IDs
                if(allModelIds.length > 0) {
                    formData.delete('brand_model_ids[]');
                    allModelIds.forEach(function(modelId) {
                        formData.append('brand_model_ids[]', modelId);
                    });
                    console.log('Model IDs being sent:', allModelIds);
                }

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
                            <?php if(request()->activity_id): ?>
                                window.location.href = App.siteUrl('/admin/products')+'?activity_id=<?php echo e(request()->activity_id); ?>';
                            <?php else: ?>
                                window.location.href = App.siteUrl('/admin/products');
                            <?php endif; ?>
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

        // Add attribute
        $('body').off('click', '[data-role="add-attribute"]');
        $('body').on('click', '[data-role="add-attribute"]', function(e) {
            e.preventDefault();
            var attr_id = $('[name="select_attribute"]').val();
            if ( attr_id != '' ) {
                $('[data-attribute-id="'+ attr_id +'"]').show();
                $('[data-attribute-id="'+ attr_id +'"]').find('select.select2').select2();
                $('[name="select_attribute"]').val('').trigger('change');
            }
        });

        // Remove attribute
        $('body').off('click', '[data-role="remove-attribute"]');
        $('body').on('click', '[data-role="remove-attribute"]', function(e) {
            e.preventDefault();
            var $box = $(this).closest('.form-group');
            $box.find('.select2').val(null).trigger('change');
            $box.closest('[data-role="attribute-col"]').hide();
        });

         $('body').off('change', '[data-role="attribute-select"]');
        $('body').on('change', '[data-role="attribute-select"]', function (e) { 
            var $t = $(this);
            var action = $('#mode').val();
            
            if ( action == 'Create' ) { 
                var formData = $('[name^="product_attribute"]').serializeArray();
                $('#variant-ajax-loading').show();
                $.ajax({
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    enctype: 'multipart/form-data',
                    url: "<?php echo e(url('admin/products/loadProductVariations')); ?>?activity_id=<?php echo e(request()->activity_id); ?>",
                    data: formData,
                    dataType: 'json',
                    success: function(data) {
                        $('#product-multi-variant')
                            .show()
                            .html(data['html']);
                    }
                })
            }
        });


        // Selecting a new attribute
        $('body').on('select2:select', '[data-role="attribute-select"]', function (e) {
            var $t = $(this);            
            var action = $('#mode').val();

            if ( action == 'edit' ) {
                var attr_val_id = e.params.data.id;
                var variant_count = $('#product-multi-variant-accordion').data('variant-count');
                var formData = $t.closest('[data-role="attribute-col"]').siblings().find('[name^="product_attribute"]').serializeArray();
                formData.push({name: 'product_id', 'value': $('[name="id"]').val()});
                formData.push({name: 'attr_val_id', value: attr_val_id});
                formData.push({name: 'start_index', value: variant_count});
            
                

                $.ajax({
                    type: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    enctype: 'multipart/form-data',
                    url: '<?php echo e(url("admin/products/linkNewAttrForProduct")); ?>',
                    data: formData,
                    dataType: 'json',
                    success: function(data) {
                        if ( data['status'] == 0 ) {
                            var msg = data['message']||'Unable to add new attribute. Please try again later.';
                            App.Growl([msg, 'warning']);
                            $t.find('option[value="'+ attr_val_id +'"]').prop("selected", false);
                            $t.select2('destroy');
                            $t.select2();
                            return false;
                        } else if ( data['status'] == 1 ) {
                            $('#product-multi-variant-accordion').data('variant-count', data['total_variants']);
                           console.log(data['html']);
                            if ( typeof data['html'] !== 'undefined' ) { console.log('fff');
                                $('#product-multi-variant').append(data['html']);
                            }
                             
                        } 

                        let total_variants = data['total_variants'];
                        let num = total_variants - 1;
                        
                    }
                })

               
            }
        });

        // Removing an attribute
        $('body').on('select2:unselect', '[data-role="attribute-select"]', function (e) {
            var $t = $(this);
            var action = $t.closest('form').data('action');

            if ( action == 'edit' ) {
                var attr_val_id = e.params.data.id;
                App.confirm({
                    title: 'Confirm Action',
                    body: 'Are you sure that you want to remove this attribute? This action can\'t be undone.',
                    onConfirm: function() {
                        $.blockUI();
                        var $def = $.Deferred();
                        var product_id = $('[name="id"]').val();                    
                        $.post(App.siteUrl('admin/products/unlinkAttrFromProduct'), { 'product_id': product_id, 'attr_val_id': attr_val_id }, function (data) {
                            $def.resolve(data);
                        });
                        $def.done(function (data) {
                            $.unblockUI();
                            if ( data['status'] == 0 ) {
                                var msg = data['message']||'Unable to remove attribute. Please try again later.';
                                App.alert([msg, 'warning']);
                            } else {
                                App.alert(['Done! attribute removed successfully.', 'success']);
                                location.reload();
                            }
                        });
                    }
                });

                $t.find('option[value="'+ attr_val_id +'"]').prop("selected", true);
                $t.select2('destroy');
                $t.select2();
                return false;
            }
        });

         var config = {
        'list_page_url': 'vendor_products',
        'rateYo': {
            // rating: 4.5,
            readOnly: true,
            starWidth: "20px",
            normalFill: "#e0e0e0",
            ratedFill: "#d2a07a"
        },
        'max_image_uploads': 5,
        'image_allowed_types': [
            'image/gif',
            'image/png',
            'image/jpg',
            'image/jpeg',
            'image/svg+xml'
        ],
    }
    var file_upload_index = 1;
         // Preview of uploaded image
        $('body').off('change', '[data-role="product-img-upload"]');
        $('body').on('change', '[data-role="product-img-upload"]', function (e) {
            e.preventDefault();            
            var _URL = window.URL || window.webkitURL;
            
            var $parent = $(this).closest('div.uploaded-prev-imd');            
            var $imgBox = $('<div class="uploaded-prev-imd"><img /><a href="javascript:void(0)" class="del-product-img" data-role="product-img-trash" data-image-file=""><i class="flaticon-delete"></i> Delete</a></div>');
            var image_key = App.makeSafeName($(this).attr('name'), '-');
            var countval = $(this).attr('counter');
            var counter = $parent.siblings('div.uploaded-prev-imd').length;
            var vval = 0;
            for (var i = 0; i < (this.files).length; i++) {
                if ( counter >= config.max_image_uploads ) {
                    return false;
                }
                counter++;
                (function(file) { 
                    var img = new Image();
                    img.src = _URL.createObjectURL(file);
                    img.onload = function() { 
                    var maxwidth = '<?php echo  config('global.product_image_width')?>';
                    var maxheight = '<?php echo config('global.product_image_height')?>';  
                       
                        
                            if( $.inArray(file['type'], config.image_allowed_types) == -1 ) {
                                swal('Oops!', 'Please upload image files (gif, png or jpg)', 'warning');
                                return false;
                            }
                            var reader  = new FileReader();
                            reader.onloadend = function () { 
                                var $clone = $imgBox.clone();
                                $clone.append('<img src="'+reader.result+'" width="100" height="100">');
                                $clone.data('file-uid', file_upload_index);
                                //$clone.find('img').attr('src', reader.result);
                                $clone.insertBefore($parent);
                                if ( $parent.siblings('div.uploaded-prev-imd').length == config.max_image_uploads ) {
                                    $parent.hide();
                                }
                                if ( typeof(form_uploaded_images[image_key]) === 'undefined' ) {
                                    form_uploaded_images[image_key] = {};
                                }
                                vval = $('#image_counter_'+countval).val();
                                vval++;
                                $('#image_counter_'+countval).val(vval);
                                form_uploaded_images[image_key][file_upload_index] = file;
                                $('#image_counter').val(file_upload_index);
                                file_upload_index++;

                            };
                            reader.readAsDataURL(file);
                        
                    };
                            
                })(this.files[i]);
            }
        });

    $(document).on('click','.del-product-img',function(){ 
        var image = $(this).attr('data-image-file');
        var $imgList = $(this).closest('div.upload-img-product-items');
        var $target = $(this).closest('div.uploaded-prev-imd');
        var product_id = $('[name="id"]').val();
        var product_type = $('[name="product_type"]').val();
        var variant_id = $imgList.data('variant-id');  
        if(image!="") { 
            $.ajax({
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                enctype: 'multipart/form-data',
                url: '<?php echo e(url("admin/products/removeProductImage")); ?>',
                data: { 'image': image, 'product_type': product_type,'product_id':product_id,'variant_id':variant_id },
                dataType: 'json',
                success: function(data) {
                    if ( data['status'] == 0 ) {
                            var msg = data['message']||'Unable to remove attribute. Please try again later.';
                            App.alert([msg, 'warning']);
                        } else {
                            App.alert(['Done! Image removed successfully.', 'success']);
                            $(this).parent().find('.uploaded-prev-imd').remove();
                            $target.remove();
                            refreshUploadInputVisibility($imgList);
                            
                        }
                }
            }) 
        }else { 
            $target.remove();
            $(this).parent().find('.uploaded-prev-imd').remove();
            refreshUploadInputVisibility($imgList);
        }  
    })
    function refreshUploadInputVisibility($container) {
        var currentCount = $container.find('.uploaded-prev-imd').not('.input-upload-file-column').length;

        if (currentCount < 5) {
            $container.find('.input-upload-file-column').show();
        } else {
            $container.find('.input-upload-file-column').hide();
        }
    }

    $(document).on('click','.default_attribute_id',function(){
        var sel = $(this).val();
        $('.default_attribute_id').attr('checked',false);
        $(this).attr('checked',true);

    })
    </script>
     <script>
$(document).ready(function () {
  
    const maxVideoSizeMB = 50; // Maximum allowed video size (50MB)

    // Using event delegation to make sure we target the element correctly
    $(document).on('change', '#product-video-input', function (e) {
        
        const file = e.target.files[0];
        const previewContainer = $('#video-preview-container');
        const previewVideo = $('#video-preview');

        // If no file is selected, return early
        if (!file) {
            return;
        }

        // Size check: If video exceeds 50MB
        if (file.size > maxVideoSizeMB * 1024 * 1024) {
            alert('Video exceeds 50MB limit.');
            $(this).val(''); // Clear the input
            previewContainer.hide(); // Hide the preview container
            return;
        }

        // Set the preview
        const videoURL = URL.createObjectURL(file);
        previewVideo.attr('src', videoURL);
        previewContainer.show(); // Show the preview container
    });

    // Remove video preview when clicking the "Remove" button
    $(document).on('click', '.del-product-video', function () {
        $('#video-preview').attr('src', ''); // Clear the preview video
        $('#product-video-input').val(''); // Reset the file input
        $('#video-preview-container').hide(); // Hide the preview container
        $('#delete-product-video-flag').val('1');
    });
});
</script>
    <script>
$(document).ready(function() {
    let productDetailCounter = parseInt($("#product_detail_counter").val(), 10) || 0;

    $('body').on("click", '[data-role="add-product-detail"]', function() {
        productDetailCounter++;
        $("#product_detail_counter").val(productDetailCounter);

        const html = `
            <div class="row align-items-center mb-3">
                <div class="col-md-10 form-group">
                    <input type="text" name="product_detail[${productDetailCounter}][name]" placeholder="Product Detail Name"
                        class="form-control jqv-input" data-jqv-required="true" required>
                </div>
                <div class="col-md-2 text-center">
                    <button type="button" class="btn btn-danger" data-role="remove-product-detail">
                        <i class="flaticon-minus-2"></i>
                    </button>
                </div>
            </div>`;

        $('#product-detail-holder').append(html);
    });

    $('body').on("click", '[data-role="remove-product-detail"]', function() {
        $(this).closest('.row').remove();
    });
});
</script>

<script>
$(document).ready(function() {
    console.log('Product images script loaded');

    // Feature Image Upload - Shows preview only (NO DELETE BUTTON)
    $('body').off('change', '[data-role="feature-img-upload"]');
    $('body').on('change', '[data-role="feature-img-upload"]', function(e) {
        console.log('Feature image upload triggered');

        var $parent = $(this).closest('div.uploaded-prev-imd');
        var $imgBox = $('<div class="uploaded-prev-imd"><img /></div>');

        var file = this.files[0];
        console.log('File selected:', file);

        if (file) {
            // Validate file type
            var validTypes = ['image/gif', 'image/png', 'image/jpg', 'image/jpeg'];
            if ($.inArray(file['type'], validTypes) == -1) {
                if (typeof swal !== 'undefined') {
                    swal('Oops!', 'Please upload image files (gif, png or jpg)', 'warning');
                } else {
                    alert('Please upload image files (gif, png or jpg)');
                }
                $(this).val('');
                return false;
            }

            // Validate file size (2MB = 2097152 bytes)
            if (file.size > 2097152) {
                if (typeof swal !== 'undefined') {
                    swal('Oops!', 'File size must not exceed 2MB', 'warning');
                } else {
                    alert('File size must not exceed 2MB');
                }
                $(this).val('');
                return false;
            }

            var reader = new FileReader();
            reader.onloadend = function() {
                console.log('Image loaded, showing preview');
                // Remove any existing preview
                $('#feature-image-container .uploaded-prev-imd:not(.input-upload-file-column)').remove();

                // Create and insert new preview
                var $clone = $imgBox.clone();
                $clone.find('img').attr('src', reader.result);
                $clone.insertBefore($parent);

                // Hide the upload button
                $parent.hide();

                console.log('Preview displayed successfully');
            };
            reader.readAsDataURL(file);
        } else {
            console.log('No file selected');
        }
    });

    // Gallery Images Upload - Shows preview, file stays on input
    $('body').off('change', '[data-role="gallery-img-upload"]');
    $('body').on('change', '[data-role="gallery-img-upload"]', function(e) {
        console.log('Gallery image upload triggered');

        var $parent = $(this).closest('div.uploaded-prev-imd');
        var $imgBox = $('<div class="uploaded-prev-imd"><img /><a href="javascript:void(0)" class="del-product-img" data-role="gallery-img-trash-new" data-image-file=""><i class="fas fa-times"></i></a></div>');
        var currentCounter = $('#gallery-images-container .uploaded-prev-imd').not('.input-upload-file-column').length;
        var maxImages = 10;

        // Check if adding these files would exceed max
        if (currentCounter + this.files.length > maxImages) {
            if (typeof swal !== 'undefined') {
                swal('Oops!', 'Maximum 10 gallery images allowed. You can upload ' + (maxImages - currentCounter) + ' more.', 'warning');
            } else {
                alert('Maximum 10 gallery images allowed. You can upload ' + (maxImages - currentCounter) + ' more.');
            }
            $(this).val('');
            return false;
        }

        // Validate and show previews
        var validFiles = [];
        for (var i = 0; i < this.files.length; i++) {
            var file = this.files[i];
            if ($.inArray(file['type'], ['image/gif', 'image/png', 'image/jpg', 'image/jpeg']) == -1) {
                if (typeof swal !== 'undefined') {
                    swal('Oops!', 'Please upload image files (gif, png or jpg)', 'warning');
                } else {
                    alert('Please upload image files (gif, png or jpg)');
                }
                $(this).val('');
                return false;
            }
            validFiles.push(file);
        }

        // Show previews for all valid files
        validFiles.forEach(function(file, index) {
            var reader = new FileReader();
            reader.onloadend = function() {
                var $clone = $imgBox.clone();
                $clone.find('img').attr('src', reader.result);
                $clone.attr('data-file-name', file.name);
                $clone.insertBefore($parent);

                // Hide upload button if max reached
                if ($('#gallery-images-container .uploaded-prev-imd').not('.input-upload-file-column').length >= maxImages) {
                    $parent.hide();
                }
            };
            reader.readAsDataURL(file);
        });

        console.log('Gallery images selected:', this.files.length);
    });

    // Delete Gallery Image (Existing saved)
    $('body').on('click', '[data-role="gallery-img-trash"]', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        var image = $(this).attr('data-image-file');
        var $target = $(this).closest('div.uploaded-prev-imd');
        var productId = $('[name="id"]').val();

        console.log('Delete gallery image clicked:', {
            image: image,
            productId: productId
        });

        // Check if this is a saved image
        if (!image || image === '') {
            console.log('No image file - removing preview only');
            $target.fadeOut(300, function() {
                $(this).remove();
                if ($('#gallery-images-container .uploaded-prev-imd').not('.input-upload-file-column').length < 10) {
                    $('#gallery-image-upload-box').show();
                }
            });
            return false;
        }

        // Show confirmation
        if (!confirm('Are you sure you want to delete this image?')) {
            return false;
        }

        // Show loading
        $target.css('opacity', '0.5');

        $.ajax({
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '<?php echo e(url("admin/products/removeProductImage")); ?>',
            data: {
                'image': image,
                'product_id': productId,
                'image_type': 'gallery',
                'from_gallery': 'true'
            },
            dataType: 'json',
            success: function(data) {
                console.log('Delete response:', data);

                if (data['status'] == 1) {
                    $target.fadeOut(300, function() {
                        $(this).remove();
                        if ($('#gallery-images-container .uploaded-prev-imd').not('.input-upload-file-column').length < 10) {
                            $('#gallery-image-upload-box').show();
                        }
                    });

                    if (typeof App !== 'undefined' && typeof App.alert === 'function') {
                        App.alert('Image deleted successfully', 'Success');
                    }
                } else {
                    $target.css('opacity', '1');
                    var errorMsg = data['message'] || 'Failed to delete image';
                    if (typeof App !== 'undefined' && typeof App.alert === 'function') {
                        App.alert(errorMsg, 'Error');
                    } else {
                        alert(errorMsg);
                    }
                }
            },
            error: function(xhr, status, error) {
                $target.css('opacity', '1');
                console.error('AJAX Error:', error);
                if (typeof App !== 'undefined' && typeof App.alert === 'function') {
                    App.alert('Error deleting image. Please try again.', 'Error');
                } else {
                    alert('Error deleting image. Please try again.');
                }
            }
        });

        return false;
    });

    // Delete Gallery Image (New upload - preview only)
    $('body').on('click', '[data-role="gallery-img-trash-new"]', function() {
        var $target = $(this).closest('div.uploaded-prev-imd');
        var fileName = $target.attr('data-file-name');

        console.log('Removing gallery preview:', fileName);

        // Remove the preview
        $target.remove();

        // Clear the file input so user can re-select
        $('#gallery-images-input').val('');

        // Show upload button if below max
        if ($('#gallery-images-container .uploaded-prev-imd').not('.input-upload-file-column').length < 10) {
            $('#gallery-image-upload-box').show();
        }
    });
});
</script>

    <?php echo $__env->make('admin.product.createProductComponents.variant-scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('admin.product.createProductComponents.category-scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('admin.product.createProductComponents.brand-scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('admin.product.createProductComponents.feature-tags-scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/create.blade.php ENDPATH**/ ?>