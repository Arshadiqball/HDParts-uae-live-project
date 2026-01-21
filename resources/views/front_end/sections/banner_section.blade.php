      <!-- Banner Shop -->
                       @if (!empty($section['data']) && $section['data']->count())
                        <div class="flat-spacing-2">
                            <div dir="ltr" class="swiper tf-swiper" data-swiper='{
                                "slidesPerView": 1,
                                "spaceBetween": 12,
                                "speed": 800,
                                "observer": true,
                                "observeParents": true,
                                "slidesPerGroup": 1,
                                "navigation": {
                                    "clickable": true,
                                    "nextEl": ".nav-next-cls",
                                    "prevEl": ".nav-prev-cls"
                                },
                                "pagination": { "el": ".sw-pagination-cls", "clickable": true },
                                "breakpoints": {
                                "768": { "slidesPerView": 1, "spaceBetween": 12, "slidesPerGroup": 2 },
                                "1024": { "slidesPerView": 2, "spaceBetween": 18, "slidesPerGroup": 2}
                                }
                            }'>
                                <div class="swiper-wrapper">
                                    <!-- item 1 -->

                                    @foreach ($section['data'] as $banner)
                                    @php
                                        $imageUrl = !empty($banner->banner_image)
                                            ?  $banner->banner_image
                                            : asset('admin-assets/assets/img/placeholder.jpg');

                                        // URL logic
                                        if (!empty($banner->category_id)) {
                                            $link = route('categoryproducts', ['id' => $banner->category_id]);
                                        } elseif (!empty($banner->product_id)) {
                                            $link = route('productdetails', ['id' => $banner->product_id]);
                                        } else {
                                            $link = '#';
                                        }
                                    @endphp
                                    <div class="swiper-slide">
                                        <div class="banner-shop style-bottom style-lg-bottom hover-img">
                                            <a href="#" class="img-style d-block">
                                                <img src="{{$imageUrl}}"
                                                    data-src="{{$imageUrl}}" alt="{ $banner->name }}" class="lazyload">
                                            </a>
                                            <div class="content text-center wow fadeInUp">
                                                <div class="box-title">
                                                    <h4><a href="{{$link}}"
                                                            class="title link text-white">{!! nl2br(e($banner->name)) !!}</a>
                                                    </h4>
                                                    <p class="text-sm text-white">{!! $banner->description !!}</p>
                                                </div>
                                                @if (!empty($banner->button_text))
                                                <a href="{{ $link }}" class="tf-btn btn-white hover-dark">{{ $banner->button_text }}</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                  
                                </div>
                                <div class="d-flex d-lg-none sw-dot-default sw-pagination-cls justify-content-center">
                                </div>
                            </div>
                        </div>
                        <!-- /Banner Shop -->
                         @endif