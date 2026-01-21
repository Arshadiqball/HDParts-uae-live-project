<!-- Product Condition, Supplier, Manufacturer, Origin -->
<div class="col-md-3 form-group">
    <label>Product Condition (Optional)</label>
    <select name="product_condition_id" class="form-control select2">
        <option value="">Select Condition</option>
        <?php $__currentLoopData = $product_conditions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $condition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($condition->id); ?>" <?php echo e($product_condition_id == $condition->id ? 'selected' : ''); ?>>
                <?php echo e($condition->name); ?><?php if(!empty($condition->name_arabic)): ?> (<?php echo e($condition->name_arabic); ?>)<?php endif; ?>
            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="col-md-3 form-group">
    <label>Product Supplier (Optional)</label>
    <select name="product_supplier_id" class="form-control select2">
        <option value="">Select Supplier</option>
        <?php $__currentLoopData = $product_suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($supplier->id); ?>" <?php echo e($product_supplier_id == $supplier->id ? 'selected' : ''); ?>>
                <?php echo e($supplier->name); ?><?php if(!empty($supplier->name_ar)): ?> (<?php echo e($supplier->name_ar); ?>)<?php endif; ?>
            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="col-md-3 form-group">
    <label>Product Manufacturer (Optional)</label>
    <select name="product_manufacturer_id" class="form-control select2">
        <option value="">Select Manufacturer</option>
        <?php $__currentLoopData = $product_manufacturers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manufacturer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($manufacturer->id); ?>" <?php echo e($product_manufacturer_id == $manufacturer->id ? 'selected' : ''); ?>>
                <?php echo e($manufacturer->name); ?><?php if(!empty($manufacturer->name_ar)): ?> (<?php echo e($manufacturer->name_ar); ?>)<?php endif; ?>
            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="col-md-3 form-group">
    <label>Product Origin (Optional)</label>
    <select name="product_origin_id" class="form-control select2">
        <option value="">Select Origin</option>
        <?php $__currentLoopData = $product_origins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $origin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($origin->id); ?>" <?php echo e($product_origin_id == $origin->id ? 'selected' : ''); ?>>
                <?php echo e($origin->name); ?><?php if(!empty($origin->name_arabic)): ?> (<?php echo e($origin->name_arabic); ?>)<?php endif; ?>
            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/metadata-fields.blade.php ENDPATH**/ ?>