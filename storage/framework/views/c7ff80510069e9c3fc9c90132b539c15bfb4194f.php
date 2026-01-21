<script>
    // Feature Tags (English) - Remove
    $('body').on("click", '[data-role="remove-spec"]', function() {
        $(this).parent().parent().remove();
    });

    // Feature Tags (English) - Add
    $('[data-role="add-spec"]').click(function() {
        let counter = $("#spec_counter").val();
        counter++;
        var html = '<div class="row">' +
            '<div class="col-md-5 form-group">' +
            '<input type="text" name="spec[' + counter +
            '][title]" placeholder="Enter Your Keyword" class="form-control jqv-input" data-jqv-required="true">' +
            '</div>' +
            '<div class="col-md-5 form-group">' +
            '<input type="text" name="spec[' + counter +
            '][description]" placeholder="Description" class="form-control jqv-input" data-jqv-required="true">' +
            '</div>' +
            '<div class="col-md-2">' +
            '<button type="button" class="btn btn-danger" data-role="remove-spec"><i class="flaticon-minus-2"></i></button>' +
            '</div>' +
            '</div>'
        $("#spec_counter").val(counter);
        $('#spec-holder').append(html);
    });

    // Feature Tags (Arabic) - Remove
    $('body').on("click", '[data-role="remove-spec-ar"]', function() {
        $(this).parent().parent().remove();
    });

    // Feature Tags (Arabic) - Add
    $('[data-role="add-spec-ar"]').click(function() {
        let counter = $("#spec_counter_ar").val();
        counter++;
        var html = '<div class="row">' +
            '<div class="col-md-5 form-group">' +
            '<input type="text" name="spec_ar[' + counter +
            '][title_ar]" placeholder="أدخل الكلمة الرئيسية بالعربية" class="form-control jqv-input text-end" dir="rtl">' +
            '</div>' +
            '<div class="col-md-5 form-group">' +
            '<input type="text" name="spec_ar[' + counter +
            '][description_ar]" placeholder="الوصف بالعربية" class="form-control jqv-input text-end" dir="rtl">' +
            '</div>' +
            '<div class="col-md-2">' +
            '<button type="button" class="btn btn-danger" data-role="remove-spec-ar"><i class="flaticon-minus-2"></i></button>' +
            '</div>' +
            '</div>'
        $("#spec_counter_ar").val(counter);
        $('#spec-holder-ar').append(html);
    });
</script>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/feature-tags-scripts.blade.php ENDPATH**/ ?>