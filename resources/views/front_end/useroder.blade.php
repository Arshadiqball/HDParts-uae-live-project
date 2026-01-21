@extends('front_end.template.layout')
@section('content')
<!-- Title Page -->
 <?php $ordernumber = config('global.sale_order_prefix').date(date('Ymd', strtotime($list[0]->created_at))).$list[0]->order_id; ?>
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">Order Details (#{{$ordernumber}})</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="{{route('home')}}">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">Order Details</div>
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
                                <a href="{{ route('logoutuser') }}"
                                class="text-sm logout-confirm link fw-medium my-account-nav-item">
                                    Log Out
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="my-acount-content modal-order-detail">
                        <div class="account-orders-wrap">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h5 class="title"> Order Details</h5>
                            
                                </div>
                                <div class="col-6">
                                    <a href="{{ route('myOrders') }}" class="tf-btn tf-btn-sm animate-btn float-end">Back</a>
                                </div>
                            </div>
                            <ul class="list-infor mt-4">
                                <li>#{{$ordernumber}}</li>
                                <li>{{get_date_in_timezone($list[0]->created_at,'d-M-Y h:i A')}}</li>
                                <!-- <li>6 items</li> -->
                                <li class="text-delivered"> {{ order_status($list[0]->status) }}</li>
                                <!-- <li><button data-bs-toggle="modal" href="#reviewmodel" class="tf-btn btn-primary tf-btn-sm animate-btn float-end">Leave Review</button></li> -->
                            </ul>
                            <div class="row">
                                <!-- <div class="col-lg-5 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h6 class="mb-0 fs-6">Expected Delivery</h6>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="fs-5">19 Jun 2025 - 09:00 PM</h5>
                                            <h5 class="fs-5 d-flex align-items-center">4.5 <svg fill="#000000" width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" d="M11.4434703,19.4783366 L7.11534027,21.8561884 C6.53071469,22.1773786 5.80762087,21.9424899 5.50026501,21.3315498 C5.3778743,21.0882703 5.3356403,20.8096129 5.38010133,20.5387172 L6.2067006,15.5023462 C6.27323987,15.0969303 6.14461904,14.6832584 5.86275418,14.3961413 L2.36122346,10.8293635 C1.88825143,10.3475782 1.87857357,9.55633639 2.33960735,9.06207547 C2.52319342,8.86525818 2.76374635,8.73717345 3.02402575,8.69765029 L7.8630222,7.96285367 C8.25254987,7.90370429 8.58928356,7.64804097 8.76348563,7.27918144 L10.9275506,2.69693973 C11.2198634,2.07798981 11.936976,1.82386417 12.5292664,2.12933421 C12.7651196,2.25097399 12.9560234,2.45047063 13.0724239,2.69693973 L15.2364889,7.27918144 C15.410691,7.64804097 15.7474247,7.90370429 16.1369524,7.96285367 L20.9759488,8.69765029 C21.6295801,8.79690353 22.0824579,9.43108706 21.9874797,10.1141388 C21.9496589,10.3861337 21.827091,10.6375141 21.6387511,10.8293635 L18.1372204,14.3961413 C17.8553555,14.6832584 17.7267347,15.0969303 17.793274,15.5023462 L18.6198732,20.5387172 C18.7315268,21.219009 18.2943081,21.8650816 17.6433179,21.9817608 C17.3840902,22.028223 17.1174353,21.984088 16.8846343,21.8561884 L12.5565043,19.4783366 C12.2081001,19.2869252 11.7918744,19.2869252 11.4434703,19.4783366 Z"/>
                                                </svg>
                                            </h5>
                                            <p>BlackBerrys never disappoint you when it comes to fitting and material</p>
                                        </div>
                                    </div>
                                </div> -->
                                <div class="col-lg-7 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <h6 class="mb-0 fs-6">Delivery Address</h6>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="fs-5">{{$list[0]->customer_name}}</h5>
                                             @if(!empty($list[0]->shipping_address))
                                            @php
                                                $shipdata = \App\Models\UserAdress::get_address_details($list[0]->address_id) ?? null;
                                            @endphp

                                            @if($shipdata)
                                                <p>
                                                    <strong>Location:</strong> {{$shipdata->land_mark ?? ''}}<br />
                                                    <strong>Country:</strong> {{$shipdata->country_name ?? ''}}<br />
                                                    <strong>City:</strong> {{$shipdata->city_name ?? ''}}<br />
                                                    <strong>Area:</strong> {{$shipdata->area_name ?? ''}}<br />
                                                    <strong>Street Name:</strong> {{$shipdata->street ?? ''}} <br />
                                                    <strong>Short Description of Location:</strong> {{$shipdata->building_name ?? ''}}<br />
                                                </p>
                                            @else
                                                {{-- fallback: show raw address formatted with line breaks --}}
                                                <p>{!! str_replace('-', '<br>-', e($list[0]->shipping_address)) !!}</p>
                                            @endif

                                        @elseif($list[0]->order_type == 1)
                                            <p><strong>Order Type:</strong> Pick Up</p>
                                        @endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tb-order-detail mb-0">
                                <div class="top">
                                    <div class="title item">Product</div>
                                    <div class="title item d-md-block d-none">Quantity</div>
                                    
                                    <div class="title item d-md-block d-none">Total</div>
                                </div>
                                <div class="tb-content">
                                    
                                     @if(sizeof($list[0]->order_products))
                                     @foreach($list[0]->order_products as $datavalue)
                                    <div class="order-detail-item">
                                        <div class="item">
                                            <div class="infor-content">
                                                <div class="image">
                                                    <a href="{{ route('productdetails', ['id' => $datavalue->product_id]) }}">
                                                        @if($datavalue->product_images)
                                                        <img class="lazyload" data-src="{{ $datavalue->product_images[0] }}"
                                                            src="{{ $datavalue->product_images[0] }}" alt="img-product">
                                                            @endif
                                                    </a>
                                                </div>
                                                <div>
                                                    <a class="link" href="{{ route('productdetails', ['id' => $datavalue->product_id]) }}">{{ $datavalue->product_name }}</a>
                                                    @if(!empty($datavalue->selected_attribute_list))
                                                    <div class="size"> @foreach($datavalue->selected_attribute_list as $attr)
                                                     <p><strong>{{ $attr->attribute_name }}:</strong> {{ $attr->attribute_values }}</p>
                                                    @endforeach</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="item" data-title="Quantity">
                                           {{ $datavalue->order_qty }}
                                        </div>
                                       
                                        <div class="item" data-title="Total">
                                           {{ $datavalue->order_total }}
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif
                                   
                                </div>
                                <div class="order-detail-item pt-2 pb-2 flex-row px-0">
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item subtotal-text pt-2 pb-2 text-end">
                                            SubTotal:
                                        </div>
                                        <div class="item subtotal-price pt-2 pb-2 justify-content-end">
                                            USD {{ number_format($list[0]->total , 2, '.', '') }}
                                        </div>
                                    </div>
                                <div class="order-detail-item pt-2 pb-2 flex-row px-0">
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item subtotal-text pt-2 pb-2 text-end">
                                            Tax:
                                        </div>
                                        <div class="item subtotal-price pt-2 pb-2 justify-content-end">
                                            USD {{ number_format($list[0]->vat, 2, '.', '') }} 
                                        </div>
                                    </div>
                                    <div class="order-detail-item pt-2 pb-2 flex-row px-0">
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item subtotal-text pt-2 pb-2 text-end">
                                            Delivery Charge:
                                        </div>
                                        <div class="item subtotal-price pt-2 pb-2 justify-content-end">
                                            USD {{ number_format($list[0]->shipping_charge, 2, '.', '') }}
                                        </div>
                                    </div>
                                    <div class="order-detail-item pt-2 pb-2 flex-row px-0">
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item subtotal-text pt-2 pb-2 text-end">
                                            Grand Total:
                                        </div>
                                        <div class="item subtotal-price pt-2 pb-2 justify-content-end">
                                            USD {{ number_format($list[0]->grand_total, 2, '.', '') }}
                                        </div>
                                    </div>
                                    <div class="order-detail-item pt-2 pb-2 flex-row px-0">
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item d-md-block d-none"></div>
                                        <div class="item subtotal-text pt-2 pb-2 text-end">
                                            Payment Method:
                                        </div>
                                        <div class="item subtotal-price pt-2 pb-2 justify-content-end">
                                            {{ $list[0]->payment_mode == 1 ? 'WALLET' : 'CARD' }}
                                        </div>
                                    </div>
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
        <!-- End sidebar account -->


        <!-- Size guide -->
    <div class="modal fade modalCentered modal-find-size" id="reviewmodel">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="header">
                    <div class="heading">How is your order?</div>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <div class="tf-rte">
                    <p class="mb-3 text-center">Please leave a review for your course</p>
                    <div class="form-contact-wrap">
                        <form action="" class="form-default">
                            <div class="my-rating justify-content-center" data-rating="2.5"></div>
                            <fieldset class="textarea mt-2">
                                <label for="message">Write Review...*</label>
                                <textarea name="message" id="message" placeholder="Write Review..." required class="radius-8"></textarea>
                            </fieldset>
                            <fieldset class="textarea mt-2">
                                <button class="tf-btn animate-btn d-inline-flex justify-content-center w-100">Submit</button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Size guide -->

            
            @endsection 

