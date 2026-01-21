@extends('front_end.template.layout')
@section('content')
 
<!-- Title Page -->
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">My Wishlist</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">My Wishlist</div>
            </div>
        </div>
    </div>
</section>
<!-- /Title Page -->

<!-- Main Content -->
<div class="flat-spacing-13">
    <div class="container-7">
        <!-- sidebar-account -->
        <div class="btn-sidebar-mb d-lg-none">
            <button data-bs-toggle="offcanvas" data-bs-target="#mbAccount">
                <i class="icon icon-sidebar"></i>
            </button>
        </div>
        <!-- /sidebar-account -->

        <!-- Section-account -->
        <div class="main-content-account">
            <div class="sidebar-account-wrap sidebar-content-wrap sticky-top d-lg-block d-none">
                <ul class="my-account-nav">
                    <li>
                        <a href="{{ route('userdashboard') }}"
                           class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('userdashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('myOrders') }}"
                           class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('myOrders') ? 'active' : '' }}">
                            My Orders
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('myWishlist') }}"
                           class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('myWishlist') ? 'active' : '' }}">
                            My Wishlist
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('myAddresses') }}"
                           class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('myAddresses') ? 'active' : '' }}">
                            Addresses
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('accountDetails') }}"
                           class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('accountDetails') ? 'active' : '' }}">
                            Account Details
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('changenumber') }}"
                        class="text-sm link fw-medium my-account-nav-item {{ request()->routeIs('changenumber') ? 'active' : '' }}">
                            Change Number
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('logoutuser') }}"
                           class="text-sm logout-confirm link fw-medium my-account-nav-item">
                            Log Out
                        </a>
                    </li>
                </ul>
            </div>
            <div class="my-acount-content account-orders">
                <div class="account-orders-wrap">
                    <div class="row">
                        @php
                            $uniqueProducts = collect();
                        @endphp

                        @forelse($wishlists as $item)
                            @if(!$uniqueProducts->contains('product_id', $item->product_id))
                                @php $uniqueProducts->push($item); @endphp
                                <div class="col-lg-4 grid col-md-6 col-12 card-product style-wishlist style-3 mb-4">
                                    <i class="icon icon-close remove" onclick="removeFromWishlistdashboard(this, {{ $item->product_id }})"></i>
                                    <div class="card-product-wrapper" style="background-color: #f1f1f1;">
                                        @php
                                            $images = explode(',', $item->image); 
                                            $firstImage = $images[0]; 
                                        @endphp
                                        <a href="{{ route('productdetails', ['id' => $item->product_id]) }}" class="product-img">
                                            <img class="img-product lazyload"
                                                 data-src="{{ get_uploaded_image_url($firstImage,'product_image_upload_dir') }}"
                                                 src="{{ get_uploaded_image_url($firstImage,'product_image_upload_dir') }}"
                                                 alt="image-product" />
                                            <img class="img-hover lazyload"
                                                 data-src="{{ get_uploaded_image_url($firstImage,'product_image_upload_dir') }}"
                                                 src="{{ get_uploaded_image_url($firstImage,'product_image_upload_dir') }}"
                                                 alt="image-product" />
                                        </a>
                                        <ul class="list-product-btn">
                                            <li>
                                                <a href="javascript:void(0);" data-product-id="{{ $item->product_id }}"
                                                   class="btn-addto-cart box-icon hover-tooltip">
                                                    <span class="icon icon-cart2"></span>
                                                    <span class="tooltip">Add to Cart</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-product-info">
                                        <a href="{{ route('productdetails', ['id' => $item->product_id]) }}"
                                           class="name-product link fw-medium text-md">{{ $item->product_name }}</a>
                                        <p class="price-wrap fw-medium">
                                            @if($item->sale_price < $item->regular_price)
                                                <span class="price-new">${{ number_format($item->sale_price, 2) }}</span>
                                                <span class="price-old">${{ number_format($item->regular_price, 2) }}</span>
                                            @else
                                                <span>AED{{ number_format($item->regular_price, 2) }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="col-12 text-center">
                                <p class="fw-medium text-muted">No products found in your wishlist.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Custom Pagination --}}
                    @if ($wishlists->lastPage() > 1)
                        <ul class="wg-pagination">
                            {{-- Previous Page --}}
                            @if ($wishlists->onFirstPage())
                                <li><div class="pagination-item disabled"><i class="icon-arr-left2"></i></div></li>
                            @else
                                <li>
                                    <a href="{{ $wishlists->previousPageUrl() }}" class="pagination-item">
                                        <i class="icon-arr-left2"></i>
                                    </a>
                                </li>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach ($wishlists->getUrlRange(1, $wishlists->lastPage()) as $page => $url)
                                @if ($page == $wishlists->currentPage())
                                    <li class="active"><div class="pagination-item">{{ $page }}</div></li>
                                @else
                                    <li><a href="{{ $url }}" class="pagination-item">{{ $page }}</a></li>
                                @endif
                            @endforeach

                            {{-- Next Page --}}
                            @if ($wishlists->hasMorePages())
                                <li>
                                    <a href="{{ $wishlists->nextPageUrl() }}" class="pagination-item">
                                        <i class="icon-arr-right2"></i>
                                    </a>
                                </li>
                            @else
                                <li><div class="pagination-item disabled"><i class="icon-arr-right2"></i></div></li>
                            @endif
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <!-- /Account -->
    </div>
</div>
<!-- /Main Content -->

<!-- sidebar account-->
<div class="offcanvas offcanvas-start canvas-filter canvas-sidebar canvas-sidebar-account" id="mbAccount">
    <div class="canvas-wrapper">
        <div class="canvas-header">
            <span class="title">My Account</span>
            <button class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="canvas-body">
            <div class="sidebar-account-wrap sidebar-mobile-append"></div>
        </div>
    </div>
</div>
<!-- End sidebar account -->
@endsection
