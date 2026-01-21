<div class="col-md-12 form-group">
    <label>Brands (Multiple Selection)</label>
    <select name="brands[]" class="form-control jqv-input select2"
        id="brands" data-role="select2"
        data-placeholder="Select Brands"
        data-allow-clear="true"
        multiple="multiple">
        @include('admin/product/brands')
    </select>
</div>

{{-- Brand Sections - One section per selected brand with its models and options --}}
<div class="col-md-12" id="brands-sections-container" style="display: none;">
    <div id="brands-sections">
        <!-- Dynamic brand sections will be inserted here -->
    </div>
</div>
