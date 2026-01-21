@extends('front_end.template.layout')
@section('content')
  
<!-- Title Page -->
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">{{$categorydetail->name}}</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">{{$categorydetail->name}}</div>
            </div>
        </div>
    </div>
</section>
<!-- /Title Page -->

<!-- Section Product -->
<section class="flat-spacing-24">
    <div class="container">
        <div class="tf-shop-control">
            <form id="sortForm" method="GET" action="{{ route('categoryproducts', ['id' => $categoryId]) }}" style="display:none;">
                <input type="hidden" name="SortBy" id="SortByInput" value="{{ request('SortBy', 'title-ascending') }}">
            </form>

            <div class="tf-group-filter">
                <a href="#filterShop" data-bs-toggle="offcanvas" aria-controls="filterShop" class="tf-btn-filter">
                    <span class="icon icon-filter"></span><span class="text">Filter</span>
                </a>

                <div class="tf-dropdown-sort" data-bs-toggle="dropdown">
                    <div class="btn-select">
                        <span class="text-sort-value">
                            @php
                                $labels = [
                                 
                                    'title-ascending' => 'Alphabetically, A-Z',
                                    'title-descending' => 'Alphabetically, Z-A',
                                    'price-ascending' => 'Price, low to high',
                                    'price-descending' => 'Price, high to low',
                                    'created-ascending' => 'Date, old to new',
                                    'created-descending' => 'Date, new to old',
                                ];
                            @endphp
                            {{ $labels[request('SortBy', 'title-ascending')] ?? 'Alphabetically, A-Z' }}
                        </span>
                        <span class="icon icon-arr-down"></span>
                    </div>

                    <div class="dropdown-menu">
                        <!-- <div class="select-item {{ request('SortBy') == 'featured' ? 'active' : '' }}" data-sort-value="featured">
                            <span class="text-value-item">Featured</span>
                        </div> -->
                        <div class="select-item {{ request('SortBy') == 'title-ascending' ? 'active' : '' }}" data-sort-value="title-ascending">
                            <span class="text-value-item">Alphabetically, A-Z</span>
                        </div>
                        <div class="select-item {{ request('SortBy') == 'title-descending' ? 'active' : '' }}" data-sort-value="title-descending">
                            <span class="text-value-item">Alphabetically, Z-A</span>
                        </div>
                        <div class="select-item {{ request('SortBy') == 'price-ascending' ? 'active' : '' }}" data-sort-value="price-ascending">
                            <span class="text-value-item">Price, low to high</span>
                        </div>
                        <div class="select-item {{ request('SortBy') == 'price-descending' ? 'active' : '' }}" data-sort-value="price-descending">
                            <span class="text-value-item">Price, high to low</span>
                        </div>
                        <div class="select-item {{ request('SortBy') == 'created-ascending' ? 'active' : '' }}" data-sort-value="created-ascending">
                            <span class="text-value-item">Date, old to new</span>
                        </div>
                        <div class="select-item {{ request('SortBy') == 'created-descending' ? 'active' : '' }}" data-sort-value="created-descending">
                            <span class="text-value-item">Date, new to old</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="wrapper-control-shop">
            <div class="meta-filter-shop">
                <div id="product-count-grid" class="count-text"></div>
                <div id="applied-filters"></div>
                <button id="remove-all" class="remove-all-filters" style="display: none;"><i class="icon icon-close"></i> Clear all filter</button>
            </div>
           
            <div class="wrapper-shop row" id="gridLayout">
            <!-- <div class="wrapper-shop tf-grid-layout tf-col-4" id="gridLayout"> -->
                <!-- Card Product 1 -->
                  @if($products->isEmpty())
                <div id="no-products-found" style="display: none; text-align: center; margin-top: 20px;">
                        <p>No products found matching your filters.</p>
                </div>
                @else
                 @php
                    // Background colors picked from your static HTML examples
                    $bgColors = ['#ffefef', '#e9e6c4', '#f1f1f1', '#ffe5e8', '#f1f1f1'];
                    $colorCount = count($bgColors);
                @endphp
                @foreach($products as  $index =>  $product)
                 
                <div class="col-xl-3 col-lg-4 grid col-md-6 col-12 card-product" data-created="2025-07-25" data-rating="4.7" data-relevance="10" data-category="Clothing" data-specialoffer="Yes">
                    <div class="card-product-wrapper" style="background-color: {{ $bgColors[$index % $colorCount] }};">
                         @php
                            $images = explode(',', $product->image); 
                            $firstImage = $images[0]; 
                        @endphp
                        <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="product-img">
                            <img class="img-product lazyload" data-src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}" src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}" alt="image-product" />
                            <img class="img-hover lazyload" data-src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}" src="{{get_uploaded_image_url($firstImage,'product_image_upload_dir')}}" alt="image-product" />
                        </a>
                         @if($product->sale_price < $product->regular_price)
                        @php
                            $discount = (($product->regular_price - $product->sale_price) / $product->regular_price) * 100;
                        @endphp
                        <div class="on-sale-wrap"><span class="on-sale-item">{{ round($discount) }}% Off</span></div>
                        @endif

                        <!-- <ul class="size-box">
                            <li class="size-item text-xs text-white">XS</li>
                            <li class="size-item text-xs text-white">S</li>
                            <li class="size-item text-xs text-white">M</li>
                            <li class="size-item text-xs text-white">L</li>
                            <li class="size-item text-xs text-white">XL</li>
                            <li class="size-item text-xs text-white">2XL</li>
                        </ul> -->
                        <ul class="list-product-btn">
                            <li>
                                <a href="javascript:void(0);" data-product-id="{{$product->id}}" class="btn-addto-cart hover-tooltip tooltip-left box-icon">
                                    <span class="icon icon-cart2"></span>
                                    <span class="tooltip">Add to Cart</span>
                                </a>
                            </li>
                            <!-- <li class="wishlist">
                                <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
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
                    </div>
                    <div class="card-product-info">
                        <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="name-product link fw-medium text-md brand-nam">{{ $product->product_name }}</a>
                        <p class="price-wrap fw-bold">
                             @if($product->sale_price < $product->regular_price)
                                <span class="price-new">USD {{ number_format($product->sale_price, 2) }}</span>
                                <span class="price-old">USD {{ number_format($product->regular_price, 2) }}</span>
                            @else
                                <span>USD {{ number_format($product->regular_price, 2) }}</span>
                            @endif
                        </p>
                        <a href="{{ route('productdetails', ['id' => $product->id]) }}" class="name-product link text-md">{{ $product->extra_info_title }}</a>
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
                        <!--<ul class="list-product-btn">-->
                        <!--    <li>-->
                        <!--        <a href="#shoppingCart" data-bs-toggle="offcanvas" class="hover-tooltip tooltip-left box-icon">-->
                        <!--            <span class="icon icon-cart2"></span>-->
                        <!--            <span class="tooltip">Add to Cart</span>-->
                        <!--        </a>-->
                        <!--    </li>-->
                        <!--    <li class="wishlist">-->
                        <!--        <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">-->
                        <!--            <span class="icon icon-heart2"></span>-->
                        <!--            <span class="tooltip">Add to Wishlist</span>-->
                        <!--        </a>-->
                        <!--    </li>-->
                        <!--</ul>-->
                    </div>
                </div>
                @endforeach
                @endif  
             
               

                <!-- Pagination -->
               @if(!$products->isEmpty())
                    <ul class="wg-pagination">
                        {{-- Previous Page Link --}}
                        @if ($products->onFirstPage())
                            <li>
                                <span class="pagination-item disabled"><i class="icon-arr-left2"></i></span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $products->previousPageUrl() }}" class="pagination-item"><i class="icon-arr-left2"></i></a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            <li class="{{ $page == $products->currentPage() ? 'active' : '' }}">
                                @if ($page == $products->currentPage())
                                    <div class="pagination-item">{{ $page }}</div>
                                @else
                                    <a href="{{ $url }}" class="pagination-item">{{ $page }}</a>
                                @endif
                            </li>
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($products->hasMorePages())
                            <li>
                                <a href="{{ $products->nextPageUrl() }}" class="pagination-item"><i class="icon-arr-right2"></i></a>
                            </li>
                        @else
                            <li>
                                <span class="pagination-item disabled"><i class="icon-arr-right2"></i></span>
                            </li>
                        @endif
                    </ul>
                @endif

                
            </div>

            
        </div>
        
    </div>
</section>


  <!-- Filter Shop -->
  <div class="offcanvas offcanvas-start canvas-sidebar canvas-filter" id="filterShop">
    <div class="canvas-wrapper">
        <div class="canvas-header">
            <span class="title">Filter</span>
            <button class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="canvas-body">

            {{-- Categories --}}
            <div class="widget-facet">
                <div class="facet-title text-xl fw-medium" data-bs-target="#category" role="button"
                    data-bs-toggle="collapse" aria-expanded="true" aria-controls="category">
                    <span>Categories</span>
                    <span class="icon icon-arrow-up"></span>
                </div>
                <div id="category" class="collapse show">
                    <ul class="collapse-body filter-group-check current-scrollbar">
                        @foreach($categoriesHierarchy as $parentId => $parentData)
                            <li class="list-item">
                                <input type="radio" name="category" class="tf-check"
                                       id="cat{{ $parentData['category']->id }}"
                                       data-id="{{ $parentData['category']->id }}"
                                       {{ $categoryId == $parentData['category']->id ? 'checked' : '' }}>
                                <label for="cat{{ $parentData['category']->id }}" class="label">
                                    <span>{{ $parentData['category']->name }}</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Price --}}
            <div class="widget-facet">
                <div class="facet-title text-xl fw-medium" data-bs-target="#price" role="button"
                    data-bs-toggle="collapse" aria-expanded="true" aria-controls="price">
                    <span>Price</span>
                    <span class="icon icon-arrow-up"></span>
                </div>
                <div id="price" class="collapse show">
                    <div class="collapse-body widget-price filter-price">
                        <span class="reset-price" id="reset-price">Reset</span>
                        @php
                            $startPrice = request()->get('start_price', 0);
                            $endPrice   = request()->get('end_price', $productmaxPrice);
                        @endphp
                        <div class="price-val-range" id="price-value-range" data-min="{{ $startPrice }}" data-max="{{ $endPrice }}" data-min="{{ $startPrice }}" data-max="{{ $endPrice }}"></div>
                        <div class="box-value-price">
                            <span class="text-sm">Price:</span>
                            <div class="price-box">
                                <div class="price-val" id="price-min-value" data-min="{{ $startPrice }}" data-max="{{ $endPrice }}" data-currency="$">{{ $startPrice }}</div>
                                <span>-</span>
                                <div class="price-val" id="price-max-value" data-min="{{ $startPrice }}" data-max="{{ $endPrice }}" data-currency="$">{{ $endPrice }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Reset Button --}}
            <button class="tf-btn btn-primary w-100 animate-btn" id="reset-filter">Reset Filter</button>

        </div>
    </div>
</div>

    <!-- /Filter Shop -->
<!-- /Section Product -->
@endsection   
@section('script')

@endsection