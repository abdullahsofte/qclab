@extends('website.layouts.master')
@section('title', 'Industries')
@section('description', 'Industries Description')
@section('content')

    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>Industries</h1>
        </div>
    </section>
    <!--End Page Title-->
    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Industries</li>
                </ul>
            </div>
        </div>
    </div>
    <!--End Page Info-->

    <!--Services Page Section-->
    <section class="services-page-section">
         <style>
                .services-block .image img {
                    width: 100%;
                    height: 250px;           /* FIXED IMAGE HEIGHT */
                    object-fit: cover;       /* Crop kore same look */
                    border-radius: 6px;
                }

                .services-block h3 {
                    min-height: 70px;        /* FIXED TITLE HEIGHT (2 lines space) */
                    line-height: 28px;
                    overflow: hidden;
                }

                .services-block .inner-box {
                    border: 1px solid #eee;
                    padding: 10px;
                    border-radius: 8px;
                    transition: .3s;
                    background: #fff;
                }

                .services-block .inner-box:hover {
                    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
                }
            </style>
    	<div class="auto-container">
        	<h2>Industries We Serve</h2>
            <div class="text">Lorem ipsum is a pseudo-Latin text used in web design typography layout and printing in place of English to emphasise design elements over content. It's also called placeholder text.It's a convenient tool for mock-ups.</div>
        	<div class="row clearfix">
                @foreach ($industries as $industry)
                <!--Services Block-->
                <div class="services-block col-md-4 col-sm-6 col-xs-12">
                	<div class="inner-box">
                    	<div class="image">
                        	<a href="{{ route('industry.dynamic', $industry->slug) }}"><img src="{{asset($industry->image)}}" alt="" /></a>
                        </div>
                        <div class="lower-content">
                        	<h3><a href="{{ route('industry.dynamic', $industry->slug) }}">{{$industry->title}}</a></h3>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!--End Services Page Section-->

@endsection
