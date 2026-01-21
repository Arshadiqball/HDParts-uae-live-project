@extends('front_end.template.layout')

@section('style')
<!--<link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/photoswipe.css">-->
<!--<link rel="stylesheet" href="{{ asset('') }}front_end/assets/css/drift-basic.min.css">-->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"
/>
<style>
        .tf-btn{
            border-radius: 8px;
        }
        .tf-product-info-wrap .variant-size .size-btn:not(.select-item) {
            border-radius: 6px;
            border: 1px solid #EFEDED;
            background: #EFEDED;;
        }
        .tf-product-info-wrap .variant-size .size-btn:not(.select-item).active {
            border-color: var(--dark);
            background: #fff;
        }
        .tf-product-info-wrap .product-price .price-new {
            color: var(--dark);
        }
        .tf-product-info-wrap .variant-size .size-btn:not(.select-item){
            width: auto;
            min-width: 48px;
            padding: 0px 5px;
        }
        .tf-product-media-thumbs .swiper-slide .item::after {
            border-color: #bababa;
        }
        .wg-quantity{
            background: none;
            border-radius: 0px !important;
        }
        .wg-quantity .btn-quantity{
            background: #fff;
            border-radius: 6px !important;
        }
        .wg-quantity .quantity-product{
            background: #EAEAEA;
            margin: 0px 3px;
            width: 60px;
        }
        .widget-accordion .accordion-title .icon {
            background: #000000;
            display: inline-block;
            color: #fff;
            padding: 8px 5px;
            border-radius: 4px;
        }
        .tf-product-info-wrap .tf-product-extra-link.on-mobile-view,
        .on-mobile-view{
            display: none;
        }
        .card-product .product-img {
            border: 1px solid #ddd;
        }
        .widget-accordion .accordion-title{
            font-weight: 700;
            font-size: 18px;
        }
        .tf-product-info-wrap .product-rate {
            white-space: nowrap;
        }
        .card-product .card-product-wrapper {
            border: 1px solid #bababa;
        }
        .tf-product-info-wrap .tf-product-extra-link .icon{
            font-size: 32px;
        }
        .tf-product-info-wrap .tf-product-extra-link .product-extra-icon .icon {
            font-size: 32px;
        }
        .tf-product-info-wrap .tf-product-total-quantity .tf-btn{
            font-size: 20px;
        }
        @media (max-width: 767px){
            .flat-single-product {
                padding-bottom: 10px;
            }
            .on-desktop-view{
                display: none;
            }
            .on-mobile-view{
                display: block;
            }
            .tf-product-info-wrap .tf-product-extra-link.on-mobile-view{
                display: flex;
            }
            .tf-product-info-wrap .tf-product-extra-link .icon{
                font-size: 20px;
            }
            .tf-product-info-wrap .tf-product-extra-link .product-extra-icon .icon {
                font-size: 20px;
            }
            .tf-product-info-wrap .tf-product-total-quantity .tf-btn{
                font-size: 17px;
            }
            
        }
        
        .pswp__bg {
            background: var(--white) !important;
        }
        .pswp__icn{
            fill: #000;
            color: #000;
        }
        
        /*.pswp__dynamic-caption--aside {*/
        /*  max-width: 300px;*/
        /*  padding: 20px 15px 20px 20px;*/
        /*  margin-top: 70px;*/
        /*}*/
        /*.pswp__dynamic-caption--below {*/
        /*  max-width: 700px;*/
        /*  padding: 15px 0 0;*/
        /*}*/
        /*.pswp__dynamic-caption--mobile {*/
        /*  background: rgba(0, 0, 0, 0.5);*/
        /*  padding: 10px 15px;*/
        /*}*/
        
        /*.pswp--click-to-zoom.pswp--zoom-allowed .pswp__img{*/
        /*    width: auto !important;*/
        /*    height: auto !important;*/
        /*    max-width: 450px;*/
        /*}*/
    </style>



@endsection
@section('content')

    
 
     <!-- Breadcrumb -->
        <div class="breadcrumb-sec">
            <div class="container">
                <div class="breadcrumb-wrap">
                    <div class="breadcrumb-list">
                        <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                        <div class="breadcrumb-item dot"><span></span></div>
                        <div class="breadcrumb-item current">{{$product->product_name}}</div>
                    </div>
                    <!-- <div class="breadcrumb-prev-next">
                        <a href="#" class="breadcrumb-prev"><i class="icon icon-arr-left"></i></a>
                        <a href="shop-default.php" class="breadcrumb-back"><i class="icon icon-shop"></i></a>
                        <a href="#" class="breadcrumb-next"><i class="icon icon-arr-right2"></i></a>
                    </div> -->
                </div>
            </div>
        </div>
        <!-- /Breadcrumb -->

        <!-- Product Main -->
        <section class="flat-single-product">
            <div class="tf-main-product section-image-zoom">
                <div class="container">
                    <div class="row">
                        <!-- Product Images -->
                        <div class="col-md-6">
                            <div class="tf-product-media-wrap sticky-top">
                                <div class="product-thumbs-slider">
                                    <div dir="ltr" class="swiper tf-product-media-thumbs other-image-zoom"
                                        data-preview="4" data-direction="vertical">
                                        <div class="swiper-wrapper stagger-wrap">
                                            <!-- black -->
                                             @php
                                                $imageString = $product->image;
                                                $images = explode(',', $imageString); 
                                                $firstImage = get_uploaded_image_url($images[0],'product_image_upload_dir'); 
                                            @endphp
                                             @foreach($sproduct['product_images'] ?? [] as $image)
                                            @if(!empty($image) )
                                            <div class="swiper-slide stagger-item" data-size="small">
                                                <div class="item">
                                                    <img class="lazyload"
                                                        data-src="{{$image}}"
                                                        src="{{$image}}"
                                                        alt="img-product">
                                                </div>
                                            </div>
                                            @endif
                                            @endforeach
                                           
                                    
                                            <!-- yellow -->
                                        
                                          
                                        
                                           

                                        </div>
                                    </div>
                                    <div class="flat-wrap-media-product">
                                        <div dir="ltr" class="swiper tf-product-media-main" id="gallery-swiper-started">
                                            <div class="swiper-wrapper">
                                                <!-- black -->
                                                 @foreach($sproduct['product_images'] ?? [] as $image)
                                                 @if(!empty($image) )
                                                <div class="swiper-slide" >
                                                    
                                                    
                                                    <!--<a href="{{$image}}" target="_blank"-->
                                                    <!--    class="item" data-pswp-width="552" data-pswp-height="552">-->
                                                    <!--    <img class="tf-image-zoom lazyload"-->
                                                    <!--        data-zoom="{{$image}}"-->
                                                    <!--        data-src="{{$image}}"-->
                                                    <!--        src="{{$image}}"-->
                                                    <!--        alt="img-product">-->
                                                    <!--</a>-->
                                                    
                                                    <a href="{{ $image }}" data-fancybox="gallery" class="item">
                                                        <img
                                                          class="tf-image-zoom lazyload"
                                                          src="{{ $image }}"
                                                          data-zoom="{{ $image }}"
                                                          alt="Product image"
                                                        >
                                                      </a>
                                                </div>
                                                @endif
                                                @endforeach
                                           
                                           
                                              

                                            </div>
                                        </div>
                                        <div class="swiper-button-next nav-swiper thumbs-next"></div>
                                        <div class="swiper-button-prev nav-swiper thumbs-prev"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Product Images -->
                        <!-- Product Info -->
                        <div class="col-md-6">
                            <div class="tf-zoom-main"></div>
                            <div class="tf-product-info-wrap other-image-zoom">
                                <div class="tf-product-info-list">
                                    <div class="tf-product-heading">
                                        @php
                                        $regularPrice = $sproduct['regular_price'];
                                        $salePrice = $sproduct['sale_price'];
                                        $discount = 0;

                                        // Calculate discount percentage if there's a sale price
                                        if ($salePrice && $regularPrice > $salePrice) {
                                            $discount = round((($regularPrice - $salePrice) / $regularPrice) * 100);
                                            $saveAmount = $regularPrice - $salePrice;
                                        }
                                    @endphp
                                        <div class="product-price d-flex justify-content-between">
                                            <div class="d-flex align-items-center" style="gap: 8px;">
                                                @if ($salePrice && $salePrice < $regularPrice)
                                                <div class="display-sm price-new ">USD {{ number_format($salePrice, 2) }}</div>
                                                <div class="display-xs price-old">USD {{ number_format($regularPrice, 2) }}</div>
                                                <span class="badge-sale">{{ $discount }}% Off</span>
                                                @else
                                                <div class="display-sm price-new">USD {{ number_format($regularPrice, 2) }}</div>
                                                @endif
                                            </div>
                                            
                                    <div class="tf-product-extra-link on-mobile-view">
                                        @php
                                            $userLoggedIn = auth()->check(); 
                                            $userRole = $userLoggedIn ? auth()->user()->role : null;
                                        @endphp
                                        @if (isset($addedToWishlist) && $addedToWishlist == 1)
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
                                       
                                        <!-- <a href="#askQuestion" data-bs-toggle="modal" class="product-extra-icon link">
                                            <i class="icon icon-ask"></i>Ask a question
                                        </a> -->
                                        <a href="#shareSocial" data-bs-toggle="modal" class="product-extra-icon link">
                                            <i class="icon icon-share"></i>Share
                                        </a>
                                    </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <!-- <span class="brand-product">KOTON</span> -->
                                            <h5 class="product-name fw-medium">{{ $sproduct['product_name'] }}</h5>
                                             @php
                                            $rating = $product->average_rating;  
                                            $ratedUsers = $product->rated_users;           
                                            @endphp
                                            <div class="product-rate">
                                                <div class="list-star">
                                                    <h6>{{$rating}}</h6>
                                                    <i class="icon icon-star" style="color: #000;"></i>
                                                </div>
                                                <span class="count-review">| {{ $product->total_reviews }} Ratings</span>
                                            </div>
                                            <!--<div class="product-rate">-->
                                            <!--    <div class="list-star">-->
                                            <!--        @for ($i = 0; $i < 5; $i++)-->
                                            <!--        @if ($i < $rating) -->
                                            <!--        <i class="icon icon-star"></i>-->
                                            <!--         @endif-->
                                            <!--        @endfor-->
                                            <!--    </div>-->
                                            <!--    <span class="count-review">({{ $product->total_reviews }} reviews)</span>-->
                                            <!--</div>-->
                                        </div>
                                        <span class="brand-product">
                                                @foreach($product_detailslist as $detail)
                                                    <span>{{ $detail->name }}</span>
                                                @endforeach
                                        </span>
                                         
                                        <div class="product-stock" style="display: none">
                                             @if($stock > 0)
                                            <span class="stock in-stock">In Stock</span>
                                              @else
                                                    <span class="stock in-stock">Sold out</span>
                                                        
                                             @endif
                                            <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M15.2759 10.9242C15.2556 10.6149 14.9236 10.4281 14.6488 10.5714C14.4098 10.6961 13.6603 11.0196 13.0698 11.0196C12.6156 11.0196 12.3132 10.8694 12.3132 10.1362C12.3132 8.12636 15.0124 6.52078 12.6056 3.51218C12.3295 3.16719 11.773 3.41746 11.8469 3.85238C11.8484 3.86145 11.9887 4.77182 11.5632 5.27582C11.3635 5.51218 11.061 5.62711 10.6384 5.62711C9.17454 5.62711 9.27646 1.94027 11.1223 0.795793C11.5328 0.541367 11.2702 -0.0948905 10.8012 0.0119845C10.683 0.0387033 7.88684 0.701328 6.39105 3.62798C5.28035 5.80099 5.88191 7.29977 6.32116 8.39418C6.71371 9.3722 6.89283 9.81857 6.01364 10.4273C5.68251 10.6566 5.42618 10.6328 5.42618 10.6328C4.60384 10.6328 3.82489 9.42402 3.59437 8.95879C3.40712 8.57837 2.83721 8.67311 2.78314 9.09372C2.75993 9.27457 2.24057 13.5513 4.51026 16.1312C5.76076 17.5525 7.50054 18.0581 9.40742 17.9948C11.1702 17.9357 12.5768 17.3395 13.5883 16.2228C15.4639 14.152 15.2844 11.0549 15.2759 10.9242Z"
                                                    fill="#F2721C" />
                                                <path
                                                    d="M4.44845 10.1357C4.04521 9.74669 3.72761 9.22817 3.59412 8.95877C3.40688 8.57834 2.83696 8.67309 2.78289 9.0937C2.75969 9.27454 2.24032 13.5513 4.51001 16.1312C5.2812 17.0077 6.27795 17.5784 7.48458 17.8379C4.95987 16.3506 4.24181 13.0162 4.44845 10.1357Z"
                                                    fill="#EA5513" />
                                                <path
                                                    d="M3.73448 4.51577C3.70506 4.49735 3.66772 4.49735 3.6383 4.51577C2.64745 5.13712 2.64446 6.58633 3.6383 7.20955C3.66723 7.22769 3.70471 7.22825 3.73448 7.20955C4.72533 6.58816 4.72821 5.13898 3.73448 4.51577Z"
                                                    fill="#F2721C" />
                                                <path
                                                    d="M4.12025 4.85809C4.01204 4.72502 3.88239 4.60855 3.73448 4.51577C3.70506 4.49735 3.66772 4.49735 3.6383 4.51577C2.64745 5.13712 2.64446 6.58633 3.6383 7.20955C3.66723 7.22769 3.70471 7.22825 3.73448 7.20955C3.88242 7.11677 4.01208 7.00026 4.12029 6.8672C3.64157 6.28237 3.64072 5.44386 4.12025 4.85809Z"
                                                    fill="#EA5513" />
                                                <path
                                                    d="M10.8011 0.0119845C10.6829 0.0387033 7.88676 0.701328 6.39096 3.62798C4.90723 6.53083 6.48163 8.24741 6.63386 9.34639L6.63403 9.34629C6.69 9.74974 6.54569 10.0588 6.01356 10.4272C5.69392 10.6486 5.40494 10.6816 5.10034 10.5723V10.5727C5.10034 10.5727 6.17507 11.6058 7.26087 10.8972C8.33686 10.1951 8.02601 9.11809 7.85986 8.63131L7.86025 8.63103C7.46365 7.57951 7.11673 6.19027 8.09319 4.27988C8.67292 3.14557 9.44797 2.35153 10.1868 1.80263C10.426 1.38835 10.7395 1.0331 11.1223 0.795758C11.5326 0.541367 11.2701 -0.0948905 10.8011 0.0119845Z"
                                                    fill="#EA5513" />
                                            </svg>
                                            <span class="text-dark">30 sold in last 24 hours</span>
                                        </div>
                                      
                                    </div>


                                     @if($product->product_type == 2 && isset($sproduct['product_variations']))
                                        @php
                                            $selectedColor = request()->get('color');
                                            $selectedSize = request()->get('size');

                                            $defaultColor = null;
                                            $defaultSize = null;

                                            if (!empty($sproduct['selected_attribute_list'])) {
                                                foreach ($sproduct['selected_attribute_list'] as $attr) {
                                                    if (strtolower($attr->attribute_name) == 'color') {
                                                        $defaultColor = $attr->attribute_values_id;
                                                    } elseif (strtolower($attr->attribute_name) == 'size') {
                                                        $defaultSize = $attr->attribute_values_id;
                                                    }
                                                }
                                            }
                                        @endphp

                                        <div class="tf-product-variant">
                                            @foreach($sproduct['product_variations'] as $variation)
                                                @php
                                                    $attrName = strtolower($variation['attribute_name']);
                                                    $inputName = 'colorsattr' . $variation['attribute_name'];
                                                    $selectedValue = null;

                                                    if ($attrName === 'color') {
                                                        $selectedValue = $selectedColor ?? $defaultColor;
                                                    } elseif ($attrName === 'size') {
                                                        $selectedValue = $selectedSize ?? $defaultSize;
                                                    }

                                                    $variation_type = (isset($sproduct['product_variations'][0]) && isset($sproduct['product_variations'][1]))
                                                        ? 'multiple'
                                                        : 'single';

                                                    if ($variation_type == 'single' && empty($selectedColor) && empty($selectedSize)) {
                                                        $selectedValue = $sproduct['product_variant_id'] ?? $defaultSize ?? null;
                                                    }
                                                @endphp

                                                <div class="variant-picker-item variant-size">
                                                    <div class="variant-picker-label">
                                                        <div>
                                                        {{ ucfirst($attrName) }}:
                                                        <span class="variant-picker-label-value value-currentSize">
                                                            @php
                                                                $selectedOptionName = '';
                                                                foreach ($variation['attribute_values'] as $option) {
                                                                    $valId = isset($variation['attribute_values'][0]['attribute_value_id'])
                                                                        ? $option['attribute_value_id']
                                                                        : $option['product_attribute_id'];
                                                                    if ($valId == $selectedValue) {
                                                                        $selectedOptionName = $option['attribute_value_name'];
                                                                        break;
                                                                    }
                                                                }
                                                            @endphp
                                                            {{ $selectedOptionName }}
                                                        </span>
                                                        </div>
                                                    </div>

                                                    <div class="variant-picker-values">
                                                        @foreach($variation['attribute_values'] as $option)
                                                            @php
                                                                $valId = isset($sproduct['product_variations'][0]) && isset($sproduct['product_variations'][1])
                                                                    ? $option['attribute_value_id']
                                                                    : $option['product_attribute_id'];

                                                                $isSelected = $selectedValue == $valId;
                                                                $colorClass = strtolower(str_replace(' ', '-', $option['attribute_value_name']));
                                                                $colorStyle = $option['attribute_value_name'];
                                                                $colorName = $option['attribute_value_name'];
                                                            @endphp

                                                            @if($attrName == 'color')
                                                                <!-- <div class="hover-tooltip tooltip-bot color-btn {{ $isSelected ? 'active' : '' }}"
                                                                    data-color="{{ $colorClass }}"
                                                                    data-value="{{ $valId }}"
                                                                    data-type="color">
                                                                    <span class="check-color bg-{{ $colorClass }}" style="background-color: {{ $colorStyle }};"></span>
                                                                    <span class="tooltip">{{ $option['attribute_value_name'] }}</span>
                                                                </div> -->
                                                                 <span class="size-btn color-name-button "
                                                                  style="{{ $isSelected ? 'border: 2px solid #000000;' : '' }}"
                                                                    data-color="{{ $colorName }}"
                                                                    data-value="{{ $valId }}"
                                                                    data-type="color"
                                                                    >
                                                                    {{ $colorName }}
                                                                </span>
                                                            @else
                                                                <div class="hover-tooltip tooltip-bot size-btn size-name-button {{ request('size') == $valId ? 'active' : '' }}"
                                                                 style="{{ $isSelected ? 'border: 2px solid #000000;' : '' }}"
                                                                    data-value="{{ $valId }}"
                                                                    data-type="size">
                                                                    <span class="check-size">{{ $option['attribute_value_name'] }}</span>
                                                                    <span class="tooltip">{{ $option['attribute_value_name'] }}</span>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- Hidden JSON with selected attributes --}}
                                        <input type="hidden" id="sattr_input" value="{{ json_encode([
                                            'color' => $selectedColor ?? $defaultColor,
                                            'size' => $selectedSize ?? $defaultSize
                                        ]) }}">
                                    @endif


                                  

                                    <form method="post" action="#" class="product-form hidedropdown" enctype="multipart/form-data">
                                        
                                    <div class="tf-product-total-quantity p-2 on-mobile-view" style="background: #000000;">
                                            <div class="group-btn justify-content-center mb-0">
                                                <div class="wg-quantity">
                                                <button class="btn-quantity btn-decrease minus" type="button">-</button>
                                                <input type="text" name="quantity" value="1" class="product-form__input qty quantity-product">
                                                <button class="btn-quantity btn-increase plus" type="button">+</button>
                                            </div>
                                            </div>
                                    </div>
                                        
                                    <div class="tf-product-total-quantity p-2  on-mobile-view" style="background: #D8D8D8;">
                                        <div class="group-btn justify-content-between mb-0">
                                                <!--<div class="tf-product-total-quantity p-2 on-desktop-view">-->
                                                <!--    <div class="group-btn justify-content-center mb-0">-->
                                                <!--        <div class="wg-quantity">-->
                                                <!--            <button class="btn-quantity btn-decrease minus" type="button">-</button>-->
                                                <!--            <input type="text" name="quantity" value="1" class="product-form__input qty quantity-product">-->
                                                <!--            <button class="btn-quantity btn-increase plus" type="button">+</button>-->
                                                <!--        </div>-->
                                                <!--    </div>-->
                                                <!--</div>-->
                                                <div class="product-price">
                                                    <div class="display-sm price-new price-on-sale">USD {{ number_format($regularPrice, 2) }}</div>
                                                </div>
                                                <a href="javascript:void(0);" style="max-width: 180px;"
                                                    class="tf-btn animate-btn btn-add-to-cart product-form__cart-submit" data-variation_id="{{$sproduct['product_variant_id']}}" data-product-id="{{ $product->id }}">Add to cart</a>
                                            </div>
                                    </div>
                                    
                                    <div class="tf-product-total-quantity on-desktop-view">
                                        <div class="group-btn justify-content-between mb-0">
                                                <div class="d-flex">
                                                    <div class="tf-product-total-quantity p-2 me-3" style="background: #D8D8D8; border-radius: 12px">
                                                        <div class="group-btn justify-content-center mb-0">
                                                            <div class="wg-quantity">
                                                                <button class="btn-quantity btn-decrease minus" type="button">-</button>
                                                                <input type="text" name="quantity" value="1" class="product-form__input qty quantity-product">
                                                                <button class="btn-quantity btn-increase plus" type="button">+</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <a href="javascript:void(0);" style="max-width: 180px;"
                                                        class="tf-btn animate-btn btn-add-to-cart product-form__cart-submit" data-variation_id="{{$sproduct['product_variant_id']}}" data-product-id="{{ $product->id }}">Add to cart</a>
                                                </div>
                                                <div class="tf-product-extra-link" style="justify-content: center; flex: 1 1;">
                                                    @php
                                                        $userLoggedIn = auth()->check(); 
                                                        $userRole = $userLoggedIn ? auth()->user()->role : null;
                                                    @endphp
                                                    @if (isset($addedToWishlist) && $addedToWishlist == 1)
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
                                                   
                                                    <!-- <a href="#askQuestion" data-bs-toggle="modal" class="product-extra-icon link">
                                                        <i class="icon icon-ask"></i>Ask a question
                                                    </a> -->
                                                    <a href="#shareSocial" data-bs-toggle="modal" class="product-extra-icon link">
                                                        <i class="icon icon-share"></i>Share
                                                    </a>
                                                </div>
                                                
                                            </div>
                                    </div>
                                    <!--<ul class="tf-product-cate-sku text-md">-->
                                        
                                    <!--    <li class="item-cate-sku">-->
                                    <!--        <span class="label">Categories:</span>-->
                                    <!--        <span class="value">{{$categoryString}}</span>-->
                                    <!--    </li>-->
                                    <!--</ul>-->
                                    </form>
                                  
                                  
                                </div>
                                
                            </div>
                        </div>
                        <!-- /Product Info -->

                    </div>
                </div>
            </div>
            <div class="tf-sticky-btn-atc d-none">
                <div class="container">
                    <div class="tf-height-observer w-100 d-flex align-items-center">
                        <div class="tf-sticky-atc-product d-flex align-items-center">
                            <div class="tf-sticky-atc-img">
                                <img class="lazyload" data-src="{{ asset('') }}front_end/assets/images/products/fashion/thumbs/thumb-black2.jpg" alt=""
                                    src="{{ asset('') }}front_end/assets/images/products/fashion/thumbs/thumb-black2.jpg">
                            </div>
                            <div class="tf-sticky-atc-title fw-5 d-xl-block d-none">{{$product->product_name}}</div>
                        </div>
                        <div class="tf-sticky-atc-infos">
                            <form class="">
                                <div class="tf-sticky-atc-variant-price text-center tf-select">
                                    <select>
                                        <option selected="selected">Black / Small - $ 60.00</option>
                                        <option>Black / M - AED60.00</option>
                                        <option>Black / L - AED60.00</option>
                                        <option>Blue / S - AED60.00</option>
                                        <option>Blue / M - AED60.00</option>
                                        <option>Blue / L - AED60.00</option>
                                        <option>Blue / XL - AED60.00</option>
                                        <option>White / S - AED60.00</option>
                                        <option>White / M - AED60.00</option>
                                        <option>White / L - AED60.00</option>
                                    </select>
                                </div>
                                <div class="tf-sticky-atc-btns">
                                    <div class="tf-product-info-quantity">
                                        <div class="wg-quantity">
                                            <button class="btn-quantity minus-btn">-</button>
                                            <input class="quantity-product font-4" type="text" name="number" value="1">
                                            <button class="btn-quantity plus-btn">+</button>
                                        </div>
                                    </div>
                                    <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                        class="tf-btn animate-btn d-inline-flex justify-content-center">Add to cart</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Product Main -->
        <!-- Product Description -->
        <section class="flat-spacing pt-0">
            <div class="container">
                <div class="widget-accordion wd-product-descriptions">
                    <div class="accordion-title collapsed" data-bs-target="#description" data-bs-toggle="collapse"
                        aria-expanded="true" aria-controls="description" role="button">
                        <span>Product Details</span>
                        <span class="icon icon-arrow-down"></span>
                    </div>
                    <div id="description" class="collapse">
                        <div class="accordion-body widget-desc">
                            <div class="item">
                                <ul>
                                    @foreach($product_detailslist as $detail)
                                        <li>{{ $detail->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                           
                        </div>
                    </div>
                </div>
             
             
                <div class="widget-accordion wd-product-descriptions">
                    <div class="accordion-title collapsed" data-bs-target="#addInformation" data-bs-toggle="collapse"
                        aria-expanded="true" aria-controls="addInformation" role="button">
                        <span>Specification</span>
                        <span class="icon icon-arrow-down"></span>
                    </div>
                    <div id="addInformation" class="collapse">
                        <div class="accordion-body">
                            <table class="tb-info-product text-md">
                                <tbody>
                                    @foreach($product_specifications as $product_specification)
                                    <tr class="tb-attr-item">
                                        <th class="tb-attr-label">{{$product_specification->spec_title}}</th>
                                        <td class="tb-attr-value">
                                            <p>{{$product_specification->spec_descp}}</p>
                                        </td>
                                    </tr>
                                    @endforeach
                                
                                
                                
                               
                                  
                                 
                                  
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="widget-accordion wd-product-descriptions">
                    <div class="accordion-title collapsed" data-bs-target="#reviews" data-bs-toggle="collapse"
                        aria-expanded="true" aria-controls="reviews" role="button">
                        <span>Ratings</span>
                        <span class="icon icon-arrow-down"></span>
                    </div>
                    <div id="reviews" class="collapse">
                        <div class="accordion-body wd-customer-review">
                            <div class="review-heading">
                                <h6 class="title">Customer review</h6>
                                 <div class="box-rate-review">
                                    <div class="rating-summary">
                                        <ul class="list-star">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= round($product->average_rating))
                                                    <li><i class="icon icon-star"></i></li>
                                                @else
                                                    <li><i class="icon icon-star empty-color"></i></li>
                                                @endif
                                            @endfor
                                            <li><span class="count-star text-md">({{ $product->total_reviews }})</span></li>
                                        </ul>
                                        <span class="text-md rating-average">{{ $product->average_rating }}/5.0</span>
                                    </div>

                                    <div class="rating-breakdown">
                                        @foreach ([5,4,3,2,1] as $star)
                                            @php
                                                $count = $product->ratings[$star] ?? 0;
                                                $percentage = $product->total_reviews > 0 
                                                                ? ($count / $product->total_reviews) * 100 
                                                                : 0;
                                            @endphp
                                            <div class="rating-breakdown-item">
                                                <div class="rating-score">
                                                    {{ $star }} <i class="icon icon-star"></i>
                                                </div>
                                                <div class="rating-bar">
                                                    <div class="value" style="width: {{ $percentage }}%;"></div>
                                                </div>
                                                <span class="rating-count">{{ $count }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @guest
                                <a href="#login" data-bs-toggle="modal" class="tf-btn btn-dark2 animate-btn">Write a review</a>

                                @else
                                    <a href="#form-review" class="tf-btn btn-dark2 animate-btn">Write a review</a>
                                @endguest

                                
                            </div>
                            <div class="review-section">
                                <ul class="review-list">
                                    @foreach($reviews as $review)
                                    <li class="review-item">
                                        <!-- <div class="review-avt"><img src="{{ asset('') }}front_end/assets/images/avatar/blog-author-1.jpg" alt="avt">
                                        </div> -->
                                        <div class="review-content">
                                            <div class="review-info">
                                                <div class="review-meta">
                                                    <span class="review-author fw-medium text-md">{{ $review->name }}</span>
                                                    <span class="review-date text-sm">{{ \Carbon\Carbon::parse($review->created_at)->format('M d, Y') }}</span>
                                                </div>
                                                <!-- <div class="list-star star-4">
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                </div> -->
                                                <div class="list-star">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="icon icon-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                                    @endfor
                                                </div>

                                            </div>
                                            <p class="text text-sm text-main-4">{{ $review->comment }}</p>
                                        </div>
                                    </li>
                                     @endforeach
                                </ul>
                                @php
                                    $userLoggedIn = auth()->check(); 
                                    $userRole = $userLoggedIn ? auth()->user()->role : null;
                                @endphp
                                @if($userLoggedIn && $userRole == 2)
                                <form id="form-review" action="#" class="form-review">
                                    <h6 class="title">Write a review</h6>
                                    <p class="note text-md text-main-4">Your email address will not be
                                        published. Required fields are marked *</p>
                                    <div class="box-rating">
                                        <span class="text-md">Your rating *</span>
                                        <!-- <div class="list-rating-check">
                                            <input type="radio" id="star5" name="rate" value="5" />
                                            <label for="star5" title="text"></label>
                                            <input type="radio" id="star4" name="rate" value="4" />
                                            <label for="star4" title="text"></label>
                                            <input type="radio" id="star3" name="rate" value="3" />
                                            <label for="star3" title="text"></label>
                                            <input type="radio" id="star2" name="rate" value="2" />
                                            <label for="star2" title="text"></label>
                                            <input type="radio" id="star1" name="rate" value="1" />
                                            <label for="star1" title="text"></label>
                                        </div> -->
                                        <!--<div class="my-rating1 justify-content-center" data-rating="0"></div>-->
                                        <div class="my-rating1" data-rating="0"></div>
                                    </div>
                                    <input type="hidden" id="rating" name="rating" value="0">
                                    <input type="hidden" id="product_id" name="product_id" value="{{$id}}">
                                    <input type="hidden" id="type" name="type" value="1">
                                    <input type="hidden" id="product_variant_id" name="product_variant_id" value="{{$product->product_variation_type}}">
                                    <div class="group-2-ip">
                                        <input type="text" id="nickname" type="text" name="name" value="{{ Auth::check() ? Auth::user()->name : '' }}" placeholder="Enter Name" required>
                                        <input type="email" id="email" type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}" placeholder="Enter Name" required>
                                    </div>
                                    <textarea id="message" name="message" rows="5" placeholder="Write your comments here"></textarea>
                                    
                                    <button type="submit" class="tf-btn animate-btn">Submit</button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Product Description -->
        <!-- People Also Bought -->
        <section>
            <div class="container">
                <div class="flat-title wow fadeInUp">
                    <h4 class="title">Similar Products</h4>
                </div>
                <div class="fl-control-sw2 wrap-pos-nav sw-over-product wow fadeInUp">
                    <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-swiper='{
                        "slidesPerView": 2,
                        "spaceBetween": 12,
                        "speed": 800,
                        "observer": true,
                        "observeParents": true,
                        "slidesPerGroup": 2,
                        "navigation": {
                            "clickable": true,
                            "nextEl": ".nav-next-bought",
                            "prevEl": ".nav-prev-bought"
                        },
                        "pagination": { "el": ".sw-pagination-bought", "clickable": true },
                        "breakpoints": {
                        "768": { "slidesPerView": 3, "spaceBetween": 12, "slidesPerGroup": 3 },
                        "1200": { "slidesPerView": 4, "spaceBetween": 24, "slidesPerGroup": 4}
                        }
                    }'>
                        <div class="swiper-wrapper">

                             @foreach($relatedProducts as $product)
                            <div class="swiper-slide">
                                <div class="card-product card-product-size style-2">
                                    <div class="card-product-wrapper">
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
                                                <a href="javascript:void(0);" data-product-id="{{$product->id}}" class="btn-addto-cart hover-tooltip box-icon">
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
                                                            data-bs-toggle="offcanvas"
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
                                                    <span class="price-new">${{ number_format($product->regular_price, 2) }}</span>
                                                    <span class="price-old">${{ number_format($product->sale_price, 2) }}</span>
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
                                                <img class="lazyload" data-src="images/products/fashion/product-5.jpg" src="images/products/fashion/product-5.jpg" alt="image-product" />
                                            </li>
                                            <li class="list-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Black</span>
                                                <span class="swatch-value bg-dark"></span>
                                                <img class="lazyload" data-src="images/products/fashion/product-9.jpg" src="images/products/fashion/product-9.jpg" alt="image-product" />
                                            </li>
                                            <li class="list-color-item color-swatch hover-tooltip tooltip-bot line">
                                                <span class="tooltip color-filter">White</span>
                                                <span class="swatch-value bg-white"></span>
                                                <img class="lazyload" data-src="images/products/fashion/product-4.jpg" src="images/products/fashion/product-4.jpg" alt="image-product" />
                                            </li>
                                        </ul> -->
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            <!-- item 2 -->
                           
                         

                        </div>
                        <div class="d-flex d-xl-none sw-dot-default sw-pagination-bought justify-content-center"></div>
                    </div>
                    <div class="d-none d-xl-flex swiper-button-next nav-swiper nav-next-bought"></div>
                    <div class="d-none d-xl-flex swiper-button-prev nav-swiper nav-prev-bought"></div>
                </div>
            </div>
        </section>
        <!-- People Also Bought -->
          
@endsection  

@section('script')
<script src="{{ asset('') }}front_end/assets/js/zoom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
$(document).ready(function () {

    // Color button click
    $(document).on('click', '.color-name-button', function () {
        const colorVal = $(this).data('value');
        window.location.href = window.location.origin + window.location.pathname + '?color=' + colorVal;
    });

    // Size button click
    $(document).on('click', '.size-name-button', function () {
        const sizeVal = $(this).data('value');
        window.location.href = window.location.origin + window.location.pathname + '?size=' + sizeVal;
    });

});

$(document).on('click', '.product-form__cart-submit', function (e) {
    e.preventDefault();

    // const product_id = $(this).data('product-id'); // Get product ID from data attribute
    // const quantity = parseInt($('.product-form__input.qty').val()) || 1; // Fetch quantity input value or default to 1
    //  const variation_id = $(this).data('variation_id');
    const product_id = $(this).data('product-id');
    const variation_id = $(this).data('variation_id');
    const quantity = parseInt($('.product-form__input.qty').val()) || 1;
    const fileInput = document.getElementById('customer_file'); // Ensure your form has this file input
    const note = $('#customer_notes').val(); // Add a textarea or input for notes

    let formData = new FormData();
    formData.append('product_id', product_id);
    formData.append('quantity', quantity);
    formData.append('variation_id', variation_id);
   

    $.ajax({
        url: "{{ route('addtocart') }}", // Adjust the route name if necessary
        method: "POST",
        contentType: false,  
        processData: false,  
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token from meta tag
        },
        // data: {
        //     product_id: product_id,
        //     quantity: quantity,
        //     variation_id:variation_id
        // },
        data: formData,
        success: function (response) {
            if (response.status == 1) {

                var myCart = document.getElementById('shoppingCart');
                var bsOffcanvas = new bootstrap.Offcanvas(myCart);
                bsOffcanvas.show();
                
                // Update popup content dynamically
                // $('#pro-addtocart-popup .pro-name').text(response.data.name);
                // $('#pro-addtocart-popup .pro-img img').attr('src', response.data.image);
                // $('#pro-addtocart-popup .pro-img img').attr('data-src', response.data.image);
                // $('#pro-addtocart-popup .qty-total').text(`${response.data.quantity} X AED ${response.data.price}`);
                // $('#pro-addtocart-popup .price').text(`AED ${response.data.total}`);
                fetchCartData(); // Update cart data dynamically

              //  if (!$.magnificPopup.instance) {
                 //   $('#pro-addtocart-popup').magnificPopup({
                 //       type: 'inline',
                 //       midClick: true,
                 //       mainClass: 'mfp-zoom-in',
                 //       removalDelay: 400
                 //   }).magnificPopup('open'); // Open the popup directly
               // } else {
                //    $.magnificPopup.open({
                //        items: { src: '#pro-addtocart-popup' },
                 //       type: 'inline',
                 //       mainClass: 'mfp-zoom-in',
                 //       removalDelay: 400
                 //   });
                //}
            } else {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            }
        },
        error: function (xhr) {
            alert("Something went wrong. Please try again.");
        }
    });
});

$(document).ready(function () {
    const pageUrl = encodeURIComponent(window.location.href);
    const pageTitle = encodeURIComponent(document.title);

    // Update social links dynamically
    $('.share-facebook').attr('href', `https://www.facebook.com/sharer/sharer.php?u=${pageUrl}`);
    $('.share-twitter').attr('href', `https://twitter.com/intent/tweet?url=${pageUrl}&text=${pageTitle}`);
    $('.share-pinterest').attr('href', `https://pinterest.com/pin/create/button/?url=${pageUrl}&description=${pageTitle}`);
    $('.share-linkedin').attr('href', `https://www.linkedin.com/shareArticle?mini=true&url=${pageUrl}&title=${pageTitle}`);
    $('.share-email').attr('href', `mailto:?subject=${pageTitle}&body=${pageUrl}`);

    // Copy URL to clipboard
    $('#btn-coppy-text').on('click', function () {
        const copyText = $('#coppyText').text();
        navigator.clipboard.writeText(copyText).then(() => {
           // alert('Link copied to clipboard!');
             Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "Link copied to clipboard!",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        }).catch(() => {
            //alert('Failed to copy the link.');
             Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "Failed to copy the link.",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        });
    });
});


Fancybox.bind('[data-fancybox="gallery"]', {
  Thumbs: {
    autoStart: true,
  },
  Toolbar: {
    display: {
      left: [],
      middle: [],
      right: ['zoom', 'slideshow', 'fullscreen', 'download', 'close'],
    },
  },
});

</script>





@endsection