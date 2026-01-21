@extends('front_end.template.layout')
@section('content')
 
<!-- Title Page -->
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">Addresses</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="index.php">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">Addresses</div>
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
                    <div class="my-acount-content account-address">
                        <h6 class="title-account">Your addresses ({{ count($addresses) }})</h6>

                        <div class="widget-inner-address">
                            <button class="tf-btn btn-add-address animate-btn" data-bs-toggle="collapse" data-bs-target="#shipping">
                                Add new address
                            </button>

                            <!-- Address Form -->
                            <div id="shipping" class="accordion-collapse collapse">
                                <form id="address-form" class="wd-form-address form-default show-form-address">
                                    @csrf
                                    <input type="hidden" name="address_id" id="address_id">

                                     <div class="cols">
                                        <fieldset>
                                            <label>Location</label>
                                            <input type="text" name="land_mark" id="land_mark">
                                             <input type="hidden" name="latitude" id="latitude">
                                             <input type="hidden" name="longitude" id="longitude">
                                            <div class="text-danger" id="error-land_mark"></div>
                                        </fieldset>
                                    </div>
                                     <div class="cols">
                                        <fieldset>
                                            <label>Country</label>
                                            <select name="country_id" id="country_id" required>
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $cnt)
                                                    <option value="{{ $cnt->id }}">{{ $cnt->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-country_id"></div>
                                        </fieldset>
                                        
                                        <fieldset>
                                            <label>City</label>
                                            <select name="city_id" id="city_id" required>
                                                <option value="">Select City</option>
                                                @foreach ($cities as $ct)
                                                    <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-city_id"></div>
                                        </fieldset>
                                        <fieldset>
                                            <label>Area</label>
                                            <select name="area_id" id="area_id" required>
                                                <option value="">Select Area</option>
                                                @foreach ($states as $st)
                                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-area_id"></div>
                                        </fieldset>
                                    </div>
                                      <div class="cols">
                                        <fieldset>
                                            <label>Street Name</label>
                                            <input type="text" name="street" id="street" placeholder="Street Name">
                                            <div class="text-danger" id="error-street"></div>
                                        </fieldset>
                                        <fieldset>
                                            <label>Short Description of Location</label>
                                            <input type="text" name="building_name" id="building_name" placeholder="Short Description of Location
 ">
                                            <div class="text-danger" id="error-building_name"></div>
                                        </fieldset>

                                        
                                    </div>
                                     <div class="cols">
                                       
                                        
                                         <fieldset>
                                            <label>Dial Code</label>
                                            <select name="dial_code" id="dial_code" required>
                                                <option value="">Select Dial Code</option>
                                                @foreach ($countries as $cnt)
                                                    <option value="{{ $cnt->dial_code }}">{{ $cnt->dial_code }}</option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger" id="error-dial_code"></div>
                                        </fieldset>
                                        <fieldset>
                                            <label>Mobile Number</label>
                                            <input type="text" name="phone" id="phone" placeholder="Phone" required oninput="this.value = this.value.replace(/\D/g, '')">
                                            <div class="text-danger" id="error-phone"></div>
                                        </fieldset>
                                    </div>
                                    <div class="tf-cart-checkbox">
                                        <input type="checkbox" name="is_default" value="1" id="default-address-add">
                                        <label for="default-address-add"><span>Set as default address</span></label>
                                    </div>

                                    <div class="box-btn">
                                        <button class="tf-btn animate-btn" type="submit">Save Address</button>
                                        <a href="javascript:void(0);" class="tf-btn btn-out-line-dark" data-bs-toggle="collapse" data-bs-target="#shipping">Cancel</a>
                                    </div>
                                </form>
                            </div>

                            <!-- Address List -->
                            <ul class="list-account-address tf-grid-layout md-col-2">
                                @foreach($addresses as $address)
                                    <li class="account-address-item">
                                        <p class="title text-md fw-medium">
                                           {{ Auth::user()->name }}
                                            @if($address->is_default) (Default address) @endif
                                        </p>
                                        <div class="info-detail">
                                            <div class="box-infor">
                                                <p class="text-md">{{ $address->land_mark }} - {{ $address->street }}, {{ $address->building_name }}</p>
                                            </div>
                                            <div class="box-btn">
                                                @if(!$address->is_default)
                                                    <a href="#" class="tf-btn btn-out-line-dark make-default" data-id="{{ $address->id }}">Make Primary</a>
                                                @endif
                                                <a href="#" class="tf-btn btn-out-line-dark edit-address" data-id="{{ $address->id }}">Edit</a>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>



                    <!-- /Account -->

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

