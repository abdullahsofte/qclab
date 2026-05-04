@extends('website.layouts.master')
@section('title', $service->meta_title)
@section('description', $service->meta_description)
@section('keyword', $service->meta_keywords)
@section('image', $service->image)
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')
    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>{{ $service->title }}</h1>
        </div>
    </section>
    <!--End Page Title-->
    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li>{{ $service->title }}</li>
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
                            <div class="big-image">
                                <img src="{{ asset($service->image) }}" alt="{{ $service->title }}" />
                            </div>
                            <h2>{{ $service->title }}</h2>
                            <div class="text">
                                @foreach ($service->contents as $segment)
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
                                @foreach ($serviceCategoryList as $key => $category)
                                    <li class="{{ $key == $currentKey ? 'active' : '' }}"><a href="{{ route('services.dynamic', $category->slug) }}">{{ $category->name }}</a></li>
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

@push('schema')
    <script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "BlogPosting",
    "headline": "{{ $service->title }}",
    "description": "{{ $service->meta_description }}",
    "image": "{{ $service->image }}",
    "url": "{{ url()->current() }}",
    "author": {
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? '' }}"
    },
    "publisher": {
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? '' }}",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ $siteInfo->logo ?? '' }}"
        }
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ url()->current() }}"
    }
}
</script>
@endpush
