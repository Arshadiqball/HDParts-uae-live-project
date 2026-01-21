@extends('front_end.template.layout')
@section('content')
 
<!-- Title Page -->
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">Account Details</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="index.php">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">Account Details</div>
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
                                <a href=""
                                
                                class="text-sm link logout-confirm link fw-medium my-account-nav-item">
                                    Log Out
                                </a>
                               
                            </li>
                        </ul>
                    </div>
                    <div class="my-acount-content account-dashboard">
                       <form action="#" method="POST" class="change-phone-edit-account">
                            @csrf
                            <h6 class="display-xs title-form">Change Number</h6>
                            
                                <div class="cols">
                                       
                                        
                                         <fieldset>
                                          
                                            <select name="dial_code" id="dial_code" required>
                                                <option value="">Select Dial Code</option>
                                                @foreach ($countries as $cnt)
                                                    <option value="{{ $cnt->dial_code }}" {{ $user->dial_code == $cnt->dial_code ? 'selected' : '' }}>{{ $cnt->dial_code }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-dial_code"></div>
                                        </fieldset>
                                        <fieldset>
                                            
                                            <input type="text" name="phone" id="phone" placeholder="Phone" value="{{ $user->phone }}" required oninput="this.value = this.value.replace(/\D/g, '').slice(0,10)" pattern="\d{9,10}">
                                            <div class="text-danger" id="error-phone"></div>
                                        </fieldset>
                                    </div>

                            <button type="submit" class="tf-btn animate-btn mt-4">Save Changes</button>
                        </form>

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

