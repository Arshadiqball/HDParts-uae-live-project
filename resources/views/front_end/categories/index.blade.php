@extends('front_end.template.layout')
@section('content')
  
<!-- Title Page -->
<section class="tf-page-title">
    <div class="container">
        <div class="box-title text-center">
            <h4 class="title">Categories</h4>
            <div class="breadcrumb-list">
                <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                <div class="breadcrumb-item dot"><span></span></div>
                <div class="breadcrumb-item current">Categories</div>
            </div>
        </div>
    </div>
</section>
<!-- /Title Page -->


<section class="s-contact flat-spacing-13">
    <div class="container">
        <div class="row">
            <!-- item 1 -->
             @foreach($categoriesHierarchy as $parent)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="wg-cls style-circle hover-img">
                    <a href="{{ route('categoryproducts', $parent['category']->id) }}" class="image img-style d-block">
                        <img src="{{ $parent['category']->image ?? asset('storage/placeholder.png') }}" data-src="{{ $parent['category']->image ?? asset('storage/placeholder.png') }}" alt="{{ $parent['category']->name }}" class="lazyload" />
                    </a>
                    <div class="cls-content text-center">
                        <a href="{{ route('categoryproducts', $parent['category']->id) }}" class="link text-md fw-medium">{{ $parent['category']->name }}</a>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- item 2 -->
        
        </div>
    </div>
</section>
@endsection   
@section('script')

@endsection