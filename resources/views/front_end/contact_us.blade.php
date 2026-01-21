@extends('front_end.template.layout')
@section('content')
<!-- Title Page -->
        <section class="tf-page-title">
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title">Contact Us</h4>
                    <div class="breadcrumb-list">
                        <a class="breadcrumb-item" href="{{ route('home') }}">Home</a>
                        <div class="breadcrumb-item dot"><span></span></div>
                        <div class="breadcrumb-item current">Contact Us</div>
                    </div>
                </div>
            </div>
        </section>

<!-- Contact -->
        <section class="s-contact flat-spacing-13">
            <div class="container">
                <div class="wg-map">
                    <!-- <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27294.62418958524!2d151.25730233429948!3d-33.82005608618041!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12ab8bc95a137f%3A0x358f04a7f6f5f6a6!2sGrotto%20Point%20Lighthouse!5e0!3m2!1sen!2s!4v1733976867160!5m2!1sen!2s"
                        class="map" style="border:none;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                        <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d462561.6574537445!2d55.22748795!3d25.076022449999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f43496ad9c645%3A0xbde66e5084295162!2sDubai!5e0!3m2!1sen!2sae!4v1753790309141!5m2!1sen!2sae" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="content-left">
                            <div class="title fw-medium display-md-2">
                                Contact Us
                            </div>
                            <p class="sub-title text-main">
                                Have a question? Please contact us using the customer support <br> channels below.
                            </p>
                            <ul class="contact-list">
                                <li>
                                    <p>
                                        Address:
                                        <a class="link"
                                            href="javascript:void(0)"
                                            target="_blank">
                                            {{$detailssite->location}}
                                        </a>
                                    </p>
                                </li>
                                <li>
                                    <p>
                                        Phone number:
                                        <a class="link" href="tel:{{$detailssite->mobile}}">
                                            {{$detailssite->mobile}}
                                        </a>
                                    </p>
                                </li>
                                <li>
                                    <p>
                                        Email:
                                        <a class="link" href="mailto:{{$detailssite->email}}">
                                            {{$detailssite->email}}
                                        </a>
                                    </p>
                                </li>
                                <!-- <li>
                                    <p>
                                        Open:
                                        <span class="text-main">
                                            8am - 7pm, Mon - Sat
                                        </span>
                                    </p>
                                </li> -->
                            </ul>
                            <ul class="tf-social-icon style-large ">
                                <li>
                                    <a href="{{$detailssite->facebook}}" target="_blank" class="social-item social-facebook">
                                        <i class="icon icon-fb"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$detailssite->instagram}}" target="_blank" class="social-item social-instagram">
                                        <i class="icon icon-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$detailssite->twitter}}" target="_blank" class="social-item social-x">
                                        <i class="icon icon-x"></i>
                                    </a>
                                </li>
                               
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="content-right">
                            <div class="title fw-medium display-md-2">
                                Get In Touch
                            </div>
                            <p class="sub-title text-main">
                                Please submit all general enquiries in the contact form below and we look forward to
                                hearing from you soon.
                            </p>
                            <div class="form-contact-wrap">
                                <form  class="form-default" action="{{ route('contactusstore') }}" method="POST" id="contact-form">
                                    @csrf
                                    <div class="wrap">
                                        <div class="cols">
                                            <fieldset>
                                                <label for="name">Your name*</label>
                                                <input id="ContactFormName" name="name" placeholder="Name" class="radius-8" type="text" required>
                                                <span class="error_msg" id="name_error"></span>
                                            </fieldset>
                                            <fieldset>
                                                <label for="email">Your email*</label>
                                                <input  id="ContactFormEmail" name="email" placeholder="Email" class="radius-8" type="email" id="ContactFormEmail" name="email" required>
                                                <span class="error_msg" id="email_error"></span>
                                            </fieldset>
                                        </div>
                                        <div class="cols">
                                            <fieldset class="textarea">
                                                <label for="message">Message*</label>
                                                <textarea id="ContactFormMessage" name="message" placeholder="Message" id="ContactFormMessage" name="message" required
                                                    class="radius-8"></textarea>
                                                    <span class="error_msg" id="message_error"></span>
                                            </fieldset>
                                        </div>
                                        <div class="button-submit send-wrap">
                                            <button class="tf-btn animate-btn" type="submit">
                                                Send
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Contact -->
@endsection 