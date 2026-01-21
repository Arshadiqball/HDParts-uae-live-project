  <!-- Top Picks -->
  @if($section['type'] === 'product' && count($section['data']))
  @php
    $sectionId = $section['id']  ?? 'section'; 
@endphp
        <section class="flat-spacing-3">
            <div class="container">
                <div class="flat-title wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                    <h4 class="title">{{ $section['title'] }}</h4>
                    <p class="desc text-main text-md">{{ $section['heading'] }}
                    </p>
                </div>
                <div class="fl-control-sw2 wrap-pos-nav sw-over-product swiper-section">
                    <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-product-count="{{ count($section['data']) }}" data-swiper='{
                            "slidesPerView": 2,
                            "spaceBetween": 12,
                            "speed": 800,
                            "slidesPerGroup": 2,
                            "watchOverflow": true,
                            "observer": true,
                            "observeParents": true,
                            "navigation": {
                                "clickable": true,
                                "nextEl": ".nav-next-seller-{{ $sectionId }}",
                                "prevEl": ".nav-prev-seller-{{ $sectionId }}"
                            },
                            "pagination": { "el": ".sw-pagination-top-pick-{{ $sectionId }}", "clickable": true },
                            "breakpoints": {
                            "768": { "slidesPerView": 3, "spaceBetween": 12, "slidesPerGroup": 3 },
                            "1200": { "slidesPerView": 4, "spaceBetween": 24, "slidesPerGroup": 4}
                            }
                        }'>
                        <div class="swiper-wrapper">
                            <!-- item 1 -->
                             @php
                                // Background colors picked from your static HTML examples
                                $bgColors = ['#ffefef', '#e9e6c4', '#f1f1f1', '#ffe5e8', '#f1f1f1'];
                                $colorCount = count($bgColors);
                            @endphp
                             @foreach($section['data'] as $index => $product) 
                            <div class="swiper-slide">
                                <div class="card-product card-product-size style-2">
                                    <div class="card-product-wrapper" style="background-color: {{ $bgColors[$index % $colorCount] }};">
                                         @php
                                            $images = explode(',', $product->image); 
                                            $firstImage = $images[0]; 
                                        @endphp
                                        <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="product-img">
                                            <img class="img-product lazyload"
                                                data-src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}"
                                                src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}" alt="image-product">
                                            <img class="img-hover lazyload"
                                                data-src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}"
                                                src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}" alt="image-product">
                                        </a>
                                        @if($product->sale_price < $product->regular_price)
                                        @php
                                            $discount = (($product->regular_price - $product->sale_price) / $product->regular_price) * 100;
                                        @endphp
                                        <div class="on-sale-wrap"><span class="on-sale-item">{{ round($discount) }}% Off</span></div>
                                        @endif
                                        <ul class="list-product-btn">
                                            <li>
                                                <a href="javascript:void(0);" data-product-id="{{$product->id}}"
                                                    class="btn-addto-cart hover-tooltip box-icon">
                                                    <span class="icon icon-cart2"></span>
                                                    <span class="tooltip">Quick Add</span>
                                                </a>
                                            </li>
                                            <!-- <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                                    <span class="icon icon-heart2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li> -->
                                            @php
                                                $userLoggedIn = auth()->check(); 
                                                $userRole = $userLoggedIn ? auth()->user()->role : null;
                                            @endphp

                                            <li class="wishlist">
                                                @if (isset($product->added_to_wishlist) && $product->added_to_wishlist == 1)
                                                    {{-- Already in wishlist --}}
                                                   <a href="javascript:void(0);" onclick="removeFromWishlist(this, {{ $product->id }})" class="hover-tooltip box-icon">
                                                        <span class="icon icon-trash"></span>
                                                        <span class="tooltip">Remove Wishlist</span>
                                                    </a>
                                                @else
                                                    {{-- Not yet in wishlist --}}
                                                    <a 
                                                        @if($userLoggedIn && $userRole == 2)
                                                            href="javascript:void(0);" 
                                                            onclick="addToWishlist(this, {{ $product->id }})"
                                                        @else
                                                            href="#login" 
                                                            data-bs-toggle="modal"
                                                        @endif
                                                        class="hover-tooltip box-icon">
                                                        <span class="icon icon-heart2"></span>
                                                        <span class="tooltip">Add to Wishlist</span>
                                                    </a>
                                                @endif
                                            </li>

                                        </ul>
                                        <!-- <ul class="size-box">
                                            <li class="size-item text-xs text-white">XS</li>
                                            <li class="size-item text-xs text-white">S</li>
                                            <li class="size-item text-xs text-white">M</li>
                                            <li class="size-item text-xs text-white">L</li>
                                            <li class="size-item text-xs text-white">XL</li>
                                            <li class="size-item text-xs text-white">2XL</li>
                                        </ul> -->

                                    </div>
                                    <div class="card-product-info">
                                        <a href="{{ route('productdetails', ['id' => $product->id]) }}"
                                            class="name-product link fw-medium text-md brand-nam">{{ $product->product_name }}</a>
                                        <p class="price-wrap fw-bold">
                                            
                                             @if($product->sale_price < $product->regular_price)
                                                <span class="price-new">USD {{ number_format($product->sale_price, 2) }}</span>
                                                <span class="price-old">USD {{ number_format($product->regular_price, 2) }}</span>
                                            @else
                                                <span>USD {{ number_format($product->regular_price, 2) }}</span>
                                            @endif
                                        </p>
                                        <a href="{{ route('productdetails', ['id' => $product->id]) }}"
                                            class="name-product link text-md">{{ $product->extra_info_title }}</a>
                                        <!-- <ul class="list-color-product">
                                            <li class="list-color-item hover-tooltip tooltip-bot color-swatch active">
                                                <span class="tooltip color-filter">Beige</span>
                                                <span class="swatch-value bg-beige"></span>
                                                <img class=" lazyload" data-src="{{ asset('') }}front_end/assets/images/products/fashion/product-5.jpg"
                                                    src="{{ asset('') }}front_end/assets/images/products/fashion/product-5.jpg" alt="image-product">
                                            </li>
                                            <li class="list-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Black</span>
                                                <span class="swatch-value bg-dark"></span>
                                                <img class=" lazyload" data-src="{{ asset('') }}front_end/assets/images/products/fashion/product-9.jpg"
                                                    src="{{ asset('') }}front_end/assets/images/products/fashion/product-9.jpg" alt="image-product">
                                            </li>
                                            <li class="list-color-item color-swatch hover-tooltip tooltip-bot line">
                                                <span class="tooltip color-filter">White</span>
                                                <span class="swatch-value bg-white"></span>
                                                <img class=" lazyload" data-src="{{ asset('') }}front_end/assets/images/products/fashion/product-4.jpg"
                                                    src="{{ asset('') }}front_end/assets/images/products/fashion/product-4.jpg" alt="image-product">
                                            </li>
                                        </ul> -->
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            
                        </div>
                        <div class="d-flex d-xl-none mt_5 sw-dot-default sw-pagination-top-pick-{{ $sectionId }} justify-content-center">
                        </div>
                    </div>
                    <div class="product_swiper_btn swiper-button-next nav-swiper nav-next-seller-{{ $sectionId }}"></div>
                    <div class="product_swiper_btn swiper-button-prev nav-swiper nav-prev-seller-{{ $sectionId }}"></div>
                </div>
            </div>
        </section>
        @endif
        <!-- /Top Picks -->