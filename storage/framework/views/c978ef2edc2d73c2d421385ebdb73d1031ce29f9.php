<div class="col-md-4 form-group select-category-form-group ">
    <label>Category<b class="text-danger">*</b></label>
    <select class="form-control jqv-input select2" id="parent_category"
        name="parent_category_id" data-role="select2" data-placeholder="Select Category"
        data-allow-clear="true" required
        data-parsley-required-message="Select Category">
        <option value="">Select Category</option>
        <?php if(isset($category_list) && count($category_list) > 0): ?>
            <?php $__currentLoopData = $category_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent_cat_id => $parent_cat_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($parent_cat_id); ?>" <?php echo e($parent_category_id == $parent_cat_id ? 'selected' : ''); ?>>
                    <?php echo e($parent_cat_name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </select>
</div>

<div class="col-md-4 form-group">
    <label>Subcategory<b class="text-danger">*</b></label>
    <select data-url="<?php echo e(url('admin/sellers_by_categories')); ?>" class="form-control jqv-input select2"
        id="subcategory" name="subcategory_id" data-role="select2"
        data-placeholder="Select Subcategory"
        data-allow-clear="true" required
        data-parsley-required-message="Select Subcategory">
        <option value="">Select Category First</option>
    </select>
</div>

<div class="col-md-4 form-group">
    <label>Child Category</label>
    <select class="form-control jqv-input select2"
        id="child_category" name="child_category_id" data-role="select2"
        data-placeholder="Select Child Category"
        data-allow-clear="true">
        <option value="">Select Subcategory First</option>
    </select>
</div>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/category-fields.blade.php ENDPATH**/ ?>