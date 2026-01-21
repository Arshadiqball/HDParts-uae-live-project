<div class="col-md-12 form-group">
    <label>Brands (Multiple Selection)</label>
    <select name="brands[]" class="form-control jqv-input select2"
        id="brands" data-role="select2"
        data-placeholder="Select Brands"
        data-allow-clear="true"
        multiple="multiple">
        <?php echo $__env->make('admin/product/brands', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </select>
</div>


<div class="col-md-12" id="brands-sections-container" style="display: none;">
    <div id="brands-sections">
        <!-- Dynamic brand sections will be inserted here -->
    </div>
</div>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/brand-model-fields.blade.php ENDPATH**/ ?>