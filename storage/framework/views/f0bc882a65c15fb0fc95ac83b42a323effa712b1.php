<!-- Feature Tags (English) -->
<div class="card mb-2">
    <div class="card-body">
        <div class="row  d-flex justify-content-between align-items-center">
            <div class="col-md-12 form-group other-specs-wrap">
            <div class="top-bar d-flex justify-content-between align-items-center">
                <legend class="">Feature Tags</legend>
                <button class="btn btn-primary pull-right d-inline-flex align-items-center" type="button"
                    data-role="add-spec"><i class="flaticon-plus-1 mr-2"></i>Add</button>
            </div>

                <input type="hidden" id="spec_counter" value="0">
                <div id="spec-holder">
                    <?php if(!empty($specs)): ?>
                        <?php
                        $i = 0;
                        $enSpecsCount = 0;
                        ?>
                        <?php $__currentLoopData = $specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(!empty($spec->spec_title) || !empty($spec->spec_descp)): ?>
                                <div class="row">
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec[<?php echo e($enSpecsCount); ?>][title]" placeholder="Enter Your Keyword"
                                            value="<?php echo e($spec->spec_title ?? ''); ?>" class="form-control jqv-input"
                                            data-jqv-required="true">
                                    </div>
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec[<?php echo e($enSpecsCount); ?>][description]"
                                            placeholder="Description" class="form-control jqv-input"
                                            data-jqv-required="true" value="<?php echo e($spec->spec_descp ?? ''); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-warning" data-role="remove-spec"><i class="flaticon-minus-2"></i></button>
                                    </div>
                                </div>
                                <?php $enSpecsCount++; ?>
                            <?php endif; ?>
                            <?php $i++; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <script>
                            document.getElementById('spec_counter').value = <?php echo e($enSpecsCount); ?>;
                        </script>
                    <?php endif; ?>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- Feature Tags (Arabic) - Optional -->
<div class="card mb-2">
    <div class="card-body">
        <div class="row  d-flex justify-content-between align-items-center">
            <div class="col-md-12 form-group other-specs-wrap">
            <div class="top-bar d-flex justify-content-between align-items-center">
                <legend class="">Feature Tags (Arabic) <span class="badge badge-info ml-2">Optional</span></legend>
                <button class="btn btn-primary pull-right d-inline-flex align-items-center" type="button"
                    data-role="add-spec-ar"><i class="flaticon-plus-1 mr-2"></i>Add</button>
            </div>

                <input type="hidden" id="spec_counter_ar" value="0">
                <div id="spec-holder-ar">
                    <?php if(!empty($specs)): ?>
                        <?php
                        $i = 0;
                        $arSpecsCount = 0;
                        ?>
                        <?php $__currentLoopData = $specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(!empty($spec->spec_title_ar) || !empty($spec->spec_descp_ar)): ?>
                                <div class="row">
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec_ar[<?php echo e($arSpecsCount); ?>][title_ar]" placeholder="أدخل الكلمة الرئيسية بالعربية"
                                            value="<?php echo e($spec->spec_title_ar ?? ''); ?>" class="form-control jqv-input text-end" dir="rtl">
                                    </div>
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec_ar[<?php echo e($arSpecsCount); ?>][description_ar]"
                                            placeholder="الوصف بالعربية" class="form-control jqv-input text-end" dir="rtl" value="<?php echo e($spec->spec_descp_ar ?? ''); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-warning" data-role="remove-spec-ar"><i class="flaticon-minus-2"></i></button>
                                    </div>
                                </div>
                                <?php $arSpecsCount++; ?>
                            <?php endif; ?>
                            <?php $i++; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <script>
                            document.getElementById('spec_counter_ar').value = <?php echo e($arSpecsCount); ?>;
                        </script>
                    <?php endif; ?>
                </div>

            </div>

        </div>

    </div>

</div>

   <div class="card mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="top-bar d-flex justify-content-between align-items-center mb-3">
                                    <legend>Item Details</legend>
                                    <button class="btn btn-primary d-inline-flex align-items-center" type="button" data-role="add-item">
                                        <i class="flaticon-plus-1 mr-2"></i>Add
                                    </button>
                                </div>
                                
                                <input type="hidden" id="item_counter" value="<?php echo e(count($prod_features ?? [])); ?>">
                
                                <!-- Item Holder -->
                                <div id="item-holder">
                                    <?php if(!empty($prod_features)): ?>
                                        <?php $j = 0; ?>
                                        <?php $__currentLoopData = $prod_features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="row align-items-center mb-3">
                                                <!-- Name Input -->
                                                <div class="col-md-3 form-group">
                                                    <input type="text" 
                                                           name="item[<?php echo e($j); ?>][name]" 
                                                           placeholder="Name"
                                                           value="<?php echo e($item->feature_title); ?>" 
                                                           class="form-control jqv-input"
                                                           data-jqv-required="true">
                                                </div>
                                                <div class="col-md-3 form-group">
                                                    <input type="text" name="item[<?php echo e($j); ?>][name_ar]" placeholder="Name (AR)"
                                                        value="<?php echo e($item->feature_title_ar ?? ''); ?>" class="form-control jqv-input text-right">
                                                </div>
                
                                                <!-- Feature Dropdown -->
                                                <div class="col-md-4 form-group">
                                                    <select data-url="<?php echo e(url('admin/sellers_by_categories')); ?>" 
                                                            class="form-control jqv-input product_catd select2"
                                                            name="item[<?php echo e($j); ?>][feature_ids]" 
                                                            data-role="select2" 
                                                            data-placeholder="Select Features"
                                                            data-allow-clear="true"
                                                            data-parsley-required-message="Select Feature">
                                                        <?php $__currentLoopData = $all_features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($feature->id); ?>" 
                                                                <?php echo e($item->product_feature_id == $feature->id ? 'selected' : ''); ?>>
                                                                <?php echo e($feature->name); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                
                                                <!-- Remove Button -->
                                                <div class="col-md-2 text-center">
                                                    <button type="button" class="btn btn-warning" data-role="remove-item">
                                                        <i class="flaticon-minus-2"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <?php $j++; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>
                
                               
                            </div>
                        </div>
                    </div>
                </div>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/feature-tags-fields.blade.php ENDPATH**/ ?>