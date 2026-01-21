@extends('front_end.template.layout')
@section('content')

 @foreach($dynamic_sections as $section)
        @includeIf('front_end.sections.' . $section['type'], ['section' => $section])
    @endforeach

        <!-- Grid Collection -->
        

    


       

      


     
    

                      
     
        <!-- <div class="line-top flat-spacing-7 mt_30">
            <div class="container">
                <div class="mw-1 m-auto wow fadeInUp">
                    <div dir="ltr" class="swiper tf-swiper sw-auto tf-sw-iconbox-row" data-swiper='{
                            "slidesPerView": 1,
                            "spaceBetween": 12,
                            "speed": 800,
                            "preventInteractionOnTransition": false, 
                            "touchStartPreventDefault": false,
                            "pagination": { "el": ".sw-pagination-iconbox", "clickable": true },
                            "breakpoints": {
                                "575": { "slidesPerView": 2, "spaceBetween": 12, "slidesPerGroup": 2}, 
                                "768": { "slidesPerView": 3, "spaceBetween": 24, "slidesPerGroup": 2},
                                "1200": { "slidesPerView": "auto", "spaceBetween": 59, "slidesPerGroup": 2}
                            }
                        }'>
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="tf-icon-box style-3">
                                    <div class="box-icon line-black">
                                        <i class="icon icon-shipping"></i>
                                    </div>
                                    <div class="content">
                                        <div class="title text-uppercase">Free Shipping</div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tf-icon-box style-3">
                                    <div class="box-icon line-black">
                                        <i class="icon icon-gift"></i>
                                    </div>
                                    <div class="content">
                                        <div class="title text-uppercase">Gift Package</div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tf-icon-box style-3">
                                    <div class="box-icon line-black">
                                        <i class="icon icon-return"></i>
                                    </div>
                                    <div class="content">
                                        <div class="title text-uppercase">Free Returns</div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="tf-icon-box style-3">
                                    <div class="box-icon line-black">
                                        <i class="icon icon-support"></i>
                                    </div>
                                    <div class="content">
                                        <div class="title text-uppercase">PREMIUM SUPPORT</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex d-xl-none sw-dot-default sw-pagination-iconbox justify-content-center"></div>

                    </div>
                </div>
            </div>
        </div> -->
        <!-- /Icon box -->
@endsection   