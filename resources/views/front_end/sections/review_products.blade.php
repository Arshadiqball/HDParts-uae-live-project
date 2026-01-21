   <!-- Testimonial -->
        <section>
            <div class="container">
                <div class="flat-title wow fadeInUp">
                    <h4 class="title">{{ $section['title'] }}</h4>
                    <p class="desc text-main text-md">
                        Discover expert advice, style inspiration, and product updates on our blog.
                    </p>
                </div>
                <div dir="ltr" class="swiper tf-swiper d-none" data-swiper='{
                            "slidesPerView": 1,
                            "spaceBetween": 12,
                            "speed": 800,
                            "observer": true,
                            "observeParents": true,
                            "slidesPerGroup": 1,
                            "navigation": {
                                "clickable": true,
                                "nextEl": ".nav-next-testimonial",
                                "prevEl": ".nav-prev-testimonial"
                            },
                            "pagination": { "el": ".sw-pagination-testimonial", "clickable": true },
                            "breakpoints": {
                            "577": { "slidesPerView": 2, "spaceBetween": 12, "slidesPerGroup": 2 },
                            "1200": { "slidesPerView": 3, "spaceBetween": 24, "slidesPerGroup": 4}
                            }
                        }'>
                    <div class="swiper-wrapper wow fadeInUp">
                        <!-- item 1 -->
                        <div class="swiper-slide">
                            <div class="wg-testimonial style-2 type-2">
                                <div class="content">
                                    <div class="content-top">
                                        <div class="list-star-default">
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                        </div>
                                        <p class="text-sm fw-medium">
                                            Top-Notch Smartwatch!
                                        </p>
                                        <p class="text-review text-md text-main">
                                            I bought the Watch Ultra, and it's been incredible. The performance and
                                            design are unmatched!
                                        </p>
                                        <div class="box-author">
                                            <div class="avt">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/author/author-mega-elec1.jpg" alt="">
                                            </div>
                                            <p class="name-author text-sm fw-medium">James T.</p>
                                        </div>
                                    </div>
                                    <span class="br-line d-block"></span>
                                    <div class="bot">
                                        <div class="box-avt">
                                            <div class="avatar rounded-0">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/tes-mega-elec1.jpg" alt="">
                                            </div>
                                            <div class="box-price">
                                                <a href="#" class="link name-item text-md fw-medium">
                                                    Apple Watch SE 2
                                                </a>
                                                <p class="price text-md fw-medium">
                                                    AED 150.00
                                                </p>
                                            </div>
                                        </div>
                                        <div class="box-btn d-none d-md-block">
                                            <a href="#" class="tf-btn-icon text-primary line-primary">
                                                <i class="icon icon-arrow-top-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- item 2 -->
                        <div class="swiper-slide">
                            <div class="wg-testimonial style-2 type-2">
                                <div class="content">
                                    <div class="content-top">
                                        <div class="list-star-default">
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                        </div>
                                        <p class="text-sm fw-medium">
                                            Amazing Quality with AirPods Pro
                                        </p>
                                        <p class="text-review text-md text-main">
                                            These AirPods Pro have excellent sound quality and noise cancellation.
                                            Couldn't be happier!
                                        </p>
                                        <div class="box-author">
                                            <div class="avt">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/author/author-mega-elec2.jpg" alt="">
                                            </div>
                                            <p class="name-author text-sm fw-medium">Vineta P.</p>
                                        </div>
                                    </div>
                                    <span class="br-line d-block"></span>
                                    <div class="bot">
                                        <div class="box-avt">
                                            <div class="avatar rounded-0">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/tes-mega-elec2.jpg" alt="">
                                            </div>
                                            <div class="box-price">
                                                <a href="#" class="link name-item text-md fw-medium">
                                                    AirPods Pro
                                                </a>
                                                <p class="price text-md fw-medium">
                                                    AED 450.00
                                                </p>
                                            </div>
                                        </div>
                                        <div class="box-btn d-none d-md-block">
                                            <a href="#" class="tf-btn-icon text-primary line-primary">
                                                <i class="icon icon-arrow-top-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- item 3 -->
                        <div class="swiper-slide">
                            <div class="wg-testimonial style-2 type-2">
                                <div class="content">
                                    <div class="content-top">
                                        <div class="list-star-default">
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                        </div>
                                        <p class="text-sm fw-medium">
                                            Perfect Laptop for Work
                                        </p>
                                        <p class="text-review text-md text-main">
                                            The MacBook Air M2 I ordered is a game changer. Super fast and
                                            lightweight—perfect for my needs!
                                        </p>
                                        <div class="box-author">
                                            <div class="avt">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/author/author-mega-elec3.jpg" alt="">
                                            </div>
                                            <p class="name-author text-sm fw-medium">Michael R.</p>
                                        </div>
                                    </div>
                                    <span class="br-line d-block"></span>
                                    <div class="bot">

                                        <div class="box-avt">
                                            <div class="avatar rounded-0">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/tes-mega-elec3.jpg" alt="">
                                            </div>
                                            <div class="box-price">
                                                <a href="#" class="link name-item text-md fw-medium">
                                                    Lenovo Legion Laptop
                                                </a>
                                                <p class="price text-md fw-medium">
                                                    AED 1500.00
                                                </p>
                                            </div>
                                        </div>
                                        <div class="box-btn d-none d-md-block">
                                            <a href="#" class="tf-btn-icon text-primary line-primary">
                                                <i class="icon icon-arrow-top-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- item 4 -->
                        <div class="swiper-slide">
                            <div class="wg-testimonial style-2 type-2">
                                <div class="content">
                                    <div class="content-top">
                                        <div class="list-star-default">
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                            <i class="icon-star text-green"></i>
                                        </div>
                                        <p class="text-sm fw-medium">
                                            Top-Notch Smartwatch!
                                        </p>
                                        <p class="text-review text-md text-main">
                                            I bought the Watch Ultra, and it's been incredible. The performance and
                                            design are unmatched!
                                        </p>
                                        <div class="box-author">
                                            <div class="avt">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/author/author-mega-elec1.jpg" alt="">
                                            </div>
                                            <p class="name-author text-sm fw-medium">James T.</p>
                                        </div>
                                    </div>
                                    <span class="br-line d-block"></span>
                                    <div class="bot">

                                        <div class="box-avt">
                                            <div class="avatar rounded-0">
                                                <img src="{{ asset('') }}front_end/assets/images/testimonial/tes-mega-elec1.jpg" alt="">
                                            </div>
                                            <div class="box-price">
                                                <a href="#" class="link name-item text-md fw-medium">
                                                    Apple Watch SE 2
                                                </a>
                                                <p class="price text-md fw-medium">
                                                    AED 150.00
                                                </p>
                                            </div>
                                        </div>
                                        <div class="box-btn d-none d-md-block">
                                            <a href="#" class="tf-btn-icon text-primary line-primary">
                                                <i class="icon icon-arrow-top-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex d-xl-none sw-dot-default sw-pagination-testimonial justify-content-center">
                    </div>
                </div>
            </div>
        </section>
        <!-- /Testimonial -->