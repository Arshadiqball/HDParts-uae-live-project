<script>
// New Variant System JavaScript
$(document).ready(function() {
    // Build attribute values lookup
    const attributeValues = {
        <?php $attributeValuesAdded = []; ?>
        <?php $__currentLoopData = $attribute_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr_id => $attr_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(!isset($attributeValuesAdded[$attr_id])): ?>
                <?php $attributeValuesAdded[$attr_id] = []; ?>
            <?php endif; ?>
            <?php $__currentLoopData = $attr_data['values']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(!in_array($value[0], $attributeValuesAdded[$attr_id])): ?>
                    <?php $attributeValuesAdded[$attr_id][] = $value[0]; ?>
                    '<?php echo e($attr_id); ?>_<?php echo e($value[0]); ?>': {
                        id: '<?php echo e($value[0]); ?>',
                        name: '<?php echo e($value[1]); ?>',
                        attribute_id: '<?php echo e($attr_id); ?>',
                        attribute_name: '<?php echo e($attr_data["name"]); ?>'
                    },
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    };

    // Group attributes by attribute_id
    const attributesByGroup = {};
    <?php $__currentLoopData = $attribute_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr_id => $attr_data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        if(!attributesByGroup['<?php echo e($attr_id); ?>']) {
            attributesByGroup['<?php echo e($attr_id); ?>'] = [];
        }
        <?php $__currentLoopData = $attr_data['values']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            attributesByGroup['<?php echo e($attr_id); ?>'].push({
                id: '<?php echo e($value[0]); ?>',
                name: '<?php echo e($value[1]); ?>'
            });
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    let variantCounter = 0;

    // Load existing variants in edit mode
    <?php if($mode == 'edit' && !empty($product_variations) && !empty($combinations)): ?>
        const existingVariants = <?php echo json_encode($product_variations, 15, 512) ?>;
        const combinations = <?php echo json_encode($combinations, 15, 512) ?>;
        const variantAttributeMaps = <?php echo json_encode($variantAttributeMaps ?? [], 15, 512) ?>;
        const attributeValuesData = <?php echo json_encode($attribute_values ?? [], 15, 512) ?>;

        console.log('========== PRODUCT VARIANTS LOADED ==========');
        console.log('Total Variants:', existingVariants.length);
        console.log('Variants Data:', existingVariants);
        console.log('Combinations:', combinations);
        console.log('Variant Attribute Maps:', variantAttributeMaps);
        console.log('attributesByGroup:', attributesByGroup);
        console.log('===========================================');

        existingVariants.forEach(function(variant, index) {
            const attr1Id = $('#attribute_1').val() || $('input[name="attribute_1"]').val();
            const attr2Id = $('#attribute_2').val() || $('input[name="attribute_2"]').val();
            const attr1Name = $('#attribute_1 option:selected').text();
            const attr2Name = $('#attribute_2 option:selected').text();

            const attr1Values = attributesByGroup[attr1Id] || [];
            const attr2Values = attributesByGroup[attr2Id] || [];

            // Get the variant's attribute values from the attribute map (order-independent)
            let selectedAttr1 = '';
            let selectedAttr2 = '';

            if(variantAttributeMaps[index]) {
                // Map uses attribute_id as key, so match to correct dropdown regardless of order
                selectedAttr1 = String(variantAttributeMaps[index][attr1Id] || '');
                selectedAttr2 = String(variantAttributeMaps[index][attr2Id] || '');
            }

            console.log(`Variant #${index + 1}:`, {
                attr1Id: attr1Id,
                attr2Id: attr2Id,
                selectedAttr1: selectedAttr1,
                selectedAttr2: selectedAttr2,
                attr1Values: attr1Values,
                attr2Values: attr2Values,
                attributeMap: variantAttributeMaps[index]
            });

            const variantHtml = `
                <div class="card mb-3 variant-row" data-variant-index="${variantCounter}">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 form-group">
                                <label>${attr1Name} <span class="text-danger">*</span></label>
                                <select class="form-control" name="product_variant_attribute_1[${variantCounter}]" required>
                                    <option value="">Select ${attr1Name}</option>
                                    ${attr1Values.map(v => `<option value="${v.id}" ${String(v.id) == String(selectedAttr1) ? 'selected' : ''}>${v.name}</option>`).join('')}
                                </select>
                                <input type="hidden" name="product_variant_attribute_1_id[${variantCounter}]" value="${attr1Id}">
                            </div>

                            <div class="col-md-2 form-group">
                                <label>${attr2Name} <span class="text-danger">*</span></label>
                                <select class="form-control" name="product_variant_attribute_2[${variantCounter}]" required>
                                    <option value="">Select ${attr2Name}</option>
                                    ${attr2Values.map(v => `<option value="${v.id}" ${String(v.id) == String(selectedAttr2) ? 'selected' : ''}>${v.name}</option>`).join('')}
                                </select>
                                <input type="hidden" name="product_variant_attribute_2_id[${variantCounter}]" value="${attr2Id}">
                            </div>

                            <div class="col-md-2 form-group">
                                <label>Regular Price <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control variant-regular-price"
                                       name="product_variant_regular_price[${variantCounter}]" value="${variant.regular_price || ''}" required>
                            </div>

                            <div class="col-md-2 form-group">
                                <label>Sale Price <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control variant-sale-price"
                                       name="product_variant_sale_price[${variantCounter}]" value="${variant.sale_price || ''}" required>
                            </div>

                            <div class="col-md-2 form-group">
                                <label>Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" min="0" class="form-control"
                                       name="product_variant_stock_qty[${variantCounter}]" value="${variant.stock_quantity || ''}" required>
                            </div>

                            <div class="col-md-2 form-group d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-block remove-variant-btn">
                                    <i class="flaticon-delete-1"></i> Remove
                                </button>
                            </div>

                            <input type="hidden" name="product_variant_attribute_id[${variantCounter}]" value="${variant.product_attribute_id || ''}">
                            <input type="hidden" name="product_variant_allow_backorder[${variantCounter}]" value="${variant.allow_back_order || 0}">
                            <input type="hidden" name="taxable[${variantCounter}]" value="${variant.taxable || 1}">
                        </div>
                    </div>
                </div>
            `;

            $('#variants-container').append(variantHtml);
            variantCounter++;
        });
    <?php endif; ?>

    // Add variant row
    $('#add-variant-btn').on('click', function() {
        // Get from visible select (even if disabled) or from hidden input
        const attr1Id = $('#attribute_1').val() || $('input[name="attribute_1"]').val();
        const attr2Id = $('#attribute_2').val() || $('input[name="attribute_2"]').val();
        const attr1Name = $('#attribute_1 option:selected').text();
        const attr2Name = $('#attribute_2 option:selected').text();

        if(!attr1Id || !attr2Id) {
            alert('Attributes not configured properly');
            return;
        }

        if(attr1Id === attr2Id) {
            alert('Attributes must be different');
            return;
        }

        const attr1Values = attributesByGroup[attr1Id] || [];
        const attr2Values = attributesByGroup[attr2Id] || [];

        const variantHtml = `
            <div class="card mb-3 variant-row" data-variant-index="${variantCounter}">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 form-group">
                            <label>${attr1Name} <span class="text-danger">*</span></label>
                            <select class="form-control" name="product_variant_attribute_1[${variantCounter}]" required>
                                <option value="">Select ${attr1Name}</option>
                                ${attr1Values.map(v => `<option value="${v.id}">${v.name}</option>`).join('')}
                            </select>
                            <input type="hidden" name="product_variant_attribute_1_id[${variantCounter}]" value="${attr1Id}">
                        </div>

                        <div class="col-md-2 form-group">
                            <label>${attr2Name} <span class="text-danger">*</span></label>
                            <select class="form-control" name="product_variant_attribute_2[${variantCounter}]" required>
                                <option value="">Select ${attr2Name}</option>
                                ${attr2Values.map(v => `<option value="${v.id}">${v.name}</option>`).join('')}
                            </select>
                            <input type="hidden" name="product_variant_attribute_2_id[${variantCounter}]" value="${attr2Id}">
                        </div>

                        <div class="col-md-2 form-group">
                            <label>Regular Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control variant-regular-price"
                                   name="product_variant_regular_price[${variantCounter}]" required>
                        </div>

                        <div class="col-md-2 form-group">
                            <label>Sale Price <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control variant-sale-price"
                                   name="product_variant_sale_price[${variantCounter}]" required>
                        </div>

                        <div class="col-md-2 form-group">
                            <label>Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" min="0" class="form-control"
                                   name="product_variant_stock_qty[${variantCounter}]" required>
                        </div>

                        <div class="col-md-2 form-group d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-block remove-variant-btn">
                                <i class="flaticon-delete-1"></i> Remove
                            </button>
                        </div>

                        <input type="hidden" name="product_variant_attribute_id[${variantCounter}]" value="">
                        <input type="hidden" name="product_variant_allow_backorder[${variantCounter}]" value="0">
                        <input type="hidden" name="taxable[${variantCounter}]" value="1">
                        <input type="hidden" name="product_variant_attribute_values[${variantCounter}][]" value="">
                    </div>
                </div>
            </div>
        `;

        $('#variants-container').append(variantHtml);
        variantCounter++;
    });

    // Remove variant row
    $('body').on('click', '.remove-variant-btn', function() {
        $(this).closest('.variant-row').remove();
    });

    // Copy regular price to sale price
    $('body').on('keyup', '.variant-regular-price', function() {
        const regularPrice = $(this).val();
        $(this).closest('.row').find('.variant-sale-price').val(regularPrice);
    });

    // Validate sale price not greater than regular price
    $('body').on('change', '.variant-sale-price', function() {
        const regularPrice = parseFloat($(this).closest('.row').find('.variant-regular-price').val());
        const salePrice = parseFloat($(this).val());

        if(salePrice > regularPrice) {
            alert('Sale price cannot be greater than regular price');
            $(this).val(regularPrice);
        }
    });

    // Initialize select2
    $('.select2').select2();
});
</script>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/variant-scripts.blade.php ENDPATH**/ ?>