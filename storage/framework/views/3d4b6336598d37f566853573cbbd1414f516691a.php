
<div class="card mb-2">
    <div class="card-body">
        <div class="row d-flex justify-content-between align-items-center">
            

            <input type="hidden" name="mode" id="mode" value="<?php echo e($mode); ?>">
            <div class="col-md-12 form-group">
                <fieldset id="product-attribute-wrapper" class="mt-3">
                    <label>Create Variants</label>
                    <div id="product-variant-alert" class="alert alert-warning mb-0" style="display:none;"></div>

                    
                    <div class="row mb-3" id="attribute-selectors">
                        <div class="col-md-6 form-group">
                            <label>First Attribute <b class="text-danger">*</b></label>
                            <select class="form-control" id="attribute_1" name="attribute_1" readonly disabled style="background-color: #e9ecef;">
                                <?php
                                    $grouped_attributes = [];
                                    foreach($attribute_list as $attr_id => $attr_data) {
                                        if(!isset($grouped_attributes[$attr_id])) {
                                            $grouped_attributes[$attr_id] = $attr_data['name'];
                                        }
                                    }
                                    $attr_keys = array_keys($grouped_attributes);
                                    $first_attr_id = $attr_keys[0] ?? '';
                                    $second_attr_id = $attr_keys[1] ?? '';
                                ?>
                                <?php $__currentLoopData = $grouped_attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr_id => $attr_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($attr_id); ?>" <?php echo e($attr_id == $first_attr_id ? 'selected' : ''); ?>><?php echo e($attr_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            
                            <input type="hidden" name="attribute_1" value="<?php echo e($first_attr_id); ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Second Attribute <b class="text-danger">*</b></label>
                            <select class="form-control" id="attribute_2" name="attribute_2" readonly disabled style="background-color: #e9ecef;">
                                <?php $__currentLoopData = $grouped_attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr_id => $attr_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($attr_id); ?>" <?php echo e($attr_id == $second_attr_id ? 'selected' : ''); ?>><?php echo e($attr_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            
                            <input type="hidden" name="attribute_2" value="<?php echo e($second_attr_id); ?>">
                        </div>
                    </div>

                    <div id="product-multi-variant" class="mt-3 mb-3">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label>Product Variants</label>
                            <button type="button" class="btn btn-primary" id="add-variant-btn">
                                <i class="flaticon-plus-1 mr-2"></i>Add Variant
                            </button>
                        </div>
                        <div id="variants-container">
                            
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/variant-fields.blade.php ENDPATH**/ ?>