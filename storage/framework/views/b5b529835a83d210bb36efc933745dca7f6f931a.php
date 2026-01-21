<form action="" method="get">
    <div class="row">
        <div class="col-md-3 form-group d-none">
            <label>Filter Products</label>
            <?php
            $filters = [
                        '1'=>'Product Title A-Z',
                        '2'=>'Product Title Z-A',
                        '3'=>'Created (Oldest First)',
                        '4'=> 'Created (Newest First)',
                        '5'=>'Updated (Oldest First)',
                        '6'=> 'Updated (Newest First)'
                         ]; 
             ?>
            <select class="form-control jqv-input product_cat" data-jqv-required="true"
            name="sort_type" data-role="select2" data-placeholder="Select Filter"
            data-allow-clear="true">
            <option value="">Filter Products</option>
            <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <?php if(isset($_GET['sort_type']) && $_GET['sort_type'] == $key): ?>
                <?php  $selected = "selected"; ?>
                 <?php else: ?> 
                    <?php $selected  = "";  ?>
                <?php endif; ?>
                <option value="<?php echo e($key); ?>" <?php echo e($selected); ?>><?php echo e($val); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        </select>
        </div>

        <div class="col-md-3 form-group d-none">
            <label>Vendor</label>
            <select class="form-control jqv-input select2 product_vendor" name="vendor" 
                  data-role="vendor-change" data-input-store="store-id" data-url="<?php echo e(url('admin/get_categories_brands')); ?>">
                <option value="">Select Vendor</option>
                <?php $__currentLoopData = $sellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($sel->store_name): ?>
                    <option value="<?php echo e($sel->id); ?>" <?php if($sel->id == request()->vendor): ?> selected <?php endif; ?>><?php echo e($sel->store_name); ?>

                    </option>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <?php if(request()->activity_id): ?>
        <div class="col-md-4 form-group d-none">
            <label>Activity Type </label>
            <select name="activity_id" class="form-control jqv-input select2"
                    data-parsley-required-message="Select Activity Type" id="activity-id">
                <option value="">Select Activity Type</option>
                <?php $__currentLoopData = $activity_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($activity_type->id!=12): ?>
                        <option value="<?php echo e($activity_type->id); ?>" <?php echo e(request()->activity_id == $activity_type->id ? 'selected' : ""); ?>><?php echo e($activity_type->activity_name); ?>

                        </option>
                    <?php endif; ?>;
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <?php endif; ?>

        <div class="col-md-3 form-group <?php echo e($is_food ? 'd-none' : ''); ?>">
            <label>Category</label>
            <select class="form-control jqv-input product_cat select2" data-jqv-required="true"
            name="category" data-role="select2" data-placeholder="Select Categories"
            data-allow-clear="true">
                <option value="">All</option>
                <?php if(isset($category_list) && count($category_list) > 0): ?>

                <?php 
                $id = ''; ?>
                <?php $__currentLoopData = $category_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent_cat_id => $parent_cat_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(in_array(strtolower(str_replace(' ', '', $parent_cat_name)) ,['dinein','pickup'])): ?>
                    <?php
                        continue;
                    ?>
                    <?php endif; ?>
               
                <?php if( isset($sub_category_list[$parent_cat_id]) && !empty($sub_category_list[$parent_cat_id]) ): ?>
                <optgroup label="<?php echo $parent_cat_name; ?>" <?php echo in_array($parent_cat_id, $category_ids) ? 'selected' : ''; ?>>
                    <?php $__currentLoopData = $sub_category_list[$parent_cat_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_cat_id => $sub_cat_name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($id > 0 && $id == $sub_cat_id): ?>
                        continue;
                    <?php endif; ?>
                    <?php if( isset($sub_category_list[$sub_cat_id]) && !empty($sub_category_list[$sub_cat_id]) ): ?>
                <optgroup label="<?php echo str_repeat('&nbsp;', 4) . $sub_cat_name; ?>" <?php echo in_array($sub_cat_id, $category_ids) ? 'selected' : ''; ?>>
                    <?php $__currentLoopData = $sub_category_list[$sub_cat_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_cat_id2 => $sub_cat_name2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($id > 0 && $id == $sub_cat_id2): ?>
                       <?php  continue; ?>
                    <?php endif; ?>
                    <?php if( isset($sub_category_list[$sub_cat_id2]) && !empty($sub_category_list[$sub_cat_id2]) ): ?>
                <optgroup label="<?php echo str_repeat('&nbsp;', 6) . $sub_cat_name2; ?>" <?php echo in_array($sub_cat_id2, $category_ids) ? 'selected' : ''; ?>>
                    <?php $__currentLoopData = $sub_category_list[$sub_cat_id2]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_cat_id3 => $sub_cat_name3): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($id > 0 && $id == $sub_cat_id3): ?>
                        continue;
                    <?php endif; ?>
                    <?php if( isset($sub_category_list[$sub_cat_id3]) && !empty($sub_category_list[$sub_cat_id3]) ): ?>
                    <?php $__currentLoopData = $sub_category_list[$sub_cat_id3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_cat_id4 => $sub_cat_name4): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($id > 0 && $id == $sub_cat_id4): ?> {
                       <?php  continue; ?>
                    <?php endif; ?>
                    <option data-style="background-color: #ff0000;" value="<?php echo $sub_cat_id4; ?>"
                        <?php echo in_array($sub_cat_id4, $category_ids) ? 'selected' : ''; ?>>
                        <?php echo str_repeat('&nbsp;', 10) . $sub_cat_name4; ?>
                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <option data-style="background-color: #ff0000;" value="<?php echo $sub_cat_id3; ?>"
                        <?php echo in_array($sub_cat_id3, $category_ids) ? 'selected' : ''; ?>>
                        <?php echo str_repeat('&nbsp;', 8) . $sub_cat_name3; ?>
                    </option>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </optgroup>
                <?php else: ?>
                <option value="<?php echo $sub_cat_id2; ?>" <?php echo in_array($sub_cat_id2, $category_ids) ? 'selected' : ''; ?>>
                    <?php echo str_repeat('&nbsp;', 6) . $sub_cat_name2; ?>
                </option>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </optgroup>
                <?php else: ?>
                <option value="<?php echo $sub_cat_id; ?>" <?php echo in_array($sub_cat_id, $category_ids) ? 'selected' : ''; ?>>
                    <?php echo str_repeat('&nbsp;', 4) . $sub_cat_name; ?>
                </option>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </optgroup>
                <?php else: ?>
                <option value="<?php echo $parent_cat_id; ?>" <?php echo in_array($parent_cat_id, $category_ids) ? 'selected' : ''; ?>>
                    <?php echo e($parent_cat_name); ?>

                </option>
                <?php endif; ?>


                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </select>
        </div>
       
        <div class="col-md-3 form-group">
             <label>Name</label>
              <input type="search" name="search_key" class="form-control form-control-sm" placeholder="Enter <?php echo e($p_name); ?> Name" aria-controls="column-filter" value="<?php echo e($search_key); ?>">
        </div>
        <div class="col-md-3 mt-4">
            
            <?php
                $curr_url = url('admin/products');
                if(request()->activity_id){
                    $curr_url = url('admin/products/').'?activity_id='.request()->activity_id;
                }
            ?>

            <?php if($from || $to || $category || isset($_GET['search_key'])): ?>
            <a type="button" href="<?php echo e($curr_url); ?>" class="btn btn-primary float-right ml-2">Reset</a>
            <?php else: ?>
            <button type="reset" class="btn btn-primary float-right ml-2">Reset</button>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary float-right">Filter</button>
        </div>
    </div>
</form><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/search_form.blade.php ENDPATH**/ ?>