<!-- Product Condition, Supplier, Manufacturer, Origin -->
<div class="col-md-3 form-group">
    <label>Product Condition (Optional)</label>
    <select name="product_condition_id" class="form-control select2">
        <option value="">Select Condition</option>
        @foreach ($product_conditions as $condition)
            <option value="{{ $condition->id }}" {{ $product_condition_id == $condition->id ? 'selected' : '' }}>
                {{ $condition->name }}@if(!empty($condition->name_arabic)) ({{ $condition->name_arabic }})@endif
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-3 form-group">
    <label>Product Supplier (Optional)</label>
    <select name="product_supplier_id" class="form-control select2">
        <option value="">Select Supplier</option>
        @foreach ($product_suppliers as $supplier)
            <option value="{{ $supplier->id }}" {{ $product_supplier_id == $supplier->id ? 'selected' : '' }}>
                {{ $supplier->name }}@if(!empty($supplier->name_ar)) ({{ $supplier->name_ar }})@endif
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-3 form-group">
    <label>Product Manufacturer (Optional)</label>
    <select name="product_manufacturer_id" class="form-control select2">
        <option value="">Select Manufacturer</option>
        @foreach ($product_manufacturers as $manufacturer)
            <option value="{{ $manufacturer->id }}" {{ $product_manufacturer_id == $manufacturer->id ? 'selected' : '' }}>
                {{ $manufacturer->name }}@if(!empty($manufacturer->name_ar)) ({{ $manufacturer->name_ar }})@endif
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-3 form-group">
    <label>Product Origin (Optional)</label>
    <select name="product_origin_id" class="form-control select2">
        <option value="">Select Origin</option>
        @foreach ($product_origins as $origin)
            <option value="{{ $origin->id }}" {{ $product_origin_id == $origin->id ? 'selected' : '' }}>
                {{ $origin->name }}@if(!empty($origin->name_arabic)) ({{ $origin->name_arabic }})@endif
            </option>
        @endforeach
    </select>
</div>
