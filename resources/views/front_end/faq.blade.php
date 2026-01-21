@extends('front_end.template.layout')
@section('content')

<!-- Title Page -->
        <section class="tf-page-title">
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title">Frequently Asked Questions</h4>
                    <div class="breadcrumb-list">
                        <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                        <div class="breadcrumb-item dot"><span></span></div>
                        <div class="breadcrumb-item current">FAQs</div>
                    </div>
                </div>
            </div>
        </section>


        <!-- FAQ -->
        <section class="s-faq flat-spacing-13">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="sb-contact sticky-top">
                            <p class="title">
                                Contact Us
                            </p>
                            <p class="sub">
                                If you have an issue or question that requires immediate assistance, you can click
                                the button below to chat live with a Customer Service representative.
                                <br><br>
                                Please allow 06 - 12 business days from the time your package arrives back to us for
                                a refund to be issued.
                            </p>
                            <div class="btn-group">
                                <a href="{{ route('contactus') }}" class="tf-btn animate-btn">
                                    Contact us
                                </a>
                                <!-- <a href="#" class="tf-btn btn-white animate-btn animate-dark">
                                    Chat with us
                                </a> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <ul class="faq-list">
                            <li class="faq-item">
                                <p class="name-faq">
                                    FAQs
                                </p>
                                 <div class="faq-wrap" id="accordionShoping">
                                    @foreach($faqs as $index => $faq)
                                        <div class="widget-accordion">
                                            <div class="accordion-title {{ $index > 0 ? 'collapsed' : '' }}"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $index }}"
                                                aria-expanded="{{ $index == 0 ? 'true' : 'false' }}"
                                                aria-controls="collapse{{ $index }}"
                                                role="button">
                                                <span>{{ $faq->title }}</span>
                                                <span class="icon icon-arrow-down"></span>
                                            </div>

                                            <div id="collapse{{ $index }}"
                                                class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                                aria-labelledby="heading{{ $index }}"
                                                data-bs-parent="#accordionShoping">
                                                <div class="accordion-body widget-desc">
                                                    <p class="text-main">
                                                        {{ $faq->description }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </li>
                           
                          
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- /FAQ -->
@endsection 