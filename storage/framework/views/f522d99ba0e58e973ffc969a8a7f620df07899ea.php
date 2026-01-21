<script>
$(document).ready(function() {
    var mode = "<?php echo e($mode); ?>";
    var allBrandsData = {}; // Store all brand data
    var allModelsData = {}; // Store all model data by brand_id

    // Initialize brands select2
    $("#brands").select2({
        placeholder: "Select Brands",
        allowClear: true
    });

    // Multiple Brands change event - Create sections for each brand
    $("#brands").change(function(){
        var selected_brand_ids = $(this).val();
        var sectionsContainer = $("#brands-sections");
        var mainContainer = $("#brands-sections-container");

        if(selected_brand_ids && selected_brand_ids.length > 0) {
            sectionsContainer.html(''); // Clear existing sections
            mainContainer.show();

            // Load section for each selected brand
            selected_brand_ids.forEach(function(brand_id, index) {
                loadBrandSection(brand_id, index);
            });
        } else {
            mainContainer.hide();
            sectionsContainer.html('');
        }
    });

    // Function to load models section for a specific brand
    function loadBrandSection(brand_id, index) {
        // Get brand name
        var brandName = $("#brands option[value='" + brand_id + "']").text();

        // Create section placeholder
        var sectionId = 'brand-section-' + brand_id;
        var sectionHtml = `
            <div class="card mb-4" id="${sectionId}" data-brand-id="${brand_id}">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fa fa-tags mr-2"></i>Brand: ${brandName}
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label>Models (Multiple Selection)</label>
                            <select name="brand_${brand_id}_model_ids[]"
                                    class="form-control select2 brand-models-select"
                                    id="brand_${brand_id}_models"
                                    data-brand-id="${brand_id}"
                                    data-placeholder="Select Models"
                                    data-allow-clear="true"
                                    multiple="multiple">
                                <option value="">Loading...</option>
                            </select>
                        </div>
                    </div>
                    <div class="model-options-container" id="brand_${brand_id}_options_container" style="display: none;">
                        <div class="model-options-sections" id="brand_${brand_id}_options_sections">
                            <!-- Model option sections will be inserted here -->
                        </div>
                    </div>
                </div>
            </div>
        `;

        $("#brands-sections").append(sectionHtml);

        // Disable the select while loading
        $("#brand_" + brand_id + "_models").attr('disabled', 'disabled');

        // Load models via AJAX
        $.ajax({
            type: "POST",
            url: "<?php echo e(url('admin/get_brand_models')); ?>",
            data: {
                "brand_id": brand_id,
                "_token": "<?php echo e(csrf_token()); ?>"
            },
            dataType: 'json',
            success: function(res) {
                var modelSelect = $("#brand_" + brand_id + "_models");

                if(res['status'] == '1'){
                    var html = '';
                    if(res['models'] && res['models'].length > 0) {
                        allModelsData[brand_id] = {}; // Initialize for this brand

                        $.each(res['models'], function(index, model) {
                            var displayName = model.name;
                            if(model.name_ar) {
                                displayName += ' (' + model.name_ar + ')';
                            }
                            html += '<option value="' + model.id + '">' + displayName + '</option>';

                            // Store model data
                            allModelsData[brand_id][model.id] = {
                                id: model.id,
                                name: displayName,
                                name_en: model.name,
                                name_ar: model.name_ar
                            };
                        });
                    } else {
                        html = '<option value="">No models available</option>';
                    }
                    modelSelect.html(html);
                    modelSelect.removeAttr('disabled');
                    modelSelect.select2({
                        placeholder: "Select Models",
                        allowClear: true
                    });
                }
            },
            error: function() {
                var modelSelect = $("#brand_" + brand_id + "_models");
                modelSelect.html('<option value="">Error loading models</option>');
                modelSelect.removeAttr('disabled');
            }
        });
    }

    // Handle model selection change for any brand
    $(document).on('change', '.brand-models-select', function(){
        var $select = $(this);
        var brand_id = $select.data('brand-id');
        var selected_model_ids = $select.val();
        var sectionsContainer = $("#brand_" + brand_id + "_options_sections");
        var mainContainer = $("#brand_" + brand_id + "_options_container");

        if(selected_model_ids && selected_model_ids.length > 0) {
            sectionsContainer.html(''); // Clear existing sections
            mainContainer.show();

            // Load options for each selected model
            selected_model_ids.forEach(function(model_id, index) {
                loadModelOptionsSection(brand_id, model_id, index);
            });
        } else {
            mainContainer.hide();
            sectionsContainer.html('');
        }
    });

    // Function to load options for a specific model
    function loadModelOptionsSection(brand_id, model_id, index) {
        var modelData = allModelsData[brand_id] && allModelsData[brand_id][model_id]
                        ? allModelsData[brand_id][model_id]
                        : null;
        var modelName = modelData ? modelData.name : 'Model ' + model_id;

        // Create section placeholder
        var sectionId = 'model-section-' + brand_id + '-' + model_id;
        var sectionHtml = `
            <div class="card mb-3 border-primary" id="${sectionId}" data-model-id="${model_id}" data-brand-id="${brand_id}">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fa fa-car mr-2"></i>Model: ${modelName}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center text-muted">
                        <i class="fa fa-spinner fa-spin"></i> Loading options...
                    </div>
                </div>
            </div>
        `;

        $("#brand_" + brand_id + "_options_sections").append(sectionHtml);

        // Load options via AJAX
        $.ajax({
            type: "POST",
            url: "<?php echo e(url('admin/get_model_options')); ?>",
            data: {
                "model_id": model_id,
                "_token": "<?php echo e(csrf_token()); ?>"
            },
            dataType: 'json',
            success: function(res) {
                var cardBody = $(`#${sectionId} .card-body`);

                if(res['status'] == '1' && res['options'] && res['options'].length > 0) {
                    var tableHtml = `
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Option Name</th>
                                        <th style="width: 120px;">Start Year</th>
                                        <th style="width: 120px;">End Year</th>
                                        <th>Years Included</th>
                                        <th style="width: 80px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="model-options-body" data-model-id="${model_id}" data-brand-id="${brand_id}">
                    `;

                    $.each(res['options'], function(idx, option) {
                        var displayName = option.name;
                        if(option.name_ar) {
                            displayName += ' (' + option.name_ar + ')';
                        }

                        tableHtml += `
                            <tr data-option-id="${option.id}" data-model-id="${model_id}" data-brand-id="${brand_id}">
                                <td>${displayName}</td>
                                <td><input type="number" class="form-control form-control-sm start-year-input" placeholder="YYYY" min="1900" max="2100"></td>
                                <td><input type="number" class="form-control form-control-sm end-year-input" placeholder="YYYY" min="1900" max="2100"></td>
                                <td class="years-included-cell"><span class="text-muted">-</span></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-success add-years-btn" title="Add Years">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                    tableHtml += `
                                </tbody>
                            </table>
                        </div>
                    `;

                    cardBody.html(tableHtml);
                } else {
                    cardBody.html('<div class="alert alert-info">No options available for this model</div>');
                }
            },
            error: function() {
                var cardBody = $(`#${sectionId} .card-body`);
                cardBody.html('<div class="alert alert-danger">Error loading options</div>');
            }
        });
    }

    // Handle + button click to add years
    $(document).on('click', '.add-years-btn', function() {
        var $row = $(this).closest('tr');
        var startYearInput = $row.find('.start-year-input');
        var endYearInput = $row.find('.end-year-input');
        var yearsCell = $row.find('.years-included-cell');

        var startYear = parseInt(startYearInput.val());
        var endYear = parseInt(endYearInput.val());

        // Validation
        if(!startYear && !endYear) {
            App.alert('Please enter at least Start Year or End Year', 'Validation Error');
            return;
        }

        if(startYear && endYear && startYear > endYear) {
            App.alert('Start Year cannot be greater than End Year', 'Validation Error');
            return;
        }

        // Generate years list
        var yearsArray = [];
        var existingYears = yearsCell.data('years') || [];

        if(startYear && endYear) {
            for(var year = startYear; year <= endYear; year++) {
                if(!existingYears.includes(year)) {
                    yearsArray.push(year);
                }
            }
        } else if(startYear) {
            if(!existingYears.includes(startYear)) {
                yearsArray.push(startYear);
            }
        } else if(endYear) {
            if(!existingYears.includes(endYear)) {
                yearsArray.push(endYear);
            }
        }

        if(yearsArray.length === 0) {
            App.alert('These years are already added', 'Info');
            return;
        }

        // Add to existing years
        var allYears = existingYears.concat(yearsArray);
        allYears.sort(function(a, b) { return a - b; });

        // Update display with badges
        var html = '';
        allYears.forEach(function(year) {
            html += '<span class="badge badge-primary mr-1 mb-1" style="font-size: 12px;">' + year + '</span> ';
        });

        yearsCell.html(html);
        yearsCell.data('years', allYears);

        App.alert('Years added successfully', 'Success');
    });

    // Edit mode - Load brands and their data
    if(mode === "edit") {
        var savedBrandIds = <?php echo json_encode($brands ?? []); ?>; // FIX: Use $brands not $brand
        var savedBrandModelIds = <?php echo json_encode($brand_model_ids ?? []); ?>;
        var savedModelOptions = <?php echo json_encode($model_option_ids ?? []); ?>;

        console.log('Edit mode - savedBrandIds:', savedBrandIds);
        console.log('Edit mode - savedBrandModelIds:', savedBrandModelIds);
        console.log('Edit mode - savedModelOptions:', savedModelOptions);

        // savedBrandIds is already an array from PHP, no need to parse
        var brandIdsArray = savedBrandIds || [];

        if(brandIdsArray.length > 0) {
            // Set selected brands
            $("#brands").val(brandIdsArray).trigger('change');

            // Wait for brand sections to load, then restore model selections
            setTimeout(function() {
                restoreBrandModelsData(brandIdsArray, savedBrandModelIds, savedModelOptions);
            }, 1000);
        }
    }

    // Function to restore saved brand models data in edit mode
    function restoreBrandModelsData(brandIds, savedModelIds, savedOptions) {
        console.log('restoreBrandModelsData called with:', {
            brandIds: brandIds,
            savedModelIds: savedModelIds,
            savedOptions: savedOptions
        });

        // Group saved model IDs by brand
        var modelsByBrand = {};

        // Strategy 1: If we have saved options, use them to determine which brand each model belongs to
        if(savedOptions && savedOptions.length > 0) {
            savedOptions.forEach(function(opt) {
                if(opt.brand_id && opt.model_id) {
                    if(!modelsByBrand[opt.brand_id]) {
                        modelsByBrand[opt.brand_id] = new Set();
                    }
                    modelsByBrand[opt.brand_id].add(opt.model_id.toString());
                }
            });

            // Restore models based on options mapping with staggered timing
            brandIds.forEach(function(brandId, index) {
                var brandModelIds = modelsByBrand[brandId] ? Array.from(modelsByBrand[brandId]) : [];
                if(brandModelIds.length > 0) {
                    // Stagger each brand's model selection by 1000ms per brand
                    var modelSelectDelay = 1000 + (index * 1000);
                    setTimeout(function() {
                        var modelSelect = $("#brand_" + brandId + "_models");
                        if(modelSelect.length > 0) {
                            modelSelect.val(brandModelIds).trigger('change');
                            // Wait 5000ms (5 seconds) to ensure all AJAX calls complete and rows are rendered
                            // This is safer for slower servers or when many models need to load
                            setTimeout(function() {
                                restoreSavedModelOptions(brandId, savedOptions);
                            }, 5000);
                        }
                    }, modelSelectDelay);
                }
            });
        }
        // Strategy 2: If only one brand, assign all models to it
        else if(savedModelIds && savedModelIds.length > 0 && brandIds.length === 1) {
            var brandId = brandIds[0];
            setTimeout(function() {
                var modelSelect = $("#brand_" + brandId + "_models");
                if(modelSelect.length > 0) {
                    modelSelect.val(savedModelIds).trigger('change');
                }
            }, 500);
        }
        // Strategy 3: Multiple brands but no options - fetch each brand's models and filter
        else if(savedModelIds && savedModelIds.length > 0 && brandIds.length > 1) {
            console.log('Multiple brands detected - will fetch models for each brand to determine mapping');

            brandIds.forEach(function(brandId) {
                // Use the already-loaded allModelsData to determine which saved models belong to this brand
                setTimeout(function() {
                    var modelSelect = $("#brand_" + brandId + "_models");

                    // Get all available model IDs for this brand from the dropdown
                    var availableModelIds = [];
                    modelSelect.find('option').each(function() {
                        var val = $(this).val();
                        if(val && val !== '') {
                            availableModelIds.push(val);
                        }
                    });

                    // Filter savedModelIds to only include models available for this brand
                    var modelsForThisBrand = savedModelIds.filter(function(modelId) {
                        return availableModelIds.includes(modelId.toString());
                    });

                    console.log('Brand ' + brandId + ' models:', {
                        available: availableModelIds,
                        saved: savedModelIds,
                        filtered: modelsForThisBrand
                    });

                    if(modelsForThisBrand.length > 0) {
                        modelSelect.val(modelsForThisBrand).trigger('change');
                    }
                }, 1500); // Give more time for models to load
            });
        }
    }

    // Function to restore saved model options data
    function restoreSavedModelOptions(brand_id, savedOptions) {
        if(!savedOptions || savedOptions.length === 0) {
            return;
        }

        savedOptions.forEach(function(savedOption) {
            // Skip if not for this brand
            if(savedOption.brand_id && savedOption.brand_id.toString() !== brand_id.toString()) {
                return;
            }

            var optionId = savedOption.option_id;
            var modelId = savedOption.model_id;

            // Find the row matching option_id, model_id, and brand_id
            var $row = $('[data-option-id="' + optionId + '"]' +
                         '[data-model-id="' + modelId + '"]' +
                         '[data-brand-id="' + brand_id + '"]');

            if($row.length > 0) {
                // Set start and end year inputs
                if(savedOption.start_year) {
                    $row.find('.start-year-input').val(savedOption.start_year);
                }
                if(savedOption.end_year) {
                    $row.find('.end-year-input').val(savedOption.end_year);
                }

                // Restore years
                if(savedOption.years && savedOption.years.length > 0) {
                    var yearsCell = $row.find('.years-included-cell');
                    var html = '';
                    savedOption.years.forEach(function(year) {
                        html += '<span class="badge badge-primary mr-1 mb-1" style="font-size: 12px;">' + year + '</span> ';
                    });
                    yearsCell.html(html);
                    yearsCell.data('years', savedOption.years);
                }
            }
        });

        console.log('Restored saved model options for brand ' + brand_id + ':', savedOptions);
    }
});
</script>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/createProductComponents/brand-scripts.blade.php ENDPATH**/ ?>