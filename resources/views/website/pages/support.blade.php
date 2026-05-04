@extends('website.layouts.master')
@section('title', 'Support')
@section('description', 'Support Description')
@section('content')

    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>Support</h1>
        </div>
    </section>
    <!--End Page Title-->
    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Support</li>
                </ul>
            </div>
        </div>
    </div>
    <!--End Page Info-->

    <!--Services Page Section-->
    <section class="services-page-section">
        <div class="auto-container">
            <h2>Support | Help & Customer Assistance</h2>
            <div class="text">Get help, guidance, and customer support for all our services. Explore supports, find
                answers, and connect with our team for quick assistance.
            </div>
            <div class="row clearfix">
                <!--Services Block-->
                @foreach ($supportCategorylist as $supportCategory)
                    <div class="services-block col-md-4 col-sm-6 col-xs-12">
                        <div class="inner-box">
                            <div class="image">
                                <a href="{{ route('supportdetails', $supportCategory->slug) }}"><img
                                        src="{{ asset($supportCategory->image) }}" alt="{{ $supportCategory->name }}" /></a>
                            </div>
                            <div class="lower-content">
                                <h3><a
                                        href="{{ route('supportdetails', $supportCategory->slug) }}">{{ $supportCategory->name }}</a>
                                </h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!--End Services Page Section-->

@endsection
