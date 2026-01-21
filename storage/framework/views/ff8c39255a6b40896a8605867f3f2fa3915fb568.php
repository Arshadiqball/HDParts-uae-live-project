<option value="">None</option>
<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <option <?php echo e($cat->id == $parent_id ? 'selected' : ''); ?> value="<?php echo e($cat->id); ?>">
        <?php echo e($cat->name); ?></option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>;<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/category/cat_options.blade.php ENDPATH**/ ?>