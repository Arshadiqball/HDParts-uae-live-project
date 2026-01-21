<?php $__env->startSection('header'); ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet">
<style>
    .upload-area {
        border: 2px dashed #ddd;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        transition: border-color 0.3s ease;
        cursor: pointer;
        background-color: #fafafa;
    }

    .upload-area:hover {
        border-color: #007bff;
        background-color: #f0f8ff;
    }

    .upload-area.dragover {
        border-color: #007bff;
        background-color: #e7f3ff;
    }

    .upload-icon {
        font-size: 48px;
        color: #007bff;
        margin-bottom: 20px;
    }

    .progress-container {
        display: none;
        margin-top: 20px;
    }

    .results-container {
        display: none;
        margin-top: 20px;
    }

    .error-list {
        max-height: 300px;
        overflow-y: auto;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 15px;
    }

    .instruction-card {
        background-color: #e7f3ff;
        border: 1px solid #b8daff;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .step-number {
        background-color: #007bff;
        color: white;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        font-weight: bold;
    }

    #browse-btn {
        pointer-events: auto !important;
        cursor: pointer !important;
        z-index: 10;
        position: relative;
    }

    #bulk-file {
        width: 0.1px !important;
        height: 0.1px !important;
        opacity: 0 !important;
        overflow: hidden !important;
        position: absolute !important;
        z-index: -1 !important;
    }

    #browse-btn-label {
        cursor: pointer !important;
        display: inline-block !important;
        margin-right: 10px !important;
    }

    #browse-btn-label:hover {
        background-color: #0056b3 !important;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-5">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />

    <div class="row">
        <!-- Instructions Card -->
        <div class="col-md-4" style="display: none;">
            <div class="instruction-card">
                <h5><i class="fas fa-info-circle"></i> Instructions</h5>

                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="step-number">1</span>
                        <strong>Download Template</strong>
                    </div>
                    <p class="ml-4 mb-0">Choose and download the appropriate Excel template:</p>
                    <ul class="ml-4">
                        <li><strong>Single Product:</strong> For simple products without variants</li>
                        <li><strong>Variant Product:</strong> For products with variants (size, color, etc.)</li>
                    </ul>
                </div>

                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="step-number">2</span>
                        <strong>Prepare Data</strong>
                    </div>
                    <p class="ml-4 mb-0">Fill in your product data following the template format.</p>
                </div>

                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="step-number">3</span>
                        <strong>Upload File</strong>
                    </div>
                    <p class="ml-4 mb-0">Upload your completed Excel/CSV file using the upload area.</p>
                </div>

                <div class="alert alert-info mt-3">
                    <strong>Required Fields:</strong><br>
                    • Product Name<br>
                    • Category Names<br>
                    • Regular Price<br>
                    • Sale Price<br>
                    • Stock Quantity
                </div>

                <div class="alert alert-warning">
                    <strong>Limits:</strong><br>
                    • Max file size: 10MB<br>
                    • Max products: 1000 per upload<br>
                    • Supported formats: Excel (.xlsx), CSV
                </div>

                <!-- Available Categories Reference -->
                <div class="card mt-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">📂 Available Categories Reference</h6>
                        <small class="text-muted">Click to copy category path</small>
                    </div>
                    <div class="card-body">
                        <?php if(isset($categories) && $categories->count() > 0): ?>
                            <div class="alert alert-info">
                                <strong>Format:</strong> Use comma-separated category IDs like "1,2,3" in your CSV file.
                            </div>

                            <div class="row">
                                <?php $__currentLoopData = $categories->chunk(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryChunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $__currentLoopData = $categoryChunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-6 mb-2">
                                        <button class="btn btn-outline-info btn-sm w-100 text-left category-item"
                                                onclick="copyToClipboard('<?php echo e($category->id); ?>')">
                                            <i class="fas fa-folder"></i> <?php echo e($category->name); ?>

                                            <small class="text-muted d-block">ID: <?php echo e($category->id); ?></small>
                                        </button>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <!-- Category Search -->
                            <div class="mt-3">
                                <input type="text" class="form-control" id="categorySearch"
                                       placeholder="Search categories..."
                                       onkeyup="filterCategories()">
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <strong>No categories found!</strong> Please add categories first in the Categories section.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Available Brands Reference -->
                <div class="card mt-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">🏷️ Available Brands Reference</h6>
                        <span class="badge badge-primary"><?php echo e($brandCount ?? 0); ?> brands</span>
                    </div>
                    <div class="card-body">
                        <?php if(isset($brands) && $brands->count() > 0): ?>
                            <div class="alert alert-info">
                                <strong>Format:</strong> Use brand ID (e.g., 1, 2, 3) or leave empty for no brand.
                            </div>

                            <div class="row">
                                <?php $__currentLoopData = $brands->chunk(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brandChunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $__currentLoopData = $brandChunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-4 mb-2">
                                        <button class="btn btn-outline-secondary btn-sm w-100 text-left brand-item"
                                                onclick="copyToClipboard('<?php echo e($brand->id); ?>')">
                                            <i class="fas fa-tag"></i> <?php echo e($brand->name); ?>

                                            <small class="text-muted d-block">ID: <?php echo e($brand->id); ?></small>
                                        </button>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <!-- Brand Search -->
                            <div class="mt-3">
                                <input type="text" class="form-control" id="brandSearch"
                                       placeholder="Search brands..."
                                       onkeyup="filterBrands()">
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <strong>No brands found.</strong> You can add any brand name in your CSV file and it will be created automatically.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Available Attributes Reference for Variant Products -->
                <div class="card mt-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">🏷️ Available Attributes for Variants</h6>
                        <span class="badge badge-info">For Variant Products Only</span>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Format:</strong> Use comma-separated attribute IDs in <code>attribute_ids</code> column and corresponding values in <code>attribute_values</code> column.<br>
                            <strong>Example:</strong> attribute_ids = "2,1" and attribute_values = "2,1" (use Value IDs, not names!)
                        </div>


                        <!-- Available Attributes -->
                        <?php if(isset($attributes) && !empty($attributes)): ?>
                            <div class="row">
                                <?php $__currentLoopData = $attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attributeId => $attribute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-<?php echo e($loop->index % 2 == 0 ? 'primary' : 'success'); ?>">
                                            <div class="card-header bg-<?php echo e($loop->index % 2 == 0 ? 'primary' : 'success'); ?> text-white">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-<?php echo e($loop->index % 2 == 0 ? 'ruler' : 'palette'); ?>"></i>
                                                    <?php echo e($attribute['name']); ?> (ID: <?php echo e($attributeId); ?>)
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <?php $__currentLoopData = $attribute['values']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="col-<?php echo e(count($attribute['values']) > 6 ? '4' : '6'); ?> mb-1">
                                                            <button class="btn btn-outline-<?php echo e($loop->parent->index % 2 == 0 ? 'primary' : 'success'); ?> btn-sm w-100"
                                                                    onclick="copyAttributeValue('<?php echo e($value['id']); ?>', '<?php echo e($value['value']); ?>')"
                                                                    title="Attribute Value ID: <?php echo e($value['id']); ?>">
                                                                <?php echo e($value['value']); ?>

                                                                <small class="d-block text-muted">ID: <?php echo e($value['id']); ?></small>
                                                            </button>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <strong>No attributes found!</strong> Please add attributes in the admin panel first.
                            </div>
                        <?php endif; ?>

                        <!-- Example Usage -->
                        <div class="alert alert-warning">
                            <strong>Example Usage:</strong><br>
                            For a variant with Size "20" and Color "Black", use the <strong>attribute_values_id</strong> (not the names):<br>
                            • <code>attribute_ids</code> = <strong>2,1</strong> (Size ID, Color ID)<br>
                            • <code>attribute_values</code> = <strong>2,1</strong> (Size "20" has ID=2, Color "Black" has ID=1)<br>
                            <small class="text-muted">Click on the attribute value buttons above to copy the correct Value IDs.</small>
                        </div>

                        <!-- Important Note -->
                        <div class="alert alert-danger">
                            <strong>Critical:</strong> Use <strong>attribute_values_id</strong> (the ID numbers shown below each value), not the attribute value names. Only use values that exist in the lists above.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Area -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Bulk Product Upload</h5>
                    <div class="btn-group">
                        <a href="<?php echo e(url('admin/products/bulk-upload/template-mixed')); ?>" class="btn btn-warning">
                            <i class="fas fa-download"></i> Download Mixed Template 
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Upload Form -->
                    <form id="bulk-upload-form" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="upload-area" id="upload-area">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h4>Drop your Excel file here or click to browse</h4>
                            <p class="text-muted">Supported formats: Excel (.xlsx, .xls), CSV</p>

                            <input type="file" id="bulk-file" name="bulk_file" accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv">

                            <label for="bulk-file" class="btn btn-primary" id="browse-btn-label">
                                <i class="fas fa-folder-open"></i> Browse Excel File
                            </label>

                            <button style="display: none;" type="button" class="btn btn-primary" id="browse-btn" onclick="document.getElementById('bulk-file').click()">
                                <i class="fas fa-folder-open"></i> Browse Files (Backup)
                            </button>
                        </div>

                        <!-- Selected File Info -->
                        <div id="file-info" class="mt-3" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-file-excel"></i>
                                <strong>Selected Excel:</strong> <span id="file-name"></span>
                                <span class="float-right">
                                    <span id="file-size"></span>
                                    <button type="button" class="btn btn-sm btn-outline-danger ml-2" id="remove-file">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </span>
                            </div>
                        </div>

                        <!-- Images ZIP Upload Section -->
                        <div class="mt-4">
                            <h6 class="mb-3">
                                <i class="fas fa-images"></i> Product Images
                                <span class="badge badge-secondary">ZIP File</span>
                            </h6>
                         

                            <div class="form-group">
                                <label for="images-zip" class="btn btn-outline-primary">
                                    <i class="fas fa-file-archive"></i> Select Images ZIP
                                </label>
                                <input type="file" id="images-zip" name="images_zip" accept=".zip" style="display: none;">

                                <div id="zip-info" class="mt-2" style="display: none;">
                                    <div class="alert alert-success">
                                        <i class="fas fa-file-archive"></i>
                                        <strong>Selected ZIP:</strong> <span id="zip-name"></span>
                                        <span class="float-right">
                                            <span id="zip-size"></span>
                                            <button type="button" class="btn btn-sm btn-outline-danger ml-2" id="remove-zip">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Button -->
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-success btn-lg" id="upload-btn" disabled>
                                <i class="fas fa-upload"></i> Upload Products
                            </button>
                        </div>
                    </form>

                    <!-- Progress Bar -->
                    <div class="progress-container" id="progress-container">
                        <h6>Upload Progress</h6>
                        <div class="progress mb-3">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                 role="progressbar" style="width: 0%" id="progress-bar">
                                <span id="progress-text">0%</span>
                            </div>
                        </div>
                        <div class="text-center">
                            <small id="progress-info">Preparing upload...</small>
                        </div>
                    </div>

                    <!-- Results -->
                    <div class="results-container" id="results-container">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card text-center bg-success text-white">
                                    <div class="card-body">
                                        <h3 id="success-count">0</h3>
                                        <p>Successful</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-center bg-danger text-white">
                                    <div class="card-body">
                                        <h3 id="failed-count">0</h3>
                                        <p>Failed</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-center bg-info text-white">
                                    <div class="card-body">
                                        <h3 id="total-count">0</h3>
                                        <p>Total</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Error Details -->
                        <div id="error-details" style="display: none;">
                            <h6 class="mt-3">Error Details:</h6>
                            <div class="error-list" id="error-list"></div>
                        </div>

                        <!-- Actions -->
                        <div class="text-center mt-3">
                            <a href="<?php echo e(url('admin/products')); ?>" class="btn btn-primary">
                                <i class="fas fa-list"></i> View Products
                            </a>
                            <button type="button" class="btn btn-secondary" id="upload-another">
                                <i class="fas fa-plus"></i> Upload Another File
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
$(document).ready(function() {

    const uploadArea = $('#upload-area');
    const fileInput = $('#bulk-file');
    const browseBtn = $('#browse-btn');
    const fileInfo = $('#file-info');
    const fileName = $('#file-name');
    const fileSize = $('#file-size');
    const removeFileBtn = $('#remove-file');
    const uploadBtn = $('#upload-btn');

    const form = $('#bulk-upload-form');
    const progressContainer = $('#progress-container');
    const resultsContainer = $('#results-container');
    const progressBar = $('#progress-bar');
    const progressText = $('#progress-text');
    const progressInfo = $('#progress-info');

    // Upload area click
    uploadArea.on('click', function(e) {
        if (e.target === e.currentTarget || $(e.target).hasClass('upload-icon') || $(e.target).is('h4') || $(e.target).is('p')) {
            fileInput.trigger('click');
        }
    });

    // Browse button click - Multiple approaches for compatibility
    browseBtn.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Try jQuery first
        fileInput.trigger('click');

        // Fallback to vanilla JavaScript
        setTimeout(function() {
            document.getElementById('bulk-file').click();
        }, 10);
    });

    // Alternative click handler using vanilla JavaScript
    document.getElementById('browse-btn').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('bulk-file').click();
    });

    // File input change
    fileInput.on('change', function(e) {
        console.log('File input changed:', e);
        console.log('Files:', this.files);
        console.log('File count:', this.files.length);
        if (this.files.length > 0) {
            console.log('Selected file:', this.files[0]);
        }
        handleFileSelect(this.files[0]);
    });

    // Drag and drop events
    uploadArea.on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('dragover');
    });

    uploadArea.on('dragleave', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');
    });

    uploadArea.on('drop', function(e) {
        e.preventDefault();
        $(this).removeClass('dragover');

        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelect(files[0]);
        }
    });

    // Remove file button
    removeFileBtn.on('click', function() {
        fileInput.val('');
        fileInfo.hide();
        checkUploadReady();
    });

    // ZIP file handling
    const zipInput = $('#images-zip');
    const zipInfo = $('#zip-info');
    const zipName = $('#zip-name');
    const zipSize = $('#zip-size');
    const removeZipBtn = $('#remove-zip');

    zipInput.on('change', function(e) {
        if (this.files.length > 0) {
            handleZipSelect(this.files[0]);
        }
    });

    removeZipBtn.on('click', function() {
        zipInput.val('');
        zipInfo.hide();
        checkUploadReady();
    });

    function handleZipSelect(file) {
        if (!file) return;

        // Validate ZIP extension
        if (!file.name.toLowerCase().endsWith('.zip')) {
            App.alert('Please select a valid ZIP file.', 'Error');
            return;
        }

        // Validate file size (100MB for ZIP)
        const maxSize = 100 * 1024 * 1024;
        if (file.size > maxSize) {
            App.alert('ZIP file size must be less than 100MB.', 'Error');
            return;
        }

        // Display ZIP info
        zipName.text(file.name);
        zipSize.text(formatFileSize(file.size));
        zipInfo.show();
        checkUploadReady();
    }

    function checkUploadReady() {
        // Enable upload button if Excel file is selected
        const hasExcel = fileInput[0].files.length > 0;
        uploadBtn.prop('disabled', !hasExcel);
    }

    // Form submission
    form.on('submit', function(e) {
        e.preventDefault();
        uploadFile();
    });


    // Upload another file
    $('#upload-another').on('click', function() {
        resetUpload();
    });

    function handleFileSelect(file) {
        console.log('handleFileSelect called with file:', file);

        if (!file) {
            console.log('No file selected');
            return;
        }

        console.log('File details:', {
            name: file.name,
            size: file.size,
            type: file.type
        });

        // Validate file extension
        const fileNameString = file.name.toLowerCase();
        const allowedExtensions = ['.xlsx', '.xls', '.csv'];
        const isValidExtension = allowedExtensions.some(ext => fileNameString.endsWith(ext));

        console.log('File validation:', {
            fileName: fileNameString,
            isValidExtension: isValidExtension,
            allowedExtensions: allowedExtensions
        });

        if (!isValidExtension) {
            console.log('Invalid file extension');
            App.alert('Please select a valid Excel (.xlsx, .xls) or CSV file.', 'Error');
            return;
        }

        // Validate file size (10MB)
        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            console.log('File too large:', file.size, 'bytes');
            App.alert('File size must be less than 10MB.', 'Error');
            return;
        }

        console.log('File validation passed, updating UI');

        // Display file info - Fix: use jQuery text() method properly
        fileName.text(file.name);
        fileSize.text(formatFileSize(file.size));
        fileInfo.show();
        checkUploadReady();

    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function uploadFile() {
        console.log('Upload function called');

        const formData = new FormData(form[0]);
        const selectedFile = fileInput[0].files[0];

        console.log('Upload details:', {
            hasFile: !!selectedFile,
            fileName: selectedFile ? selectedFile.name : 'No file',
            fileSize: selectedFile ? selectedFile.size : 0,
            formData: formData
        });

        if (!selectedFile) {
            console.error('No file selected for upload');
            App.alert('Please select a file first.', 'Error');
            return;
        }

        // Show progress
        progressContainer.show();
        uploadBtn.prop('disabled', true);
        progressInfo.text('Uploading file...');

        console.log('Starting upload process');

        // Animate progress bar
        let progress = 0;
        const progressInterval = setInterval(function() {
            progress += Math.random() * 10;
            if (progress > 90) progress = 90;

            progressBar.css('width', progress + '%');
            progressText.text(Math.round(progress) + '%');
        }, 200);

        // Determine which endpoint to use based on whether ZIP is present
        const hasZip = zipInput[0].files.length > 0;
        const uploadUrl = hasZip
            ? '<?php echo e(url("admin/products/bulk-upload/upload-with-images")); ?>'
            : '<?php echo e(url("admin/products/bulk-upload/upload")); ?>';

        console.log('Using upload URL:', uploadUrl);
        console.log('Has ZIP file:', hasZip);

        $.ajax({
            url: uploadUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Upload successful:', response);
                clearInterval(progressInterval);
                progressBar.css('width', '100%');
                progressText.text('100%');
                progressInfo.text('Processing complete!');

                setTimeout(function() {
                    showResults(response);
                }, 1000);
            },
            error: function(xhr) {
                console.error('Upload failed:', xhr);
                console.error('Response text:', xhr.responseText);
                console.error('Status:', xhr.status);
                console.error('Status text:', xhr.statusText);

                clearInterval(progressInterval);
                progressContainer.hide();
                uploadBtn.prop('disabled', false);

                let errorMessage = 'Upload failed. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    console.log('Raw response:', xhr.responseText);
                    errorMessage = 'Server error: ' + xhr.status + ' - ' + xhr.statusText;
                }

                console.error('Final error message:', errorMessage);
                App.alert(errorMessage, 'Error');
            }
        });
    }

    function showResults(response) {
        console.log('showResults called with:', response);

        progressContainer.hide();
        resultsContainer.show();

        if (response.status === 1) {
            console.log('Upload was successful');
            const results = response.results;
            console.log('Results data:', results);

            $('#success-count').text(results.success || 0);
            $('#failed-count').text(results.failed || 0);
            $('#total-count').text((results.success || 0) + (results.failed || 0));

            // Show errors if any
            if (results.errors && results.errors.length > 0) {
                console.log('Showing errors:', results.errors);
                const errorList = $('#error-list');
                errorList.empty();

                results.errors.forEach(function(error) {
                    errorList.append('<div class="alert alert-danger alert-sm mb-2">' + error + '</div>');
                });

                $('#error-details').show();
            } else {
                console.log('No errors to display');
            }

            // Show image errors if any
            if (results.image_errors && results.image_errors.length > 0) {
                console.log('Showing image errors:', results.image_errors);
                const errorList = $('#error-list');

                errorList.append('<div class="alert alert-warning alert-sm mb-2"><strong>Image Processing Issues:</strong></div>');
                results.image_errors.forEach(function(error) {
                    errorList.append('<div class="alert alert-warning alert-sm mb-2">' + error + '</div>');
                });

                $('#error-details').show();
            }

            App.alert(response.message, 'Success');
        } else {
            console.error('Upload failed with response:', response);
            App.alert(response.message || 'Upload failed', 'Error');
        }
    }


    function resetUpload() {
        fileInput.val('');
        zipInput.val('');
        fileInfo.hide();
        zipInfo.hide();
        progressContainer.hide();
        resultsContainer.hide();
        uploadBtn.prop('disabled', true);
        progressBar.css('width', '0%');
        progressText.text('0%');
    }
});

// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        showToast('Copied to clipboard: ' + text, 'success');
    }).catch(function(err) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Copied to clipboard: ' + text, 'success');
    });
}

// Copy attribute value ID to clipboard
function copyAttributeValue(valueId, valueName) {
    navigator.clipboard.writeText(valueId).then(function() {
        showToast('Copied attribute value ID: ' + valueId + ' (' + valueName + ')', 'success');
    }).catch(function(err) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = valueId;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Copied attribute value ID: ' + valueId + ' (' + valueName + ')', 'success');
    });
}

// Show toast message
function showToast(message, type = 'info') {
    const toast = $(`
        <div class="alert alert-${type === 'success' ? 'success' : 'info'} alert-dismissible fade show"
             style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <strong>${type === 'success' ? 'Success!' : 'Info:'}</strong> ${message}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    `);

    $('body').append(toast);

    // Auto remove after 3 seconds
    setTimeout(function() {
        toast.alert('close');
    }, 3000);
}

// Filter brands function
function filterBrands() {
    const searchTerm = document.getElementById('brandSearch').value.toLowerCase();
    const brandItems = document.querySelectorAll('.brand-item');

    brandItems.forEach(function(item) {
        const brandName = item.textContent.toLowerCase();
        const parentDiv = item.closest('.col-md-4');

        if (brandName.includes(searchTerm)) {
            parentDiv.style.display = 'block';
        } else {
            parentDiv.style.display = 'none';
        }
    });
}

// Filter categories function
function filterCategories() {
    const searchTerm = document.getElementById('categorySearch').value.toLowerCase();
    const categoryItems = document.querySelectorAll('.category-item');

    categoryItems.forEach(function(item) {
        const categoryName = item.textContent.toLowerCase();
        const parentDiv = item.closest('.col-md-6');

        if (categoryName.includes(searchTerm)) {
            parentDiv.style.display = 'block';
        } else {
            parentDiv.style.display = 'none';
        }
    });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/product/bulk_upload.blade.php ENDPATH**/ ?>