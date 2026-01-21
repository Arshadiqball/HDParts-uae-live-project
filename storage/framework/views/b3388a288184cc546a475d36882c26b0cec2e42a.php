<div class="col-md-12">
    <h5 class="mb-3">Product Shipping</h5>
</div>

<div class="col-md-3 form-group">
    <label>Weight (kg)<b class="text-danger">*</b></label>
    <div class="input-group">
        <input type="text" name="product_weight" id="product_weight" value="<?php echo e($product_weight); ?>" oninput="validateNumber(this);" class="form-control" placeholder="0.00" required />
        <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('product_weight').value='';" title="Clear">
                <i class="fa fa-times"></i>
            </button>
        </div>
    </div>
</div>

<div class="col-md-3 form-group">
    <label>Length (cm)<b class="text-danger">*</b></label>
    <div class="input-group">
        <input type="text" name="product_length" id="product_length" value="<?php echo e($product_length); ?>" oninput="validateNumber(this);" class="form-control" placeholder="0.00" required />
        <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('product_length').value='';" title="Clear">
                <i class="fa fa-times"></i>
            </button>
        </div>
    </div>
</div>

<div class="col-md-3 form-group">
    <label>Width (cm)<b class="text-danger">*</b></label>
    <div class="input-group">
        <input type="text" name="product_width" id="product_width" value="<?php echo e($product_width); ?>" oninput="validateNumber(this);" class="form-control" placeholder="0.00" required />
        <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('product_width').value='';" title="Clear">
                <i class="fa fa-times"></i>
            </button>
        </div>
    </div>
</div>

<div class="col-md-3 form-group">
    <label>Height (cm)<b class="text-danger">*</b></label>
    <div class="input-group">
        <input type="text" name="product_height" id="product_height" value="<?php echo e($product_height); ?>" oninput="validateNumber(this);" class="form-control" placeholder="0.00" required />
        <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('product_height').value='';" title="Clear">
                <i class="fa fa-times"></i>
            </button>
        </div>
    </div>
</div>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/shipping-dimensions.blade.php ENDPATH**/ ?>