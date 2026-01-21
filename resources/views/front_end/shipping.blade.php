@extends('front_end.template.layout')
@section('content')

                           
                      
                      
                      <!-- Title Page -->
        <section class="tf-page-title">
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title">Shipping</h4>
                    <div class="breadcrumb-list">
                        <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                        <div class="breadcrumb-item dot"><span></span></div>
                        <div class="breadcrumb-item current">Shipping</div>
                    </div>
                </div>
            </div>
        </section>
   
        <!-- Term -->
        <section class="s-term-user flat-spacing-13 pb-0 mb-5">
            <div class="container">
                 {!! $record->desc_en !!}
            </div>
        </section>
        <!-- /Term -->
@endsection 