
@if(isset($section['data']) && $section['data']->count())
<section class="flat-spacing-5" style="display: none;">
            <div class="container">
                <div class="grid-cls grid-cls-v3 grid-mega">
                    <div class="item1 s-cls style-absolute abs-left-center type-large hover-img">
                        

                        <!-- Slider -->
                        <div class="slider-style-3 slider-default">
                            <div dir="ltr" class="swiper tf-swiper slider-effect-fade" data-swiper='{
                                "slidesPerView": 1,
                                "spaceBetween": 0,
                                "loop": true,
                                "autoplay": { 
                                    "delay": 7000,
                                    "disableOnInteraction": false,
                                    "pauseOnMouseEnter": true
                                },
                                "centeredSlides": true,
                                "speed": 800,
                                "pagination": { "el": ".sw-pagination-slider", "clickable": true },
                                "breakpoints": { 
                                    "768": { "slidesPerView": 1.32, "spaceBetween": 24},
                                    "1200": { "slidesPerView": 1.32, "spaceBetween": 40}
                                }
                            }'>
                                <div class="swiper-wrapper">
                                    <a href="#" class="swiper-slide">
                                        <div class="slider-wrap">
                                            <div class="image">
                                                <img src="{{ asset('') }}front_end/assets/images/slider/handcraft/slider-1.jpg"
                                                    data-src="{{ asset('') }}front_end/assets/images/slider/handcraft/slider-1.jpg" alt="slider" class="lazyload">
                                            </div>
                                            <div class="box-content">
                                                <div class="container">
                                                    <div class="content-slider">
                                                        <div class="box-title-slider">
                                                            <div class="sub mb_10 fade-item fade-item-1 fw-medium body-text ">
                                                                WELCOME TO Hd Parts
                                                            </div>
                                                            <div
                                                                class="heading  fade-item fade-item-2 fw-normal h3 text-dark-8">
                                                                Crafted by Hand, <br> Made with Heart
                                                            </div>
                                                        </div>
                                                        <div class="box-btn-slider fade-item fade-item-3">
                                                            <a href="#"
                                                                class="tf-btn btn-large font-2 text-uppercase animate-btn bg-brown-14 border-0">
                                                                EXPLORE OUR CREATIONS
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="swiper-slide">
                                        <div class="slider-wrap ">
                                            <div class="image">
                                                <img src="{{ asset('') }}front_end/assets/images/slider/handcraft/slider-2.jpg"
                                                    data-src="{{ asset('') }}front_end/assets/images/slider/handcraft/slider-2.jpg" alt="slider" class="lazyload">
                                            </div>
                                            <div class="box-content">
                                                <div class="container">
                                                    <div class="content-slider">
                                                        <div class="box-title-slider">
                                                            <div class="sub mb_10 fade-item fade-item-1 fw-medium body-text ">
                                                                WELCOME TO VINETA
                                                            </div>
                                                            <div
                                                                class="heading  fade-item fade-item-2 fw-normal h3 text-dark-8">
                                                                Naturally Beautiful, <br> Handcrafted for You
                                                            </div>
                                                        </div>
                                                        <div class="box-btn-slider fade-item fade-item-3">
                                                            <a href="#"
                                                                class="tf-btn btn-large font-2 text-uppercase animate-btn bg-brown-14 border-0">
                                                                Shop the Collection
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="swiper-slide">
                                        <div class="slider-wrap ">
                                            <div class="image">
                                                <img src="{{ asset('') }}front_end/assets/images/slider/handcraft/slider-3.jpg"
                                                    data-src="{{ asset('') }}front_end/assets/images/slider/handcraft/slider-3.jpg" alt="slider" class="lazyload">
                                            </div>
                                            <div class="box-content">
                                                <div class="container">
                                                    <div class="content-slider">
                                                        <div class="box-title-slider">
                                                            <div class="sub mb_10 fade-item fade-item-1 fw-medium body-text ">
                                                                WELCOME TO Hd Parts
                                                            </div>
                                                            <div
                                                                class="heading  fade-item fade-item-2 fw-normal h3 text-dark-8">
                                                                Every Piece <br> Tells a Story
                                                            </div>
                                                        </div>
                                                        <div class="box-btn-slider fade-item fade-item-3">
                                                            <a href="#"
                                                                class="tf-btn btn-large font-2 text-uppercase animate-btn bg-brown-14 border-0">
                                                                Discover Handmade Treasures
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>

                                </div>
                            </div>
                            <div class="wrap-pagination">
                                <div class="container">
                                    <div class="d-flex sw-dots style-dark sw-pagination-slider justify-content-center"></div>
                                </div>
                            </div>
                        </div>
                        <!-- /Slider -->

                    </div>
                    <div class="item2 s-cls style-absolute abs-left-center hover-img">
                        <div class="image img-style">
                            <img src="{{ asset('') }}front_end/assets/images/banner/mega-2.jpg" data-src="{{ asset('') }}front_end/assets/images/banner/mega-2.jpg" alt=""
                                class="lazyload">
                        </div>
                        <div class="content">
                            <div class="box-title">
                                <h6>
                                    Apple Watch Ultra
                                </h6>
                                <p class="text-sm">
                                    Ultimate Performance, Anywhere
                                </p>
                            </div>
                            <div class="box-btn">
                                <a href="#" class="tf-btn btn-dark2 animate-btn">
                                    Explore Now
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="item3 s-cls style-absolute abs-left-center hover-img">
                        <div class="image img-style">
                            <img src="{{ asset('') }}front_end/assets/images/banner/mega-3.jpg" data-src="{{ asset('') }}front_end/assets/images/banner/mega-3.jpg" alt=""
                                class="lazyload">
                        </div>
                        <div class="content">
                            <div class="box-title">
                                <div class="box-offer">
                                    <p class="offer text-white text-xs bg-orange-2 fw-semibold">
                                        30% OFF
                                    </p>
                                </div>
                                <h6>
                                    Instax Mini 12 <br> Camera
                                </h6>
                                <p class="text-sm">
                                    Capture Every Moment Instantly
                                </p>

                            </div>
                            <div class="box-btn">
                                <a href="#" class="tf-btn btn-dark2 animate-btn">
                                    Explore Now
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- /Grid Collection -->


                        <!-- Slider -->
                        <div class="slider-style-3 slider-default mt_40">
                            <div dir="ltr" class="swiper tf-swiper slider-effect-fade" data-swiper='{
                                "slidesPerView": 1,
                                "spaceBetween": 0,
                                "loop": true,
                                "autoplay": { 
                                    "delay": 7000,
                                    "disableOnInteraction": false,
                                    "pauseOnMouseEnter": true
                                },
                                "centeredSlides": true,
                                "speed": 800,
                                "pagination": { "el": ".sw-pagination-slider", "clickable": true },
                                "breakpoints": { 
                                    "768": { "slidesPerView": 1.32, "spaceBetween": 24},
                                    "1200": { "slidesPerView": 1.32, "spaceBetween": 40}
                                }
                            }'>
                                <div class="swiper-wrapper">
                                    @foreach($section['data'] as $item)
                                    <div class="swiper-slide">
                                        <div class="slider-wrap ">
                                            <div class="image">
                                                <img src="{{ $item->banner_image }}"
                                                    data-src="{{ $item->banner_image }}" alt="slider" class="lazyload">
                                            </div>
                                            <div class="box-content">
                                                <div class="container">
                                                    <div class="content-slider">
                                                        <div class="box-title-slider">
                                                            <div class="sub mb_10 fade-item fade-item-1 fw-medium body-text ">
                                                                {{ $item->banner_title }}
                                                            </div>
                                                            <div
                                                                class="heading  fade-item fade-item-2 fw-normal display-xl-2 text-dark-8">
                                                                {!! $item->description !!}
                                                            </div>
                                                        </div>
                                                        @php
                                                            $link = '#';
                                                            if ($item->category) {
                                                                $link = route('categoryproducts', ['id' => $item->category]);
                                                            } elseif ($item->product) {
                                                                $link = route('productdetails', ['id' => $item->product]);
                                                            } elseif (!empty($item->url)) {
                                                                $link = $item->url;
                                                            }
                                                        @endphp

                                                        <div class="box-btn-slider fade-item fade-item-3">
                                                            <a href="{{ $link }}"
                                                                class="tf-btn btn-large font-2 text-uppercase animate-btn bg-brown-14 border-0">
                                                                {{ $item->button_text }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                                            $olink = '#';
                                                            if ($item->category) {
                                                                $olink = route('categoryproducts', ['id' => $item->category]);
                                                            } elseif ($item->product) {
                                                                $olink = route('productdetails', ['id' => $item->product]);
                                                            } elseif (!empty($item->url)) {
                                                                $olink = $item->url;
                                                            }
                                                        @endphp
                                        <a class="overflow-link" href="{{ $olink }}"></a>
                                    </div>
                                     @endforeach

                                </div>
                            </div>
                            <div class="wrap-pagination">
                                <div class="container">
                                    <div class="d-flex sw-dots style-dark sw-pagination-slider justify-content-center"></div>
                                </div>
                            </div>
                        </div>
                    <!-- /Slider -->

                    @endif