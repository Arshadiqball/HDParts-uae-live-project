<!-- Wrapper Product -->

<section class="flat-spacing-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="mega-box mega-cate-box">
                    <span class="categories-title"><i class="icon icon-categories"></i>categories</span>
                    <ul class="mega-categories">
                        @foreach ($section['data']['categories'] as $category) @php $imageUrl = !empty($category->image) ? $category->image : asset('admin-assets/assets/img/placeholder.jpg'); @endphp
                        <li role="presentation">
                            <a href="{{ route('categoryproducts', ['id' => $category->id]) }}" class="cate-item">
                                <div class="img"><img src="{{ $imageUrl }}" alt="img" /></div>

                                <span class="name-cate">{{ $category->name }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @php $banner = $section['data']['banner']; $imageUrl = !empty($banner->banner_image) ? $banner->banner_image : asset('admin-assets/assets/img/placeholder.jpg'); $link = '#'; if (!empty($banner->category_id)) { $link =
            route('categoryproducts', ['id' => $banner->category_id]); } elseif (!empty($banner->product_id)) { $link = route('productdetails', ['id' => $banner->product_id]); } @endphp
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="mega-box wg-cls style-abs type-2 hover-img h-100">
                    <a href="#" class="image img-style d-block">
                        <img src="{{$imageUrl}}" data-src="{{$imageUrl}}" alt="" class="lazyload" />
                    </a>
                    @if (!empty($banner->button_text))
                    <div class="cls-btn text-center">
                        <a href="{{ $link }}" class="tf-btn btn-cls btn-white hover-dark">
                            {{ $banner->button_text }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-4">
                <div class="mega-box" style="display: none;">
                    <div class="mega-title-box">
                        <div class="title display-xs fw-medium">Special Offers</div>
                        <div class="box-nav-swiper">
                            <div class="swiper-button-prev nav-swiper size-36 nav-prev-offer"></div>
                            <div class="swiper-button-next nav-swiper size-36 nav-next-offer"></div>
                        </div>
                    </div>
                    <div
                        dir="ltr"
                        class="swiper tf-swiper"
                        data-swiper='{
                                            "slidesPerView": 1,
                                            "spaceBetween": 12,
                                            "speed": 800,
                                            "observer": true,
                                            "observeParents": true,
                                            "navigation": {
                                                "clickable": true,
                                                "nextEl": ".nav-next-offer",
                                                "prevEl": ".nav-prev-offer"
                                            },
                                            "pagination": { "el": ".sw-pagination-offer", "clickable": true }
                                        }'
                    >
                        <div class="swiper-wrapper">
                            <!-- item 1 -->
                            <div class="swiper-slide">
                                <div class="card-product style-2 style-border-2 style-box-bg line-purple">
                                    <div class="card-product-wrapper asp-ratio-0">
                                        <a href="product-details.php" class="product-img">
                                            <img
                                                class="img-product lazyload"
                                                data-src="{{ asset('') }}front_end/assets/images/products/electronic/headphone.jpg"
                                                src="{{ asset('') }}front_end/assets/images/products/electronic/headphone.jpg"
                                                alt="image-product"
                                            />
                                            <img
                                                class="img-hover lazyload"
                                                data-src="{{ asset('') }}front_end/assets/images/products/electronic/headphone-black.jpg"
                                                src="{{ asset('') }}front_end/assets/images/products/electronic/headphone-black.jpg"
                                                alt="image-product"
                                            />
                                        </a>
                                        <div class="on-sale-wrap flex-column">
                                            <span class="on-sale-item">20% Off</span>
                                            <span class="on-sale-item limited">Limited</span>
                                        </div>
                                        <ul class="list-product-btn">
                                            <li>
                                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip box-icon">
                                                    <span class="icon icon-cart2"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                            <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                                    <span class="icon icon-heart2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon quickview">
                                                    <span class="icon icon-view"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </li>
                                            <li class="compare">
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare" class="hover-tooltip box-icon">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Add to Compare</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <!-- <div class="countdown-box style-3">
                                                                <i class="icon icon-clock2"></i>
                                                                <div class="js-countdown" data-timer="1007500"
                                                                    data-labels="D  :,H  :,M  :,S"></div>
                                                            </div> -->
                                    </div>
                                    <div class="card-product-info text-center">
                                        <a href="#" class="name-product link fw-medium text-md">Wireless Premium Headphones</a>
                                        <p class="price-wrap fw-medium">
                                            <span class="price-new text-xl-2">AED 130.00</span>
                                            <span class="price-old text-sm old-line">AED 150.00</span>
                                        </p>
                                        <div class="product-progress-sale">
                                            <div class="progress-sold progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                                                <div class="progress-bar bg-purple" style="width: 90%;"></div>
                                            </div>
                                            <div class="box-quantity d-flex justify-content-between">
                                                <p class="text-sold text-sm">
                                                    Sold:
                                                    <span class="fw-medium text-primary">18</span>
                                                </p>
                                                <p class="text-avaiable text-sm">
                                                    Available:
                                                    <span class="fw-medium fw-medium">2</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 2 -->
                            <div class="swiper-slide">
                                <div class="card-product style-2 style-border-2 style-box-bg line-purple">
                                    <div class="card-product-wrapper asp-ratio-0">
                                        <a href="product-details.php" class="product-img">
                                            <img
                                                class="img-product lazyload"
                                                data-src="{{ asset('') }}front_end/assets/images/products/electronic/earbuds.jpg"
                                                src="{{ asset('') }}front_end/assets/images/products/electronic/earbuds.jpg"
                                                alt="image-product"
                                            />
                                            <img
                                                class="img-hover lazyload"
                                                data-src="{{ asset('') }}front_end/assets/images/products/electronic/earbuds.jpg"
                                                src="{{ asset('') }}front_end/assets/images/products/electronic/earbuds.jpg"
                                                alt="image-product"
                                            />
                                        </a>
                                        <ul class="list-product-btn">
                                            <li>
                                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip box-icon">
                                                    <span class="icon icon-cart2"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                            <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                                    <span class="icon icon-heart2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon quickview">
                                                    <span class="icon icon-view"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </li>
                                            <li class="compare">
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare" class="hover-tooltip box-icon">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Add to Compare</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="on-sale-wrap">
                                            <span class="on-sale-item trending">Trending</span>
                                        </div>
                                    </div>
                                    <div class="card-product-info text-center">
                                        <a href="#" class="name-product link fw-medium text-md">Wireless Earbuds for PlayStation 5</a>
                                        <p class="price-wrap fw-medium">
                                            <span class="price-new text-xl-2">AED 120.00</span>
                                        </p>
                                        <div class="product-progress-sale">
                                            <div class="progress-sold progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                                                <div class="progress-bar bg-purple" style="width: 55%;"></div>
                                            </div>
                                            <div class="box-quantity d-flex justify-content-between">
                                                <p class="text-sold text-sm">
                                                    Sold:
                                                    <span class="fw-medium text-primary">30</span>
                                                </p>
                                                <p class="text-avaiable text-sm">
                                                    Available:
                                                    <span class="fw-medium fw-medium">32</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- item 3 -->
                            <div class="swiper-slide">
                                <div class="card-product style-2 style-box-bg style-border-2 line-purple">
                                    <div class="card-product-wrapper asp-ratio-0">
                                        <a href="product-details.php" class="product-img">
                                            <img
                                                class="img-product lazyload"
                                                data-src="{{ asset('') }}front_end/assets/images/products/electronic/wireless-power.jpg"
                                                src="{{ asset('') }}front_end/assets/images/products/electronic/wireless-power.jpg"
                                                alt="image-product"
                                            />
                                            <img
                                                class="img-hover lazyload"
                                                data-src="{{ asset('') }}front_end/assets/images/products/electronic/wireless-power.jpg"
                                                src="{{ asset('') }}front_end/assets/images/products/electronic/wireless-power.jpg"
                                                alt="image-product"
                                            />
                                        </a>
                                        <div class="on-sale-wrap"><span class="on-sale-item">20%Off</span></div>
                                        <ul class="list-product-btn">
                                            <li>
                                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip box-icon">
                                                    <span class="icon icon-cart2"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                            <li class="wishlist">
                                                <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                                    <span class="icon icon-heart2"></span>
                                                    <span class="tooltip">Add to Wishlist</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon quickview">
                                                    <span class="icon icon-view"></span>
                                                    <span class="tooltip">Quick View</span>
                                                </a>
                                            </li>
                                            <li class="compare">
                                                <a href="#compare" data-bs-toggle="modal" aria-controls="compare" class="hover-tooltip box-icon">
                                                    <span class="icon icon-compare"></span>
                                                    <span class="tooltip">Add to Compare</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-product-info text-center">
                                        <a href="#" class="name-product link fw-medium text-md">Magnetic Wireless Power Bank</a>
                                        <p class="price-wrap fw-medium">
                                            <span class="price-new text-xl-2">AED 120.00</span>
                                            <span class="price-old text-sm old-line">AED 140.00</span>
                                        </p>
                                        <div class="product-progress-sale">
                                            <div class="progress-sold progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                                                <div class="progress-bar bg-purple" style="width: 85%;"></div>
                                            </div>
                                            <div class="box-quantity d-flex justify-content-between">
                                                <p class="text-sold text-sm">
                                                    Sold:
                                                    <span class="fw-medium text-primary">90</span>
                                                </p>
                                                <p class="text-avaiable text-sm">
                                                    Available:
                                                    <span class="fw-medium fw-medium">10</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mega-box mega-iconbox">
                    <div class="tf-icon-box style-2">
                        <div class="box-icon">
                            <i class="icon icon-shipping text-primary"></i>
                        </div>
                        <div class="content">
                            <div class="title">Free Shipping</div>
                            <p class="desc">Enjoy free delivery on all orders</p>
                        </div>
                    </div>
                    <!-- <div class="tf-icon-box style-2">
                                            <div class="box-icon">
                                                <i class="icon icon-gift text-primary"></i>
                                            </div>
                                            <div class="content">
                                                <div class="title">Gift Package</div>
                                                <p class="desc">Perfectly packaged for gifting</p>
                                            </div>
                                        </div> -->
                    <div class="tf-icon-box style-2">
                        <div class="box-icon">
                            <i class="icon icon-return text-primary"></i>
                        </div>
                        <div class="content">
                            <div class="title">Easy Returns</div>
                            <p class="desc">Within 14 days for a return</p>
                        </div>
                    </div>
                    <div class="tf-icon-box style-2">
                        <div class="box-icon">
                            <i class="icon icon-support text-primary"></i>
                        </div>
                        <div class="content">
                            <div class="title">24/7 Premium Support</div>
                            <p class="desc">Outstanding premium support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
