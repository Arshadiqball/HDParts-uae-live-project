<!-- Feature Tags (English) -->
<div class="card mb-2">
    <div class="card-body">
        <div class="row  d-flex justify-content-between align-items-center">
            <div class="col-md-12 form-group other-specs-wrap">
            <div class="top-bar d-flex justify-content-between align-items-center">
                <legend class="">Feature Tags</legend>
                <button class="btn btn-primary pull-right d-inline-flex align-items-center" type="button"
                    data-role="add-spec"><i class="flaticon-plus-1 mr-2"></i>Add</button>
            </div>

                <input type="hidden" id="spec_counter" value="0">
                <div id="spec-holder">
                    @if (!empty($specs))
                        <?php
                        $i = 0;
                        $enSpecsCount = 0;
                        ?>
                        @foreach ($specs as $spec)
                            @if (!empty($spec->spec_title) || !empty($spec->spec_descp))
                                <div class="row">
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec[{{ $enSpecsCount }}][title]" placeholder="Enter Your Keyword"
                                            value="{{ $spec->spec_title ?? '' }}" class="form-control jqv-input"
                                            data-jqv-required="true">
                                    </div>
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec[{{ $enSpecsCount }}][description]"
                                            placeholder="Description" class="form-control jqv-input"
                                            data-jqv-required="true" value="{{ $spec->spec_descp ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-warning" data-role="remove-spec"><i class="flaticon-minus-2"></i></button>
                                    </div>
                                </div>
                                <?php $enSpecsCount++; ?>
                            @endif
                            <?php $i++; ?>
                        @endforeach
                        <script>
                            document.getElementById('spec_counter').value = {{ $enSpecsCount }};
                        </script>
                    @endif
                </div>

            </div>

        </div>

    </div>

</div>

<!-- Feature Tags (Arabic) - Optional -->
<div class="card mb-2">
    <div class="card-body">
        <div class="row  d-flex justify-content-between align-items-center">
            <div class="col-md-12 form-group other-specs-wrap">
            <div class="top-bar d-flex justify-content-between align-items-center">
                <legend class="">Feature Tags (Arabic) <span class="badge badge-info ml-2">Optional</span></legend>
                <button class="btn btn-primary pull-right d-inline-flex align-items-center" type="button"
                    data-role="add-spec-ar"><i class="flaticon-plus-1 mr-2"></i>Add</button>
            </div>

                <input type="hidden" id="spec_counter_ar" value="0">
                <div id="spec-holder-ar">
                    @if (!empty($specs))
                        <?php
                        $i = 0;
                        $arSpecsCount = 0;
                        ?>
                        @foreach ($specs as $spec)
                            @if (!empty($spec->spec_title_ar) || !empty($spec->spec_descp_ar))
                                <div class="row">
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec_ar[{{ $arSpecsCount }}][title_ar]" placeholder="أدخل الكلمة الرئيسية بالعربية"
                                            value="{{ $spec->spec_title_ar ?? '' }}" class="form-control jqv-input text-end" dir="rtl">
                                    </div>
                                    <div class="col-md-5 form-group">
                                        <input type="text" name="spec_ar[{{ $arSpecsCount }}][description_ar]"
                                            placeholder="الوصف بالعربية" class="form-control jqv-input text-end" dir="rtl" value="{{ $spec->spec_descp_ar ?? '' }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-warning" data-role="remove-spec-ar"><i class="flaticon-minus-2"></i></button>
                                    </div>
                                </div>
                                <?php $arSpecsCount++; ?>
                            @endif
                            <?php $i++; ?>
                        @endforeach
                        <script>
                            document.getElementById('spec_counter_ar').value = {{ $arSpecsCount }};
                        </script>
                    @endif
                </div>

            </div>

        </div>

    </div>

</div>

   <div class="card mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="top-bar d-flex justify-content-between align-items-center mb-3">
                                    <legend>Item Details</legend>
                                    <button class="btn btn-primary d-inline-flex align-items-center" type="button" data-role="add-item">
                                        <i class="flaticon-plus-1 mr-2"></i>Add
                                    </button>
                                </div>
                                
                                <input type="hidden" id="item_counter" value="{{ count($prod_features ?? []) }}">
                
                                <!-- Item Holder -->
                                <div id="item-holder">
                                    @if (!empty($prod_features))
                                        <?php $j = 0; ?>
                                        @foreach ($prod_features as $item)
                                            <div class="row align-items-center mb-3">
                                                <!-- Name Input -->
                                                <div class="col-md-3 form-group">
                                                    <input type="text" 
                                                           name="item[{{ $j }}][name]" 
                                                           placeholder="Name"
                                                           value="{{ $item->feature_title }}" 
                                                           class="form-control jqv-input"
                                                           data-jqv-required="true">
                                                </div>
                                                <div class="col-md-3 form-group">
                                                    <input type="text" name="item[{{ $j }}][name_ar]" placeholder="Name (AR)"
                                                        value="{{ $item->feature_title_ar ?? '' }}" class="form-control jqv-input text-right">
                                                </div>
                
                                                <!-- Feature Dropdown -->
                                                <div class="col-md-4 form-group">
                                                    <select data-url="{{ url('admin/sellers_by_categories') }}" 
                                                            class="form-control jqv-input product_catd select2"
                                                            name="item[{{ $j }}][feature_ids]" 
                                                            data-role="select2" 
                                                            data-placeholder="Select Features"
                                                            data-allow-clear="true"
                                                            data-parsley-required-message="Select Feature">
                                                        @foreach ($all_features as $feature)
                                                            <option value="{{ $feature->id }}" 
                                                                {{ $item->product_feature_id == $feature->id ? 'selected' : '' }}>
                                                                {{ $feature->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                
                                                <!-- Remove Button -->
                                                <div class="col-md-2 text-center">
                                                    <button type="button" class="btn btn-warning" data-role="remove-item">
                                                        <i class="flaticon-minus-2"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <?php $j++; ?>
                                        @endforeach
                                    @endif
                                </div>
                
                               
                            </div>
                        </div>
                    </div>
                </div>
