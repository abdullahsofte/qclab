@extends('website.layouts.master')

{{-- @section('title', $blogInfo->title)
@section('description', $blogInfo->meta_description)
@section('keyword', $blogInfo->meta_keywords)
@section('image', $blogInfo->image)
@section('url', url()->current())
@section('canonical', url()->current()) --}}

@section('content')
    <!--====================  breadcrumb area ====================-->
    <div class="breadcrumb-area breadcrumb-area-bg section-space--inner--80 bg-img" data-bg="{{asset('frontend/img/backgrounds/19.jpg')}}">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-page-title">Blog</h2>
                </div>
                <div class="col-sm-6">
                    <ul class="breadcrumb-page-list text-uppercase">
                        <li class="has-children"><a href="{{route('home')}}">Home</a></li>
                        <li>Blog </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!--====================  End of breadcrumb area  ====================-->
    <!--====================  page content wrapper ====================-->
    <div class="page-content-wrapper section-space--inner--120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- blog grid wrapper -->
                    <div class="blog-grid-wrapper blog-grid-wrapper--style5">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="single-grid-blog-post single-grid-blog-post--style2">
                                    <div class="single-grid-blog-post__image">
                                        <span class="post-date">AUG 04, 2022</span>
                                        <div class="post-image">
                                            <a href="#">
                                                <img src="{{asset('frontend/img/blog/slider/1.jpg')}}" class="img-fluid" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="single-grid-blog-post__content">
                                        <div class="post-categories">
                                            <a href="#">Material Engineering</a>
                                        </div>
                                        <h3 class="post-title"><a href="#">Commercial Ministry to Hike
                                                Import Duty on Aluminium</a></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="single-grid-blog-post single-grid-blog-post--style2">
                                    <div class="single-grid-blog-post__image">
                                        <span class="post-date">AUG 04, 2022</span>
                                        <div class="post-image">
                                            <a href="#">
                                                <img src="{{asset('frontend/img/blog/slider/2.jpg')}}" class="img-fluid" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="single-grid-blog-post__content">
                                        <div class="post-categories">
                                            <a href="#">Power and Energy</a>
                                        </div>
                                        <h3 class="post-title"><a href="#">Steels’ Safety: India Appeals
                                                Against WTO’s Panel Ruling</a></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="single-grid-blog-post single-grid-blog-post--style2">
                                    <div class="single-grid-blog-post__image">
                                        <span class="post-date">AUG 04, 2022</span>
                                        <div class="post-image">
                                            <a href="#">
                                                <img src="{{asset('frontend/img/blog/slider/3.jpg')}}" class="img-fluid" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="single-grid-blog-post__content">
                                        <div class="post-categories">
                                            <a href="#">Delivery, Power and Energy</a>
                                        </div>
                                        <h3 class="post-title"><a href="#">Default Interest Rate in Small
                                                Loans Now is Lowest</a></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="single-grid-blog-post single-grid-blog-post--style2">
                                    <div class="single-grid-blog-post__image">
                                        <span class="post-date">AUG 04, 2022</span>
                                        <div class="post-image">
                                            <a href="#">
                                                <img src="{{asset('frontend/img/blog/slider/4.jpg')}}" class="img-fluid" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="single-grid-blog-post__content">
                                        <div class="post-categories">
                                            <a href="#">Material Engineering</a>
                                        </div>
                                        <h3 class="post-title"><a href="#">Why Trump is so clumsy about
                                                fighting for ‘Free Trade’</a></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="single-grid-blog-post single-grid-blog-post--style2">
                                    <div class="single-grid-blog-post__image">
                                        <span class="post-date">AUG 04, 2022</span>
                                        <div class="post-image">
                                            <a href="#">
                                                <img src="{{asset('frontend/img/blog/slider/5.jpg')}}" class="img-fluid" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="single-grid-blog-post__content">
                                        <div class="post-categories">
                                            <a href="#">Power and Energy</a>
                                        </div>
                                        <h3 class="post-title"><a href="#">Stock buybacks hurt workers
                                                and the economy</a></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="single-grid-blog-post single-grid-blog-post--style2">
                                    <div class="single-grid-blog-post__image">
                                        <span class="post-date">AUG 04, 2022</span>
                                        <div class="post-image">
                                            <a href="#">
                                                <img src="{{asset('frontend/img/blog/slider/6.jpg')}}" class="img-fluid" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="single-grid-blog-post__content">
                                        <div class="post-categories">
                                            <a href="#">Delivery, Power and Energy</a>
                                        </div>
                                        <h3 class="post-title"><a href="#">Influencing the influencers
                                                with your creative strategies</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--====================  End of page content wrapper  ====================-->

@endsection

@push('schema')
    {{-- <script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "BlogPosting",
    "headline": "{{ $blogInfo->title }}",
    "description": "{{ $blogInfo->meta_description }}",
    "image": "{{ $blogInfo->image }}",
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
</script> --}}
@endpush
