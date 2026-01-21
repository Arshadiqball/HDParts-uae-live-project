<?php $__env->startSection('header'); ?>
<style>
    td {
        padding-top: 8px;
        padding-bottom: 8px;
    }
    .order-totel-details thead tr:last-child {
        border-bottom: none;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="order-detail-page">
    <div class="dataTables_wrapper container-fluid dt-bootstrap4">

        
        <div class="order-totel-details">
            <div class="card">
                <div class="card-body">
                    <div class="col-sm-12">
                        <?php $ordernumber = config('global.sale_order_prefix').date(date('Ymd', strtotime($list[0]->created_at))).$list[0]->order_id; ?>
                        <h4>Order NO: <?php echo e($ordernumber); ?></h4>

                        
                        <div class="table-responsive">
                            <table width="100%">
                                <thead>
                                    <tr>
                                        <th>Order No.</th>
                                        <th>: <?php echo e($ordernumber); ?></th>
                                        <th>Customer</th>
                                        <th>: <?php echo e($list[0]->customer_name); ?></th>
                                    </tr>
                                    <tr>
                                        <!-- <th>Bill No.</th>
                                        <th>: <?php echo e($list[0]->invoice_id); ?></th> -->
                                        <th>Delivery Address</th>
                                        <th style="border: 1px solid #eee; padding: 10px;" colspan="2">
                                            <!-- <strong>Shipping Address:</strong><br> -->
                                            <?php if(!empty($list[0]->shipping_address)): ?>
                                                <?php $shipdata = \App\Models\UserAdress::get_address_details($list[0]->address_id) ?? []; ?>
                                                 <strong>Location:</strong> <?php echo e($shipdata->land_mark ?? ''); ?><br />
                                                <strong>Country:</strong> <?php echo e($shipdata->country_name ?? ''); ?><br />
                                                <strong>City:</strong> <?php echo e($shipdata->city_name ?? ''); ?><br />
                                                <strong>Area:</strong> <?php echo e($shipdata->area_name ?? ''); ?><br />
                                                <strong>Street Name:</strong> <?php echo e($shipdata->street ?? ''); ?> <br />
                                                <strong>Short Description of Location:</strong> <?php echo e($shipdata->building_name ?? ''); ?><br />
                                                <!-- <strong>Street:</strong> <?php echo e($shipdata->street ?? ''); ?><br /> -->
                                                
                                                
                                               
                                                <!-- <strong>Landmark:</strong> <?php echo e($shipdata->land_mark ?? ''); ?><br /> -->
                                            <?php elseif($list[0]->order_type == 1): ?>
                                                Pick Up
                                            <?php endif; ?>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Created on</th>
                                        <th>: <?php echo e(get_date_in_timezone($list[0]->created_at, 'd-M-y H:i A')); ?></th>
                                        <th>Sale Amount</th>
                                        <th>: <img src="<?php echo e(config('global.default_currency_code')); ?>" alt="Currency" width="16" style="vertical-align: middle;"> <?php echo e(number_format($list[0]->total, 2, '.', '')); ?></th>
                                    </tr>
                                    <tr>
                                        <th>Vat</th>
                                        <th>: <img src="<?php echo e(config('global.default_currency_code')); ?>" alt="Currency" width="16" style="vertical-align: middle;"> <?php echo e(number_format($list[0]->vat, 2, '.', '')); ?></th>
                                        <th>Discount</th>
                                        <th>: <img src="<?php echo e(config('global.default_currency_code')); ?>" alt="Currency" width="16" style="vertical-align: middle;"> <?php echo e(number_format($list[0]->discount, 2, '.', '')); ?></th>
                                        <th>Shipping Charge</th>
                                        <th>: <img src="<?php echo e(config('global.default_currency_code')); ?>" alt="Currency" width="16" style="vertical-align: middle;"> <?php echo e(number_format($list[0]->shipping_charge, 2, '.', '')); ?></th>
                                    </tr>
                                    <tr>
                                        
                                        <th>Sub Total</th>
                                        <th>: <img src="<?php echo e(config('global.default_currency_code')); ?>" alt="Currency" width="16" style="vertical-align: middle;"> <?php echo e(number_format($list[0]->total + $list[0]->vat, 2, '.', '')); ?></th>
                                        <th>Mode of Payment</th>
                                        <th>: <?php echo e($list[0]->payment_mode == 1 ? 'WALLET' : 'CARD'); ?></th>
                                    </tr>
                                    <tr>
                                        <th>Grand Total</th>
                                        <th>: <img src="<?php echo e(config('global.default_currency_code')); ?>" alt="Currency" width="16" style="vertical-align: middle;"> <?php echo e(number_format($list[0]->grand_total, 2, '.', '')); ?></th>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>Invoice:
                                            <a href="<?php echo e(url('order_invoice/' . $list[0]->order_id)); ?>" target="_blank">
                                                <button type="button" class="btn btn-primary">View Invoice</button>
                                            </a>
                                        </td>
                                    </tr>
                                </thead>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        
        <div class="order-totel-details mt-4">
            <div class="card">
                <div class="card-body">
                               <?php
                                  $count=1;
                                              
                                      foreach ($sub_orders as $vendorId =>
                                    $vendorProducts) {
                                    foreach ($vendorProducts->productList as $product) { ?>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5>Product Details</h5>
                    
                                    <div class="d-flex">
                                        
                                        <div style="width: 100px; height: 100px; overflow: hidden; border:1px solid #eee;">
                                             <?php if(isset($product['product_image'])): ?>
                                                <img src="<?php echo e($product['product_image']); ?>" style="width: 100%; height: auto;">
                                            <?php endif; ?>
                                        </div>
                    
                                        
                                        <div class="ml-3">
                                            <p><strong>Name:</strong> <?php echo  $product['product_name']; ?></p>
                                            <p><strong>Qty:</strong> <?php echo $product['quantity']; ?></p>
                    
                                            <p>
                                                <strong>Total:</strong>
                                                <img src="<?php echo e(config('global.default_currency_code')); ?>" width="16" style="vertical-align: middle;">
                                                 <?php echo $product['price'] * $product['quantity']; ?>
                                            </p>
                    
                                            
                                                                        <?php
                                                        $color_text = '';
                                                        $size_text = '';
                                                        
                                                        foreach ($product['selected_attribute_list'] as $attribute) {
                                                        if ($attribute->attribute_name === 'Color') { $color_text = 'Color:' . $attribute->attribute_values; } if ($attribute->attribute_name === 'Size') { $size_text = 'Size:' . $attribute->attribute_values; } } ?>
                                                    <p>
                                                        <strong><?php echo e($color_text); ?> <?php echo e($size_text); ?></strong>
                                                       
                                                    </p>
                                                
                                        </div>
                                    </div>
                    
                                </div>
                            </div>
                                                              <?php
}
}

?>

                </div>
            </div>
        </div>

        
        <div class="order-totel-details mt-4">
            <div class="card">
                <div class="card-body">
                    <h4>Change Order Status</h4>
                    <div class="delivery-status-block">
                        <ul class="list-unstyled">
                            <li class="pending <?php if($list[0]->status >= config('global.order_status_pending')): ?> active <?php endif; ?>">
                                <button class="btn-design" data-role="status-change" href="<?php echo e(url('admin/order/change_status')); ?>" detailsid="<?php echo e($list[0]->order_id); ?>" value="<?php echo e(config('global.order_status_pending')); ?>">Pending</button>
                            </li>
                            
                            <li class="accepted <?php if($list[0]->status >= config('global.order_status_accepted')): ?> active <?php endif; ?>">
                                <button class="btn-design" data-role="status-change" href="<?php echo e(url('admin/order/change_status')); ?>" detailsid="<?php echo e($list[0]->order_id); ?>" value="<?php echo e(config('global.order_status_accepted')); ?>">Accepted</button>
                            </li>
                            <li class="ready-for-delivery <?php if($list[0]->status >= config('global.order_status_ready_for_delivery')): ?> active <?php endif; ?>">
                                <button class="btn-design" data-role="status-change" href="<?php echo e(url('admin/order/change_status')); ?>" detailsid="<?php echo e($list[0]->order_id); ?>" value="<?php echo e(config('global.order_status_ready_for_delivery')); ?>">Ready For Delivery</button>
                            </li>
                            <li class="dispatched <?php if($list[0]->status >= config('global.order_status_dispatched')): ?> active <?php endif; ?>">
                                <button class="btn-design" data-role="status-change" href="<?php echo e(url('admin/order/change_status')); ?>" detailsid="<?php echo e($list[0]->order_id); ?>" value="<?php echo e(config('global.order_status_dispatched')); ?>">Dispatched</button>
                            </li>
                            <li class="delivered <?php if($list[0]->status >= config('global.order_status_delivered')): ?> active <?php endif; ?>">
                                <button class="btn-design" data-role="status-change" href="<?php echo e(url('admin/order/change_status')); ?>" detailsid="<?php echo e($list[0]->order_id); ?>" value="<?php echo e(config('global.order_status_delivered')); ?>">Delivered</button>
                            </li>
                             <?php if($order->order_status != config('global.order_status_delivered')): ?>
                            <li class="cancelled <?php if($list[0]->status >= config('global.order_status_cancelled')): ?> active <?php endif; ?>">
                                <button class="btn-design" data-role="status-change" href="<?php echo e(url('admin/order/change_status')); ?>" detailsid="<?php echo e($list[0]->order_id); ?>" value="<?php echo e(config('global.order_status_cancelled')); ?>">Cancelled</button>
                            </li>
                             <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php if(!empty($shipdata->latitude) && !empty($shipdata->longitude)): ?>
        <div class="order-totel-details mt-4">
            <div class="card">
                <div class="card-body">
                    <h4>User Location on Map</h4>
                    <div id="map_canvas" style="width: 100%; height: 400px; border: 1px solid #ddd;"></div>
                </div>
            </div>
        </div>
        <?php endif; ?>


    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCj5K2-cJ_P4_4d2Iufmau-BFl3Wjv0CuA&libraries=places"></script>

<script>
    $('body').off('click', '[data-role="status-change"]');
    $('body').on('click', '[data-role="status-change"]', function(e) {
        e.preventDefault();
        var msg = $(this).data('message') || 'Are you sure you want to change the status?';
        var href = $(this).attr('href');
        var detailsid = $(this).attr('detailsid');
        var statusid = $(this).attr('value');
        var title = $(this).data('title') || 'Confirm Status Change';

        App.confirm(title, msg, function() {
            $.ajax({
                url: href,
                type: 'POST',
                dataType: 'json',
                data: {
                    "_token": "<?php echo e(csrf_token()); ?>",
                    "detailsid": detailsid,
                    "statusid": statusid,
                },
                success: function(res) {
                    if (res['status'] == 1) {
                        App.alert(res['message'] || 'Status changed successfully', 'Success!');
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    } else {
                        App.alert(res['message'] || 'Unable to change status.', 'Failed!');
                    }
                }
            });
        });
    });

      // User map pin logic
   
</script>
<?php if(!empty($shipdata->latitude) && !empty($shipdata->longitude)): ?>
<script>
    function initMap() {
        const userLatLng = {
            lat: parseFloat("<?php echo e($shipdata->latitude); ?>"),
            lng: parseFloat("<?php echo e($shipdata->longitude); ?>")
        };

        const map = new google.maps.Map(document.getElementById("map_canvas"), {
            zoom: 15,
            center: userLatLng,
            mapTypeControl: false,
            streetViewControl: false,
            gestureHandling: 'cooperative'
        });

        const marker = new google.maps.Marker({
            position: userLatLng,
            map: map,
            title: "User Location",
            animation: google.maps.Animation.DROP,
            // icon: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png' // Optional custom icon
        });

        const geocoder = new google.maps.Geocoder();

        // Reverse geocode the marker position to get full address
        geocoder.geocode({ location: userLatLng }, function (results, status) {
            if (status === 'OK' && results[0]) {
                const infoWindow = new google.maps.InfoWindow({
                    content: `<strong>User Address:</strong><br>${results[0].formatted_address}`
                });

                // Show address on marker click
                marker.addListener('click', function () {
                    infoWindow.open(map, marker);
                });

                // Optionally open it by default
                infoWindow.open(map, marker);
            } else {
                console.warn('Geocoder failed due to: ' + status);
            }
        });
    }

    window.addEventListener('load', initMap);
</script>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make("admin.template.layout", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/admin/orders/details.blade.php ENDPATH**/ ?>