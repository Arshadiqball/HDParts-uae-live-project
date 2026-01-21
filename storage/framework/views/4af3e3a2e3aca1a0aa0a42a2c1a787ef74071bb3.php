<style>
    .uploaded-prev-imd {
        position: relative;
        display: inline-block;
        margin: 5px;
        width: 100px;
        height: 100px;
        overflow: hidden;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .uploaded-prev-imd img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .upload-img-product-items {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 10px 0;
    }
    .del-product-img {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(255, 0, 0, 0.8);
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
    }
    .del-product-img:hover {
        background: rgba(255, 0, 0, 1);
        transform: scale(1.1);
    }
    .del-product-img i {
        font-size: 12px;
    }
</style>

<div class="card mb-2">
    <div class="card-body">
        <div class="row">
            
            <div class="col-md-6">
                <div class="upload-product-img">
                    <label for="">Feature Image (Single Image)</label>
                    <div class="upload-img-product-items" id="feature-image-container">
                        <?php if(!empty($product->feature_image)): ?>
                            <div class="uploaded-prev-imd">
                                <img src="<?php echo e(get_uploaded_image_url($product->feature_image, 'product_image_upload_dir')); ?>" alt="Feature Image" />
                            </div>
                        <?php endif; ?>

                        <div class="uploaded-prev-imd input-upload-file-column" id="feature-image-upload-box">
                            <div class="image_wrap">
                                <label class="Pic_upload">
                                    <input type="file" <?php echo e(empty($product->feature_image)?'required':''); ?> name="feature_image" id="feature-image-input" class="upload_pro form-control" data-role="feature-img-upload" accept="image/*"
                                        data-parsley-fileextension="jpg,png,gif,jpeg"
                                        data-parsley-fileextension-message="Only files with type jpg,png,gif,jpeg are supported" />
                                    <i class="ti-plus"></i>
                                </label>
                            </div>
                        </div>
                    </div>
                    <small class="text-info">
                        Maximum size should be 2MB.<br> Allowed types are jpg, jpeg, png and gif.
                    </small>
                </div>
            </div>

            
            <div class="col-md-6">
                <div class="upload-product-img">
                    <label for="">Gallery Images (Maximum 10 images)</label>
                    <div class="upload-img-product-items" id="gallery-images-container">
                        <?php if(!empty($product->gallery_images)): ?>
                            <?php
                                $galleryImages = explode(',', $product->gallery_images);
                            ?>
                            <?php $__currentLoopData = $galleryImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galleryImage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="uploaded-prev-imd">
                                    <img src="<?php echo e(get_uploaded_image_url($galleryImage, 'product_image_upload_dir')); ?>" alt="Gallery Image" />
                                    <div class="del-product-img" data-role="gallery-img-trash" role="button" data-image-file="<?php echo e($galleryImage); ?>">
                                        <i class="fas fa-times"></i>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>

                        <div class="uploaded-prev-imd input-upload-file-column" id="gallery-image-upload-box">
                            <div class="image_wrap">
                                <label class="Pic_upload">
                                    <input type="file" <?php echo e(empty($product->gallery_images)?'required':''); ?> name="gallery_images[]" id="gallery-images-input" class="upload_pro form-control" data-role="gallery-img-upload" multiple accept="image/*"
                                        data-parsley-fileextension="jpg,png,gif,jpeg"
                                        data-parsley-fileextension-message="Only files with type jpg,png,gif,jpeg are supported" />
                                    <i class="ti-plus"></i>
                                </label>
                            </div>
                        </div>
                    </div>
                    <small class="text-info">
                        Maximum size should be 2MB per image.<br> Allowed types are jpg, jpeg, png and gif.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/product-images.blade.php ENDPATH**/ ?>