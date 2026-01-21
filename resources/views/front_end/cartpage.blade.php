@extends('front_end.template.layout')
@section('content')
  <!-- Title Page -->
        <section class="tf-page-title">
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title">Cart</h4>
                    <div class="breadcrumb-list">
                        <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                        <div class="breadcrumb-item dot"><span></span></div>
                        <div class="breadcrumb-item current">Cart</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cart Section -->
        <div class="flat-spacing-2 pt-0 mt_15">
            <div class="container">
                <div class="row">
                     @if(count($cart) > 0)
                    <div class="col-xl-8">
                        <div class="tf-page-cart-main">
                           
                            <form class="form-cart">
                                <table class="table-page-cart">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cart as $item)
                                        <tr class="tf-cart-item file-delete">
                                            
                                            <td class="tf-cart-item_product">
                                                <a href="{{ route('productdetails', ['id' => $item['product_id']]) }}" class="img-box">
                                                    <img src="{{ $item['image'] }}" alt="img-product">
                                                </a>
                                                <div class="cart-info">
                                                    <a href="{{ route('productdetails', ['id' => $item['product_id']]) }}"
                                                        class="name text-md link fw-medium">{{ $item['name'] }}</a>
                                                    <div class="variants">{{$item['color_text']}}  {{$item['size_text']}}</div>
                                                    <span class="remove-cart link remove cart__remove" data-id="{{ $item['id'] }}">Remove</span>
                                                </div>
                                            </td>
                                            <td class="tf-cart-item_price text-center" data-cart-title="Price">
                                                <span class="cart-price price-on-sale text-md fw-medium">USD {{ number_format($item['price'], 2) }}</span>
                                            </td>
                                            <td class="tf-cart-item_quantity" data-cart-title="Quantity">
                                                <div class="wg-quantity">
                                                    <span class="btn-quantity btn-decrease qtyBtn minus" data-id="{{ $item['id'] }}">-</span>
                                                    <input class="quantity-product cart__qty-input qty" name="updates[]" value="{{ $item['quantity'] }}" pattern="[0-9]*" readonly>
                                                    <span class="btn-quantity btn-increase qtyBtn plus" data-id="{{ $item['id'] }}">+</span>
                                                </div>
                                            </td>
                                            <td class="tf-cart-item_total text-center" data-cart-title="Total">
                                                <div class="cart-total  text-md fw-medium">USD {{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                            </td>
                                        </tr>
                                         @endforeach
                                    </tbody>
                                </table>
                                
                                <!-- <div class="box-ip-discount">
                                    <div class="discount-ip">
                                        <input class="value-discount" type="text" placeholder="Discount code">
                                        <button type="button" class="tf-btn radius-6 btn-out-line-dark-2">Apply</button>
                                    </div>
                                </div> -->
                                
                            </form>
                            
                            <div class="fl-iconbox wow fadeInUp">
                                <div dir="ltr" class="swiper tf-swiper sw-auto" data-swiper='{
                                    "slidesPerView": 1,
                                    "spaceBetween": 12,
                                    "speed": 800,
                                    "preventInteractionOnTransition": false, 
                                    "touchStartPreventDefault": false,
                                    "slidesPerGroup": 1,
                                    "pagination": { "el": ".sw-pagination-iconbox", "clickable": true },
                                    "breakpoints": {
                                        "575": { "slidesPerView": 2, "spaceBetween": 12, "slidesPerGroup": 2}, 
                                        "768": { "slidesPerView": 3, "spaceBetween": 24, "slidesPerGroup": 3},
                                        "1200": { "slidesPerView": "auto", "spaceBetween": 24}
                                    }
                                }'>
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div
                                                class="tf-icon-box justify-content-center justify-content-sm-start style-3">
                                                <div class="box-icon">
                                                    <i class="icon icon-shipping"></i>
                                                </div>
                                                <div class="content">
                                                    <div class="title text-uppercase">Free Shipping</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div
                                                class="tf-icon-box justify-content-center justify-content-sm-start style-3">
                                                <div class="box-icon">
                                                    <i class="icon icon-gift"></i>
                                                </div>
                                                <div class="content">
                                                    <div class="title text-uppercase">Gift Package</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div
                                                class="tf-icon-box justify-content-center justify-content-sm-start style-3">
                                                <div class="box-icon">
                                                    <i class="icon icon-return"></i>
                                                </div>
                                                <div class="content">
                                                    <div class="title text-uppercase">Ease Returns</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div
                                                class="tf-icon-box justify-content-center justify-content-sm-start style-3">
                                                <div class="box-icon">
                                                    <i class="icon icon-support"></i>
                                                </div>
                                                <div class="content">
                                                    <div class="title text-uppercase text-nowrap">ONE YEAR WARRANTY
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div
                                    class="d-flex d-xl-none sw-dot-default sw-pagination-iconbox justify-content-center">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="tf-page-cart-sidebar">
                            
                            <form action="javascript:void(0);" class="cart-box checkout-cart-box">
                                <div class="cart-head">
                                    <div class="total-discount text-xl fw-medium">
                                        <span>Total:</span>
                                        <span class="total">USD {{ number_format($grand_total, 2) }}</span>
                                    </div>
                                    <p class="text-sm text-dark-4">Taxes and shipping calculated at checkout</p>
                                </div>
                               
                                <div class="checkout-btn">
                                    <!-- <button type="submit" class="tf-btn btn-dark2 animate-btn w-100">Checkout</button> -->
                                     @guest
                                        <a href="#login" data-bs-toggle="modal"
                                        class="tf-btn btn-dark2 animate-btn w-100 text-center">
                                            Checkout
                                        </a>
                                    @else
                                        <a href="{{ route('checkout') }}"
                                        class="tf-btn btn-dark2 animate-btn w-100 text-center">
                                            Checkout
                                        </a>
                                    @endguest
                                </div>
                                <div class="cart-imgtrust d-none">
                                    <p class="text-center text-sm text-dark-1">We accept</p>
                                    <div class="cart-list-social">
                                        <div class="payment-card">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/Visa.png" alt="">
                                        </div>
                                        <div class="payment-card">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/DinersClub.png" alt="">
                                        </div>
                                        <div class="payment-card">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/Mastercard.png" alt="">
                                        </div>
                                        <div class="payment-card">
                                            <img src="{{ asset('') }}front_end/assets/images/payment/Stripe.png" alt="">
                                        </div>

                                    </div>
                                </div>
                            <!-- </form> -->
                            <div class="cart-box testimonial-cart-box d-none">
                                <div dir="ltr" class="swiper tf-swiper" data-swiper='{
                                    "slidesPerView": 1,
                                    "spaceBetween": 12,
                                    "speed": 800,
                                    "preventInteractionOnTransition": false, 
                                    "touchStartPreventDefault": false,
                                    "pagination": { "el": ".sw-pagination-tes", "clickable": true },
                                    "navigation": {
                                        "clickable": true,
                                        "nextEl": ".nav-next-tes",
                                        "prevEl": ".nav-prev-tes"
                                    }
                                    }'>
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="box-testimonial-main">
                                                <span class="quote icon-quote5"></span>
                                                <div class="content">
                                                    <div class="list-star-default">
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                    </div>

                                                    <p class="text-review text-md text-main">"Stylish, comfortable, and
                                                        perfect for any occasion! My new favorite fashion destination."
                                                    </p>
                                                    <div class="box-author">
                                                        <div class="img">
                                                            <img src="images/avatar/avt-1.png" alt="author">
                                                        </div>
                                                        <span class="name text-sm fw-medium">Vineta P.</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="box-testimonial-main">
                                                <span class="quote icon-quote5"></span>
                                                <div class="content">
                                                    <div class="list-star-default">
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                    </div>

                                                    <p class="text-review text-md text-main">"Trendy, versatile, and
                                                        fits perfectly! My go-to place for stylish outfits."</p>
                                                    <div class="box-author">
                                                        <div class="img">
                                                            <img src="images/avatar/blog-author-3.jpg" alt="author">
                                                        </div>
                                                        <span class="name text-sm fw-medium">Themesflat</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="box-testimonial-main">
                                                <span class="quote icon-quote5"></span>
                                                <div class="content">
                                                    <div class="list-star-default">
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                        <i class="icon-star"></i>
                                                    </div>

                                                    <p class="text-review text-md text-main">"Chic, affordable, and
                                                        always on point! I’m obsessed with their collections!"</p>
                                                    <div class="box-author">
                                                        <div class="img">
                                                            <img src="images/avatar/blog-author-2.jpg" alt="author">
                                                        </div>
                                                        <span class="name text-sm fw-medium">Henry P.</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="box-nav-swiper">
                                        <div class="swiper-button-prev nav-swiper nav-prev-tes"></div>
                                        <div class="swiper-button-next nav-swiper nav-next-tes"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                     @else
                        <div class="empty-cart text-center py-5">
                            <h4>Your cart is currently empty.</h4>
                            <p>Looks like you haven't added any products yet.</p>
                            <a href="{{ route('home') }}" class="tf-btn btn-dark2">Continue Shopping</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- /Cart Section -->
@endsection 