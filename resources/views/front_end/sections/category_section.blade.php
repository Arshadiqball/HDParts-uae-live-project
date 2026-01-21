
        <section class="flat-spacing-2 categories-section">
            <div class="container-2">
                <div class="flat-title wow fadeInUp">
                    <h4 class="title">{{ $section['title'] }}</h4>
                    <p class="desc text-main text-md">
                        Explore our wide range of fresh and packaged goods, perfect for every meal.
                    </p>
                </div>
                <div class="fl-control-sw2 pos1 wow fadeInUp">
                    <div dir="ltr" class="swiper tf-swiper" data-swiper='{
                            "slidesPerView": 2,
                            "spaceBetween": 12,
                            "speed": 800,
                            "observer": true,
                            "observeParents": true,
                            "slidesPerGroup": 2,
                            "navigation": {
                                "clickable": true,
                                "nextEl": ".nav-next-categories",
                                "prevEl": ".nav-prev-categories"
                            },
                            "pagination": { "el": ".sw-pagination-categories", "clickable": true },
                            "breakpoints": {
                            "575": { "slidesPerView": 3, "spaceBetween": 12 ,"slidesPerGroup": 2 },    
                            "768": { "slidesPerView": 4, "spaceBetween": 24, "slidesPerGroup": 3 },
                            "1200": { "slidesPerView": 6, "spaceBetween": 64, "slidesPerGroup": 3}
                            }
                        }'>
                        <div class="swiper-wrapper">
                            @foreach ($section['data'] as $category)
                             @php
                                $imageUrl = !empty($category->image)
                                    ? $category->image
                                    : asset('admin-assets/assets/img/placeholder.jpg');
                            @endphp
                            <div class="swiper-slide">
                                <div class="wg-cls style-circle hover-img">
                                    <a href="{{ route('categoryproducts', ['id' => $category->id]) }}" class="image img-style d-block">
                                        <img src="{{ $imageUrl }}"
                                            data-src="{{ $imageUrl }}"
                                            alt="{{ $category->name }}" class="lazyload">
                                    </a>
                                    <div class="cls-content text-center">
                                        <a href="{{ route('categoryproducts', ['id' => $category->id]) }}" class="link text-md fw-medium">{{ $category->name }}</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <span
                            class="d-flex d-xl-none sw-dot-default sw-pagination-categories justify-content-center"></span>
                    </div>
                    <div class="d-none d-xl-flex swiper-button-next nav-swiper nav-next-categories"></div>
                    <div class="d-none d-xl-flex swiper-button-prev nav-swiper nav-prev-categories"></div>
                </div>
            </div>
        </section>
        <!-- /Categories -->