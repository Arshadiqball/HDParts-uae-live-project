<!DOCTYPE html>
<head>
    <meta charset="utf-8">
    <title><?php echo e($page_heading); ?></title>

    <meta name="author" content="">
    <!--<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
 
    <meta name="description" content="">

    <!-- font -->
    <link rel="stylesheet" href="<?php echo e(asset('')); ?>front_end/assets/fonts/fonts.css">
    <link rel="stylesheet" href="<?php echo e(asset('')); ?>front_end/assets/fonts/font-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <!-- css -->
    <link rel="stylesheet" href="<?php echo e(asset('')); ?>front_end/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('')); ?>front_end/assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('')); ?>front_end/assets/css/animate.css">
    <link rel="stylesheet" href="<?php echo e(asset('')); ?>front_end/assets/css/star-rating-svg.css">
    <link rel="stylesheet" href="<?php echo e(asset('')); ?>front_end/assets/css/jquery.rateyo.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/css/intlTelInput.css" />
    
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>front_end/assets/css/styles.css">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('')); ?>front_end/assets/css/custom.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">     
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Favicon and Touch Icons  -->
    <!-- <link rel="shortcut icon" href="images/logo/favicon.png"> -->
    <!-- <link rel="apple-touch-icon-precomposed" href="images/logo/favicon.png"> -->
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PLLFZ9TX');</script>
<!-- End Google Tag Manager -->
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php echo $__env->yieldContent('style'); ?>
</head>

<body>

    <!-- Scroll Top -->
    <button id="goTop">
        <span class="border-progress"></span>
        <span class="icon icon-arrow-right"></span>
    </button>
     <?php
    use App\Models\ContactUsSetting;
    $contactdetails  = ContactUsSetting::first();
    ?>
    <div id="wrapper">
        <!-- Top Bar-->
        <div class="tf-topbar">
            <div class="container">
                <div class="topbar-wraper">
                    <div class="d-none d-xl-block flex-shrink-0">
                        <ul class="tf-social-icon topbar-left">
                            <li><a href="<?php echo e($contactdetails->facebook); ?>" target="_blank" class="social-item social-facebook"><i
                                        class="icon icon-fb"></i></a></li>
                            <li><a href="<?php echo e($contactdetails->instagram); ?>" target="_blank" class="social-item social-instagram"><i
                                        class="icon icon-instagram"></i></a>
                            </li>
                            <li><a href="<?php echo e($contactdetails->twitter); ?>" target="_blank" class="social-item social-x"><i class="icon icon-x"></i></a>
                            </li>
                          
                        </ul>
                    </div>
                    <div class="overflow-hidden">
                        <?php
                            
                            $marquees = \App\Models\HelpModel::where('active', 1)->get();
                        ?>
                        <div class="topbar-center marquee-wrapper">
                            <div class="initial-child-container">
                                <?php $__currentLoopData = $marquees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $marquee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="marquee-child-item">
                                    <p><?php echo e($marquee->title); ?></p>
                                </div>
                                <?php if(!$loop->last): ?>
                                <div class="marquee-child-item"><span class="dot"></span></div>
                                <?php endif; ?>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                               
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
        </div>
        <!-- /Top Bar -->
        <!-- Header -->
        <header id="header" class="header-default header-search header-uppercase">
            <div class="header-top line-bt">
                <div class="container">
                    <div class="row wrapper-header align-items-center">
                        <div class="col-md-4 col-3 d-xl-none">
                            <a href="#mobileMenu" class="mobile-menu" data-bs-toggle="offcanvas"
                                aria-controls="mobileMenu">
                                <i class="icon icon-categories1"></i>
                            </a>
                        </div>
                        <div class="col-xl-3 col-md-4 col-6">
                            <a href="<?php echo e(route('home')); ?>" class="logo-header">
                                <img src="<?php echo e(asset('')); ?>front_end/assets/images/logo/logo.png" alt="logo" class="logo">
                            </a>
                        </div>
                        <!-- <div class="col-xl-5 d-none d-xl-block text-center">
                            <div class="tf-form-search">
                                <form class="form-search">
                                    <input type="text" placeholder="Search product" tabindex="0" aria-required="true"
                                        required="">
                                    <button type="submit" class="btn-search"><i class="icon icon-search"></i></button>
                                </form>
                                <div class="search-suggests-results">
                                    <div class="search-suggests-results-inner">
                                        <ul>
                                            <li>
                                                <a class="search-result-item" href="#">
                                                    <div class="img-box">
                                                        <img class="lazyload"
                                                            data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/apple-watch.jpg"
                                                            src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/apple-watch.jpg" alt="img">
                                                    </div>
                                                    <div class="box-content">
                                                        <p class="title link">Apple Watch SE 2</p>
                                                        <div class="price">
                                                            <span class="new-price">AED 220.00</span>
                                                            <span class="old-price old-line">AED 240.00</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="search-result-item" href="#">
                                                    <div class="img-box">
                                                        <img class="lazyload"
                                                            data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/hd-tablet.jpg"
                                                            src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/hd-tablet.jpg" alt="img">
                                                    </div>
                                                    <div class="box-content">
                                                        <p class="title link">HD 10" 32GB Tablet</p>
                                                        <div class="price">AED 350.00</div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="search-result-item" href="#">
                                                    <div class="img-box">
                                                        <img class="lazyload"
                                                            data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/wireless-b-earbuds.jpg"
                                                            src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/wireless-b-earbuds.jpg"
                                                            alt="img">
                                                    </div>
                                                    <div class="box-content">
                                                        <p class="title link">Wireless Bluetooth Open Earbuds</p>
                                                        <div class="price">AED 169.00</div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="search-result-item" href="#">
                                                    <div class="img-box">
                                                        <img class="lazyload"
                                                            data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/keyboard-pink.jpg"
                                                            src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/keyboard-pink.jpg"
                                                            alt="img">
                                                    </div>
                                                    <div class="box-content">
                                                        <p class="title link">Logitech K380</p>
                                                        <div class="price">AED 170.00</div>
                                                    </div>
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="col-xl-5 d-none d-xl-block text-center">
                            <div class="tf-form-search">
                                <form class="form-search" id="header-search" action="<?php echo e(route('productssearch')); ?>" method="get">
                                    <input type="text" id="search-input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Search product" tabindex="0" aria-required="true" required>
                                    <button type="submit" class="btn-search"><i class="icon icon-search"></i></button>
                                </form>
                                <div class="search-suggests-results" id="autocomplete-results" style="display:none;">
                                    <div class="search-suggests-results-inner">
                                        <ul></ul>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-xl-4 col-md-4 col-3">
                            <ul class="nav-icon d-flex justify-content-end align-items-center">
                                <li class="nav-search d-xl-none d-flex">
                                    <a href="#search" data-bs-toggle="modal" class="nav-icon-item">
                                        <i class="icon icon-search"></i>
                                    </a>
                                </li>
                                <!-- <li class="nav-account">
                                    <a href="#login" data-bs-toggle="offcanvas" class="nav-icon-item">
                                        <i class="icon icon-user"></i>
                                        <span class="text d-none d-xl-block">Login</span>
                                    </a>
                                </li> -->
                                <li class="nav-account">
                                    <?php if(auth()->guard()->guest()): ?>
                                        <a href="#login" data-bs-toggle="modal" class="nav-icon-item">
                                            <i class="icon icon-user"></i>
                                            <span class="text d-none d-xl-block">Login</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('userdashboard')); ?>" class="nav-icon-item">
                                            <i class="icon icon-user"></i>
                                            <span class="text d-none d-xl-block">Dashboard</span>
                                        </a>
                                    <?php endif; ?>
                                </li>

                                <li class="nav-wishlist">
                                    
                                    <?php if(auth()->guard()->guest()): ?>
                                        <a href="#login" data-bs-toggle="modal" class="nav-icon-item">
                                            <i class="icon icon-heart"></i>
                                            <span class="text d-none d-xl-block">Wishlist</span>
                                        </a>
                                    <?php else: ?>  
                                        <a href="<?php echo e(route('myWishlist')); ?>" class="nav-icon-item">
                                        <i class="icon icon-heart"></i>
                                        <span class="text d-none d-xl-block">Wishlist</span>
                                    </a>
                                    <?php endif; ?>
                                </li>
                                <li class="nav-cart">
                                    <a href="#shoppingCart" data-bs-toggle="offcanvas" class="nav-icon-item value-box">
                                        <i class="icon icon-cart"></i>
                                        <span class="text d-none d-xl-block" id="minicartbutton">USD 0.00</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-bottom d-none d-xl-block line-bt bg-light-purple-11">
                <div class="container">
                    <div class="wrapper-header-bottom">
                        <nav class="box-navigation text-center">
                            <ul class="box-nav-menu">
                                <li class="menu-item">
                                    <a href="<?php echo e(route('home')); ?>" class="item-link">Home</a>
                                </li>
                               
                                 <?php
                                                use App\Models\Categories;

                                                $categories = Categories::where('deleted', 0)
                                                    ->where('active', 1)
                                                    ->orderBy('parent_id', 'ASC')
                                                    ->orderBy('name', 'ASC')
                                                    ->get();

                                                $categoriesHierarchy = [];
                                                foreach ($categories as $category) {
                                                    if ($category->parent_id == 0) {
                                                        $categoriesHierarchy[$category->id] = [
                                                            'category' => $category,
                                                            'children' => []
                                                        ];
                                                    } else {
                                                        if (isset($categoriesHierarchy[$category->parent_id])) {
                                                            $categoriesHierarchy[$category->parent_id]['children'][] = $category;
                                                        }
                                                    }
                                                }
                                        ?>
                                        <?php $__currentLoopData = $categoriesHierarchy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="menu-item">
                                    <a href="<?php echo e(route('categoryproducts', ['id' => $parent['category']->id])); ?>" class="item-link"><?php echo e($parent['category']->name); ?> <?php if(!empty($parent['children'])): ?><i class="icon icon-arr-down"></i><?php endif; ?></a>
                                     <?php if(!empty($parent['children'])): ?>
                                    <div class="sub-menu mega-menu mega-shop">
                                        <div class="wrapper-sub-menu">
                                            <?php $__currentLoopData = array_chunk($parent['children'], 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="mega-menu-item">
                                           
                                                <ul class="menu-list">
                                                    <?php $__currentLoopData = $childGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><a href="<?php echo e(route('categoryproducts', ['id' => $child->id])); ?>"
                                                            class="menu-link-text link"><?php echo e($child->name); ?></a></li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                
                                                </ul>
                                            </div>
                                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                      
                                    </div>
                                     <?php endif; ?>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                            </ul>
                        </nav>
                        <div class="inner-right">
                            <span class="fw-medium text-md text-white">Need Help?</span>
                            <div class="box-phone">
                                <i class="icon icon-head-phone"></i>
                                <a href="tel:<?php echo e($contactdetails->mobile); ?>" class="phone"><?php echo e($contactdetails->mobile); ?></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    
<?php echo $__env->yieldContent('content'); ?>

   

<!-- Footer -->
 
        <footer id="footer" class="footer-default xl-pb-70">
            <div class="footer-top">
                <div class="container">
                    <div class="footer-top-wrap">
                        <div class="footer-logo">
                            <a href="<?php echo e(route('home')); ?>">
                                <img src="<?php echo e(asset('')); ?>front_end/assets/images/logo/logo.png" class="logo" alt="logo">
                            </a>
                        </div>
                        <ul class="tf-social-icon style-large">
                            <li>
                                <a href="<?php echo e($contactdetails->facebook); ?>" target="_blank" class="social-item social-facebook">
                                    <i class="icon icon-fb"></i>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo e($contactdetails->instagram); ?>" target="_blank" class="social-item social-instagram">
                                    <i class="icon icon-instagram"></i>
                                </a>
                            </li>
                           
                            <li>
                                <a href="<?php echo e($contactdetails->twitter); ?>" target="_blank" class="social-item social-x">
                                    <i class="icon icon-x"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-body">
                <div class="container">
                    <div class="row-footer">
                        <div class="footer-col-block s1">
                            <div class="footer-heading footer-heading-mobile text-xl fw-medium">
                                Business Contact
                            </div>
                           
                            <div class="tf-collapse-content">
                                <div class="footer-contact">
                                    <ul class="footer-info">
                                        <!-- <li class="item">
                                            <span class="box-icon">
                                                <svg width="12" height="14" viewBox="0 0 12 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10.1869 1.73431C9.06854 0.61592 7.58155 0 5.99993 0C4.4183 0 2.93129 0.61592 1.81292 1.73431C0.694534 2.85273 0.0786133 4.33969 0.0786133 5.92129C0.0786133 9.12084 3.10388 11.7821 4.72917 13.2118C4.95504 13.4105 5.15008 13.582 5.30547 13.7272C5.50016 13.9091 5.75006 14 5.9999 14C6.24979 14 6.49964 13.9091 6.69435 13.7272C6.84975 13.582 7.04479 13.4105 7.27065 13.2118C8.89594 11.7821 11.9212 9.12084 11.9212 5.92129C11.9212 4.33969 11.3053 2.85273 10.1869 1.73431ZM6.72897 12.5961C6.49816 12.7991 6.29885 12.9744 6.13451 13.1279C6.05902 13.1984 5.94078 13.1984 5.86526 13.1279C5.70095 12.9744 5.50161 12.7991 5.2708 12.596C3.74283 11.2519 0.898656 8.75001 0.898656 5.92131C0.898656 3.1085 3.18704 0.820124 5.99987 0.820124C8.81268 0.820124 11.1011 3.1085 11.1011 5.92131C11.1011 8.75001 8.25694 11.2519 6.72897 12.5961Z"
                                                        fill="#0D0D0D" />
                                                    <path
                                                        d="M6.00008 3.08887C4.56122 3.08887 3.39062 4.25943 3.39062 5.69829C3.39062 7.13715 4.56122 8.30772 6.00008 8.30772C7.43894 8.30772 8.6095 7.13715 8.6095 5.69829C8.6095 4.25943 7.43894 3.08887 6.00008 3.08887ZM6.00008 7.48759C5.01343 7.48759 4.21072 6.68489 4.21072 5.69826C4.21072 4.71164 5.01343 3.90894 6.00008 3.90894C6.98673 3.90894 7.7894 4.71164 7.7894 5.69826C7.7894 6.68489 6.98673 7.48759 6.00008 7.48759Z"
                                                        fill="#0D0D0D" />
                                                </svg>
                                            </span>
                                            <a target="_blank"
                                                href="https://www.google.com/maps?q=123Yarranst,Punchbowl,NSW2196,Australia">
                                                123 Yarran st, Punchbowl, NSW 2196, Australia
                                            </a>
                                        </li> -->
                                        <li class="item">
                                            <span class="box-icon">
                                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M11.6666 9.4091L10.9841 8.4641C10.7324 8.12417 10.3574 7.89649 9.93972 7.82996C9.522 7.76343 9.09484 7.86335 8.74998 8.10827L8.09081 8.59243C7.13399 7.73698 6.36526 6.69214 5.83331 5.5241L6.49248 5.04577C6.837 4.79478 7.06794 4.41741 7.13464 3.99641C7.20135 3.5754 7.09838 3.14513 6.84831 2.79993L6.18331 1.86077C5.93339 1.51663 5.55703 1.28582 5.13698 1.21909C4.71693 1.15236 4.28757 1.25518 3.94331 1.50493L2.91664 2.23993C2.58681 2.47798 2.33009 2.80349 2.17547 3.17972C2.02086 3.55595 1.9745 3.96792 2.04164 4.3691C2.33803 6.09644 3.02915 7.73206 4.06118 9.14856C5.0932 10.5651 6.43827 11.7242 7.99164 12.5358C8.30603 12.696 8.65376 12.78 9.00664 12.7808C9.46814 12.7804 9.91756 12.6333 10.29 12.3608L11.3108 11.6666C11.4837 11.5428 11.6302 11.3858 11.7419 11.2048C11.8535 11.0238 11.9281 10.8224 11.9612 10.6123C11.9943 10.4023 11.9853 10.1877 11.9347 9.98113C11.8842 9.77457 11.793 9.58012 11.6666 9.4091ZM10.7975 10.9433L9.78248 11.6666C9.58631 11.8098 9.35413 11.8954 9.11199 11.914C8.86984 11.9325 8.62732 11.8832 8.41164 11.7716C6.97557 11.0225 5.73227 9.95129 4.779 8.6418C3.82572 7.33231 3.18832 5.82004 2.91664 4.22327C2.87745 3.98261 2.90577 3.73579 2.99846 3.51026C3.09114 3.28473 3.24455 3.08933 3.44164 2.94577L4.45664 2.21077C4.6131 2.09841 4.80765 2.05252 4.99783 2.08312C5.188 2.11373 5.35834 2.21833 5.47164 2.3741L6.15998 3.3191C6.27119 3.47659 6.31717 3.67098 6.28831 3.8616C6.27352 3.95579 6.24012 4.04608 6.19004 4.12721C6.13996 4.20834 6.07421 4.27867 5.99664 4.3341L5.05164 5.02243C4.97248 5.07857 4.91486 5.16007 4.88834 5.25342C4.86182 5.34678 4.86798 5.44639 4.90581 5.53577C5.52168 7.06896 6.5077 8.42575 7.77581 9.48493C7.85256 9.54453 7.94697 9.57689 8.04414 9.57689C8.14132 9.57689 8.23573 9.54453 8.31248 9.48493L9.25748 8.80243C9.41322 8.68947 9.60729 8.64263 9.79741 8.67214C9.98754 8.70164 10.1583 8.80508 10.2725 8.95993L10.9608 9.9166C11.072 10.0741 11.118 10.2685 11.0891 10.4591C11.0752 10.5552 11.0422 10.6475 10.9921 10.7306C10.942 10.8137 10.8759 10.886 10.7975 10.9433Z"
                                                        fill="#0D0D0D" />
                                                </svg>
                                            </span>
                                            <a href="tel:<?php echo e($contactdetails->mobile); ?>"><?php echo e($contactdetails->mobile); ?></a>
                                        </li>
                                        <li class="item">
                                            <span class="box-icon">
                                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M11.8125 2.625H2.1875C1.8394 2.625 1.50556 2.76328 1.25942 3.00942C1.01328 3.25556 0.875 3.5894 0.875 3.9375V10.0625C0.875 10.4106 1.01328 10.7444 1.25942 10.9906C1.50556 11.2367 1.8394 11.375 2.1875 11.375H11.8125C12.1606 11.375 12.4944 11.2367 12.7406 10.9906C12.9867 10.7444 13.125 10.4106 13.125 10.0625V3.9375C13.125 3.5894 12.9867 3.25556 12.7406 3.00942C12.4944 2.76328 12.1606 2.625 11.8125 2.625ZM11.5675 3.5L7.28 7.07438C7.20139 7.13985 7.10231 7.17571 7 7.17571C6.89769 7.17571 6.79861 7.13985 6.72 7.07438L2.4325 3.5H11.5675ZM11.8125 10.5H2.1875C2.07147 10.5 1.96019 10.4539 1.87814 10.3719C1.79609 10.2898 1.75 10.1785 1.75 10.0625V4.06875L6.16 7.74375C6.39584 7.94019 6.69307 8.04776 7 8.04776C7.30693 8.04776 7.60416 7.94019 7.84 7.74375L12.25 4.06875V10.0625C12.25 10.1785 12.2039 10.2898 12.1219 10.3719C12.0398 10.4539 11.9285 10.5 11.8125 10.5Z"
                                                        fill="#0D0D0D" />
                                                </svg>
                                            </span>
                                            <a href="mailto:<?php echo e($contactdetails->email); ?>"><?php echo e($contactdetails->email); ?></a>
                                        </li>
                                        <li>
                                            <a href="#"><img src="<?php echo e(asset('')); ?>front_end/assets/images/02.png" alt=""></a>
                                            <a href="#"><img src="<?php echo e(asset('')); ?>front_end/assets/images/03.png" alt=""></a>
                                        </li>
                                    </ul>
                                    <!-- <a href="https://www.google.com/maps?q=15Yarranst,Punchbowl,NSW,Australia"
                                        class="tf-btn btn-line-dark fw-normal">
                                        <span class="text-sm text-transform-none">
                                            Get direction
                                        </span>
                                        <i class="icon-arrow-top-left fs-8"></i>
                                    </a> -->
                                </div>
                            </div>
                        </div>
                        <div class="footer-inner-wrap footer-col-block s2">
                            <div class="footer-heading footer-heading-mobile text-xl fw-medium">
                                Subscribe Newsletter
                            </div>
                            <div class="tf-collapse-content">
                                <div class="footer-newsletter">
                                    <p>
                                        We invite you to register to read the latest news, offers and events about
                                        our company. We promise not spam your inbox.
                                    </p>
                                    <div class="sib-form">
                                        <div id="sib-form-container" class="sib-form-container">
                                            <div id="sib-container"
                                                class="sib-container--large sib-container--vertical">
                                                <form id="newsletter-form" method="POST" class="form-newsletter"
                                                    action="#"
                                                    data-type="subscription">
                                                    <div>
                                                        <div class="sib-input sib-form-block">
                                                            <div class="form__entry entry_block">
                                                                <div class="form__label-row ">
                                                                    <label class="entry__label" for="EMAIL"></label>
                                                                    <fieldset class="entry__field">
                                                                        <input class="input radius-60" type="text"
                                                                            name="newsletteremail" id="newsletteremail" autocomplete="off"
                                                                            placeholder="Enter your e-mail..."
                                                                            data-required="true" required />
                                                                    </fieldset>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="sib-form-block button-submit">
                                                            <button
                                                                class="sib-form-block__button newsletter__submit sib-form-block__button-with-loader subscribe-button radius-60"
                                                                name="commit" id="Subscribe" type="submit">
                                                                <svg class="icon clickable__icon progress-indicator__icon sib-hide-loader-icon"
                                                                    viewBox="0 0 512 512">
                                                                    <path
                                                                        d="M460.116 373.846l-20.823-12.022c-5.541-3.199-7.54-10.159-4.663-15.874 30.137-59.886 28.343-131.652-5.386-189.946-33.641-58.394-94.896-95.833-161.827-99.676C261.028 55.961 256 50.751 256 44.352V20.309c0-6.904 5.808-12.337 12.703-11.982 83.556 4.306 160.163 50.864 202.11 123.677 42.063 72.696 44.079 162.316 6.031 236.832-3.14 6.148-10.75 8.461-16.728 5.01z" />
                                                                </svg>
                                                                <svg width="18" height="18" viewBox="0 0 18 18"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <g clip-path="url(#clip0_5296_3345)">
                                                                        <path
                                                                            d="M17.7938 8.50229L17.7931 8.50162L14.1192 4.84537C13.8439 4.57147 13.3988 4.57249 13.1248 4.84776C12.8508 5.123 12.8519 5.56818 13.1271 5.84212L15.5938 8.29687H0.703125C0.314789 8.29687 0 8.61166 0 9C0 9.38833 0.314789 9.70312 0.703125 9.70312H15.5938L13.1272 12.1579C12.8519 12.4318 12.8509 12.877 13.1248 13.1522C13.3988 13.4275 13.844 13.4285 14.1192 13.1546L17.7932 9.49837L17.7938 9.4977C18.0692 9.22285 18.0683 8.77623 17.7938 8.50229Z"
                                                                            fill="white"></path>
                                                                    </g>
                                                                    <defs>
                                                                        <clipPath id="clip0_5296_3345">
                                                                            <rect width="18" height="18" fill="white">
                                                                            </rect>
                                                                        </clipPath>
                                                                    </defs>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="footer-inner-wrap s3">
                            <div class="footer-col-block inner-col">
                                <div class="footer-heading footer-heading-mobile text-xl fw-medium">Other Links</div>
                                <div class="tf-collapse-content">
                                    <ul class="footer-menu-list">
                                        <li>
                                            <a href="<?php echo e(route('about-us')); ?>">About Us</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('contactus')); ?>">Contact Us</a>
                                        </li>
                                        <!-- <li>
                                            <a href="#">Our Store</a>
                                        </li> -->
                                        <li>
                                            <a href="<?php echo e(route('privacy-policy')); ?>">Privacy Policies</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('terms-and-condition')); ?>">Terms & Conditions</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="footer-col-block inner-col">
                                <div class="footer-heading footer-heading-mobile text-xl fw-medium">Resource</div>
                                <div class="tf-collapse-content">
                                    <ul class="footer-menu-list">
                                        
                                        
                                        <li>
                                            <a href="<?php echo e(route('returns-and-refunds')); ?>">Returns & Refunds</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('faq')); ?>">FAQ’s</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('shipping')); ?>">Shipping</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="container">
                    <div class="footer-bottom-wrap">
                        <p class="text-dark">Copyright ©  <script>document.write(new Date().getFullYear())</script>  by <span class="fw-medium">Hd Parts.</span> All Rights
                            Reserved.</p>
                        <ul class="tf-payment">
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/EximBank.png" alt="payment"></li>-->
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/ApplePay.png" alt="payment"></li>-->
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/DinersClub.png" alt="payment"></li>-->
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/Discover.png" alt="payment"></li>-->
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/GooglePay.png" alt="payment"></li>-->
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/Mastercard-2.png" alt="payment"></li>-->
                            <li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/Mastercard.png" alt="payment"></li>
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/Shop.png" alt="payment"></li>-->
                            <!--<li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/UnionPay.png" alt="payment"></li>-->
                            <li class="item"><img src="<?php echo e(asset('')); ?>front_end/assets/images/payment/Visa.png" alt="payment"></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
        <!-- /Footer -->
        <!-- <div class="btn-sidebar-mb d-xl-none sidebar-btn">
            <button>
                <i class="icon icon-sidebar"></i>
            </button>
        </div> -->
        <div class="overlay-filter" id="overlay-filter"></div>
    </div>






    <!-- mobile menu -->
    <div class="offcanvas offcanvas-start canvas-mb" id="mobileMenu">
        <button class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        <div class="mb-canvas-content">
            <div class="mb-body">
                <div class="mb-content-top">
                    <ul class="nav-ul-mb" id="wrapper-menu-navigation">
                    </ul>
                </div>
                <div class="mb-other-content">
                    <div class="group-icon d-none">
                        <a href="" class="site-nav-icon">
                            <i class="icon icon-heart"></i>
                            Wishlist
                        </a>
                        <!--<a href="#login" data-bs-toggle="modal" class="site-nav-icon">-->
                        <!--    <i class="icon icon-user"></i>-->
                        <!--    Login-->
                        <!--</a>-->
                        
                        <a href="#login" class="site-nav-icon" id="openLoginFromMenu">
                          <i class="icon icon-user"></i>
                          Login
                        </a>
                    </div>
                    <div class="mb-notice">
                        <a href="javascript:void(0);" class="text-need">Need Help?</a>
                    </div>
                    <!-- <div class="mb-contact">
                        <p>Address: 123 Yarran st, Punchbowl, NSW 2196, Australia</p>
                    </div> -->
                    <ul class="mb-info">
                        <li>
                            Email:
                            <b class="fw-medium"><?php echo e($contactdetails->email); ?></b>
                        </li>
                        <li>
                            Phone:
                            <b class="fw-medium"><?php echo e($contactdetails->mobile); ?></b>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- <div class="mb-bottom">
                <div class="bottom-bar-language">
                    <div class="tf-currencies">
                        <select class="image-select center style-default type-currencies">
                            <option selected data-thumbnail="images/country/us.png"></option>
                            <option data-thumbnail="images/country/fr.png">EUR</option>
                            <option data-thumbnail="images/country/ger.png">EUR</option>
                            <option data-thumbnail="images/country/vn.png">VND</option>
                        </select>
                    </div>
                    <div class="tf-languages">
                        <select class="image-select center style-default type-languages">
                            <option>English</option>
                            <option>العربية</option>
                            <option>简体中文</option>
                            <option>اردو</option>
                        </select>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
    <!-- /mobile menu -->

    <!-- toolbar -->
    <div class="tf-toolbar-bottom">
        <div class="toolbar-item">
            <a href="<?php echo e(route('home')); ?>">
                <div class="toolbar-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.02 2.83986L3.63 7.03986C2.73 7.73986 2 9.22986 2 10.3599V17.7699C2 20.0899 3.89 21.9899 6.21 21.9899H17.79C20.11 21.9899 22 20.0899 22 17.7799V10.4999C22 9.28986 21.19 7.73986 20.2 7.04986L14.02 2.71986C12.62 1.73986 10.37 1.78986 9.02 2.83986Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 17.9899V14.9899" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                </div>
                <div class="toolbar-label">Home</div>
            </a>
        </div>
        <!-- <div class="toolbar-item">
            <a href="#!">
                <div class="toolbar-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 11C20 15.97 15.97 20 11 20C6.03 20 2 15.97 2 11C2 6.03 6.03 2 11 2" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M18.9299 20.6898C19.4599 22.2898 20.6699 22.4498 21.5999 21.0498C22.4499 19.7698 21.8899 18.7198 20.3499 18.7198C19.2099 18.7098 18.5699 19.5998 18.9299 20.6898Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 5H20" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 8H17" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                </div>
                <div class="toolbar-label" id="categoriesmobile">Categories</div>
            </a>
        </div> -->
        <?php
           

            // Get first active, non-deleted parent category
            $firstCategory = Categories::where('deleted', 0)
                ->where('active', 1)
                ->where('parent_id', 0)
                ->orderBy('name', 'ASC')
                ->first();
        ?>

        <div class="toolbar-item">
            <?php if($firstCategory): ?>
                <a href="<?php echo e(route('categories.index')); ?>">
                    <div class="toolbar-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 11C20 15.97 15.97 20 11 20C6.03 20 2 15.97 2 11C2 6.03 6.03 2 11 2"
                                stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <path d="M18.9299 20.6898C19.4599 22.2898 20.6699 22.4498 21.5999 21.0498C22.4499 19.7698 21.8899 18.7198 20.3499 18.7198C19.2099 18.7098 18.5699 19.5998 18.9299 20.6898Z"
                                stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <path d="M14 5H20" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <path d="M14 8H17" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="toolbar-label">Categories</div>
                </a>
            <?php endif; ?>
        </div>

        <div class="toolbar-item">
            <?php if(auth()->guard()->guest()): ?>
            <a href="#login" data-bs-toggle="modal" id="openLoginFromMenu">
                <div class="toolbar-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_4013_1872)">
                            <path
                                d="M18.3932 3.30791C16.218 1.13334 12.6795 1.13334 10.5049 3.30791L9.99983 3.8127L9.49504 3.30791C7.32046 1.13304 3.78163 1.13304 1.60706 3.30791C-0.523361 5.43833 -0.537195 8.81527 1.57498 11.1632C3.50142 13.3039 9.18304 17.9289 9.4241 18.1246C9.58775 18.2576 9.78467 18.3224 9.9804 18.3224C9.98688 18.3224 9.99335 18.3224 9.99953 18.3221C10.202 18.3315 10.406 18.2621 10.575 18.1246C10.816 17.9289 16.4982 13.3039 18.4253 11.1629C20.5371 8.81527 20.5233 5.43833 18.3932 3.30791ZM17.1125 9.98174C15.6105 11.6503 11.4818 15.0917 9.99953 16.313C8.51724 15.092 4.38944 11.6509 2.88773 9.98203C1.41427 8.34433 1.40044 6.01199 2.85564 4.55679C3.59885 3.81388 4.57488 3.44213 5.5509 3.44213C6.52693 3.44213 7.50295 3.81358 8.24616 4.55679L9.3564 5.66703C9.48856 5.79919 9.65516 5.87807 9.82999 5.90574C10.1137 5.96667 10.4216 5.88749 10.6424 5.66732L11.7532 4.55679C13.2399 3.07067 15.6582 3.07097 17.144 4.55679C18.5992 6.01199 18.5854 8.34433 17.1125 9.98174Z"
                                fill="black" />
                        </g>
                        <defs>
                            <clipPath id="clip0_4013_1872">
                                <rect width="20" height="20" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <div class="toolbar-count">0</div>
                </div>
                <div class="toolbar-label">Wishlist</div>
            </a>
             <?php else: ?> 
              <a href="<?php echo e(route('myWishlist')); ?>" >
                <div class="toolbar-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_4013_1872)">
                            <path
                                d="M18.3932 3.30791C16.218 1.13334 12.6795 1.13334 10.5049 3.30791L9.99983 3.8127L9.49504 3.30791C7.32046 1.13304 3.78163 1.13304 1.60706 3.30791C-0.523361 5.43833 -0.537195 8.81527 1.57498 11.1632C3.50142 13.3039 9.18304 17.9289 9.4241 18.1246C9.58775 18.2576 9.78467 18.3224 9.9804 18.3224C9.98688 18.3224 9.99335 18.3224 9.99953 18.3221C10.202 18.3315 10.406 18.2621 10.575 18.1246C10.816 17.9289 16.4982 13.3039 18.4253 11.1629C20.5371 8.81527 20.5233 5.43833 18.3932 3.30791ZM17.1125 9.98174C15.6105 11.6503 11.4818 15.0917 9.99953 16.313C8.51724 15.092 4.38944 11.6509 2.88773 9.98203C1.41427 8.34433 1.40044 6.01199 2.85564 4.55679C3.59885 3.81388 4.57488 3.44213 5.5509 3.44213C6.52693 3.44213 7.50295 3.81358 8.24616 4.55679L9.3564 5.66703C9.48856 5.79919 9.65516 5.87807 9.82999 5.90574C10.1137 5.96667 10.4216 5.88749 10.6424 5.66732L11.7532 4.55679C13.2399 3.07067 15.6582 3.07097 17.144 4.55679C18.5992 6.01199 18.5854 8.34433 17.1125 9.98174Z"
                                fill="black" />
                        </g>
                        <defs>
                            <clipPath id="clip0_4013_1872">
                                <rect width="20" height="20" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <!-- <div class="toolbar-count" id="wishlistcountmobile">0</div> -->
                </div>
                <div class="toolbar-label">Wishlist</div>
            </a>
            <?php endif; ?>
        </div>
        <div class="toolbar-item">
            <a href="#shoppingCart" data-bs-toggle="offcanvas">
                <div class="toolbar-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M4.70906 7.42985L4.0424 16.699H15.8641L15.1974 7.42985H4.70906ZM16.7491 5.76318H3.15823L2.38073 16.5798C2.36436 16.8082 2.39521 17.0374 2.47134 17.2533C2.54748 17.4692 2.66727 17.6671 2.82325 17.8347C2.97923 18.0022 3.16805 18.1358 3.37795 18.2272C3.58785 18.3186 3.81431 18.3657 4.04323 18.3657H15.8641C16.0931 18.3657 16.3196 18.3185 16.5296 18.2271C16.7395 18.1357 16.9284 18.002 17.0844 17.8344C17.2404 17.6667 17.3601 17.4687 17.4362 17.2527C17.5123 17.0368 17.5431 16.8074 17.5266 16.579L16.7491 5.76318Z"
                            fill="black" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M9.38996 3.86652C9.17153 3.86641 8.95523 3.90936 8.75342 3.99292C8.55162 4.07649 8.36826 4.19901 8.21385 4.3535C8.05944 4.50799 7.93701 4.6914 7.85355 4.89325C7.77009 5.0951 7.72724 5.31143 7.72746 5.52985V6.10068C7.72746 6.3217 7.63966 6.53366 7.48338 6.68994C7.3271 6.84622 7.11514 6.93402 6.89412 6.93402C6.67311 6.93402 6.46115 6.84622 6.30487 6.68994C6.14859 6.53366 6.06079 6.3217 6.06079 6.10068V5.52985C6.06068 5.09263 6.14672 4.65967 6.31399 4.2557C6.48125 3.85174 6.72647 3.48469 7.03564 3.17553C7.3448 2.86637 7.71185 2.62115 8.11581 2.45388C8.51977 2.28661 8.95273 2.20057 9.38996 2.20068H10.5275C11.412 2.2009 12.2603 2.55246 12.8857 3.17802C13.5111 3.80359 13.8625 4.65194 13.8625 5.53652V6.10068C13.8625 6.3217 13.7747 6.53366 13.6184 6.68994C13.4621 6.84622 13.2501 6.93402 13.0291 6.93402C12.8081 6.93402 12.5961 6.84622 12.4399 6.68994C12.2836 6.53366 12.1958 6.3217 12.1958 6.10068V5.53652C12.1958 5.09397 12.02 4.66954 11.7072 4.35653C11.3943 4.04353 10.97 3.86757 10.5275 3.86735"
                            fill="black" />
                    </svg>
                    <div class="toolbar-count"  id="cartCountmobile">0</div>
                </div>
                <div class="toolbar-label">Cart</div>
            </a>
        </div>
        <div class="toolbar-item">
            <?php if(auth()->guard()->guest()): ?>
            <a href="#login" data-bs-toggle="modal" id="openLoginFromMenu">
                <div class="toolbar-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12.6849 6.28659C12.6849 7.00267 12.4004 7.68943 11.8941 8.19578C11.3877 8.70212 10.701 8.98659 9.98488 8.98659C9.2688 8.98659 8.58204 8.70212 8.07569 8.19578C7.56934 7.68943 7.28488 7.00267 7.28488 6.28659C7.28488 5.5705 7.56934 4.88375 8.07569 4.3774C8.58204 3.87105 9.2688 3.58659 9.98488 3.58659C10.701 3.58659 11.3877 3.87105 11.8941 4.3774C12.4004 4.88375 12.6849 5.5705 12.6849 6.28659ZM14.3515 6.28659C14.3515 6.86003 14.2386 7.42785 14.0192 7.95764C13.7997 8.48743 13.4781 8.96881 13.0726 9.37429C12.6671 9.77977 12.1857 10.1014 11.6559 10.3209C11.1261 10.5403 10.5583 10.6533 9.98488 10.6533C9.41144 10.6533 8.84362 10.5403 8.31383 10.3209C7.78404 10.1014 7.30266 9.77977 6.89718 9.37429C6.4917 8.96881 6.17005 8.48743 5.95061 7.95764C5.73116 7.42785 5.61821 6.86003 5.61821 6.28659C5.61821 5.12848 6.07827 4.0178 6.89718 3.19889C7.71609 2.37998 8.82677 1.91992 9.98488 1.91992C11.143 1.91992 12.2537 2.37998 13.0726 3.19889C13.8915 4.0178 14.3515 5.12848 14.3515 6.28659ZM3.83488 17.7049C3.83488 16.2183 4.48488 15.0616 5.55571 14.2524C6.64738 13.4283 8.20571 12.9491 9.98738 12.9491C11.7699 12.9491 13.3282 13.4283 14.419 14.2524C15.4907 15.0608 16.1407 16.2191 16.1407 17.7049C16.1407 17.9259 16.2285 18.1379 16.3848 18.2942C16.5411 18.4505 16.753 18.5383 16.974 18.5383C17.1951 18.5383 17.407 18.4505 17.5633 18.2942C17.7196 18.1379 17.8074 17.9259 17.8074 17.7049C17.8074 15.6633 16.8849 14.0258 15.424 12.9224C13.9824 11.8341 12.0474 11.2824 9.98738 11.2824C7.92738 11.2824 5.99238 11.8341 4.55155 12.9224C3.08988 14.0258 2.16821 15.6641 2.16821 17.7049C2.16821 17.9259 2.25601 18.1379 2.41229 18.2942C2.56857 18.4505 2.78053 18.5383 3.00155 18.5383C3.22256 18.5383 3.43452 18.4505 3.5908 18.2942C3.74708 18.1379 3.83488 17.9259 3.83488 17.7049Z"
                            fill="black" />
                    </svg>
                </div>
                <div class="toolbar-label">Profile</div>
            </a>
             <?php else: ?>
             <a href="<?php echo e(route('userdashboard')); ?>" >
                <div class="toolbar-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12.6849 6.28659C12.6849 7.00267 12.4004 7.68943 11.8941 8.19578C11.3877 8.70212 10.701 8.98659 9.98488 8.98659C9.2688 8.98659 8.58204 8.70212 8.07569 8.19578C7.56934 7.68943 7.28488 7.00267 7.28488 6.28659C7.28488 5.5705 7.56934 4.88375 8.07569 4.3774C8.58204 3.87105 9.2688 3.58659 9.98488 3.58659C10.701 3.58659 11.3877 3.87105 11.8941 4.3774C12.4004 4.88375 12.6849 5.5705 12.6849 6.28659ZM14.3515 6.28659C14.3515 6.86003 14.2386 7.42785 14.0192 7.95764C13.7997 8.48743 13.4781 8.96881 13.0726 9.37429C12.6671 9.77977 12.1857 10.1014 11.6559 10.3209C11.1261 10.5403 10.5583 10.6533 9.98488 10.6533C9.41144 10.6533 8.84362 10.5403 8.31383 10.3209C7.78404 10.1014 7.30266 9.77977 6.89718 9.37429C6.4917 8.96881 6.17005 8.48743 5.95061 7.95764C5.73116 7.42785 5.61821 6.86003 5.61821 6.28659C5.61821 5.12848 6.07827 4.0178 6.89718 3.19889C7.71609 2.37998 8.82677 1.91992 9.98488 1.91992C11.143 1.91992 12.2537 2.37998 13.0726 3.19889C13.8915 4.0178 14.3515 5.12848 14.3515 6.28659ZM3.83488 17.7049C3.83488 16.2183 4.48488 15.0616 5.55571 14.2524C6.64738 13.4283 8.20571 12.9491 9.98738 12.9491C11.7699 12.9491 13.3282 13.4283 14.419 14.2524C15.4907 15.0608 16.1407 16.2191 16.1407 17.7049C16.1407 17.9259 16.2285 18.1379 16.3848 18.2942C16.5411 18.4505 16.753 18.5383 16.974 18.5383C17.1951 18.5383 17.407 18.4505 17.5633 18.2942C17.7196 18.1379 17.8074 17.9259 17.8074 17.7049C17.8074 15.6633 16.8849 14.0258 15.424 12.9224C13.9824 11.8341 12.0474 11.2824 9.98738 11.2824C7.92738 11.2824 5.99238 11.8341 4.55155 12.9224C3.08988 14.0258 2.16821 15.6641 2.16821 17.7049C2.16821 17.9259 2.25601 18.1379 2.41229 18.2942C2.56857 18.4505 2.78053 18.5383 3.00155 18.5383C3.22256 18.5383 3.43452 18.4505 3.5908 18.2942C3.74708 18.1379 3.83488 17.9259 3.83488 17.7049Z"
                            fill="black" />
                    </svg>
                </div>
                <div class="toolbar-label">Profile</div>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <!-- /toolbar  -->



     <!-- Login Modal -->
    <div class="modal fade modalCentered popup-quickadd" id="login">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                <div class="main-product-quickadd card-product">
                    
                    <div class="mb-4 text-center">
                        <h4 class="mb-2">Welcome Back!</h4>
                        <p>Login/Register to Your Account</p>
                    </div>
                    
                    <form id="loginForm" class="form-login">
                    <div class="login_box">
                        <div style="">
                            <?php
                                $countries = \App\Models\CountryModel::where('deleted', 0)
                                    ->orderBy('name', 'asc')
                                    ->get();
                            ?>
                            <fieldset class="mb_12">
                                <select class="form-select" name="country_code" aria-label="Default select example">
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->dial_code); ?>" 
                                        <?php echo e($country->dial_code == '231' ? 'selected' : ''); ?>>
                                         <?php echo e($country->dial_code); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </fieldset>
                            <span class="error-text country_code_error text-danger"></span>
                        </div>
                        <div style=" width: 75%; ">
                            <fieldset class="mb_12">
                                <input type="text" name="mobile" class="w-100" placeholder="Mobile number" oninput="this.value = this.value.replace(/\D/g, '').slice(0,10)" pattern="\d{9,10}">
                            </fieldset>
                            <span class="error-text phone_error mobile_error text-danger"></span>
                        </div>
                    </div>
                    <div class="bot">
                        <div class="button-wrap">
                            <button id="btnLogin" type="button" class="subscribe-button tf-btn animate-btn bg-dark-1 w-100">Login</button>
                            <!-- <button id="btnLogin" class="subscribe-button tf-btn animate-btn bg-dark-1 w-100" type="button"  data-bs-dismiss="modal" href="#otpVerifc" data-bs-toggle="modal">Login</button> -->
                            <!--<button type="button" data-bs-target="#login" data-bs-toggle="offcanvas"-->
                            <!--    class="tf-btn btn-out-line-dark2 w-100">Sign in</button>-->
                        </div>
                    </div>
                </form>
                
                    
                    
                    <div class="other-login mt-3">
                    <!-- <p class="text-sm text-center text-main-2 mb-2">Or Continue With</p> -->
                    <div class="d-flex justify-content-center align-items-center d-none">
                        <!--<a href="#" class="text-md mb_8 bg-dark p-3 rounded-circle border border-1 mx-2" style="width: 65px; height: 65px;">-->
                        <!--    <svg width="26" height="31" viewBox="0 0 26 31" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                        <!--        <g clip-path="url(#clip0_4208_1924)">-->
                        <!--        <path d="M24.433 10.727C24.259 10.862 21.187 12.593 21.187 16.442C21.187 20.894 25.096 22.469 25.213 22.508C25.195 22.604 24.592 24.665 23.152 26.765C21.868 28.613 20.527 30.458 18.487 30.458C16.447 30.458 15.922 29.273 13.567 29.273C11.272 29.273 10.456 30.497 8.59004 30.497C6.72404 30.497 5.42204 28.787 3.92504 26.687C2.19104 24.221 0.790039 20.39 0.790039 16.754C0.790039 10.922 4.58204 7.829 8.31404 7.829C10.297 7.829 11.95 9.131 13.195 9.131C14.38 9.131 16.228 7.751 18.484 7.751C19.339 7.751 22.411 7.829 24.433 10.727ZM17.413 5.282C18.346 4.175 19.006 2.639 19.006 1.103C19.006 0.89 18.988 0.674 18.949 0.5C17.431 0.557 15.625 1.511 14.536 2.774C13.681 3.746 12.883 5.282 12.883 6.839C12.883 7.073 12.922 7.307 12.94 7.382C13.036 7.4 13.192 7.421 13.348 7.421C14.71 7.421 16.423 6.509 17.413 5.282Z" fill="white"/>-->
                        <!--        </g>-->
                        <!--        <defs>-->
                        <!--        <clipPath id="clip0_4208_1924">-->
                        <!--        <rect width="24.42" height="30" fill="white" transform="translate(0.790039 0.5)"/>-->
                        <!--        </clipPath>-->
                        <!--        </defs>-->
                        <!--    </svg>-->
                        <!--</a>-->
                        <a href="#" class="text-md p-3 rounded-circle border border-1 mx-2" style="width: 65px; height: 65px;">
                            <svg class="icon" width="32" height="32" viewBox="0 0 32 32" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_235_18876)">
                                    <path
                                        d="M30.7919 13.218L17.7394 13.2174C17.163 13.2174 16.6958 13.6845 16.6958 14.2609V18.4306C16.6958 19.0068 17.163 19.4741 17.7393 19.4741H25.0897C24.2848 21.5629 22.7825 23.3122 20.8659 24.4237L24.0001 29.8493C29.0277 26.9416 32.0001 21.8398 32.0001 16.1287C32.0001 15.3155 31.9402 14.7342 31.8203 14.0796C31.7292 13.5823 31.2974 13.218 30.7919 13.218Z"
                                        fill="#167EE6" />
                                    <path
                                        d="M16.0002 25.7392C12.4031 25.7392 9.26282 23.7738 7.57625 20.8655L2.15088 23.9926C4.91182 28.7777 10.0839 32 16.0002 32C18.9025 32 21.6411 31.2186 24.0002 29.8568V29.8494L20.866 24.4237C19.4324 25.2552 17.7734 25.7392 16.0002 25.7392Z"
                                        fill="#12B347" />
                                    <path
                                        d="M24 29.8568V29.8493L20.8658 24.4237C19.4322 25.2551 17.7733 25.7391 16 25.7391V32C18.9023 32 21.641 31.2186 24 29.8568Z"
                                        fill="#0F993E" />
                                    <path
                                        d="M6.26088 16C6.26088 14.2269 6.74475 12.5681 7.57606 11.1346L2.15069 8.00745C0.781375 10.3591 0 13.0903 0 16C0 18.9098 0.781375 21.6409 2.15069 23.9926L7.57606 20.8654C6.74475 19.4319 6.26088 17.7731 6.26088 16Z"
                                        fill="#FFD500" />
                                    <path
                                        d="M16.0002 6.26088C18.3459 6.26088 20.5005 7.09437 22.1834 8.48081C22.5986 8.82281 23.2021 8.79813 23.5824 8.41781L26.5368 5.46344C26.9683 5.03194 26.9375 4.32562 26.4766 3.92575C23.6569 1.47956 19.9881 0 16.0002 0C10.0839 0 4.91182 3.22231 2.15088 8.00744L7.57625 11.1346C9.26282 8.22625 12.4031 6.26088 16.0002 6.26088Z"
                                        fill="#FF4B26" />
                                    <path
                                        d="M22.1833 8.48081C22.5984 8.82281 23.2019 8.79813 23.5822 8.41781L26.5366 5.46344C26.968 5.03194 26.9373 4.32562 26.4764 3.92575C23.6567 1.4795 19.9879 0 16 0V6.26088C18.3456 6.26088 20.5003 7.09437 22.1833 8.48081Z"
                                        fill="#D93F21" />
                                </g>
                                <defs>
                                    <clipPath>
                                        <rect width="32" height="32" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </a>
                    </div>
                </div>
                    <!--<a href="#" class="tf-btn btn-line-dark payment-link">More payment options</a>-->
                </div>
            </div>
        </div>
    </div>
    <!-- /Login Modal -->
    
    <!-- OTP Modal -->
    <div class="modal fade modalCentered popup-quickadd" id="otpVerifc">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                <div class="main-product-quickadd card-product">
                    
                    <div class="mb-4 text-center">
                        <h4 class="mb-2">OTP Verification</h4>
                        <p>Enter the OTP you have received </br> via SMS on <b id="otpMobileNumber"></b></p></p>
                    <!-- <a href="#" class="tf-btn btn-line-dark payment-link mt-3">Edit Mobile Number</a> -->
                    </div>
                    
                    <form action="#" class="form-login">
                        <div class="row">
                            <div class="col-3">
                                <fieldset class="mb_12">
                                    <input type="text" class="digit-input text-center" placeholder="" maxlength="1" pattern="[0-9]" oninput="handleInput(this)">
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="mb_12">
                                    <input type="text" class="digit-input text-center" placeholder="" maxlength="1" pattern="[0-9]" oninput="handleInput(this)">
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="mb_12">
                                    <input type="text" class="digit-input text-center" placeholder="" maxlength="1" pattern="[0-9]" oninput="handleInput(this)">
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="mb_12">
                                    <input type="text" class="digit-input text-center" placeholder="" maxlength="1" pattern="[0-9]" oninput="handleInput(this)">
                                </fieldset>
                            </div>
                            <span class="error-text otp_error text-danger"></span>
                        </div>
                        
                        <div class="bot">
                            <div class="button-wrap">
                                <!-- <button class="subscribe-button tf-btn animate-btn bg-dark-1 w-100" type="button" data-bs-dismiss="modal" href="#registModal" data-bs-toggle="modal">Submit</button> -->
                                 <button id="btnSubmitOtp" type="button" class="subscribe-button tf-btn animate-btn bg-dark-1 w-100">Submit</button>
                            </div>
                        </div>
                    </form>
                    
                    <script>
                    function handleInput(input) {
                        // Only allow numbers
                        input.value = input.value.replace(/[^0-9]/g, '');
                        
                        // If a digit was entered and there's a next input field, focus it
                        if (input.value.length === 1) {
                            const inputs = document.querySelectorAll('.digit-input');
                            const currentIndex = Array.from(inputs).indexOf(input);
                            
                            if (currentIndex < inputs.length - 1) {
                                inputs[currentIndex + 1].focus();
                            }
                        }
                    }
                    </script>
                
                    <!--<a href="#" class="tf-btn btn-line-dark payment-link">More payment options</a>-->
                </div>
            </div>
        </div>
    </div>
    <!-- /OTP Modal -->
    
    <!-- Register Modal -->
    <div class="modal fade modalCentered popup-quickadd" id="registModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                <div class="main-product-quickadd card-product">
                    
                    <div class="mb-4 text-center">
                        <h4 class="mb-2">Enter Your Details</h4>
                        <p>Use your real name so driver can identify you easier. This help make your rides safer.</b></p>
                    </div>
                    
                    <form id="registerForm" class="form-login">
                    <div class="">
                        <input type="hidden" id="register_country_code" name="country_code">
                        <input type="hidden" id="register_mobile" name="mobile">
                        <fieldset class="mb_12">
                            <input type="text" name="first_name" placeholder="First name">
                            <span class="error-text first_name_error text-danger"></span>
                        </fieldset>
                        <fieldset class="mb_12">
                            <input type="text" name="last_name" placeholder="Last name">
                             <span class="error-text last_name_error text-danger"></span>
                        </fieldset>
                        <fieldset class="email mb_12">
                            <input type="email" name="email" placeholder="Email*" required>
                            <span class="error-text email_error text-danger"></span>
                        </fieldset>
                    </div>
                    <div class="bot">
                        <div class="button-wrap">
                             <button id="btnRegister" type="button" class="subscribe-button tf-btn animate-btn bg-dark-1 w-100">Create an Account</button>
                            <!-- <button class="subscribe-button tf-btn animate-btn bg-dark-1 w-100" type="submit" data-bs-dismiss="modal" >Create an Account</button> -->
                            <!--<button type="button" data-bs-target="#login" data-bs-toggle="offcanvas"-->
                            <!--    class="tf-btn btn-out-line-dark2 w-100">Sign in</button>-->
                        </div>
                    </div>
                </form>
                
                    <!--<a href="#" class="tf-btn btn-line-dark payment-link">More payment options</a>-->
                </div>
            </div>
        </div>
    </div>
    <!-- /OTP Modal -->

    <!-- login -->
    <!-- <div class="offcanvas offcanvas-end popup-style-1 popup-login" id="login">
        <div class="canvas-wrapper">
            <div class="canvas-header popup-header">
                <span class="title">Log in</span>
                <button class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="canvas-body popup-inner">
                <form id="login-form" class="form-login" action="javascript:void(0)">
                    <fieldset class="email mb_12">
                        <input type="email" id="email" placeholder="Email*" autocomplete="off"  required>
                    </fieldset>
                    <fieldset class="password">
                        <input type="password" id="password" placeholder="Password*" autocomplete="new-password" required>
                    </fieldset>
                    <div class="bot">

                        <div class="button-wrap">
                            <button id="login-btn" class="subscribe-button tf-btn animate-btn d-inline-flex bg-dark-2 w-100" type="submit">Sign in</button>
                            <button type="button" data-bs-target="#register" data-bs-toggle="offcanvas" class="tf-btn btn-out-line-dark2 w-100">Create an account</button>
                        </div>
                    </div>
                </form>

                <div class="other-login d-none">
                    <p class="text-sm text-center text-main-2">Or sign in with:</p>
                    <a href="#" class="w-100 text-md mb_8">
                        <svg class="icon" width="32" height="32" viewBox="0 0 32 32" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="16" cy="16" r="16" fill="#3B5998" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M20.155 10.656L18.649 10.657C17.468 10.657 17.239 11.218 17.239 12.041V13.857H20.056L19.689 16.702H17.239V24H14.302V16.702H11.846V13.857H14.302V11.76C14.302 9.325 15.789 8 17.96 8C19 8 19.894 8.077 20.155 8.112V10.656ZM16 0C7.164 0 0 7.163 0 16C0 24.836 7.164 32 16 32C24.837 32 32 24.836 32 16C32 7.163 24.837 0 16 0Z"
                                fill="white" />
                        </svg>
                        FACEBOOK
                    </a>
                    <a href="#" class="w-100 text-md bg-dark">
                        <svg class="icon" width="32" height="32" viewBox="0 0 32 32" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_235_18876)">
                                <path
                                    d="M30.7919 13.218L17.7394 13.2174C17.163 13.2174 16.6958 13.6845 16.6958 14.2609V18.4306C16.6958 19.0068 17.163 19.4741 17.7393 19.4741H25.0897C24.2848 21.5629 22.7825 23.3122 20.8659 24.4237L24.0001 29.8493C29.0277 26.9416 32.0001 21.8398 32.0001 16.1287C32.0001 15.3155 31.9402 14.7342 31.8203 14.0796C31.7292 13.5823 31.2974 13.218 30.7919 13.218Z"
                                    fill="#167EE6" />
                                <path
                                    d="M16.0002 25.7392C12.4031 25.7392 9.26282 23.7738 7.57625 20.8655L2.15088 23.9926C4.91182 28.7777 10.0839 32 16.0002 32C18.9025 32 21.6411 31.2186 24.0002 29.8568V29.8494L20.866 24.4237C19.4324 25.2552 17.7734 25.7392 16.0002 25.7392Z"
                                    fill="#12B347" />
                                <path
                                    d="M24 29.8568V29.8493L20.8658 24.4237C19.4322 25.2551 17.7733 25.7391 16 25.7391V32C18.9023 32 21.641 31.2186 24 29.8568Z"
                                    fill="#0F993E" />
                                <path
                                    d="M6.26088 16C6.26088 14.2269 6.74475 12.5681 7.57606 11.1346L2.15069 8.00745C0.781375 10.3591 0 13.0903 0 16C0 18.9098 0.781375 21.6409 2.15069 23.9926L7.57606 20.8654C6.74475 19.4319 6.26088 17.7731 6.26088 16Z"
                                    fill="#FFD500" />
                                <path
                                    d="M16.0002 6.26088C18.3459 6.26088 20.5005 7.09437 22.1834 8.48081C22.5986 8.82281 23.2021 8.79813 23.5824 8.41781L26.5368 5.46344C26.9683 5.03194 26.9375 4.32562 26.4766 3.92575C23.6569 1.47956 19.9881 0 16.0002 0C10.0839 0 4.91182 3.22231 2.15088 8.00744L7.57625 11.1346C9.26282 8.22625 12.4031 6.26088 16.0002 6.26088Z"
                                    fill="#FF4B26" />
                                <path
                                    d="M22.1833 8.48081C22.5984 8.82281 23.2019 8.79813 23.5822 8.41781L26.5366 5.46344C26.968 5.03194 26.9373 4.32562 26.4764 3.92575C23.6567 1.4795 19.9879 0 16 0V6.26088C18.3456 6.26088 20.5003 7.09437 22.1833 8.48081Z"
                                    fill="#D93F21" />
                            </g>
                            <defs>
                                <clipPath>
                                    <rect width="32" height="32" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                        GOOGLE
                    </a>
                </div>
            </div>
        </div>
    </div> -->
    <!-- /login -->

    <!-- register -->
    <!-- <div class="offcanvas offcanvas-end popup-style-1 popup-register" id="register">
        <div class="canvas-wrapper">
            <div class="canvas-header popup-header">
                <span class="title">Create account</span>
                <button class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="canvas-body popup-inner">
                <form action="#" class="form-login">
                     <?php echo csrf_field(); ?>
                    <div class="">
                        <fieldset class="mb_12">
                            <input type="text" id="first_name" name="first_name" placeholder="First name" autocomplete="off">
                             <span class="text-danger error-text first_name_error"></span>
                        </fieldset>
                        <fieldset class="mb_12">
                            <input type="text" id="last_name" name="last_name" placeholder="Last name" autocomplete="off">
                            <span class="text-danger error-text last_name_error"></span>
                        </fieldset>
                        <fieldset class="email mb_12">
                            <input type="email" id="email_reg"  name="email_reg" placeholder="Email*" required autocomplete="new-email">
                            <span class="text-danger error-text email_error"></span>
                        </fieldset>
                        <fieldset class="password">
                            <input type="password" id="password" name="password" placeholder="Password*" required autocomplete="new-password">
                            <span class="text-danger error-text password_error"></span>
                        </fieldset>
                    </div>
                    <div class="bot">
                        <p class="text text-sm text-main-2">Sign up for early Sale access plus tailored new
                            arrivals, trends and promotions. To opt out, click unsubscribe in our emails.</p>
                        <div class="button-wrap">
                            <button class="subscribe-button tf-btn animate-btn bg-dark-2 w-100" id="register-btn" type="button">Sign
                                up</button>
                            <button type="button" data-bs-target="#login" data-bs-toggle="offcanvas"
                                class="tf-btn btn-out-line-dark2 w-100">Sign in</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div> -->
    <!-- /register -->

    <!-- Reset pass -->
    <!-- <div class="offcanvas offcanvas-end popup-style-1 popup-reset-pass" id="resetPass">
        <div class="canvas-wrapper">
            <div class="canvas-header popup-header">
                <span class="title">Reset Your Password</span>
                <button class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="canvas-body popup-inner">
                <form action="#" class="form-login">
                    <div class="">
                        <p class="text text-sm text-main-2">Forgot your password? No worries! Enter your registered
                            email to receive a link and securely reset it in just a few steps.</p>
                        <fieldset class="email mb_12">
                            <input type="email" placeholder="Enter Your Email*" required>
                        </fieldset>
                    </div>
                    <div class="bot">
                        <div class="button-wrap">
                            <button class="subscribe-button tf-btn animate-btn bg-dark-2 w-100" type="submit">Reset
                                Password</button>
                            <button type="button" data-bs-dismiss="offcanvas"
                                class="tf-btn btn-out-line-dark2 w-100">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div> -->
    <!-- /Reset pass -->

    <!-- search -->
    <div class="modal fade popup-search" id="search">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="header">
                    <button class="icon-close icon-close-popup" data-bs-dismiss="modal"></button>
                </div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="looking-for-wrap">
                                <div class="heading">What are you looking for?</div>
                                <!-- <form class="form-search">
                                    <fieldset class="text">
                                        <input type="text" placeholder="Search" class="" name="text" tabindex="0"
                                            value="" aria-required="true" required="">
                                    </fieldset>
                                    <button class="" type="submit">
                                        <i class="icon icon-search"></i>
                                    </button>
                                </form> -->
                                 <form class="form-search" id="mobile-search" action="<?php echo e(route('productssearch')); ?>" method="get">
                                    <fieldset class="text">
                                        <input type="text" 
                                            placeholder="Search product" 
                                            class="" 
                                            name="q" 
                                            id="mobile-search-input"
                                            value="<?php echo e(request('q')); ?>" 
                                            tabindex="0"
                                            aria-required="true" 
                                            required>
                                    </fieldset>
                                    <button class="" type="submit">
                                        <i class="icon icon-search"></i>
                                    </button>
                                </form>
                                <!-- <div class="popular-searches justify-content-md-center">
                                    <div class="text fw-medium">Popular searches:</div>
                                    <ul>
                                        <li><a class="link" href="#">Featured</a></li>
                                        <li><a class="link" href="#">Trendy</a></li>
                                        <li><a class="link" href="#">New</a></li>
                                        <li><a class="link" href="#">Sale</a></li>
                                    </ul>
                                </div> -->
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /search -->

    <!-- shoppingCart -->
    <div class="offcanvas offcanvas-end popup-style-1 popup-shopping-cart" id="shoppingCart">
        <div class="canvas-wrapper">
            <div class="popup-header">
                <span class="title">Shopping cart</span>
                <span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas"></span>
            </div>
            <div class="wrap">
                <div class="tf-mini-cart-threshold">
                    <!-- <div class="text">
                        Spend <span class="fw-medium">AED 100</span> more to get <span class="fw-medium">Free
                            Shipping</span>
                    </div> -->
                    <div class="tf-progress-bar tf-progress-ship d-none">
                        <div class="value" style="width: 0%;" data-progress="75">
                            <i class="icon icon-car"></i>
                        </div>
                    </div>
                </div>
                <div class="tf-mini-cart-wrap">
                    <div class="tf-mini-cart-main">
                        <div class="tf-mini-cart-sroll">
                            <div class="tf-mini-cart-items">
                                <div class="tf-mini-cart-item file-delete d-none">
                                    <div class="tf-mini-cart-image">
                                        <a href="#">
                                            <img class="lazyload"
                                                data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg"
                                                src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg" alt="img-product">
                                        </a>
                                    </div>
                                    <div class="tf-mini-cart-info">
                                        <div class="d-flex justify-content-between">
                                            <a class="title link text-md fw-medium" href="#">Apple
                                                AirPods Pro 2 Wireless Earbuds</a>
                                            <i class="icon icon-close remove fs-12"></i>
                                        </div>
                                        <p class="price-wrap text-sm fw-medium">
                                            <span class="new-price text-primary">USD 170.00</span>
                                            <span
                                                class="old-price text-decoration-line-through text-dark-1">USD 190.00</span>
                                        </p>
                                        <div class="wg-quantity small">
                                            <button class="btn-quantity minus-btn">-</button>
                                            <input class="quantity-product font-4" type="text" name="number" value="1">
                                            <button class="btn-quantity plus-btn">+</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="tf-mini-cart-item file-delete d-none">
                                    <div class="tf-mini-cart-image">
                                        <a href="#">
                                            <img class="lazyload"
                                                data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/ss-smart-watch.jpg"
                                                src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/ss-smart-watch.jpg" alt="img-product">
                                        </a>
                                    </div>
                                 
                                </div>
                            </div>
                            <div class="tf-minicart-recommendations d-none">
                                <div
                                    class="tf-minicart-recommendations-heading d-flex justify-content-between align-items-end">
                                    <div class="tf-minicart-recommendations-title text-md fw-medium">You may also
                                        like</div>
                                    <div class="d-flex gap-10">
                                        <div
                                            class="swiper-button-prev nav-swiper arrow-1 size-30 nav-prev-also-product">
                                        </div>
                                        <div
                                            class="swiper-button-next nav-swiper arrow-1 size-30 nav-next-also-product">
                                        </div>
                                    </div>
                                </div>
                                <div dir="ltr" class="swiper tf-swiper" data-swiper='{
                                        "slidesPerView": 1,
                                        "spaceBetween": 10,
                                        "speed": 800,
                                        "autoplay": "play",
                                        "observer": true,
                                        "observeParents": true,
                                        "slidesPerGroup": 1,
                                        "navigation": {
                                            "clickable": true,
                                            "nextEl": ".nav-next-also-product",
                                            "prevEl": ".nav-prev-also-product"
                                        }
                                    }'>
                                    <div class="swiper-wrapper">
                                       
                                        <div class="swiper-slide">
                                            <div class="tf-mini-cart-item line radius-16">
                                                <div class="tf-mini-cart-image">
                                                    <a href="#">
                                                        <img class="lazyload"
                                                            data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/ipad-pro11-mini.jpg"
                                                            src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/ipad-pro11-mini.jpg"
                                                            alt="img-product">
                                                    </a>
                                                </div>
                                                <div class="tf-mini-cart-info justify-content-center">
                                                    <a class="title link text-md fw-medium"
                                                        href="#">Apple iPad Pro 11-inch Wi-Fi</a>
                                                    <p class="price-wrap text-sm fw-medium">
                                                        <span class="new-price">USD 499.00</span>
                                                    </p>
                                                    <a href="#"
                                                        class="tf-btn animate-btn d-inline-flex bg-dark-2 w-max-content">Add
                                                        to cart</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tf-mini-cart-bottom">
                     
                        <div class="tf-mini-cart-bottom-wrap">
                            <div class="tf-cart-totals-discounts">
                                <div class="tf-cart-total text-xl fw-medium">Total:</div>
                                <div class="tf-totals-total-value text-xl fw-medium">USD 130.00 </div>
                            </div>
                            <!-- <div class="tf-cart-tax text-sm opacity-8">Taxes and shipping calculated at checkout
                            </div> -->
                            <!-- <div class="tf-cart-checkbox">
                                <div class="tf-checkbox-wrapp">
                                    <input class="" type="checkbox" id="CartDrawer-Form_agree" name="agree_checkbox">
                                    <div>
                                        <i class="icon-check"></i>
                                    </div>
                                </div>
                                <label for="CartDrawer-Form_agree" class="text-sm">
                                    I agree with the
                                    <a href="#" title="Terms of Service" class="fw-medium">terms
                                        and conditions</a>
                                </label>
                            </div> -->
                            <div class="tf-mini-cart-view-checkout">
                                <?php if(auth()->guard()->guest()): ?>
                                    
                                        <!--<a href="#login" data-bs-dismiss="offcanvas" data-bs-toggle="modal" -->
                                        <!--class="tf-btn animate-btn d-inline-flex bg-dark-2 w-100 justify-content-center"><span>Check-->
                                        <!--    out</span></a>-->
                                        
                                        <a href="#!" class="tf-btn animate-btn d-inline-flex bg-dark-2 w-100 justify-content-center" id="goToLogin">
                                          <span>Check out</span>
                                        </a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('checkout')); ?>"
                                class="tf-btn animate-btn d-inline-flex bg-dark-2 w-100 justify-content-center"><span>Check
                                    out</span></a>
                                <?php endif; ?>
                                
                                <a href="<?php echo e(route('cart')); ?>"
                                    class="tf-btn btn-out-line-dark2 w-100 justify-content-center">View cart</a>
                            </div>
                        </div>
                    </div>
                  
                
                </div>
            </div>
        </div>
    </div>
    <!-- /shoppingCart -->

    <!-- modal quickView -->
    <div class="modal fade modalCentered modal-quick-view" id="quickView">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                <div class="tf-product-media-wrap">
                    <div dir="ltr" class="swiper tf-single-slide">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide" data-color="black">
                                <div class="item">
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide" data-color="red">
                                <div class="item">
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-red.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-red.jpg" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide" data-color="pink">
                                <div class="item">
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-pink.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-pink.jpg" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-button-prev nav-swiper arrow-1 nav-prev-cls single-slide-prev"></div>
                        <div class="swiper-button-next nav-swiper arrow-1 nav-next-cls single-slide-next"></div>
                    </div>
                </div>
                <div class="tf-product-info-wrap">
                    <div class="tf-product-info-inner">
                        <div class="tf-product-heading">
                            <h6 class="product-name"><a href="#" class="link">Apple AirPods Pro 2
                                    Wireless Earbuds</a></h6>
                            <div class="product-price">
                                <h6 class="price-new price-on-sale">USD 170.00</h6>
                                <h6 class="price-old">USD 190.00</h6>
                                <span class="badge-sale">20% Off</span>
                            </div>
                            <p class="text">Wireless earbuds with a sleek, ergonomic design for all-day comfort.
                                Features active noise cancellation, touch controls, and a long-lasting battery.</p>
                        </div>
                        <div class="tf-product-variant">
                            <div class="variant-picker-item variant-color">
                                <div class="variant-picker-label">
                                    Color:<span class="variant-picker-label-value value-currentColor">Black</span>
                                </div>
                                <div class="variant-picker-values">
                                    <div class="hover-tooltip color-btn active" data-color="black">
                                        <span class="check-color bg-dark"></span>
                                        <span class="tooltip">Black</span>
                                    </div>
                                    <div class="hover-tooltip color-btn" data-color="red">
                                        <span class="check-color bg-red-2"></span>
                                        <span class="tooltip">Red</span>
                                    </div>
                                    <div class="hover-tooltip color-btn" data-color="pink">
                                        <span class="check-color bg-light-pink-10"></span>
                                        <span class="tooltip">Pink</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tf-product-total-quantity">
                            <div class="group-btn">
                                <div class="wg-quantity">
                                    <button class="btn-quantity minus-btn">-</button>
                                    <input class="quantity-product font-4" type="text" name="number" value="1">
                                    <button class="btn-quantity plus-btn">+</button>
                                </div>
                                <a href="#shoppingCart" data-bs-toggle="offcanvas" class="tf-btn hover-primary">Add to
                                    cart</a>
                            </div>
                            <a href="#" class="tf-btn w-100 animate-btn paypal btn-primary">Buy It Now</a>
                            <a href="#" class="more-choose-payment link">More payment options</a>
                        </div>
                        <a href="#" class="view-details link">View full details <i
                                class="icon icon-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /modal quickView -->

    <!-- quick add -->
    <div class="modal fade modalCentered popup-quickadd" id="quickAdd">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                <div class="main-product-quickadd card-product">
                    <div class="item-product-info">
                        <div class="product-img">
                            <img class="img-product lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg"
                                src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg" alt="image-product">
                        </div>
                        <div class="content-box">
                            <a href="#" class="name-product link text-lg">Apple AirPods Pro 2 Wireless
                                Earbuds</a>
                            <div class="price-show-badge">
                                <div class="price-wrap">
                                    <span class="price-new">USD 170.00</span>
                                    <span class="price-old">USD 190.00</span>
                                </div>
                                <span class="on-sale-item">20% Off</span>
                            </div>
                        </div>
                    </div>
                    <div class="item-product-variant">
                        <div class="quickadd-variant-color">
                            <div class="variant-label text-md">Color: <span class="variant-value">Black</span></div>
                            <ul class="list-color-product">
                                <li class="list-color-item color-swatch hover-tooltip tooltip-bot active">
                                    <span class="tooltip color-label">Black</span>
                                    <span class="swatch-value bg-dark"></span>
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg" alt="image-product">
                                </li>
                                <li class="list-color-item color-swatch hover-tooltip tooltip-bot">
                                    <span class="tooltip color-label">Red</span>
                                    <span class="swatch-value bg-red-2"></span>
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-red.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-red.jpg" alt="image-product">
                                </li>
                                <li class="list-color-item color-swatch hover-tooltip tooltip-bot">
                                    <span class="tooltip color-label">Pink</span>
                                    <span class="swatch-value bg-light-pink-10"></span>
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-pink.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-pink.jpg" alt="image-product">
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="item-product-quantity">
                        <div class="label text-md">Quantity</div>
                        <div class="wg-quantity">
                            <button class="btn-quantity minus-btn">-</button>
                            <input class="quantity-product font-4" type="text" name="number" value="1">
                            <button class="btn-quantity plus-btn">+</button>
                        </div>
                    </div>
                    <div class="item-product-group-btn">
                        <a href="#shoppingCart" data-bs-toggle="offcanvas" class="tf-btn animate-btn atc">Add to
                            cart</a>
                        <a href="#" class="box-icon"><i class="icon icon-heart"></i></a>
                        <a href="javascript:void(0);" class="box-icon btn-compare"><i class="icon icon-compare"></i></a>
                        <a href="#" class="tf-btn btn-primary animate-btn w-100">Buy It Now</a>
                    </div>
                    <a href="#" class="tf-btn btn-line-dark payment-link">More payment options</a>
                </div>
            </div>
        </div>
    </div>
    <!-- /quick add -->

    <!-- compare  -->
    <div class="modal modalCentered fade modal-compare" id="compare">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <span class="icon icon-close btn-hide-popup" data-bs-dismiss="modal"></span>
                <div class="modal-compare-wrap list-file-delete">
                    <h6 class="title text-center">Compare Products</h6>
                    <div class="tf-compare-inner">
                        <div class="tf-compare-list">
                            <div class="tf-compare-item file-delete">
                                <span class="icon-close remove"></span>
                                <a href="#" class="image">
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/airpod-pro-black.jpg" alt="">
                                </a>
                                <div class="content">
                                    <div class="text-title">
                                        <a class="link text-line-clamp-2" href="#">Apple AirPods Pro 2
                                            Wireless Earbuds</a>
                                    </div>
                                    <p class="price-wrap">
                                        <span class="new-price text-primary">USD 170.00</span>
                                        <span class="old-price text-decoration-line-through text-dark-1">USD 190.00</span>
                                    </p>
                                </div>
                            </div>
                            <div class="tf-compare-item file-delete">
                                <span class="icon-close remove"></span>
                                <a href="#" class="image">
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/earbuds2-black.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/earbuds2-black.jpg" alt="">
                                </a>
                                <div class="content">
                                    <div class="text-title">
                                        <a class="link text-line-clamp-2" href="#">Samsung Galaxy S20
                                            FE 5G, 128GB</a>
                                    </div>
                                    <p class="price-wrap">
                                        <span class="new-price text-primary">USD 130.00</span>
                                        <span class="old-price text-decoration-line-through text-dark-1">USD 150.00</span>
                                    </p>
                                </div>
                            </div>
                            <div class="tf-compare-item file-delete">
                                <span class="icon-close remove"></span>
                                <a href="#" class="image">
                                    <img class="lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/ss-smart-watch.jpg"
                                        src="<?php echo e(asset('')); ?>front_end/assets/images/products/electronic/ss-smart-watch.jpg" alt="">
                                </a>
                                <div class="content">
                                    <div class="text-title">
                                        <a class="link text-line-clamp-2" href="#">Samsung Galaxy 5
                                            LTE Smart Watch</a>
                                    </div>
                                    <p class="price-wrap">
                                        <span class="new-price">USD 170.00</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tf-compare-buttons justify-content-center">
                        <a href="#" class="tf-btn animate-btn justify-content-center">Compare</a>
                        <div class="tf-btn btn-out-line-dark justify-content-center clear-file-delete"><span>Clear
                                All</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /compare  -->


      <!-- Size guide -->
    <div class="modal fade modalCentered modal-find-size" id="sizeGuide">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="header">
                    <div class="heading">Size Guide</div>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <div class="tf-rte">
                    <div class="tf-table-res-df">
                        <div class="title">Size Chart</div>
                        <table class="tf-sizeguide-table">
                            <thead>
                                <tr>
                                    <th>Size</th>
                                    <th>US</th>
                                    <th>Chest</th>
                                    <th>Waist</th>
                                    <th>Hip</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>XS</td>
                                    <td>2</td>
                                    <td>32</td>
                                    <td>24 - 25</td>
                                    <td>33 - 34</td>
                                </tr>
                                <tr>
                                    <td>S</td>
                                    <td>4</td>
                                    <td>34 - 35</td>
                                    <td>26 - 27</td>
                                    <td>35 - 26</td>
                                </tr>
                                <tr>
                                    <td>M</td>
                                    <td>6</td>
                                    <td>36 - 37</td>
                                    <td>28 - 29</td>
                                    <td>38 - 40</td>
                                </tr>
                                <tr>
                                    <td>L</td>
                                    <td>8</td>
                                    <td>38 - 29</td>
                                    <td>30 - 31</td>
                                    <td>42 - 44</td>
                                </tr>
                                <tr>
                                    <td>XL</td>
                                    <td>10</td>
                                    <td>40 - 41</td>
                                    <td>32 - 33</td>
                                    <td>45 - 47</td>
                                </tr>
                                <tr>
                                    <td>XXL</td>
                                    <td>12</td>
                                    <td>42 - 43</td>
                                    <td>34 - 35</td>
                                    <td>48 - 50</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tf-page-size-chart-content">
                        <div>
                            <div class="title">Style Measurements:</div>
                            <ul>
                                <li class="text">1. Chest</li>
                                <li class="text-main">Measure at the fullest part of your chest, keeping the tape
                                    parallel to the floor.</li>
                                <li class="text">2. Waist</li>
                                <li class="text-main">Measure at the smallest part of your waist. This is usually below
                                    the rib cage and above the hip bone.</li>
                                <li class="text">3. Hip</li>
                                <li class="text-main">Measure at the fullest part of your seat, keeping the tape
                                    parallel to the floor.</li>
                            </ul>
                        </div>
                        <div class="text-md-end text-center">
                            <img class="sizechart lazyload" data-src="<?php echo e(asset('')); ?>front_end/assets/images/section/size-guide.png"
                                src="<?php echo e(asset('')); ?>front_end/assets/images/section/size-guide.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Size guide -->

   

    <!-- ask question  -->
    <div class="modal modalCentered fade  modal-ask-question popup-style-2" id="askQuestion">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="title text-xl-2 fw-medium">Ask a Question</span>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <form class="form-ask-question">
                    <div class="cols mb_15 flex-md-nowrap flex-wrap">
                        <fieldset class="">
                            <div class="text">Your name*</div>
                            <input type="text" placeholder="" class="" name="text" tabindex="2" value=""
                                aria-required="true" required="">
                        </fieldset>
                        <fieldset class="">
                            <div class="text">Your phone number</div>
                            <input type="number" placeholder="" class="" name="text" tabindex="2" value=""
                                aria-required="true">
                        </fieldset>
                    </div>
                    <fieldset class="mb_15">
                        <div class="text">Your email*</div>
                        <input type="email" placeholder="" class="" name="text" tabindex="2" value=""
                            aria-required="true" required="">
                    </fieldset>
                    <fieldset class="">
                        <div class="text">Message*</div>
                        <textarea name="message" rows="4" placeholder="" class="" tabindex="2" aria-required="true"
                            required=""></textarea>
                    </fieldset>
                    <div class="text-center">
                        <button type="submit" class="tf-btn animate-btn d-inline-flex justify-content-center"><span>Send
                                Message</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /ask question  -->

     <!-- share social  -->
    <div class="modal modalCentered fade  modal-share-social popup-style-2" id="shareSocial">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="title text-xl-2 fw-medium">Share</span>
                    <span class="icon-close icon-close-popup" data-bs-dismiss="modal"></span>
                </div>
                <div class="wrap-code style-1">
                    <div class="coppyText" id="coppyText"><?php echo e(url()->full()); ?></div>
                    <div class="btn-coppy-text tf-btn animate-btn d-inline-flex w-max-content" id="btn-coppy-text">Copy
                    </div>
                </div>
                <ul class="topbar-left tf-social-icon style-1">
                        <li><a href="#" class="social-item social-facebook share-facebook"><i class="icon icon-fb"></i></a></li>
                <li><a href="#" class="social-item social-twitter share-twitter"><i class="icon icon-x"></i></a></li>
                <li><a href="#" class="social-item social-pinterest share-pinterest"><i class="icon icon-pinterest"></i></a></li>
                <li><a href="#" class="social-item social-linkedin share-linkedin"><i class="icon icon-linkedin"></i></a></li>
                
                </ul>
            </div>
        </div>
    </div>
    <!-- /share social  -->


    <div class="modal fade" id="phoneOtpModal" tabindex="-1" aria-labelledby="phoneOtpLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 shadow-lg">
      
      <div class="modal-header border-0">
        <h5 class="modal-title" id="phoneOtpLabel">Verify Phone Number</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body text-center">
        <p class="mb-3">
          Enter the OTP sent via SMS on 
          <strong id="otpPhoneDisplay"></strong>
        </p>

        <form id="otpForm" class="d-flex justify-content-center gap-2 mb-2">
          <input type="text" class="otp-input form-control text-center" maxlength="1" oninput="moveNext(this)" />
          <input type="text" class="otp-input form-control text-center" maxlength="1" oninput="moveNext(this)" />
          <input type="text" class="otp-input form-control text-center" maxlength="1" oninput="moveNext(this)" />
          <input type="text" class="otp-input form-control text-center" maxlength="1" oninput="moveNext(this)" />
        </form>

        <span class="error-text otp_error text-danger small"></span>
      </div>

      <div class="modal-footer border-0">
        <button id="btnVerifyOtp" type="button" class="btn btn-dark w-100">Submit</button>
      </div>
    </div>
  </div>
</div>

    <!-- Javascript -->
    
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/bootstrap.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/jquery.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/swiper-bundle.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/carousel.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/bootstrap-select.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/lazysize.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/jassets/s/count-down.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/wow.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/jassets/s/multiple-modal.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/drift.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/nouislider.min.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/main.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/shop.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/sibforms.js" defer></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/jquery.star-rating-svg.js"></script>
    <script src="<?php echo e(asset('')); ?>front_end/assets/js/jquery.rateyo.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/js/intlTelInput.min.js"></script>
    <!-- <script>
        window.REQUIRED_CODE_ERROR_MESSAGE = 'Please choose a country code';
        window.LOCALE = 'en';
        window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

        window.REQUIRED_ERROR_MESSAGE = "This field cannot be left blank. ";

        window.GENERIC_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

        window.translation = {
            common: {
                selectedList: '{quantity} list selected',
                selectedLists: '{quantity} lists selected'
            }
        };

        var AUTOHIDE = Boolean(0);
    </script> -->

    <!--<script src="<?php echo e(asset('')); ?>front_end/assets/js/photoswipe-lightbox.umd.min.js"></script>-->
    <!--<script src="<?php echo e(asset('')); ?>front_end/assets/js/photoswipe.umd.min.js"></script>-->
    
  
    <script>
        // $(document).ready(function () {
        //     $('#register-btn').click(function (e) {
        //         e.preventDefault();
        //         let $btn = $(this);
        //         $btn.prop('disabled', true).text('Loading...');

        //         let formData = {
        //             first_name: $('#first_name').val(),
        //             last_name: $('#last_name').val(),
        //             email: $('#email_reg').val(),
        //             password: $('#password').val(),
        //             _token: $('input[name="_token"]').val(),
        //         };

        //         $.ajax({
        //             url: "<?php echo e(route('register')); ?>",
        //             method: 'POST',
        //             data: formData,
        //             beforeSend: function () {
        //                 $('span.error-text').text('');
        //             },
        //             success: function (response) {
        //                 if (response.status === 'success') {
        //                     Swal.fire({
        //                         toast: true,
        //                         position: 'top-end', 
        //                         icon: 'success',
        //                         title: 'Registration Successful!',
        //                         showConfirmButton: true,
        //                         confirmButtonText: 'Go to Login',
        //                         confirmButtonColor: '#000000', 
        //                         timer: 3000, 
        //                         timerProgressBar: true, 
        //                     }).then((result) => {
                                
        //                         if (result.isConfirmed) {
        //                             window.location.href = "<?php echo e(route('login')); ?>"; 
        //                         }
        //                     });

                            
        //                     setTimeout(() => {
        //                         window.location.href = "<?php echo e(route('login')); ?>"; 
        //                     }, 3000);
        //                 }
        //             },
        //             error: function (response) {
        //                 $.each(response.responseJSON.errors, function (key, value) {
        //                     $('span.' + key + '_error').text(value[0]);
        //                 });
        //             },
        //             complete: function () {
        //                 // Re-enable button and restore text after AJAX finishes
        //                 $btn.prop('disabled', false).text('Sign up');
        //             }
        //         });
        //     });
        // });

        // $(document).on('click', '#login-btn', function (e) {
        //     e.preventDefault();
        //     let $btn = $(this);
        //     $btn.prop('disabled', true).text('Loading...');

        //     // Get form data
        //     const email = $('#email').val();
        //     const password = $('#password').val();

        //     $.ajax({
        //         url: "<?php echo e(route('login')); ?>",
        //         method: "POST",
        //         data: {
        //             _token: "<?php echo e(csrf_token()); ?>",
        //             email: email,
        //             password: password,
        //         },
        //         success: function (response) {
        //             Swal.fire({
        //                 toast: true,
        //                 position: 'top-end',
        //                 icon: 'success',
        //                 title: response.message,
        //                 showConfirmButton: false,
        //                 timer: 3000,
        //                 timerProgressBar: true,
        //             });

        //             setTimeout(() => {
        //                 window.location.href = response.redirect_url;
        //             }, 3000);
        //         },
        //         error: function (xhr) {
        //             let message = xhr.responseJSON.message || 'An error occurred.';
        //             Swal.fire({
        //                 toast: true,
        //                 position: 'center',
        //                 icon: 'error',
        //                 title: message,
        //                 showConfirmButton: false,
        //                 timer: 3000,
        //                 timerProgressBar: true,
        //             });
        //         },
        //         complete: function () {
        //             // Re-enable button and restore text after AJAX finishes
        //             $btn.prop('disabled', false).text('Log in');
        //         }
        //     });
        // });

        
        
    </script>
    <script>
$(document).ready(function () {
    function clearErrors() {
        $('span.error-text').text('');
    }
    

    // Step 1: Login button click
    $('#btnLogin').click(function () {
        clearErrors();
        let $btn = $(this);
        $btn.prop('disabled', true).text('Loading...');
        let country_code = $('#login select[name="country_code"]').val();
        let mobile = $('#login input[name="mobile"]').val();
        let isValid = true;

        // Client-side validation
        if (!country_code) {
            $('span.country_code_error').text("Please select country code");
            isValid = false;
        }
        if (!mobile) {
            
            $('span.phone_error').text("Phone number is required");
            isValid = false;
        } else if (!/^[0-9]+$/.test(mobile)) {
            $('span.phone_error').text("Phone number must be digits only");
            isValid = false;
        } else if (mobile.length < 7 || mobile.length > 15) {
            $('span.phone_error').text("Phone number must be 7–15 digits");
            isValid = false;
        }

        if (!isValid) {
           $btn.prop('disabled', false).text('Login');
            return;
        }
        
        $.ajax({
            url: "<?php echo e(route('sendLoginOtp')); ?>",
            method: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                dial_code: country_code,
                phone: mobile
            },
            success: function (response) {
                if (response.status === "user_exists") {

                    $('#login').modal('hide');
                    $('#otpVerifc').modal('show');
                    $('#otpMobileNumber').text("+" + country_code + " " + mobile);

                    $('#btnSubmitOtp').data('action', 'login').data('dial_code', country_code).data('phone', mobile);
                } else if (response.status === "user_not_found") {
                    // ❌ User not found → Open Register modal
                    $('#login').modal('hide');
                    $('#registModal').modal('show');
                    $('#register_country_code').val(country_code);
                    $('#register_mobile').val(mobile);
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, value) {
                    $('span.' + key + '_error').text(value[0]);
                });
            },
            complete: function () {
                $btn.prop('disabled', false).text('Login');
            }
        });
    });

    // Step 2: Submit OTP
    $('#btnSubmitOtp').click(function () {
        clearErrors();
        let $btn = $(this);
        $btn.prop('disabled', true).text('Verifying...');
        let otp = "";
        $('.digit-input').each(function () {
            otp += $(this).val();
        });
         let action = $(this).data('action');
        let dial_code = $(this).data('dial_code');
        let phone = $(this).data('phone');
        let url = action === 'login' ? "<?php echo e(route('confirmLoginOtp')); ?>" : "<?php echo e(route('confirmRegisterOtp')); ?>";
       let currentUrl = window.location.href;
        $.ajax({
            url: url, // can be confirmRegisterOtp if registering
            method: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                dial_code: dial_code,
                phone: phone,
                otp: otp,
                intended_url: currentUrl,
            },
            success: function (response) {
                if (response.status === "success") {
                   // window.location.href = response.redirect_url; // ✅ redirect after login
                    window.location.href = response.redirect_url || "<?php echo e(route('userdashboard')); ?>";
                } else {
                    $('span.otp_error').text("Invalid OTP, please try again.");
                    
                }
            },
              error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                if (errors) {
                    $.each(errors, function (key, value) {
                        $('span.' + key + '_error').text(value[0]);
                    });
                } else {
                    $('span.otp_error').text(xhr.responseJSON.message);
                }
            },
            complete: function () {
                $btn.prop('disabled', false).text('Submit OTP');
            }
        });
    });

    // Step 3: Register and send OTP
    $('#btnRegister').click(function () {
         clearErrors();
        let $btn = $(this);
         $btn.prop('disabled', true).text('Registering...');
        let fname = $('#registModal input[name="first_name"]').val();
        let lname = $('#registModal input[name="last_name"]').val();
        let email = $('#registModal input[name="email"]').val();
        let country_code = $('#register_country_code').val();
        let mobile = $('#register_mobile').val();

         let isValid = true;

        // JS validation
        if (!fname) { $('span.first_name_error').text("First name is required"); isValid = false; }
        if (!lname) { $('span.last_name_error').text("Last name is required"); isValid = false; }
        if (!email) {
            $('span.email_error').text("Email is required");
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            $('span.email_error').text("Invalid email format");
            isValid = false;
        }

        if (!isValid) {
            $btn.prop('disabled', false).text('Create an Account');
            return;
        }

        $.ajax({
            url: "<?php echo e(route('sendRegisterOtp')); ?>",
            method: "POST",
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                first_name: fname,
                last_name: lname,
                email: email,
                dial_code: country_code,
                phone: mobile
            },
            success: function (response) {
                if (response.status === "otp_sent") {
                    $('#registModal').modal('hide');
                    $('#otpVerifc').modal('show');
                    $('#otpMobileNumber').text("+" + country_code + " " + mobile);

                    // Switch OTP handler to registration confirm
                   // $('#btnSubmitOtp').data('action', 'register');
                    $('#btnSubmitOtp').data('action', 'register').data('dial_code', country_code).data('phone', mobile);
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function (key, value) {
                    $('span.' + key + '_error').text(value[0]);
                });
            },
            complete: function () {
                $btn.prop('disabled', false).text('Create an Account');
            }
        });
    });

});
</script>
    <script>
        $(document).ready(function () {
            // Swal Toast Configuration
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });

            // Handle Add/Edit Form Submission
            $('#address-form').on('submit', function (e) {
                e.preventDefault();

                let addressId = $('#address_id').val();
                let url = addressId 
                    ? `<?php echo e(url('/userdashboard/addresses')); ?>/${addressId}` 
                    : `<?php echo e(url('/userdashboard/addresses')); ?>`;
                let method = addressId ? 'POST' : 'POST';

                // Clear previous errors
                $('.text-danger').text('');

                $.ajax({
                    url: url,
                    type: method,
                    data: $(this).serialize(),
                    success: function (response) {
                        if (response.status === 'success') {
                            Toast.fire({
                                icon: 'success',
                                title: response.message,
                            });
                            setTimeout(() => location.reload(), 2000);
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            // Display validation errors
                            let errors = xhr.responseJSON.errors;
                            for (const field in errors) {
                                $(`#error-${field}`).text(errors[field][0]);
                            }
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Something went wrong!',
                            });
                        }
                    }
                });
            });

            // Populate Form for Edit
            $('.edit-address').on('click', function (e) {
                e.preventDefault();
                let addressId = $(this).data('id');
                let editUrl = `<?php echo e(url('/userdashboard/addresses')); ?>/${addressId}/edit`;

                $.ajax({
                    url: editUrl,
                    type: 'GET',
                    success: function (response) {
                        if (response.status === 'success') {
                            let address = response.address;
                            $('#address_id').val(address.id);
                            $('#full_name').val(address.full_name);
                            $('#dial_code').val(address.dial_code);
                            $('#phone').val(address.phone);
                            $('#address').val(address.address);
                            $('#country_id').val(address.country_id);
                            $('#area_id').val(address.area_id);
                            $('#city_id').val(address.city_id);
                            $('#address_type').val(address.address_type);

                            $('#location').val(address.location);
                            $('#apartment').val(address.apartment);
                            $('#building_name').val(address.building_name);
                            $('#street').val(address.street);
                            $('#land_mark').val(address.land_mark);
                            
                           $('.btn-add-address').trigger('click');
                        }
                    }
                });
            });
            $('.make-default').on('click', function (e) {
                e.preventDefault();

                let addressId = $(this).data('id');
                let makeDefaultUrl = `<?php echo e(url('/userdashboard/addresses')); ?>/${addressId}/make-default`;
                
                $.ajax({
                    url: makeDefaultUrl,
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            // Update the UI
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                
                            });

                            // Change the UI to reflect the new primary address
                            location.reload();
                        }
                    },
                    error: function (xhr) {
                    
                        Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Something went wrong!',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                    }
                });
            });
        });

        $(document).ready(function () {
            $('.form-edit-account').on('submit', function (e) {
                e.preventDefault();

                var $form = $(this);
                var $btn = $form.find('button[type="submit"]');

                var form = $form[0]; // DOM element
                var formData = new FormData(form);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'))

                $btn.prop('disabled', true).text('Loading...'); // Disable button and show loading

                $.ajax({
                    url: "<?php echo e(route('update-profile')); ?>",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Profile Updated!',
                                text: response.message,
                                timer: 3000,
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-end'
                            });

                            setTimeout(function () {
                                window.location.href = response.redirect_url;
                            }, 3000);
                        }
                    },
                    error: function (response) {
                        var errors = response.responseJSON.errors;

                        // Remove previous errors
                        $form.find('.tf-field').removeClass('has-error');
                        $form.find('.error-message').remove();

                        $.each(errors, function (key, value) {
                            var field = $form.find('[name="' + key + '"]');
                            field.closest('.tf-field').addClass('has-error');
                            field.after('<div class="error-message text-danger">' + value[0] + '</div>');
                        });
                    },
                    complete: function () {
                        // Re-enable button after request
                        $btn.prop('disabled', false).text('Save Changes');
                    }
                });
            });

            // Image preview functionality
            $('.custom-img-upload').on('change', function () {
                var input = this;
                var $preview = $(this).closest('.profile-img').find('.img-preview');

                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $preview.attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            });
        });

    </script>
    
    <script>
        $(document).on('click', '.select-item', function () {
            var sortValue = $(this).data('sort-value');
            $('#SortByInput').val(sortValue);
            $('#sortForm').submit();
        });
    </script>
    <?php if(Route::currentRouteName() === 'categoryproducts'): ?>
    <script>
    $(document).ready(function() {

        // Category change
        if ($("#price-value-range").length > 0) {
            var skipSlider = document.getElementById("price-value-range");
            var skipValues = [
                document.getElementById("price-min-value"),
                document.getElementById("price-max-value"),
            ];

            var minRange = parseInt(skipSlider.getAttribute("data-min"), 10) || 0;
            var maxRange = parseInt(skipSlider.getAttribute("data-max"), 10) || 10000;

            var startPrice = parseInt(skipSlider.getAttribute("data-start"), 10) || minRange;
            var endPrice   = parseInt(skipSlider.getAttribute("data-end"), 10) || maxRange;

            noUiSlider.create(skipSlider, {
                start: [startPrice, endPrice], // use request values
                connect: true,
                step: 1,
                range: {
                    min: minRange,
                    max: maxRange,
                },
                format: {
                    from: function (value) {
                        return parseInt(value, 10);
                    },
                    to: function (value) {
                        return parseInt(value, 10);
                    },
                },
            });

            // update values on slider move
            skipSlider.noUiSlider.on("update", function (val, handle) {
                skipValues[handle].innerText = val[handle];
            });
        }

        $('input[name="category"]').on('change', function() {
            let newCategoryId = $(this).data('id');
            applyFilters(newCategoryId);
        });
        // Price reset button
        $('#reset-price').on('click', function() {
            let min = $('#price-value-range').data('min');
            let max = $('#price-value-range').data('max');
            $('#price-min-value').text(min);
            $('#price-max-value').text(max);

            // If you're using a slider plugin, also reset it here
            if ($('#price-value-range')[0].noUiSlider) {
                $('#price-value-range')[0].noUiSlider.set([min, max]);
            }

            applyFilters();
        });

        // Detect slider changes (noUiSlider style)
        if ($('#price-value-range')[0].noUiSlider) {
            $('#price-value-range')[0].noUiSlider.on('update', function(values) {
                let min = Math.round(values[0]);
                let max = Math.round(values[1]);
                $('#price-min-value').text(min);
                $('#price-max-value').text(max);
            });

            // Apply filter only after sliding stops
            $('#price-value-range')[0].noUiSlider.on('change', function() {
                applyFilters();
            });
        }

        $('#reset-filter').on('click', function() {
            let url = "<?php echo e(route('categoryproducts', ':id')); ?>";
            url = url.replace(':id', <?php echo e($categoryId); ?>);
            window.location.href = url;
        });

        function applyFilters(categoryId = null) {
            let catId = categoryId ? categoryId : <?php echo e($categoryId); ?>;

            let url = "<?php echo e(route('categoryproducts', ':id')); ?>";
            url = url.replace(':id', catId);

            let startPrice = $('#price-min-value').text().trim();
            let endPrice   = $('#price-max-value').text().trim();

            let sortBy = $('#SortByInput').val() || '';

            let queryParams = [];
            if (startPrice) queryParams.push('start_price=' + startPrice);
            if (endPrice) queryParams.push('end_price=' + endPrice);
            if (sortBy) queryParams.push('SortBy=' + sortBy);

            if (queryParams.length > 0) {
                url += '?' + queryParams.join('&');
            }

            window.location.href = url;
        }

    });

    
    </script>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            $('#search-input').on('keyup', function(e) {
                var query = $(this).val();

                // if (query.length < 2) {
                //     $('#autocomplete-results').hide();
                //     return;
                // }

                if (e.keyCode === 13) {
                    $('#header-search').submit();
                }

                $.ajax({
                    url: "<?php echo e(route('productsuggestions')); ?>",
                    method: "GET",
                    data: { q: query },
                    headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' },
                    success: function(response) {
                        var resultsHtml = '';
                        if (response.length > 0) {
                            response.forEach(function(product) {
                                resultsHtml += `
                                    <li>
                                        <a class="search-result-item" href="${product.url}">
                                            <div class="img-box">
                                                <img class="lazyload" src="${product.image}" alt="${product.product_name}">
                                            </div>
                                            <div class="box-content">
                                                <p class="title link">${product.product_name}</p>
                                                <div class="price">
                                                    <span class="new-price">USD ${product.sale_price}</span>
                                                    ${product.regular_price > product.sale_price ? `<span class="old-price old-line">USD ${product.regular_price}</span>` : ''}
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                `;
                            });
                            $('#autocomplete-results ul').html(resultsHtml);
                            $('#autocomplete-results').show();
                        } else {
                            $('#autocomplete-results').hide();
                        }
                    }
                });
            });

            $(document).click(function(e) {
                if (!$(e.target).closest('#search-input').length) {
                    $('#autocomplete-results').hide();
                }
            });

            $(document).on('click', '.search-result-item', function() {
                $('#header-search').submit();
            });

            $('.btn-search').on('click', function(e) {
                e.preventDefault();
                $('#header-search').submit();
            });
        });

        $(document).on('click', '.btn-addto-cart', function (e) {
            e.preventDefault();
            
            const product_id = $(this).data('product-id');
            const quantity = 1; // Default quantity (can be dynamic based on user input)
            const variation_id = $(this).data('variation_id');
            
            
            $.ajax({
                url: "<?php echo e(route('addtocart')); ?>", // Adjust the route name if necessary
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token from meta tag
                },
                data: {
                    product_id: product_id,
                    quantity: quantity,
                    variation_id:variation_id
                },
                success: function (response) {
                    if (response.status == 1) {
                        
                        // Update popup content dynamically
                        // $('#pro-addtocart-popup .pro-name').text(response.data.name);
                        // $('#pro-addtocart-popup .pro-img img').attr('src', response.data.image);
                        // $('#pro-addtocart-popup .pro-img img').attr('data-src', response.data.image);
                        // $('#pro-addtocart-popup .qty-total').text(`${response.data.quantity} X AED ${response.data.price}`);
                        // $('#pro-addtocart-popup .price').text(`AED ${response.data.total}`);
                        var myCart = document.getElementById('shoppingCart');
                        var bsOffcanvas = new bootstrap.Offcanvas(myCart);
                        bsOffcanvas.show();
                        fetchCartData();
                        // if (!$.magnificPopup.instance) {
                        //     $('#pro-addtocart-popup').magnificPopup({
                        //         type: 'inline',
                        //         midClick: true,
                        //         mainClass: 'mfp-zoom-in',
                        //         removalDelay: 400
                        //     }).magnificPopup('open'); 
                        // } else {
                        //     $.magnificPopup.open({
                        //         items: { src: '#pro-addtocart-popup' },
                        //         type: 'inline',
                        //         mainClass: 'mfp-zoom-in',
                        //         removalDelay: 400
                        //     });
                        // }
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

        // function updateMiniCart(cart, grand_total, totalTax, shipping_charge, recommendedProducts = []) {
        //     var cartContent = '';
        //     var itemCount = 0;

        //     var $cartWrapper = $('#shoppingCart .tf-mini-cart-items');
        //     var $cartTotal = $('#shoppingCart .tf-totals-total-value');
        //     var $recommendWrapper = $('#shoppingCart .tf-minicart-recommendations .swiper-wrapper');

        //     $cartWrapper.empty();
        //     $recommendWrapper.empty();

        //     // Update main cart items
        //     if (cart.length === 0) {
        //         $cartWrapper.html(`
        //             <div class="alert alert-warning text-center" role="alert">
        //                 <i class="align-middle icon an an-cart icon-large me-2"></i>
        //                 <strong>No items in the cart.</strong>
        //             </div>
        //         `);
        //         $cartTotal.text('AED 0.00');
        //         itemCount = 0;
        //     } else {
        //         $.each(cart, function (index, item) {
        //             itemCount++;
        //             cartContent += `
        //                 <div class="tf-mini-cart-item file-delete d-flex align-items-center mb-3">
        //                     <div class="tf-mini-cart-image me-3">
        //                         <a href="#">
        //                             <img class="lazyload" src="${item.image}" data-src="${item.image}" alt="${item.name}">
        //                         </a>
        //                     </div>
        //                     <div class="tf-mini-cart-info flex-grow-1">
        //                         <div class="d-flex justify-content-between align-items-start">
        //                             <a class="title link text-md fw-medium" href="#">${item.name}</a>
        //                             <i class="icon icon-close remove fs-12" data-id="${item.id}" style="cursor:pointer;"></i>
        //                         </div>
        //                         <p class="price-wrap text-sm fw-medium">
        //                             <span class="new-price text-primary">AED ${(item.price * item.quantity).toFixed(2)}</span>
        //                             ${item.old_price ? `<span class="old-price text-decoration-line-through text-dark-1">AED ${item.old_price.toFixed(2)}</span>` : ''}
        //                         </p>
        //                         <div class="wg-quantity small d-flex align-items-center">
        //                             <button class="btn-quantity minus-btn" data-id="${item.id}">-</button>
        //                             <input class="quantity-product font-4 mx-2 text-center" type="text" name="number" value="${item.quantity}" readonly>
        //                             <button class="btn-quantity plus-btn" data-id="${item.id}">+</button>
        //                         </div>
        //                         <div class="variant-cart text-sm mt-1">${item.color_text || ''} ${item.size_text || ''}</div>
        //                     </div>
        //                 </div>
        //             `;
        //         });

        //         $cartWrapper.html(cartContent);
        //         $cartTotal.text('AED ' + grand_total.toFixed(2));
        //     }

        //     // Update similar/recommended products
        //      // Get the Swiper instance if it exists
        //     var swiperInstance = $recommendWrapper.parent()[0].swiper;

        //     if (recommendedProducts.length > 0) {
        //         $.each(recommendedProducts, function (index, product) {
        //             var slide = `
        //                 <div class="swiper-slide">
        //                     <div class="tf-mini-cart-item line radius-16">
        //                         <div class="tf-mini-cart-image">
        //                             <a href="${product.url || '#'}">
        //                                 <img class="lazyload" src="${product.image}" data-src="${product.image}" alt="${product.product_name}">
        //                             </a>
        //                         </div>
        //                         <div class="tf-mini-cart-info justify-content-center">
        //                             <a class="title link text-md fw-medium" href="${product.url || '#'}">${product.product_name}</a>
        //                            <p class="price-wrap text-sm fw-medium">
        //                                 ${
        //                                     product.sale_price < product.regular_price
        //                                         ? `<span class="new-price">AED ${product.sale_price}</span>
        //                                         <span class="old-price old-line">AED ${product.regular_price}</span>`
        //                                         : `<span class="new-price">AED ${product.regular_price}</span>`
        //                                 }
        //                             </p>

        //                             <a href="${product.url || '#'}" class="tf-btn animate-btn d-inline-flex bg-dark-2 w-max-content">View Product</a>
        //                         </div>
        //                     </div>
        //                 </div>
        //             `;
        //             $recommendWrapper.append(slide);
        //         });

        //         // Make sure Swiper updates to recognize new slides
        //         if (swiperInstance) {
        //             swiperInstance.update(); // Important!
        //         } else {
        //             // If for some reason swiper isn't initialized, initialize it
        //             new Swiper($recommendWrapper.parent()[0], {
        //                 slidesPerView: 1,
        //                 spaceBetween: 10,
        //                 speed: 800,
        //                 autoplay: { delay: 3000 },
        //                 observer: true,
        //                 observeParents: true,
        //                 slidesPerGroup: 1,
        //                 navigation: {
        //                     nextEl: '.nav-next-also-product',
        //                     prevEl: '.nav-prev-also-product',
        //                     clickable: true
        //                 }
        //             });
        //         }

        //         // Trigger lazyload for new images
        //         if (window.lazySizes) {
        //             lazySizes.loader.unveil($recommendWrapper.find('img'));
        //         }
        //     }


        //     // Update mini-cart counters
        //     $('#cart_counter').text(itemCount);
        //     $('#cartcountheader').text(itemCount);
        //     $('#cart-item-count').text(itemCount);
        // }
        function updateMiniCart(cart, grand_total, totalTax, shipping_charge, recommendedProducts = []) {
            var cartContent = '';
            var itemCount = 0;

            var $cartWrapper = $('#shoppingCart .tf-mini-cart-items');
            var $cartTotal = $('#shoppingCart .tf-totals-total-value');
            var $recommendWrapper = $('#shoppingCart .tf-minicart-recommendations .swiper-wrapper');
            var $totalSection = $('#shoppingCart .tf-totals'); // Total section wrapper
            var $recommendSection = $('#shoppingCart .tf-minicart-recommendations'); // Recommended products wrapper

            $cartWrapper.empty();
            $recommendWrapper.empty();

            // Update main cart items
            if (cart.length === 0) {
                $cartWrapper.html(`
                    <div class="alert alert-warning text-center" role="alert">
                        <i class="align-middle icon an an-cart icon-large me-2"></i>
                        <strong>No items in the cart.</strong>
                    </div>
                `);
                $cartTotal.text('USD 0.00');
                itemCount = 0;

                // Hide total and recommended products section
                $totalSection.hide();
                $recommendSection.hide();
                $('#minicartbutton').text('USD 0.00');
            } else {
                $.each(cart, function (index, item) {
                    itemCount++;
                    cartContent += `
                        <div class="tf-mini-cart-item file-delete d-flex align-items-center mb-3">
                            <div class="tf-mini-cart-image me-3">
                                <a href="#">
                                    <img class="lazyload" src="${item.image}" data-src="${item.image}" alt="${item.name}">
                                </a>
                            </div>
                            <div class="tf-mini-cart-info flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <a class="title link text-md fw-medium" href="#">${item.name}</a>
                                    <i class="icon icon-close remove fs-12 remove cart__remove" data-id="${item.id}" style="cursor:pointer;"></i>
                                </div>
                                <p class="price-wrap text-sm fw-medium">
                                    <span class="new-price text-primary">USD ${(item.price * item.quantity).toFixed(2)}</span>
                                    ${item.old_price ? `<span class="old-price text-decoration-line-through text-dark-1">USD ${item.old_price.toFixed(2)}</span>` : ''}
                                </p>
                                <div class="wg-quantity small d-flex align-items-center">
                                    <button class="btn-quantity minus-btn qtyBtn minus" data-id="${item.id}">-</button>
                                    <input class="quantity-product font-4 mx-2 text-center cart__qty-input qty" type="text" name="updates[]" value="${item.quantity}" readonly>
                                    <button class="btn-quantity plus-btn qtyBtn plus" data-id="${item.id}">+</button>
                                </div>
                                <div class="variant-cart text-sm mt-1">${item.color_text || ''} ${item.size_text || ''}</div>
                            </div>
                        </div>
                    `;
                });

                $cartWrapper.html(cartContent);
                $cartTotal.text('USD ' + grand_total.toFixed(2));
              
                // Show total and recommended products section
                $totalSection.show();
                $recommendSection.show();
                 $('#minicartbutton').text('USD ' + grand_total.toFixed(2));
            }

            // Update similar/recommended products
            var swiperInstance = $recommendWrapper.parent()[0].swiper;

            // if (recommendedProducts.length > 0 && cart.length > 0) { // Only show if cart is not empty
            //     $.each(recommendedProducts, function (index, product) {
            //         var slide = `
            //             <div class="swiper-slide">
            //                 <div class="tf-mini-cart-item line radius-16">
            //                     <div class="tf-mini-cart-image">
            //                         <a href="${product.url || '#'}">
            //                             <img class="lazyload" src="${product.image}" data-src="${product.image}" alt="${product.product_name}">
            //                         </a>
            //                     </div>
            //                     <div class="tf-mini-cart-info justify-content-center">
            //                         <a class="title link text-md fw-medium" href="${product.url || '#'}">${product.product_name}</a>
            //                         <p class="price-wrap text-sm fw-medium">
            //                             ${
            //                                 product.sale_price < product.regular_price
            //                                     ? `<span class="new-price">AED ${product.sale_price}</span>
            //                                     <span class="old-price old-line">AED ${product.regular_price}</span>`
            //                                     : `<span class="new-price">AED ${product.regular_price}</span>`
            //                             }
            //                         </p>

            //                         <a href="${product.url || '#'}" class="tf-btn animate-btn d-inline-flex bg-dark-2 w-max-content">View Product</a>
            //                     </div>
            //                 </div>
            //             </div>
            //         `;
            //         $recommendWrapper.append(slide);
            //     });

            //     if (swiperInstance) {
            //         swiperInstance.update();
            //     } else {
            //         new Swiper($recommendWrapper.parent()[0], {
            //             slidesPerView: 1,
            //             spaceBetween: 10,
            //             speed: 800,
            //             autoplay: { delay: 3000 },
            //             observer: true,
            //             observeParents: true,
            //             slidesPerGroup: 1,
            //             navigation: {
            //                 nextEl: '.nav-next-also-product',
            //                 prevEl: '.nav-prev-also-product',
            //                 clickable: true
            //             }
            //         });
            //     }

            //     if (window.lazySizes) {
            //         lazySizes.loader.unveil($recommendWrapper.find('img'));
            //     }
            // }

            // Update mini-cart counters
            
            $('#cartCountmobile').text(itemCount);
            $('#cart_counter').text(itemCount);
            $('#cartcountheader').text(itemCount);
            $('#cart-item-count').text(itemCount);
        }




        function fetchCartData() {
            $.ajax({
                url: "<?php echo e(route('getcart')); ?>",  // Adjust the route name if necessary
                method: "GET",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  // CSRF token from meta tag
                },
                success: function(response) {
                    updateMiniCart(response.cart,response.grand_total,response.totalTax,response.shipping_charge,response.related_products);  // Update the mini cart with the latest data
                },
                error: function(xhr) {
                    console.log("Error fetching cart data.");
                }
            });
        }

        $(document).ready(function () {
            fetchCartData();
        });

        $(document).on('click', '.qtyBtn', function () {
            var action = $(this).hasClass('plus') ? 'add' : 'subtract';
            var cartId = $(this).data('id');

            $.ajax({
                url: '<?php echo e(route('cartupdatequantity')); ?>',
                method: 'POST',
                data: {
                    cart_id: cartId,
                    action: action,
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (response) {
                    if (response.status) {
                        updateMiniCart(response.cart,response.grand_total,response.totalTax,response.shipping);
                        updateCartUI(response.cart, response.subtotal, response.item_count,response.grand_total,response.totalTax,response.shipping); // Refresh the page to update the cart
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
            });
        });

        $(document).on('click', '.cart__remove', function (e) {
            e.preventDefault();
             let $btn = $(this);
            var cartId = $(this).data('id'); // Get the cart item ID
            let $row = $btn.closest('tr'); // find row
                $row.fadeOut(300, function () { 
                $(this).remove(); 
            });

            $.ajax({
                url: '<?php echo e(route('removecartitem')); ?>', // Update with the route to handle item removal
                method: 'POST',
                data: {
                    cart_id: cartId,
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                },
                success: function (response) {
                    if (response.status) {
                        // Update the cart UI after item removal
                        if (response.cart.length === 0) {
                            location.reload(); // Reload the page to show "No items in the cart"
                        } else {
                            // Update the cart UI after item removal
                            updateMiniCart(response.cart,response.grand_total,response.totalTax,response.shipping);
                            updateCartUI(response.cart, response.subtotal, response.item_count,response.grand_total,response.totalTax,response.shipping); // Refresh the page to update the cart
                        }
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
            });
        });

        // function updateCartUI(cartItems, total, itemCount,grand_total,totalTax,shipping_charge) {
        //     // Update the cart content dynamically
        //     var cartContent = '';
        //     $.each(cartItems, function (index, item) {
        //         var itemTotal = item.quantity * item.price;

        //         let detailsToggle = '';
        //         let detailsContent = '';

        //         if (item.customer_notes || item.customer_file) {
        //             let fileHtml = '';
        //             if (item.customer_file) {
        //                 let ext = item.customer_file.split('.').pop().toLowerCase();
        //                 let isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
        //                 if (isImage) {
        //                     fileHtml = `<div class="mt-1">
        //                                     <img src="${item.customer_file}" alt="Uploaded file" style="max-height: 100px; border: 1px solid #ddd;">
        //                                 </div>`;
        //                 } else {
        //                     fileHtml = `<a href="${item.customer_file}" target="_blank" class="text-primary text-decoration-underline">
        //                                     View Uploaded File
        //                                 </a>`;
        //                 }
        //             }

        //             detailsToggle = `<a href="javascript:void(0);" class="text-primary d-block mt-1" data-bs-toggle="collapse" data-bs-target="#item-detail-${item.id}">
        //                                 View Details
        //                             </a>`;

        //             detailsContent = `<div class="collapse mt-2" id="item-detail-${item.id}">
        //                                 ${item.customer_notes ? `<div class="text-muted small mb-1"><strong>Note:</strong> ${item.customer_notes}</div>` : ''}
        //                                 ${fileHtml ? `<div class="small"><strong>File:</strong> ${fileHtml}</div>` : ''}
        //                             </div>`;
        //         }
                

        //     console.log(detailsContent);
        //         cartContent += `
        //             <tr class="cart__row border-bottom line1 cart-flex border-top">
        //                 <td class="cart-delete text-center small--hide">
        //                     <a href="javascript:void(0);" class="btn btn--secondary cart__remove remove-icon position-static" title="Remove item" data-id="${item.id}">
        //                         <i class="icon an an-times-r"></i>
        //                     </a>
        //                 </td>
        //                 <td class="cart__image-wrapper cart-flex-item">
        //                     <a href="#"><img class="cart__image blur-up lazyload" src="${item.image}" alt="${item.name}" width="80" /></a>
        //                 </td>
        //                 <td class="cart__meta small--text-left cart-flex-item">
        //                     <div class="list-view-item__title">
        //                         <a href="#">${item.name}</a>
        //                     </div>
        //                     <div class="variant-cart">${item.color_text} ${item.size_text}</div>
        //                     <div class="cart__meta-text">
        //                         ${detailsToggle}
        //                         ${detailsContent}
        //                     </div>
        //                 </td>
                        
        //                 <td class="cart__price-wrapper cart-flex-item text-center small--hide">
        //                     <span class="money">AED ${item.price}</span>
        //                 </td>
        //                 <td class="cart__update-wrapper cart-flex-item text-end text-md-center">
        //                     <div class="cart__qty d-flex justify-content-end justify-content-md-center">
        //                         <div class="qtyField">
        //                             <a class="qtyBtn minus" href="javascript:void(0);" data-id="${item.id}"><i class="icon an an-minus-r"></i></a>
        //                             <input class="cart__qty-input qty" type="text" name="updates[]" value="${item.quantity}" readonly />
        //                             <a class="qtyBtn plus" href="javascript:void(0);" data-id="${item.id}"><i class="icon an an-plus-r"></i></a>
        //                         </div>
        //                     </div>
        //                 </td>
        //                 <td class="cart-price cart-flex-item text-center small--hide">
        //                     <span class="money fw-500">AED ${itemTotal}</span>
        //                 </td>
        //             </tr>
        //         `;
        //     });

        //     $('#cart-items-list-cartpage').html(cartContent);
        //     $('#cart-totalcartpage').text('AED ' + total.toFixed());
        //     $('#cart-grandcartpage').text('AED ' + grand_total.toFixed());
        //     $('#cart-taxcartpage').text('AED ' + totalTax.toFixed(2));
        //     $('#cart-shippingcartpage').text('AED ' + shipping_charge);
        //     $('#cart_counter').text(itemCount);
        //     $('#cartcountheader').text(itemCount);
        //     $('#cart-item-count').text(itemCount); // Update the item count
        // }
        function updateCartUI(cartItems, grand_total, itemCount, totalTax = 0, shipping_charge = 0) {
            // Build cart rows
            let cartContent = '';
            $.each(cartItems, function(index, item) {
                let itemTotal = (item.price * item.quantity).toFixed(2);

                // Handle customer notes and files
                let detailsToggle = '';
                let detailsContent = '';
                if (item.customer_notes || item.customer_file) {
                    let fileHtml = '';
                    if (item.customer_file) {
                        let ext = item.customer_file.split('.').pop().toLowerCase();
                        let isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
                        if (isImage) {
                            fileHtml = `<div class="mt-1">
                                            <img src="${item.customer_file}" alt="Uploaded file" style="max-height: 100px; border: 1px solid #ddd;">
                                        </div>`;
                        } else {
                            fileHtml = `<a href="${item.customer_file}" target="_blank" class="text-primary text-decoration-underline">View Uploaded File</a>`;
                        }
                    }

                    detailsToggle = `<a href="javascript:void(0);" class="text-primary d-block mt-1" data-bs-toggle="collapse" data-bs-target="#item-detail-${item.id}">
                                        View Details
                                    </a>`;
                    detailsContent = `<div class="collapse mt-2" id="item-detail-${item.id}">
                                        ${item.customer_notes ? `<div class="text-muted small mb-1"><strong>Note:</strong> ${item.customer_notes}</div>` : ''}
                                        ${fileHtml ? `<div class="small"><strong>File:</strong> ${fileHtml}</div>` : ''}
                                    </div>`;
                }

                cartContent += `
                <tr class="tf-cart-item file-delete">
                    <td class="tf-cart-item_product">
                        <a href="/productdetails/${item.product_id}" class="img-box">
                            <img src="${item.image}" alt="img-product">
                        </a>
                        <div class="cart-info">
                            <a href="/productdetails/${item.product_id}" class="name text-md link fw-medium">${item.name}</a>
                            <div class="variants">${item.color_text} ${item.size_text}</div>
                            ${detailsToggle}
                            ${detailsContent}
                            <span class="remove-cart link remove cart__remove" data-id="${item.id}">Remove</span>
                        </div>
                    </td>
                    <td class="tf-cart-item_price text-center" data-cart-title="Price">
                        <span class="cart-price price-on-sale text-md fw-medium">USD ${parseFloat(item.price).toFixed(2)}</span>
                    </td>
                    <td class="tf-cart-item_quantity" data-cart-title="Quantity">
                        <div class="wg-quantity">
                            <span class="btn-quantity btn-decrease qtyBtn minus" data-id="${item.id}">-</span>
                            <input class="quantity-product cart__qty-input qty" name="updates[]" value="${item.quantity}" pattern="[0-9]*" readonly>
                            <span class="btn-quantity btn-increase qtyBtn plus" data-id="${item.id}">+</span>
                        </div>
                    </td>
                    <td class="tf-cart-item_total text-center" data-cart-title="Total">
                        <div class="cart-total text-md fw-medium">USD ${itemTotal}</div>
                    </td>
                </tr>`;
            });

            // Update DOM
            $('tbody').html(cartContent);
            $('.total').text('USD ' + parseFloat(grand_total).toFixed(2));
            $('#cart_counter').text(itemCount);
            $('#cartcountheader').text(itemCount);
            $('#cart-item-count').text(itemCount);
            $('#cart-taxcartpage').text('USD ' + parseFloat(totalTax).toFixed(2));
            $('#cart-shippingcartpage').text('USD ' + parseFloat(shipping_charge).toFixed(2));
        }


        $('#clear-cart').on('click', function () {
            $.ajax({
                url: '<?php echo e(route('cartclear')); ?>',
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (response) {
                    if (response.status) {
                        $('#cart-items-list-cartpage').html('');
                        $('#cart-totalcartpage').text('USD 0.00');
                        $('#cart_counter').text(0);
                        $('#cartcountheader').text(0);
                        $('#cart-item-count').text(0);
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
            });
        });

        function addToWishlist(element, productId) {
            let userId = '<?php echo e(auth()->check() ? auth()->user()->id : null); ?>';  

            let wishlistData = {
                product_id: productId,
                user_id: userId,
                _token: '<?php echo e(csrf_token()); ?>'  
            };

            $.ajax({
                url: "<?php echo e(route('addtowishlist')); ?>",  
                method: 'POST',
                data: wishlistData,
                beforeSend: function () {
                    $(element).addClass('disabled'); // disable click visually
                },
                success: function (response) {
                    if (response.status === 'success') {
                        // Swap button to "Remove Wishlist"
                        $(element).attr('onclick', `removeFromWishlist(this, ${response.product_id})`);
                        $(element).find('.icon').removeClass('icon-heart2').addClass('icon-trash');
                        $(element).find('.tooltip').text('Remove Wishlist');
                        
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Product added to Wishlist!',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                    }
                },
                error: function () {
                    $(element).removeClass('disabled');
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Error adding product to wishlist',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        }

        function removeFromWishlist(element, wishlistItemId) {
            Swal.fire({
                // toast: true,
                // position: 'center',
                icon: 'warning',
                title: 'Are you sure you want to delete this from your wishlist?',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it',
                confirmButtonColor: '#000000',
                cancelButtonColor: '#ff6f61',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?php echo e(route('removewishlist')); ?>', 
                        method: 'POST',
                        data: {
                            _token: '<?php echo e(csrf_token()); ?>', 
                            wishlist_item_id: wishlistItemId
                        },
                        success: function(response) {
                            // Swap back to "Add to Wishlist"
                            $(element).attr('onclick', `addToWishlist(this, ${response.product_id})`);
                            $(element).find('.icon').removeClass('icon-trash').addClass('icon-heart2');
                            $(element).find('.tooltip').text('Add to Wishlist');

                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Product removed from Wishlist!',
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true
                            });
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: 'Something went wrong. Please try again.',
                                showConfirmButton: true
                            });
                        }
                    });
                }
            });
        }

        function removeFromWishlistdashboard(element, wishlistItemId) {
            Swal.fire({
                // toast: true,
                // position: 'top-end',
                icon: 'warning',
                title: 'Are you sure you want to delete this from your wishlist?',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it',
                confirmButtonColor: '#000000',
                cancelButtonColor: '#ff6f61',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?php echo e(route('removewishlist')); ?>', 
                        method: 'POST',
                        data: {
                            _token: '<?php echo e(csrf_token()); ?>', 
                            wishlist_item_id: wishlistItemId
                        },
                        success: function(response) {
                          

                            $(element).closest('.card-product').remove();

                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'Product removed from Wishlist!',
                                showConfirmButton: false,
                                timer: 2000,
                                timerProgressBar: true
                            });

                            // If no more wishlist items remain, show message
                            if ($('.card-product').length === 0) {
                               $('.account-orders-wrap .row').html(`
                                    <div class="col-12 text-center">
                                        <p class="fw-medium text-muted">No products found in your wishlist.</p>
                                    </div>
                                `);
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops!',
                                text: 'Something went wrong. Please try again.',
                                showConfirmButton: true
                            });
                        }
                    });
                }
            });
        }

    </script>

     <script>
            $(document).ready(function () {
                $('#form-review').on('submit', function (e) {
                    e.preventDefault(); 
                     let ratedGroup = document.querySelector(".jq-ry-rated-group");
                    let ratingInput = document.getElementById("rating");

                    if (ratedGroup && ratingInput) {
                        // get width percentage (e.g., "59.0909%")
                        let widthPercent = parseFloat(ratedGroup.style.width);

                        // convert % → star rating (assuming 5 stars max)
                        let stars = (widthPercent / 100) * 5;

                        // round as needed (floor, ceil, or decimal)
                        //ratingInput.value = stars.toFixed(1); // e.g., "2.95" ~ 3 stars
                        ratingInput.value = Math.round(stars);
                    }
                     var rating = parseInt($('#rating').val());
                    var message = $('#message').val().trim();

                    // Basic validation
                    if (rating <= 0) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'warning',
                            title: 'Oops...',
                            text: 'Please select a rating before submitting!'
                        });
                        return;
                    }

                    if (message === '') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'warning',
                            title: 'Oops...',
                            text: 'Please enter your review message before submitting!'
                        });
                        return;
                    } 

                    var formData = {
                        'name': $('#nickname').val(),
                        'email': $('#email').val(),
                        'rating': $('#rating').val(), // fallback to star widget
                        'message': $('#message').val(),
                        'product_id': $('#product_id').val(),
                        'product_variant_id': $('#product_variant_id').val(),
                        'type': $('#type').val()
                    };

                    $.ajax({
                        url: '<?php echo e(route('add-reviews')); ?>',  
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'  
                        },
                        success: function (response) {
                            if (response.status === 1) {
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: 'Review submitted successfully!',
                                    showConfirmButton: true,
                                    confirmButtonText: 'Ok',
                                    confirmButtonColor: '#000000',
                                    timer: 3000,
                                    timerProgressBar: true
                                }).then(() => {
                                    location.reload();  
                                });
                                $('#form-review')[0].reset();  
                            } else if (response.status === 0) {
                                $('.form-group').removeClass('has-error'); 
                                $('.validation-error').remove();

                                $.each(response.errors, function (field, errors) {
                                    var fieldContainer = $('[name="' + field + '"]').closest('.form-group');
                                    if (fieldContainer.length > 0) {
                                        fieldContainer.addClass('has-error'); 
                                        $.each(errors, function (index, errorMessage) {
                                            fieldContainer.append('<div class="validation-error text-danger">' + errorMessage + '</div>');
                                        });
                                    }
                                });
                            }
                        },
                        error: function () {
                            alert('There was an error submitting your review. Please try again later.');
                        }
                    });
                });
            });

            $(document).ready(function () {
                $('#checkoutpayment').click(function (e) {
                    // Prevent the form from submitting immediately
                    e.preventDefault();
                    
                    // Check if address_id is empty
                    //var addressId = $('#address_id').val();
                    var addressId = $('input[name="address_id"]:checked').val();
                   var  cart_discount_checkout_val = $('#cart_discount_checkout_val').val();
                    $('#address_id_checkout').val(addressId);
                    
                    
                    if (!addressId) {
                        // If empty, show alert
                        
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Please add or select a delivery address.',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    } else {
                        // If not empty, submit the form by its id
                        $('#checkoutFormpage').submit();
                    }
                });
                 $('#contact-form').on('submit', function (e) {
                    e.preventDefault(); 
                    $('.error_msg').text(''); 
                    $('.loading').show(); 

                    $.ajax({
                        url: "<?php echo e(route('contactusstore')); ?>",
                        method: 'POST',
                        data: $(this).serialize(), 
                        success: function (response) {
                            $('.loading').hide(); 
                            Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: response.success || 'Your message has been sent successfully!',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true
                            });

                            $('#contact-form')[0].reset(); 
                        },
                        error: function (xhr) {
                            $('.loading').hide(); 
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors; 
                                for (let field in errors) {
                                    $('#' + field + '_error').text(errors[field][0]); 
                                }
                            } else {
                                alert('Something went wrong. Please try again later.');
                            }
                        }
                    });
                });
            });

            $(document).ready(function () {
                $('#newsletter-form').on('submit', function (e) {
                    e.preventDefault(); 
                    var email = $('#newsletteremail').val();


                    $.ajax({
                        url: '<?php echo e(route('subscribeemail')); ?>', 
                        type: 'POST',
                        data: { email: email },
                        headers: {
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' 
                        },
                        success: function (response) {
                            if (response.status === 1) { 
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: response.message || 'Subscribed successfully!',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true
                                });
                                $('#newsletter-form')[0].reset(); 
                            } else if (response.status === 0) { 
                                let errorMessage = '';

                                if (response.errors) {
                                    // Loop through the errors to create a message
                                    for (let field in response.errors) {
                                        if (response.errors.hasOwnProperty(field)) {
                                            errorMessage += response.errors[field].join('<br>'); 
                                        }
                                    }
                                }
                            
                                Swal.fire({
                                    toast: true, 
                                    icon: 'error',
                                    title: 'Validation Errors',
                                    html: errorMessage,
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#000000',
                                    timer: 3000,
                                    timerProgressBar: true
                                    
                                });

                            }
                        },
                        error: function (xhr, status, error) { 
                            Swal.fire({
                                toast: true, 
                                position: 'top-end',
                                icon: 'error',
                                title: 'Error',
                                text: 'There was an issue with your subscription. Please try again later.',
                                confirmButtonText: false
                            });
                        }
                    });
                });
            });

        </script>

       <script>
        const goToLoginBtn = document.getElementById('goToLogin');
        if (goToLoginBtn) {
          document.getElementById('goToLogin').addEventListener('click', function (e) {
            e.preventDefault();
        
            // Hide shopping cart (offcanvas)
            const cart = bootstrap.Offcanvas.getInstance(document.getElementById('shoppingCart'));
            if (cart) {
              cart.hide();
            }
        
            // Wait a moment to ensure the canvas is closed before opening modal
            setTimeout(() => {
              const loginModal = new bootstrap.Modal(document.getElementById('login'));
              loginModal.show();
            }, 500); // Adjust delay if needed
          });
        }
        </script>
        
        <script>
            const openLoginBtn = document.getElementById('openLoginFromMenu');
  if (openLoginBtn) {
          document.getElementById('openLoginFromMenu').addEventListener('click', function (e) {
            e.preventDefault();
        
            // Close the mobile menu offcanvas if it's open
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuInstance = bootstrap.Offcanvas.getInstance(mobileMenu);
            
            // If it's not already initialized, initialize it
            if (!mobileMenuInstance) {
              new bootstrap.Offcanvas(mobileMenu).hide();
            } else {
              mobileMenuInstance.hide();
            }
        
            // Delay to allow canvas to close smoothly
            setTimeout(() => {
              const loginModal = new bootstrap.Modal(document.getElementById('login'));
              loginModal.show();
            }, 500); // Adjust delay as needed
          });
        }
        </script>
        
        <script>
             document.addEventListener("DOMContentLoaded", function () {
                document.querySelectorAll('.swiper-section').forEach((section) => {
                const swiperEl = section.querySelector('.swiper');
                const config = JSON.parse(swiperEl.getAttribute('data-swiper') || '{}');
                const productCount = parseInt(swiperEl.getAttribute('data-product-count'), 10);
            
                const nextEl = section.querySelector('.nav-next-seller');
                const prevEl = section.querySelector('.nav-prev-seller');
                const paginationEl = section.querySelector('.sw-pagination-top-pick') || section.querySelector('.sw-pagination-seller');
            
                // Find slidesPerView for current screen width (consider breakpoints)
                let slidesPerView = config.slidesPerView || 1;
            
                // Get current viewport width
                const vw = window.innerWidth;
            
                // Check breakpoints and update slidesPerView accordingly
                if (config.breakpoints) {
                  const breakpoints = Object.keys(config.breakpoints)
                    .map(bp => parseInt(bp))
                    .sort((a, b) => a - b);
            
                  for (const bp of breakpoints) {
                    if (vw >= bp) {
                      slidesPerView = config.breakpoints[bp].slidesPerView || slidesPerView;
                    }
                  }
                }
            
                // Override navigation/pagination selectors with scoped elements
                if (nextEl && prevEl) {
                  config.navigation.nextEl = nextEl;
                  config.navigation.prevEl = prevEl;
                }
            
                if (paginationEl) {
                  config.pagination.el = paginationEl;
                }
            
                const swiperInstance = new Swiper(swiperEl, {
                  ...config,
                  on: {
                    init() {
                      this.navigation.update();
            
                      // Show or hide navigation based on productCount vs slidesPerView
                      if (productCount <= slidesPerView) {
                        nextEl?.classList.add('d-none');
                        prevEl?.classList.add('d-none');
                      } else {
                        nextEl?.classList.remove('d-none');
                        prevEl?.classList.remove('d-none');
                      }
            
                      // Pagination hide/show optional (usually you want it)
                      if (paginationEl) {
                        if (productCount <= slidesPerView) {
                          paginationEl.classList.add('d-none');
                        } else {
                          paginationEl.classList.remove('d-none');
                        }
                      }
                    }
                  }
                });
              });
            });

        </script>

        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCj5K2-cJ_P4_4d2Iufmau-BFl3Wjv0CuA&libraries=places"></script>
<?php if(Route::is('checkout') || Route::is('myAddresses')): ?>
<script>
    function initAutocomplete() {
        let input = document.getElementById('land_mark');
        let autocomplete = new google.maps.places.Autocomplete(input);

        // Fill lat/lng when user selects from autocomplete
        autocomplete.addListener('place_changed', function () {
            let place = autocomplete.getPlace();
            if (place.geometry) {
                document.getElementById('latitude').value = place.geometry.location.lat();
                document.getElementById('longitude').value = place.geometry.location.lng();
            }
        });

        // Try to get current location automatically
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                let lat = position.coords.latitude;
                let lng = position.coords.longitude;

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                // Reverse geocode to get address
                let geocoder = new google.maps.Geocoder();
                let latlng = { lat: lat, lng: lng };

                geocoder.geocode({ location: latlng }, function (results, status) {
                    if (status === 'OK' && results[0]) {
                        document.getElementById('land_mark').value = results[0].formatted_address;
                    }
                });
            }, function (error) {
                console.warn("Geolocation failed: " + error.message);
            });
        } else {
            console.warn("Geolocation is not supported by this browser.");
        }
    }

    // Initialize autocomplete when DOM is ready
    document.addEventListener("DOMContentLoaded", initAutocomplete);
</script>
<?php endif; ?>
<?php if(Route::is('checkout') ): ?>
<script>
document.getElementById('applyCouponBtn').addEventListener('click', function () {
    let couponCode = document.getElementById('coupon_code').value;
    let messageBox = document.getElementById('coupon_message');
    let clearBtn   = document.getElementById('clearCouponBtn');

    if (!couponCode) {
        messageBox.innerHTML = "Please enter a coupon code.";
        return;
    }

    fetch("<?php echo e(route('applyCoupon')); ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
        },
        body: JSON.stringify({ coupon_code: couponCode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status == 1) {
            messageBox.style.color = "green";
            messageBox.innerHTML = data.message;
               clearBtn.style.display = "inline-block";

            
            document.getElementById('coupon_code').setAttribute("disabled", "true");
            document.getElementById('applyCouponBtn').style.display = "none";

            // Update totals dynamically
            document.getElementById('cart_subtotal_checkout').innerHTML = "USD " + data.subtotal;
            document.getElementById('cart_discount_checkout').innerHTML = "USD " + "-" + data.discount;
            document.getElementById('cart_total_checkout').innerHTML = "USD " +data.grand_total;
             $('#cart_discount_checkout_val').val(data.discount);
        } else {
            messageBox.style.color = "red";
            messageBox.innerHTML = data.message;
               clearBtn.style.display = "inline-block";

            // ✅ Disable input + apply button
            document.getElementById('coupon_code').setAttribute("disabled", "true");
            document.getElementById('applyCouponBtn').style.display = "none";
        }
    })
    .catch(error => {
        messageBox.style.color = "red";
        messageBox.innerHTML = "Something went wrong.";
        
    });
});
document.getElementById('clearCouponBtn').addEventListener('click', function () {
    
    location.reload();

    
    
});
</script>
<?php endif; ?>

<!-- <script>
document.addEventListener("DOMContentLoaded", function () {
    // Select all logout links with class
    let logoutLinks = document.querySelectorAll(".logout-confirm");

    logoutLinks.forEach(function (logoutBtn) {
        logoutBtn.addEventListener("click", function (e) {
            e.preventDefault(); // stop default link

            Swal.fire({
                icon: 'warning',
                title: 'Are you sure you want to log out?',
                showCancelButton: true,
                confirmButtonText: 'Yes, log me out',
                cancelButtonText: 'No, stay here',
                confirmButtonColor: '#000000',
                cancelButtonColor: '#ff6f61',
            }).then((result) => {
                if (result.isConfirmed) {
                    // redirect to logout route
                    window.location.href = logoutBtn.getAttribute("href");
                }
            });
        });
    });
});
</script> -->

<script>
document.addEventListener("DOMContentLoaded", function () {
    function bindLogoutSwal(container) {
        container.querySelectorAll(".logout-confirm").forEach(function (logoutBtn) {
            logoutBtn.addEventListener("click", function (e) {
                e.preventDefault();
                const mobileMenu = document.getElementById('mbAccount');
            const mobileMenuInstance = bootstrap.Offcanvas.getInstance(mobileMenu);
            
            // If it's not already initialized, initialize it
            if (!mobileMenuInstance) {
              new bootstrap.Offcanvas(mobileMenu).hide();
            } else {
              mobileMenuInstance.hide();
            }

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure you want to log out?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, log me out',
                    cancelButtonText: 'No, stay here',
                    confirmButtonColor: '#000000',
                    cancelButtonColor: '#ff6f61',
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Close the offcanvas if it's open
                        let mobileSidebar = document.getElementById('mbAccount');
                        if (mobileSidebar && mobileSidebar.classList.contains('show')) {
                            // Try to get existing instance
                            let offcanvas = bootstrap.Offcanvas.getInstance(mobileSidebar);

                            // If none, create a new one
                            if (!offcanvas) {
                                offcanvas = new bootstrap.Offcanvas(mobileSidebar);
                            }

                            offcanvas.hide();

                            // Wait for hide animation before redirect
                            mobileSidebar.addEventListener('hidden.bs.offcanvas', function () {
                                window.location.href = logoutBtn.getAttribute("href");
                            }, { once: true });
                        } else {
                            // If no offcanvas open, redirect immediately
                            window.location.href = logoutBtn.getAttribute("href");
                        }
                    }
                });
            });
        });
    }

    // Bind for desktop immediately
    bindLogoutSwal(document);

    // Bind for mobile every time offcanvas opens
    let mobileSidebar = document.getElementById('mbAccount');
    if (mobileSidebar) {
        mobileSidebar.addEventListener('shown.bs.offcanvas', function () {
            bindLogoutSwal(mobileSidebar);
        });
    }
});
</script>




<script>
function moveNext(input) {
  input.value = input.value.replace(/[^0-9]/g, ''); 
  if (input.value.length === 1) {
    let next = input.nextElementSibling;
    if (next && next.classList.contains('otp-input')) {
      next.focus();
    }
  }
}

// On profile update submit
$('.change-phone-edit-account').on('submit', function (e) {
  e.preventDefault();
  var $form = $(this);
  var $btn = $form.find('button[type="submit"]');
  var form = $form[0];
  var formData = new FormData(form);
  formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

  $btn.prop('disabled', true).text('Loading...');

  $.ajax({
    url: "<?php echo e(route('request-phone-change')); ?>",
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success: function (response) {
      if (response.status === 'otp_sent') {
        // Show OTP modal
        $('#otpPhoneDisplay').text("+" + response.dial_code + " " + response.phone);
      //  $('#phoneOtpModal').modal('show');
         setTimeout(() => {
              const loginModal = new bootstrap.Modal(document.getElementById('phoneOtpModal'));
              loginModal.show();
            }, 500); // Adjust delay if needed

        // Store phone info temporarily in modal
        $('#phoneOtpModal').data('dial_code', response.dial_code);
        $('#phoneOtpModal').data('phone', response.phone);
      } else if (response.status === 'same') {
        Swal.fire({
          icon: 'success',
          title: 'Same Mobile Number',
          text: response.message,
          timer: 3000,
          showConfirmButton: false,
          toast: true,
          position: 'top-end'
        });
        setTimeout(() => location.reload(), 3000);
      }
    },
    error: function (response) {
      var errors = response.responseJSON.errors;
      $form.find('.tf-field').removeClass('has-error');
      $form.find('.error-message').remove();
      $.each(errors, function (key, value) {
        var field = $form.find('[name="' + key + '"]');
        field.closest('.tf-field').addClass('has-error');
        field.after('<div class="error-message text-danger">' + value[0] + '</div>');
      });
    },
    complete: function () {
      $btn.prop('disabled', false).text('Save Changes');
    }
  });
});

// OTP Submit
$('#btnVerifyOtp').on('click', function () {
  var otp = '';
  $('#otpForm .otp-input').each(function () {
    otp += $(this).val();
  });

  if (otp.length !== 4) {
    $('.otp_error').text('Please enter valid 4-digit OTP');
    return;
  }

  $.ajax({
    url: "<?php echo e(route('verify-phone-otp')); ?>",
    type: "POST",
    data: {
      _token: $('meta[name="csrf-token"]').attr('content'),
      otp: otp,
      dial_code: $('#phoneOtpModal').data('dial_code'),
      phone: $('#phoneOtpModal').data('phone')
    },
    success: function (response) {
      if (response.status === 'success') {
        $('#phoneOtpModal').modal('hide');
        Swal.fire({
          icon: 'success',
          title: 'Phone Verified!',
          text: response.message,
          timer: 3000,
          showConfirmButton: false,
          toast: true,
          position: 'top-end'
        });
        setTimeout(() => location.reload(), 3000);
      } else if(response.status === 'error') {
        
        $('.otp_error').text(response.message);
      }
    }
  });
});
</script>


<?php $__env->startSection('script'); ?>
<script>
function setAddressSession(addressId) {
    
    $.ajax({
        url: "<?php echo e(url('setaddresssession')); ?>",
        type: "POST",
        data: {
            address_id: addressId,
            _token: "<?php echo e(csrf_token()); ?>"
        },
        success: function (res) {
            
            console.log("Address set:", res);
            // Optionally reload or update shipping cost
            // location.reload();
        },
        error: function (xhr) {
            console.error(xhr.responseText);
        }
    });
}

$(document).ready(function () {
    // 1) Run when user changes address
    $(document).on('change', '#address_id_checkout', function () {
        setAddressSession($(this).val());
    });
    

    // 2) If default address is checked, trigger it once on load
    var defaultAddress = $('input[name="address_id"]:checked').val();
    //let defaultAddress = $('#address_id_checkout:checked').val();
    
    if (defaultAddress) {
        
        setAddressSession(defaultAddress);
    }
});
</script>
<?php $__env->stopSection(); ?>











    <?php echo $__env->yieldContent('script'); ?>
</body>
</html><?php /**PATH /home/dxbitprojects/public_html/hdparts/resources/views/front_end/template/layout.blade.php ENDPATH**/ ?>