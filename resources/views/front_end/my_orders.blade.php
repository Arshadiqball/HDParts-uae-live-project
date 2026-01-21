@extends('front_end.template.layout')
@section('content')
 
<!-- Title Page -->
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">My Orders</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="index.php">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">My Orders</div>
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
                                
                                class="text-sm link logout-confirm fw-medium my-account-nav-item">
                                    Log Out
                                </a>
                               
                            </li>
                        </ul>
                    </div>
                    <div class="my-acount-content account-orders">
                        <div class="account-orders-wrap">
                            <h5 class="title">
                                Order History
                            </h5>
                            <div class="wrap-account-order">
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="text-md fw-medium">Order ID</th>
                                            <th class="text-md fw-medium">Date</th>
                                            <th class="text-md fw-medium">Status</th>
                                            <th class="text-md fw-medium">Total</th>
                                            <th class="text-md fw-medium">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody >
                                        @forelse($orders as $order)
                                        <tr class="tf-order-item">
                                            <td class="text-md">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="text-md">
                                                {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}
                                            </td>
                                            <td class="text-md text-on-the-way">
                                                {{ order_status($order->status) }}
                                            </td>
                                            <td class="text-md">
                                                USD {{$order->grand_total}}
                                            </td>
                                            <td>
                                                <a href="{{url('/order_details/')}}/{{ $order->order_id}}" class="view-detail">Detail</a>
                                            </td>
                                        </tr>
                                         @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-md">
                                                    No orders found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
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
        
@endsection 

