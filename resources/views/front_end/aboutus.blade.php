@extends('front_end.template.layout')
@section('content')
          @php
    $content = $record->desc_en;

    // Build a normalized base URL with trailing slash
    $base = rtrim(asset(''), '/').'/';

    // Replace any of these tokens:
    // {{ asset('') }}, {{asset('')}}, {{ asset("") }}, {{asset("")}}
    // {{ asset('/') }}, {{asset('/')}}
    // {{ url('') }}, {{ url('/') }}
    // {{ URL::to('/') }}, {{URL::to('/')}}
    $patterns = [
        '/\{\{\s*asset\(\s*(["\'])\s*\1\s*\)\s*\}\}/i',    // {{ asset('') }}
        '/\{\{\s*asset\(\s*(["\'])\/\1\s*\)\s*\}\}/i',     // {{ asset('/') }}
        '/\{\{\s*url\(\s*(["\'])\s*\/?\1\s*\)\s*\}\}/i',   // {{ url('') }} or {{ url('/') }}
        '/\{\{\s*URL::to\(\s*(["\'])\s*\/?\1\s*\)\s*\}\}/i', // {{ URL::to('/') }}
    ];

    $content = preg_replace($patterns, $base, $content);
@endphp



               <!-- Title Page -->
        <section class="tf-page-title">
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title">About us</h4>
                    <div class="breadcrumb-list">
                        <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                        <div class="breadcrumb-item dot"><span></span></div>
                        <div class="breadcrumb-item current">About us</div>
                    </div>
                </div>
            </div>
        </section>

<!-- Privacy policy -->
        <section class="s-term-user flat-spacing-13">
            <div class="container">
               {!! $content !!}
            </div>
        </section>



        <!-- /Term -->
@endsection 