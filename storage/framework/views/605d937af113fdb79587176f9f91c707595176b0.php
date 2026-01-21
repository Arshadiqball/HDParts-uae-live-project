<script>
$(document).ready(function() {
    // Handle parent category change to load subcategories
    $("#parent_category").change(function(){
        var parent_id = $(this).val();
        var subcategorySelect = $("#subcategory");
        var childCategorySelect = $("#child_category");

        // Clear subcategory dropdown
        subcategorySelect.html('<option value="">Loading...</option>');
        subcategorySelect.attr('disabled', 'disabled');

        // Clear child category dropdown
        childCategorySelect.html('<option value="">Select Subcategory First</option>');
        childCategorySelect.attr('disabled', 'disabled');

        if(parent_id) {
            $.ajax({
                type: "POST",
                url: "<?php echo e(url('admin/get_subcategories')); ?>",
                data: {
                    "parent_id": parent_id,
                    "_token": "<?php echo e(csrf_token()); ?>"
                },
                dataType: 'json',
                success: function(res) {
                    if(res['status'] == '1'){
                        var html = '<option value="">Select Subcategory</option>';

                        if(res['subcategories'] && res['subcategories'].length > 0) {
                            $.each(res['subcategories'], function(index, subcat) {
                                var displayName = subcat.name;
                                if(subcat.name_ar) {
                                    displayName += ' (' + subcat.name_ar + ')';
                                }
                                html += '<option value="' + subcat.id + '">' + displayName + '</option>';
                            });
                        } else {
                            html = '<option value="">No subcategories available</option>';
                        }

                        subcategorySelect.html(html);
                        subcategorySelect.removeAttr('disabled');

                        // Reinitialize select2
                        subcategorySelect.select2();
                    }
                },
                error: function(e) {
                    subcategorySelect.html('<option value="">Error loading subcategories</option>');
                    subcategorySelect.removeAttr('disabled');
                    App.alert('Error loading subcategories', 'Oops!');
                }
            });
        } else {
            subcategorySelect.html('<option value="">Select Category First</option>');
            subcategorySelect.removeAttr('disabled');
        }
    });

    // Handle subcategory change to load child categories
    $("#subcategory").change(function(){
        var parent_id = $(this).val();
        var childCategorySelect = $("#child_category");

        // Clear child category dropdown
        childCategorySelect.html('<option value="">Loading...</option>');
        childCategorySelect.attr('disabled', 'disabled');

        if(parent_id) {
            $.ajax({
                type: "POST",
                url: "<?php echo e(url('admin/get_subcategories')); ?>",
                data: {
                    "parent_id": parent_id,
                    "_token": "<?php echo e(csrf_token()); ?>"
                },
                dataType: 'json',
                success: function(res) {
                    if(res['status'] == '1'){
                        var html = '<option value="">Select Child Category</option>';

                        if(res['subcategories'] && res['subcategories'].length > 0) {
                            $.each(res['subcategories'], function(index, childcat) {
                                var displayName = childcat.name;
                                if(childcat.name_ar) {
                                    displayName += ' (' + childcat.name_ar + ')';
                                }
                                html += '<option value="' + childcat.id + '">' + displayName + '</option>';
                            });
                        } else {
                            html = '<option value="">No child categories available</option>';
                        }

                        childCategorySelect.html(html);
                        childCategorySelect.removeAttr('disabled');

                        // Reinitialize select2
                        childCategorySelect.select2();
                    }
                },
                error: function(e) {
                    childCategorySelect.html('<option value="">Error loading child categories</option>');
                    childCategorySelect.removeAttr('disabled');
                    App.alert('Error loading child categories', 'Oops!');
                }
            });
        } else {
            childCategorySelect.html('<option value="">Select Subcategory First</option>');
            childCategorySelect.removeAttr('disabled');
        }
    });

    // Edit mode - Load subcategories and child categories on page load
    var mode = "<?php echo e($mode); ?>";
    var parent_category_id = "<?php echo e($parent_category_id ?? ''); ?>";
    var subcategory_id = "<?php echo e($subcategory_id ?? ''); ?>";
    var child_category_id = "<?php echo e($child_category_id ?? ''); ?>";

    if(mode === "edit" && parent_category_id) {
        // Load subcategories for the selected parent category
        $.ajax({
            type: "POST",
            url: "<?php echo e(url('admin/get_subcategories')); ?>",
            data: {
                "parent_id": parent_category_id,
                "_token": "<?php echo e(csrf_token()); ?>"
            },
            dataType: 'json',
            success: function(res) {
                if(res['status'] == '1' && res['subcategories'].length > 0){
                    var html = '<option value="">Select Subcategory</option>';
                    $.each(res['subcategories'], function(index, subcat) {
                        var selected = (subcat.id == subcategory_id) ? 'selected' : '';
                        var displayName = subcat.name;
                        if(subcat.name_ar) {
                            displayName += ' (' + subcat.name_ar + ')';
                        }
                        html += '<option value="' + subcat.id + '" ' + selected + '>' + displayName + '</option>';
                    });
                    $("#subcategory").html(html);
                    $("#subcategory").removeAttr('disabled');
                    $("#subcategory").select2();

                    // If subcategory is selected, load child categories after a delay
                    if(subcategory_id) {
                        setTimeout(function() {
                            loadChildCategories(subcategory_id, child_category_id);
                        }, 300);
                    }
                }
            }
        });
    }

    function loadChildCategories(parent_id, selected_child_id) {
        $.ajax({
            type: "POST",
            url: "<?php echo e(url('admin/get_subcategories')); ?>",
            data: {
                "parent_id": parent_id,
                "_token": "<?php echo e(csrf_token()); ?>"
            },
            dataType: 'json',
            success: function(res) {
                if(res['status'] == '1'){
                    var html = '<option value="">Select Child Category</option>';
                    if(res['subcategories'].length > 0) {
                        $.each(res['subcategories'], function(index, childcat) {
                            var selected = (childcat.id == selected_child_id) ? 'selected' : '';
                            var displayName = childcat.name;
                            if(childcat.name_ar) {
                                displayName += ' (' + childcat.name_ar + ')';
                            }
                            html += '<option value="' + childcat.id + '" ' + selected + '>' + displayName + '</option>';
                        });
                    } else {
                        html = '<option value="">No child categories available</option>';
                    }
                    $("#child_category").html(html);
                    $("#child_category").removeAttr('disabled');
                    $("#child_category").select2();
                }
            }
        });
    }
});
</script>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/category-scripts.blade.php ENDPATH**/ ?>