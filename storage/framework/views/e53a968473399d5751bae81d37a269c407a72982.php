<?php if($paginator->hasPages()): ?>
<ul class="pagination">
    
        <?php 
        $apString = "";
        if(!empty($_GET)) { 
            
            foreach ($_GET as $key => $value) {
                if($key =="page") continue;
                $apString .= "&".$key."=".$value; 
            }
        }
        
        ?>
       
        <?php if($paginator->onFirstPage()): ?>
            <li class="paginate_button page-item previous disabled" id="example2_previous">
                <a href="#" aria-controls="example2" data-dt-idx="0" tabindex="0" class="page-link">Previous</a>
            </li>
        <?php else: ?>
            <li class="paginate_button page-item previous" id="example2_previous">
                <a href="<?php echo e($paginator->previousPageUrl()); ?><?php echo e($apString); ?>" aria-controls="example2" data-dt-idx="0" tabindex="0" class="page-link">Previous</a>
            </li>
        <?php endif; ?>

        
      
        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
           
            <?php if(is_string($element)): ?>
                <li class="disabled"><span><?php echo e($element); ?></span></li>
            <?php endif; ?>


           
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <li class="paginate_button page-item active">
                            <a href="#" aria-controls="example2" data-dt-idx="<?php echo e($page); ?>" tabindex="0" class="page-link"><?php echo e($page); ?></a>
                        </li>
                    <?php else: ?>
                        <li class="paginate_button page-item">
                            <a href="<?php echo e($url); ?><?php echo e($apString); ?>" aria-controls="example2" data-dt-idx="<?php echo e($page); ?>" tabindex="0" class="page-link"><?php echo e($page); ?></a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        
        <?php if($paginator->hasMorePages()): ?>
            <li class="paginate_button page-item next" id="example2_next">
                <a href="<?php echo e($paginator->nextPageUrl()); ?> <?php echo e($apString); ?>" aria-controls="example2" data-dt-idx="2" tabindex="0" class="page-link">Next</a>
            </li>
        <?php else: ?>
            <li class="paginate_button page-item next disabled" id="example2_next">
                <a href="#" aria-controls="example2" data-dt-idx="2" tabindex="0" class="page-link">Next</a>
            </li>
        <?php endif; ?>
    </ul>
<?php endif; ?> <?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/template/pagination.blade.php ENDPATH**/ ?>