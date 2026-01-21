@extends('front_end.template.layout')
@section('content')
 
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">My Account</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="index.php">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">My Account</div>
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

                <!-- Section-acount -->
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
                    <div class="my-acount-content account-dashboard">
                        <div class="box-account-title">
                            <div class="img-text-box">
                                <img src="{{ $user->user_image ? $user->user_image : asset('front_end/assets/images/section/about-2.jpg') }}" 
                                    alt="User Image" 
                                    class="img-box img-fluid" />
                                <div class="text-box">
                                    <p class="hello-name display-sm fw-medium">
                                        Hello {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}!
                                        <span>(not <span class="name">{{ Auth::user()->first_name }}</span>?</span>
                                        <a href="{{ route('logoutuser') }}" class="text-decoration-underline logout-confirm link">Log Out</a>
                                        <span>)</span>
                                    </p>
                                    <p class="notice text-sm mt-2">
                                Today is a great day to check your account page. You can check <a
                                    href="{{ route('myOrders') }}" class="text-primary text-decoration-underline">your
                                    last orders</a> or
                                have a look to <a href="{{ route('myWishlist') }}"
                                    class="text-primary text-decoration-underline">your
                                    wishlist</a> . Or maybe you can start to shop
                              
                            </p>
                                </div>
                            </div>
                            
                            
                        </div>
                        <div class="content-account">
                            <ul class="box-check-list flex-sm-nowrap">
                                <li>
                                    <a href="{{ route('myOrders') }}" class="box-check text-center">
                                        <div class="icon">
                                            <i class="icon-order"></i>
                                            <span class="count-number text-sm text-white fw-medium">{{$totalOrdersCount}}</span>
                                        </div>
                                        <div class="text">
                                            <div class=" link name-type text-xl fw-medium">Orders</div>
                                            <p class="sub-type text-sm">Check the history of all your orders
                                            </p>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('myWishlist') }}" class="box-check text-center">
                                        <div class="icon">
                                            <i class="icon-heart"></i>
                                            <span class="count-number text-sm text-white fw-medium">{{$totalWishlistCount}}</span>
                                        </div>
                                        <div class="text">
                                            <div class="link name-type text-xl fw-medium">Wishlist</div>
                                            <p class="sub-type text-sm">Check your wishlist</p>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                            <!-- <div class="banner-account">
                                <div class="image">
                                    <img src="images/banner/account-1.jpg" data-src="images/banner/account-1.jpg" alt=""
                                        class="lazyload">
                                </div>
                                <div class="banner-content-right">
                                    <div class="banner-title">
                                        <p class="display-md fw-medium">
                                            Free Shipping
                                        </p>
                                        <p class="text-md">
                                            for all orders over $300.00
                                        </p>
                                    </div>
                                    <div class="banner-btn">
                                        <a href="shop-default.php" class="tf-btn animate-btn">
                                            Shop Now
                                        </a>
                                    </div>
                                </div>
                            </div> -->
                            <!-- <div class="banner-account banner-acc-countdown bg-linear d-flex align-items-center">
                                <div class="banner-content-left">
                                    <div class="banner-title">
                                        <p class="sub text-md fw-medium">
                                            SUMMER SALE
                                        </p>
                                        <p class="display-xl fw-medium">
                                            50% OFF
                                        </p>
                                        <p class="sub text-md fw-medium">
                                            WITH PROMOTE CODE: 12D34E
                                        </p>
                                    </div>
                                    <div class="banner-btn">
                                        <a href="shop-default.php" class="tf-btn btn-white animate-btn animate-dark">
                                            Shop Now
                                        </a>
                                    </div>
                                </div>
                                <div class="banner-countdown">
                                    <div class="wg-countdown-2">
                                        <span class="js-countdown" data-timer="46556"
                                            data-labels="Days,Hours,Mins,Secs"></span>
                                    </div>
                                </div>
                            </div> -->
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

