  <!-- Top Picks -->
  @if($section['type'] === 'product_section' && count($section['data']))
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-xl-12 mt_40">
                        <div class="flat-title wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                                <h4 class="title">{{ $section['title'] }}</h4>
                                                <p class="desc text-main text-md">{{ $section['heading'] }}
                                                </p>
                                    </div>
                        <div class="tab-content bestSellers-section">
                                        <div class="tab-pane fade active show" id="smartPhone" role="tabpanel">
                                            <div class="tf-grid-layout tf-col-2 lg-col-3 xl-col-4">
                                                <!-- item 1 -->
                                                     @php
                                                        // Background colors picked from your static HTML examples
                                                        $bgColors = ['#ffefef', '#e9e6c4', '#f1f1f1', '#ffe5e8', '#f1f1f1'];
                                                        $colorCount = count($bgColors);
                                                    @endphp
                                                    @foreach($section['data'] as $index => $product) 
                                                <div class="card-product style-2 style-border-2 border-type-4">
                                                    <div class="card-product-wrapper asp-ratio-0" style="background-color: {{ $bgColors[$index % $colorCount] }}; border: 0 !important;">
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
                                                        <ul class="list-product-btn">
                                                            <li>
                                                                 <a href="javascript:void(0);" data-product-id="{{$product->id}}"
                                                                    class="btn-addto-cart hover-tooltip box-icon">
                                                                    <span class="icon icon-cart2"></span>
                                                                    <span class="tooltip">Quick Add</span>
                                                                </a>
                                                            </li>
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
                                                    </div>
                                                    <div class="card-product-info text-center">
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
                                                    </div>
                                                </div>
                                                @endforeach
                                             
                                               
                                             
                                            </div>
                                        </div>
                                    </div>
                    </div>
                </div>
            </div>
        </section>
        
        @endif
        <!-- /Top Picks -->