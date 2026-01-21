<option value="">Select Brand</option>
<?php $__currentLoopData = $brand; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cnt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $isSelected = false;
        if(!empty($brands)) {
            // $brands is already decoded array from controller
            $isSelected = in_array($cnt->id, array_map('strval', $brands));
        }
    ?>
    <option value="<?php echo e($cnt->id); ?>" <?php echo e($isSelected ? 'selected' : ''); ?>>
        <?php echo e($cnt->name); ?><?php if(!empty($cnt->name_ar)): ?> (<?php echo e($cnt->name_ar); ?>)<?php endif; ?>
    </option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/brands.blade.php ENDPATH**/ ?>