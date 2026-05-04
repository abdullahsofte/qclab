@extends('website.layouts.master')
@section('title', $industry->meta_title)
@section('description', $industry->meta_description)
@section('keyword', $industry->meta_keywords)
@section('image', $industry->image)
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')

    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>{{ $industry->title }}</h1>
        </div>
    </section>
    <!--End Page Title-->

    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>{{ $industry->title }}</li>
                </ul>
            </div>
        </div>
    </div>
    <!--End Page Info-->

    <!--Sidebar Page Container-->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">
                <!--Content Side-->
                <div class="content-side pull-right col-lg-9 col-md-8 col-sm-12 col-xs-12">
                    <div class="services-single">
                        <div class="inner-box">
                            <div class="gallery-image">
                                <div class="image-column">
                                    <div class="image">
                                        <img src="{{ asset($industry->image) }}" alt="{{ $industry->title }}" />
                                    </div>
                                </div>

                            </div>
                            <h2>{{ $industry->title }}</h2>
                            <div class="text">
                                @foreach ($industry->contents as $segment)
                                    {!! $segment->details_segment !!}
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!--Sidebar Side-->
                <div class="sidebar-side col-lg-3 col-md-4 col-sm-12 col-xs-12">
                    <aside class="sidebar">

                        <!--Blog Category Widget-->
                        <div class="sidebar-widget sidebar-blog-category">
                            <ul class="blog-cat">
                                @foreach ($industries as $indus)
                                    <li class="{{ $indus->id == $industry->id ? 'active' : '' }}"><a
                                            href="{{ route('industry.dynamic', $indus->slug) }}">{{ $indus->title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!--Contact Widhet-->
                        <div class="sidebar-widget contact-info-widget">
                            <div class="sidebar-title style-two">
                                <h2>Our Brochures</h2>
                            </div>
                            <div class="inner-box">

                                <ul>
                                    <li><span class="icon fa fa-phone"></span>{{ $siteInfo->phone }}</li>
                                    <li><span class="icon fa fa-send"></span>{{ $siteInfo->email }}</li>
                                </ul>
                            </div>
                        </div>

                    </aside>
                </div>

            </div>
        </div>
    </div>


@endsection
