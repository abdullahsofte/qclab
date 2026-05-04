@extends('website.layouts.master')
@section('title', 'Contact Us')
@section('description', 'Contact Us')
@section('content')

    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>Contact Us</h1>
        </div>
    </section>
    <!--End Page Title-->

    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
    <!--End Page Info-->


    <!--Contact Section-->
    <section class="contact-section">
        <div class="auto-container">
            <div class="contact-title">
                <h2>Drop us message</h2>
                <div class="text">Praising pain was born and I will give you a complete account of the system, and </div>
            </div>
            <div class="row clearfix">

                <!--Form Column-->
                <div class="form-column col-md-8 col-sm-12 col-xs-12">
                    <div class="inner-column">
                        <!--Contact Form-->
                        <div class="contact-form">
                            <form id="ajax_form" action="{{ route('contactUs.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row clearfix">
                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" name="name" value="{{old('name')}}" placeholder="First name"
                                            required>
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" name="email" value="{{old('email')}}" placeholder="Email" required>
                                    </div>

                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" name="phone" value="{{old('phone')}}" placeholder="Phone No."
                                            required>
                                    </div>
                                    <div class="form-group col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" name="subject" value="{{old('subject')}}" placeholder="Subject">
                                    </div>

                                    <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                        <textarea name="message" placeholder="Massage"></textarea>
                                    </div>

                                    <div class="form-group col-md-12 col-sm-12 col-xs-12">
                                        <button type="submit" id="submit-btn" class="theme-btn btn-style-one">Submit now</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!--End Contact Form-->
                    </div>
                </div>

                <!--Info Column-->
                <div class="info-column col-md-4 col-sm-12 col-xs-12">
                    <div class="inner-column">
                        <ul>
                            <li><span>Address:</span>{{ $siteInfo->address }}</li>
                            <li><span>email:</span>{{ $siteInfo->email }} <br> {{ $siteInfo->email }}</li>
                            <li><span>phone:</span>{{ $siteInfo->phone }} <br> {{ $siteInfo->phone }}</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--End Contact Section-->

    
    <!--Map Section-->
    <section class="map-section">
        <!--Map Outer-->
        <div class="map-outer">
            <!--Map Canvas-->
          
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29200.416188467032!2d90.34686827806806!3d23.816749031981892!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c12f3c6b8c9b%3A0x6a69c4c5e229a516!2sMirpur%2011%2C%20Dhaka%201216!5e0!3m2!1sen!2sbd!4v1763730483275!5m2!1sen!2sbd" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
    <!--End Map Section-->

@endsection
