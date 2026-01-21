@extends('front_end.template.layout')
@section('content')

         <!-- Page Title -->
        <div class="flat-spacing">
            <div class="container">
                <div class="title-success-order text-center">
                    <img class="icon" src="{{ asset('') }}front_end/assets/images/tick.svg" alt="">
                    <div class="box-title">
                        <h3 class="title">Thank you for your order!</h3>
                        <p class="text-md text-main">Success! 🎊 Your order is all set. We’ll be in touch soon with everything you need to know. Thanks for shopping with us!</p>
                        <div class="button-submit send-wrap">
                            <a href="{{ route('home') }}" class="tf-btn animate-btn w-auto">Back To Homepage</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Title -->
@endsection 