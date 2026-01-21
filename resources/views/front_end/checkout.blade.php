@extends('front_end.template.layout')
@section('content')
<!-- Title Page -->
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">Checkout</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">Checkout</div>
            </div>
        </div>
    </div>
</section>

<!-- Cart Section -->
<div class="flat-spacing-13">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <form class="card overflow-hidden mb-4">
                    <div class="card-header bg-white py-3">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="title text-lg fw-medium mb-0">Choose Shipping Address</div>
                            </div>
                            
                        </div>
                    </div>
                    @if($addresses->isEmpty())
                     <div class="card-footer bg-white py-3">
                        <div class="col-12">
                               
                                <a href="javascript:void(0);" data-bs-toggle="collapse"  data-bs-target="#shipping" class="tf-btn btn-add-address tf-btn-sm animate-btn float-end">Add New Address</a>
                            </div>
                    </div>
                    @else
                    <div class="shop-shipping-method card-body">
                        <div class="row">
                             @foreach($addresses as $address)
                            <div class="col-md-6 col-lg-4 col-xxl-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio"  name="address_id" value="{{ $address->id }}" id="address_{{ $address->id }}" {{ $address->is_default ? 'checked' : '' }} />
                                    <label class="form-check-label" for="ssm-4">
                                        {{ Auth::user()->name }}
                                        <span>{{ $address->land_mark }} - {{ $address->street }}, {{ $address->building_name }}</span>
                                        <!-- <span>1-3 Days</span> -->
                                    </label>
                                    
                                </div>
                              
                            </div>
                              @endforeach
                        </div>
                    </div>
                    @endif

                   
                    
                </form>
                                 <div id="shipping" class="accordion-collapse collapse">
                                <form id="address-form" class="wd-form-address form-default show-form-address">
                                    @csrf
                                    <input type="hidden" name="address_id" id="address_id">
                                    

                                     <div class="cols">
                                        <fieldset>
                                            <label>Location</label>
                                            <input type="text" name="land_mark" id="land_mark">
                                             <input type="hidden" name="latitude" id="latitude">
                                             <input type="hidden" name="longitude" id="longitude">
                                            <div class="text-danger" id="error-land_mark"></div>
                                        </fieldset>
                                    </div>
                                     <div class="cols">
                                        <fieldset>
                                            <label>Country</label>
                                            <select name="country_id" id="country_id" required>
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $cnt)
                                                    <option value="{{ $cnt->id }}">{{ $cnt->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-country_id"></div>
                                        </fieldset>
                                        
                                        <fieldset>
                                            <label>City</label>
                                            <select name="city_id" id="city_id" required>
                                                <option value="">Select City</option>
                                                @foreach ($cities as $ct)
                                                    <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-city_id"></div>
                                        </fieldset>
                                        <fieldset>
                                            <label>Area</label>
                                            <select name="area_id" id="area_id" required>
                                                <option value="">Select Area</option>
                                                @foreach ($states as $st)
                                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-area_id"></div>
                                        </fieldset>
                                    </div>
                                      <div class="cols">
                                        <fieldset>
                                            <label>Street Name</label>
                                            <input type="text" name="street" id="street" placeholder="Street Name">
                                            <div class="text-danger" id="error-street"></div>
                                        </fieldset>
                                        <fieldset>
                                            <label>Short Description of Location</label>
                                            <input type="text" name="building_name" id="building_name" placeholder="Short Description of Location ">
                                            <div class="text-danger" id="error-building_name"></div>
                                        </fieldset>

                                        
                                    </div>
                                     <div class="cols">
                                        <fieldset>
                                            <label>Dial Code</label>
                                            <select name="dial_code" id="dial_code" required>
                                                <option value="">Select Dial Code</option>
                                                @foreach ($countries as $cnt)
                                                    <option value="{{ $cnt->dial_code }}">{{ $cnt->dial_code }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-dial_code"></div>
                                        </fieldset>
                                        <fieldset>
                                            <label>Mobile Number</label>
                                            <input type="text" name="phone" id="phone" placeholder="Phone" required oninput="this.value = this.value.replace(/\D/g, '')">
                                            <div class="text-danger" id="error-phone"></div>
                                        </fieldset>
                                    </div>
                                    <div class="tf-cart-checkbox">
                                        <input type="checkbox" name="is_default" value="1" id="default-address-add">
                                        <label for="default-address-add"><span>Set as default address</span></label>
                                    </div>

                                    <div class="box-btn">
                                        <button class="tf-btn animate-btn" type="submit">Save Address</button>
                                        <a href="javascript:void(0);" class="tf-btn btn-out-line-dark" data-bs-toggle="collapse" data-bs-target="#shipping">Cancel</a>
                                    </div>
                                </form>
                            </div>
                            <div class="tf-page-cart-main d-none">
                                <div class="box-ip-discount">
                                    <div class="discount-ip">
                                        <input id="coupon_code" class="value-discount" type="text" placeholder="Discount code">
                                        <button id="applyCouponBtn" type="button" class="tf-btn radius-6 btn-out-line-dark-2">Apply</button>
                                        <button id="clearCouponBtn" type="button" class="tf-btn radius-6 btn-out-line-dark-2" style="display:none;">Clear</button>
                                    </div>
                                    <div id="coupon_message" style="margin-top:10px; color:red;"></div>
                                </div>
                            </div>

                            
                <form class="card overflow-hidden mb-4 d-none">
                    <div class="card-header bg-white py-3">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="title text-lg fw-medium mb-0">Your Payment Info</div>
                            </div>
                        </div>
                    </div>
                    <div class="shop-checkout-payment card-body">
                            <ul class="shop-checkout-payment-list">
                                <li class="form-check">
                                    <input class="form-check-input" type="radio" checked name="method" id="creditcard" checked/>
                                    <label class="form-check-label" for="creditcard">
                                        <div class="checkout-card-img">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/card.svg" alt="" />
                                            <!-- <img src="images/payment/visa.svg" alt="" />
                                            <img src="images/payment/amex.svg" alt="" />
                                            <img src="images/payment/discover.svg" alt="" /> -->
                                        </div>
                                        <span>Pay With Credit Card</span>
                                    </label>
                                </li>
                                <li class="form-check">
                                    <input class="form-check-input" type="radio" name="method" id="applepay" />
                                    <label class="form-check-label" for="applepay">
                                       <div class="checkout-payment-img cod">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/apple-pay.svg" alt="" />
                                        </div>
                                        <span>Apple Pay</span>
                                    </label>
                                </li>
                                <li class="form-check">
                                    <input class="form-check-input" type="radio" name="method" id="googlepay" />
                                    <label class="form-check-label" for="googlepay">
                                        <div class="checkout-payment-img cod">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/google.svg" alt="" />
                                        </div>
                                        <span>Google Pay</span>
                                    </label>
                                </li>
                            </ul>
                            
                        <div class="shop-checkout-payment d-none">
                            <ul class="nav nav-pills mb-3 gap-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-tab-1" data-bs-toggle="pill" data-bs-target="#pills-1" type="button" role="tab" aria-controls="pills-1" aria-selected="true">
                                        <div class="checkout-card-img">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/card.svg" alt="" />
                                            <!-- <img src="images/payment/visa.svg" alt="" />
                                            <img src="images/payment/amex.svg" alt="" />
                                            <img src="images/payment/discover.svg" alt="" /> -->
                                        </div>
                                        <span>Pay With Credit Card</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-tab-4" data-bs-toggle="pill" data-bs-target="#pills-2" type="button" role="tab" aria-controls="pills-2" aria-selected="false">
                                        <div class="checkout-payment-img cod">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/apple-pay.svg" alt="" />
                                        </div>
                                        <span>Apple Pay</span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-tab-3" data-bs-toggle="pill" data-bs-target="#pills-3" type="button" role="tab" aria-controls="pills-3" aria-selected="false">
                                        <div class="checkout-payment-img cod">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/google.svg" alt="" />
                                        </div>
                                        <span>Google Pay</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-1" role="tabpanel" aria-labelledby="pills-tab-1" tabindex="0">
                                    <div class="shop-checkout-form">
                                        <form action="#" class="form-default">
                                            <div class="row">
                                                <div class="col-lg-6 mb-4">
                                                    <label>Card Holder Name</label>
                                                    <input type="text" placeholder="Name On Card" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>Card Number</label>
                                                    <input type="text" placeholder="Your Card Number" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>Expire Date</label>
                                                    <input type="text" placeholder="Expire" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>CCV</label>
                                                    <input type="text" placeholder="CVV" />
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-tab-2" tabindex="0">
                                    <div class="shop-checkout-form">
                                        <form action="#" class="form-default">
                                            <div class="row">
                                                <div class="col-lg-6 mb-4">
                                                    <label>Card Holder Name</label>
                                                    <input type="text" placeholder="Name On Card" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>Card Number</label>
                                                    <input type="text" placeholder="Your Card Number" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>Expire Date</label>
                                                    <input type="text" placeholder="Expire" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>CCV</label>
                                                    <input type="text" placeholder="CVV" />
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-3" role="tabpanel" aria-labelledby="pills-tab-3" tabindex="0">
                                    <div class="shop-checkout-form">
                                        <form action="#" class="form-default">
                                            <div class="row">
                                                <div class="col-lg-6 mb-4">
                                                    <label>Card Holder Name</label>
                                                    <input type="text" placeholder="Name On Card" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>Card Number</label>
                                                    <input type="text" placeholder="Your Card Number" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>Expire Date</label>
                                                    <input type="text" placeholder="Expire" />
                                                </div>
                                                <div class="col-lg-6 mb-4">
                                                    <label>CCV</label>
                                                    <input type="text" placeholder="CVV" />
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-xl-4">
                <div class="tf-page-cart-sidebar">
                    <form id="checkoutFormpage" action="{{ route('placeorder') }}" method="POST" class="cart-box order-box">
                        @csrf
                        <input type="hidden" name="address_id" id="address_id_checkout" class="change-address" value="{{ old('address_id') }}">
                        <input type="hidden" name="cart_discount_checkout_val" id="cart_discount_checkout_val" value="0">
                        <div class="title text-lg fw-medium">In your cart</div>
                        <ul class="list-order-product">
                             @foreach($cart as $item)
                            <li class="order-item">
                                <figure class="img-product">
                                    <img src="{{ $item['image'] }}" alt="product" />
                                    <span class="quantity">{{ $item['quantity'] }}</span>
                                </figure>
                                <div class="content">
                                    <div class="info">
                                        <p class="name text-sm fw-medium">{{ $item['name'] }} </p>
                                        <span class="variant">{{$item['color_text']}} {{$item['size_text']}}</span>
                                    </div>
                                    <span class="price text-sm fw-medium">USD {{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </div>
                            </li>
                            @endforeach
                            
                        </ul>
                        <div class="title text-lg fw-medium">Payment Details</div>
                        <ul class="list-total">
                            <li class="total-item text-sm d-flex justify-content-between">
                                <span>Subtotal:</span>
                                <span class="price-sub fw-medium" id="cart_subtotal_checkout">USD {{ number_format($subtotal, 2) }} </span>
                            </li>
                            <!-- <li class="total-item text-sm d-flex justify-content-between">
                                <span>Discount:</span>
                                <span class="price-discount fw-medium" id="cart_discount_checkout">USD 0.00 </span>
                            </li> -->
                           
                            
                            <!-- <li class="total-item text-sm d-flex justify-content-between">
                                <span>Tax:</span>
                                <span class="price-tax fw-medium">USD {{ number_format($totalTax, 2) }} </span>
                            </li> -->
                            
                            <!-- <li class="total-item text-sm d-flex justify-content-between">
                                <span>Offer:</span>
                                <span class="price-tax fw-medium">USD 0 </span>
                            </li> -->
                            @if ($subtotal < 100)
                            <li class="total-item text-sm d-flex justify-content-between">
                                <span>Delivery Charges:</span>
                                <span class="price-ship fw-medium">USD {{ number_format($shipping, 2) }}</span>
                            </li>
                            @endif
                        </ul>
                        <div class="subtotal text-lg fw-medium d-flex justify-content-between mb-3">
                            <span>Grand Total:</span>
                            <span class="total-price-order" id="cart_total_checkout">USD {{ number_format($grand_total, 2) }}</span>
                        </div>
                        <ul class="list-total">
                            <li class="total-item text-sm d-flex justify-content-between">
                                <span>Payment Method:</span>
                                <span class="price-sub fw-medium"><img src="{{ asset('') }}front_end/assets/images/payment/card.svg" alt="" /> Credit/Debit Card</span>
                            </li>
                        </ul>
                        <div class="btn-order">
                            <button type="button"  id="checkoutpayment" class="tf-btn btn-dark2 animate-btn w-100 text-transform-none">Place order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Cart Section -->
@endsection 