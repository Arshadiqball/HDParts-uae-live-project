<div class="col-lg-12" >
    <div class="form-group profile-form">
        <label>Description <span class="text-danger"></span></label>
        <textarea type="text" name="product_full_descr"  class="form-control" data-role="product_full_descr"  <?php echo e($readonly); ?> /><?php echo e($product_desc_full); ?></textarea>
    </div>
</div>

<div class="col-lg-12" >
    <div class="form-group profile-form">
        <label>Description (Arabic) <span class="text-danger"></span></label>
        <textarea type="text" name="product_desc_full_arabic" class="form-control text-end" dir="rtl" placeholder="أدخل الوصف بالعربية" <?php echo e($readonly); ?>><?php echo e($product_desc_full_arabic ?? ''); ?></textarea>
    </div>
</div>

<div class="col-lg-12" >
    <div class="form-group profile-form">
        <label>Product Buy and Return Policy <span class="text-danger"></span></label>
        <textarea name="buy_return_policy" class="form-control" rows="4" placeholder="Enter buy and return policy details..." <?php echo e($readonly); ?>><?php echo e(isset($product->buy_return_policy) ? $product->buy_return_policy : ''); ?></textarea>
    </div>
</div>

<div class="col-lg-12" >
    <div class="form-group profile-form">
        <label>Product Buy and Return Policy (Arabic) <span class="text-danger"></span></label>
        <textarea name="buy_return_policy_arabic" class="form-control text-end" dir="rtl" rows="4" placeholder="أدخل سياسة الشراء والإرجاع بالعربية" <?php echo e($readonly); ?>><?php echo e(isset($product->buy_return_policy_arabic) ? $product->buy_return_policy_arabic : ''); ?></textarea>
    </div>
</div>

<div class="col-lg-12" >
    <div class="form-group profile-form">
        <label>Product Video URL <span class="text-danger"></span></label>
        <input type="url" name="product_video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=example or https://vimeo.com/example" value="<?php echo e(isset($product->product_video_url) ? $product->product_video_url : ''); ?>" <?php echo e($readonly); ?>>
        <small class="form-text text-muted">Enter a YouTube, Vimeo, or other video URL</small>
    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
        <label>Product Current Price</label>
        <div class="input-group">
            <input type="text" name="product_current_price" id="product_current_price" required value="<?php echo e($product_current_price ?? ''); ?>" oninput="validateNumber(this);" class="form-control" placeholder="0.00" <?php echo e($readonly); ?> />
            <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('product_current_price').value='';" title="Clear">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
        <label>Product Discounted Price  (Optional)</label>
        <div class="input-group">
            <input type="text" name="product_discounted_price" id="product_discounted_price" value="<?php echo e($product_discounted_price ?? ''); ?>" oninput="validateNumber(this);" class="form-control" placeholder="0.00" <?php echo e($readonly); ?> />
            <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('product_discounted_price').value='';" title="Clear">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="form-group">
        <label>Product Stock Quantity</label>
        <div class="input-group">
            <input type="number" required name="product_stock_quantity" id="product_stock_quantity" value="<?php echo e($product_stock_quantity ?? ''); ?>" class="form-control" placeholder="0" min="0" step="1" <?php echo e($readonly); ?> />
            <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('product_stock_quantity').value='';" title="Clear">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="col-lg-12">
    <div class="form-group">
        <label>Product Tags</label>

        <!-- Tags display area -->
        <div id="tags-container" class="mb-2" style="min-height: 40px; border: 1px solid #ddd; border-radius: 4px; padding: 8px; background: #f9f9f9;">
            <!-- Tags will be displayed here -->
        </div>

        <!-- Tag input with add button -->
        <div class="input-group">
            <input type="text" id="tag-input" class="form-control" placeholder="Type a tag and press + to add" <?php echo e($readonly); ?> />
            <div class="input-group-append">
                <button type="button" class="btn btn-primary" id="add-tag-btn" onclick="addTag()" <?php echo e($readonly); ?>>
                    <i class="fa fa-plus"></i> Add
                </button>
            </div>
        </div>

        <!-- Hidden input to store tags -->
        <input type="hidden" name="product_tags" id="product_tags" value="<?php echo e($product_tags ?? ''); ?>" />

        <small class="form-text text-muted">Type a tag and click + or press Enter to add</small>
    </div>
</div>

<div class="col-lg-12">
    <div class="form-group">
        <label>Product Tags (Arabic)</label>

        <!-- Tags display area -->
        <div id="tags-container-ar" class="mb-2" style="min-height: 40px; border: 1px solid #ddd; border-radius: 4px; padding: 8px; background: #f9f9f9;">
            <!-- Tags will be displayed here -->
        </div>

        <!-- Tag input with add button -->
        <div class="input-group">
            <input type="text" id="tag-input-ar" class="form-control text-end" dir="rtl" placeholder="اكتب علامة واضغط + للإضافة" <?php echo e($readonly); ?> />
            <div class="input-group-append">
                <button type="button" class="btn btn-primary" id="add-tag-btn-ar" onclick="addTagArabic()" <?php echo e($readonly); ?>>
                    <i class="fa fa-plus"></i> Add
                </button>
            </div>
        </div>

        <!-- Hidden input to store tags -->
        <input type="hidden" name="product_tags_arabic" id="product_tags_arabic" value="<?php echo e($product_tags_arabic ?? ''); ?>" />

        <small class="form-text text-muted">Type a tag and click + or press Enter to add</small>
    </div>
</div>

<style>
.tag-badge {
    display: inline-block;
    background: #007bff;
    color: white;
    padding: 5px 10px;
    margin: 3px;
    border-radius: 20px;
    font-size: 13px;
    cursor: pointer;
}
.tag-badge:hover {
    background: #dc3545;
}
.tag-badge i {
    margin-left: 5px;
}
</style>

<script>
let productTags = [];

// Initialize tags from existing value
document.addEventListener('DOMContentLoaded', function() {
    const existingTags = document.getElementById('product_tags').value;
    if (existingTags) {
        productTags = existingTags.split(',').map(tag => tag.trim()).filter(tag => tag !== '');
        renderTags();
    }
});

function addTag() {
    const input = document.getElementById('tag-input');
    const tag = input.value.trim();

    if (tag && !productTags.includes(tag)) {
        productTags.push(tag);
        renderTags();
        input.value = '';
    }
}

function removeTag(index) {
    productTags.splice(index, 1);
    renderTags();
}

function renderTags() {
    const container = document.getElementById('tags-container');
    const hiddenInput = document.getElementById('product_tags');

    if (productTags.length === 0) {
        container.innerHTML = '<span style="color: #999;">No tags added yet</span>';
    } else {
        container.innerHTML = productTags.map((tag, index) =>
            `<span class="tag-badge" onclick="removeTag(${index})">
                ${tag} <i class="fa fa-times"></i>
            </span>`
        ).join('');
    }

    // Update hidden input
    hiddenInput.value = productTags.join(',');
}

// Allow Enter key to add tag
document.addEventListener('DOMContentLoaded', function() {
    const tagInput = document.getElementById('tag-input');
    if (tagInput) {
        tagInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTag();
            }
        });
    }
});

// Arabic Tags functionality
let productTagsArabic = [];

// Initialize Arabic tags from existing value
document.addEventListener('DOMContentLoaded', function() {
    const existingTagsArabic = document.getElementById('product_tags_arabic').value;
    if (existingTagsArabic) {
        productTagsArabic = existingTagsArabic.split(',').map(tag => tag.trim()).filter(tag => tag !== '');
        renderTagsArabic();
    }
});

function addTagArabic() {
    const input = document.getElementById('tag-input-ar');
    const tag = input.value.trim();

    if (tag && !productTagsArabic.includes(tag)) {
        productTagsArabic.push(tag);
        renderTagsArabic();
        input.value = '';
    }
}

function removeTagArabic(index) {
    productTagsArabic.splice(index, 1);
    renderTagsArabic();
}

function renderTagsArabic() {
    const container = document.getElementById('tags-container-ar');
    const hiddenInput = document.getElementById('product_tags_arabic');

    if (productTagsArabic.length === 0) {
        container.innerHTML = '<span style="color: #999;">لم تتم إضافة علامات بعد</span>';
    } else {
        container.innerHTML = productTagsArabic.map((tag, index) =>
            `<span class="tag-badge" onclick="removeTagArabic(${index})">
                ${tag} <i class="fa fa-times"></i>
            </span>`
        ).join('');
    }

    // Update hidden input
    hiddenInput.value = productTagsArabic.join(',');
}

// Allow Enter key to add Arabic tag
document.addEventListener('DOMContentLoaded', function() {
    const tagInputAr = document.getElementById('tag-input-ar');
    if (tagInputAr) {
        tagInputAr.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTagArabic();
            }
        });
    }
});
</script>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/descriptions.blade.php ENDPATH**/ ?>