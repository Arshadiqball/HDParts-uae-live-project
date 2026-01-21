<!DOCTYPE html>
<html>
    <head>
        <title> </title>
    </head>
    <body style="margin: 0; color: #ffffff; background-color: #000; padding: 20px 0 20px 0;">
        <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" style="background-color: #000;">
            <tbody>
                <tr>
                    <td align="center" valign="top">
                        <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border: 0px solid #dadada; border-radius: 10px !important; overflow: hidden;">
                            <tbody>
                                <tr>
                                    <td style="background: #2c93fa;">
                                        <div style="padding: 15px 20px; background: #eee; padding-bottom: 15px;">
                                            <table style="background: #eee; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td align="center">
                                                            <img src="<?php echo e(asset('')); ?>admin-assets/assets/img/logohadpart.png" alt="" style="max-width: 190px; margin-bottom: 0px;" />
                                                        </td>
                                                        <!--<h1 style="color:#000;font-size:30px;line-height:100%">Great news!</h1>-->
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" valign="top">
                                        <table border="0" cellpadding="0" cellspacing="0" width="600">
                                            <tbody>
                                                <tr>
                                                    <td valign="top" style="background-color: #ffffff; padding: px px 0;">
                                                        <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">
                                                            <tbody>
                                                                <tr>
                                                                    <td valign="top" style="padding-bottom: 0px;">
                                                                        <div style="color: #636363; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 150%; text-align: left; margin-top: 30px;">
                                                                            <h4 style="font-weight: 600; font-size: 18px;">Hi <?php echo e($list[0]->name??$list[0]->customer_name); ?>,</h4>
                                                                            <p style="margin: 0 0 16px; font-size: 14px; line-height: 26px; color: #000000; text-align: left;">
                                                                                Your order <b> #<?php echo e(config('global.sale_order_prefix').date(date('Ymd', strtotime($list[0]->created_at))).$list[0]->order_id); ?></b> has been received on <?php echo e(get_date_in_timezone($list[0]->created_at, 'd-M-y h:i A')); ?> We will contact you shortly and proceed with the order.
                                                                            </p>
                                                                        </div>
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <td>
                                                                        <table>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td style="width: 50%; background: #f0f0f0; padding: 15px 10px; font-size: 14px; border-radius: 10px; color: #000;">
                                                                                        <table style="font-size: 14px; width: 100%;">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td style="width: 50%; padding: 15px 10px; font-size: 14px;">
                                                                                                        <table style="font-size: 14px; width: 100%;">
                                                                                                            <tbody>
                                                                                                                <tr>
                                                                                                                    <td colspan="2"><h4>ORDER SUMMARY</h4></td>
                                                                                                                </tr>
                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Order No:</td>
                                                                                                                    <td style="padding: 5px;">
                                                                                                                        <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($list[0]->created_at))).$list[0]->order_id; ?>
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Sub Total:</td>
                                                                                                                    <td style="padding: 5px;"><?php echo $currency; ?> <?php echo e($list[0]->total); ?></td>
                                                                                                                </tr>

                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Discount:</td>
                                                                                                                    <td style="padding: 5px;"><?php echo $currency; ?> <?php echo e($list[0]->discount); ?></td>
                                                                                                                </tr>
                                                                                                                <?php if(isset($list[0]->service_charge) && $list[0]->service_charge > 0): ?>
                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Service Charge:</td>
                                                                                                                    <td style="padding: 5px;"><?php echo $currency; ?> <?php echo e($list[0]->service_charge); ?></td>
                                                                                                                </tr>
                                                                                                                <?php endif; ?> <?php if(isset($list[0]->shipping_charge) && $list[0]->shipping_charge > 0): ?>
                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Shipping:</td>
                                                                                                                    <td style="padding: 5px;"><?php echo $currency; ?> <?php echo e($list[0]->shipping_charge); ?></td>
                                                                                                                </tr>
                                                                                                                <?php endif; ?>

                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Tax:</td>
                                                                                                                    <td style="padding: 5px;"><?php echo $currency; ?> <?php echo e($list[0]->vat); ?></td>
                                                                                                                </tr>

                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Grand Total:</td>
                                                                                                                    <td style="padding: 5px;"><?php echo $currency; ?> <?php echo e($list[0]->grand_total); ?></td>
                                                                                                                </tr>
                                                                                                                <tr>
                                                                                                                    <td style="padding: 5px;">Payment :</td>
                                                                                                                    <td style="padding: 5px;">
                                                                                                                        <?php echo e(payment_mode($list[0]->payment_mode)); ?>

                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                    </td>
                                                                                                    <td style="width: 50%; padding: 15px 10px; font-size: 14px; vertical-align: top; color: #000;">
                                                                                                        <?php if($list[0]->shipping_address): ?>
                                                                                                        <h4>SHIPPING ADDRESS</h4>
                                                                                                           <?php $shipdata = \App\Models\UserAdress::get_address_details($list[0]->address_id) ?? []; ?>
                                                                                                            <!-- <strong>Apartment:</strong> <?php echo e($shipdata->apartment ?? ''); ?> <br />
                                                                                                            <strong>Building Name:</strong> <?php echo e($shipdata->building_name ?? ''); ?><br />
                                                                                                            <strong>Street:</strong> <?php echo e($shipdata->street ?? ''); ?><br />
                                                                                                            <strong>Area:</strong> <?php echo e($shipdata->area_name ?? ''); ?><br />
                                                                                                            <strong>City:</strong> <?php echo e($shipdata->city_name ?? ''); ?><br />
                                                                                                            <strong>Country:</strong> <?php echo e($shipdata->country_name ?? ''); ?><br />
                                                                                                            <strong>Landmark:</strong> <?php echo e($shipdata->land_mark ?? ''); ?><br /> -->
                                                                                                              <strong>Location:</strong> <?php echo e($shipdata->land_mark ?? ''); ?><br />
                                                                                                                <strong>Country:</strong> <?php echo e($shipdata->country_name ?? ''); ?><br />
                                                                                                                <strong>City:</strong> <?php echo e($shipdata->city_name ?? ''); ?><br />
                                                                                                                <strong>Area:</strong> <?php echo e($shipdata->area_name ?? ''); ?><br />
                                                                                                                <strong>Street Name:</strong> <?php echo e($shipdata->street ?? ''); ?> <br />
                                                                                                                <strong>Short Description of Location:</strong> <?php echo e($shipdata->building_name ?? ''); ?><br />
                                                                                                        <br />
                                                                                                        <?php elseif($list[0]->order_type == 1): ?> Pick Up <?php else: ?> <?php endif; ?>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>

                                                              

                                                                <tr>
                                                                    <td>
                                                                        <?php
$count = 1;

foreach ($sub_orders as $vendorId => $vendorProducts) { ?>
    <div class="table-responsive" style="margin: 30px 0;">
        <table width="100%" style="border-collapse: collapse; background-color: #fdfdfd; box-shadow: 0 0 8px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden;">
            <thead>
                <tr style="background-color: #f5f5f5; font-weight: bold; color: #333; font-size: 14px;">
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Product</th>
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: left;">Details</th>
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: center;">Quantity</th>
                    <th style="padding: 12px; border: 1px solid #ddd; text-align: right;">Price</th>
                </tr>
            </thead>
            <tbody>
                <?php $count++; ?>
                <?php foreach ($vendorProducts->productList as $product) { ?>
                    <tr style="border-bottom: 1px solid #eee; background-color: #ffffff;">
                        <td style="border: 1px solid #eee; padding: 10px; width: 90px;">
                            <?php if(isset($product['product_image'])): ?>
                                <img src="<?php echo e($product['product_image']); ?>" alt="product" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px;" />
                            <?php endif; ?>
                        </td>
                        <td style="border: 1px solid #eee; padding: 10px;">
                            <?php
                                $color_text = '';
                                $size_text = '';
                                foreach ($product['selected_attribute_list'] as $attribute) {
                                    if ($attribute->attribute_name === 'Color') { $color_text = 'Color: ' . $attribute->attribute_values; }
                                    if ($attribute->attribute_name === 'Size') { $size_text = 'Size: ' . $attribute->attribute_values; }
                                }
                            ?>
                            <strong style="display:block; margin-bottom: 5px; color: #000;"><?php echo e($product['product_name']); ?></strong>
                            <span style="color: #666; font-size: 13px;"><?php echo e($color_text); ?> <?php echo e($size_text); ?></span>
                        </td>
                        <td style="border: 1px solid #eee; padding: 10px; text-align: center; color: #000;">
                            <span>Qty: <?php echo e($product['quantity']); ?></span>
                        </td>
                        <td style="border: 1px solid #eee; padding: 10px; text-align: right; color: #000;">
                            <span><?php echo $currency; ?> <?php echo e($product['price']); ?></span>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>

    
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <h4 style="color: #000; font-size: 14px; margin: 0px 0px 8px; text-align: left; font-weight: 700;">Much love,</h4>
                                                                        <p style="color: #000; font-size: 16px; margin: 0px 0px 10px; text-align: left; font-weight: 700;"><?php echo e(env('APP_NAME')); ?></p>
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <td valign="top" style="padding: 0; background-color: #eee;">
                                                                        <table border="0" cellpadding="10" cellspacing="0" width="100%">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td colspan="2" valign="middle" style="padding: 0; border: 0; color: #000; font-family: Arial; font-size: 12px; line-height: 125%; text-align: center;">
                                                                                        <p style="color: #000; padding: 20px 0; margin-top: 0px; margin-bottom: 0;">
                                                                                            © 2025 <?php echo e(env('APP_NAME')); ?>. All Rights Reserved.
                                                                                        </p>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>
<?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/mail/order_success.blade.php ENDPATH**/ ?>