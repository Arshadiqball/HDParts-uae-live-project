  <!-- Banner Collection-->
       @if (!empty($section['data']) && $section['data']->count())
    @foreach ($section['data'] as $banner)
        @php
            $imageUrl = !empty($banner->banner_image)
                ? $banner->banner_image
                : asset('admin-assets/assets/img/placeholder.jpg');

            $link = '#';
            if (!empty($banner->category_id)) {
                $link = route('categoryproducts', ['id' => $banner->category_id]);
            } elseif (!empty($banner->product_id)) {
                $link = route('productdetails', ['id' => $banner->product_id]);
            }
        @endphp
        <section class="s-banner-colection banner-cls-mega-electric style-abs-2 flat-spacing pt-0 pb-0">
            <div class="container">
                <div class="banner-content position-relative overflow-hidden">
                    <div class="image">
                        <img src="{{ $imageUrl }}" alt="{{ $imageUrl }}"
                            class="lazyload">
                    </div>
                    <div class="box-content text-center">
                        <div class="box-title-banner wow fadeInUp">
                            <!-- <div class="new text-xs fw-semibold text-white">
                                <p> NEW IN</p>
                            </div> -->
                            <h6 class="title display-xs fw-medium">
                                {{ $banner->name }}
                            </h6>
                            <p class="sub text-sm">
                                {!! $banner->description !!}
                            </p>
                        </div>
                         @if (!empty($banner->button_text))
                            <div class="box-btn-banner wow fadeInUp">
                                <a href="{{ $link }}" class="tf-btn btn-dark2 animate-btn">
                                    {{ $banner->button_text }}
                                </a>
                            </div>
                        @endif
                    </div>
                    <a href="{{ $link }}" class="overflow-link"></a>
                </div>
            </div>
        </section>
        @endforeach
@endif
        <!-- /Banner Collection-->