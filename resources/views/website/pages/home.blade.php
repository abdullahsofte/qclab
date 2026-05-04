@extends('website.layouts.master')
@section('title', 'QCLAB | Testing, Inspection & Calibration Services in Bangladesh')
@section('description',
    'QCLAB is a trusted provider of Testing, Inspection, and Calibration services in Bangladesh. We
    ensure quality, reliability, and compliance for industries through accredited laboratory testing and professional
    calibration solutions.')
@section('keyword',
    'QCLAB, Testing Bangladesh, Calibration Services, Inspection Bangladesh, Laboratory Testing,
    Equipment Calibration, Quality Control, Testing Lab Bangladesh, Industrial Calibration, Testing and Inspection
    Bangladesh')
@section('image', $siteInfo->logo ?? '')
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    {{-- @include('website.sections.brand')
    @include('website.sections.category')
    @include('website.sections.trendy')
    @include('website.sections.random_product')
    @include('website.sections.home_content') --}}

    <!--Main Slider-->
    @include('website.sections.slider')
    <!--End Main Slider-->

    <!--About Section-->
    <section class="about-section">
        <div class="auto-container">
            <div class="row clearfix">

                <!--Content Column-->
                <div class="content-column col-md-6 col-sm-12 col-xs-12">
                    <div class="inner-column">
                        <h2>About Us</h2>
                        <div class="text">
                            QC Lab is a trusted name in Bangladesh for supplying high-quality civil and electrical testing
                            instruments. Since our inception, we have been committed to empowering engineers, contractors,
                            researchers, and industry professionals with reliable tools that ensure accuracy, safety, and
                            performance across every project.

                            With a deep understanding of the technical needs of the construction, power, infrastructure, and
                            laboratory sectors, we offer a wide range of internationally recognized instruments and
                            equipment — from soil and concrete testing tools to high-voltage electrical testers, calibration
                            devices, and lab-grade precision instruments.

                        </div>
                        <a href="{{route('aboutUs')}}" class="theme-btn btn-style-one">Know more about us</a>

                    </div>
                </div>

                <!--Image Column-->
                <div class="image-column col-md-6 col-sm-12 col-xs-12">
                    <div class="row clearfix">
                        <!--Column-->
                        <div class="column col-md-6 col-sm-6 col-xs-12">
                            <div class="image">
                                <img src="{{ asset('frontend/images/resource/about-1.jpg') }}" alt="" />
                            </div>
                        </div>
                        <!--Column-->
                        <div class="column col-md-6 col-sm-6 col-xs-12">
                            <div class="image">
                                <img src="{{ asset('frontend/images/resource/about-2.jpg') }}" alt="" />
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--End About Section-->
    <!-- Our Lab Solutions Section -->
    <section class="we-do-section" style="background-color:#f9f9f9; padding:60px 0;">
        <div class="container">
            <!-- Section Title -->
            <div class="text-center mb-50">
                <h2 style="font-weight:700; color:#333; margin-bottom:15px;">Our Lab Solutions</h2>
                <p style="color:#666; max-width:700px; margin:0 auto;">
                    Bring to the table win-win survival strategies to ensure proactive domination.
                    At the end of the day, going forward, a new normal that has evolved from generation X is on the
                    runway heading towards a streamlined cloud solution.
                </p>
            </div>

            <!-- Category Grid -->
            <div class="row">
                @foreach ($categoryList as $category)
                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-6">
                        <a href="{{ route('dynamicUrl', ['slug' => $category->slug]) }}" class="lab-item">
                            <div class="lab-image">
                                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                            </div>
                            <h3 class="lab-title">{{ $category->name }}</h3>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="we-do-section grey-bg">
        <div class="auto-container">

            <div class="sec-title">
                <h2>Our Services</h2>
                <div class="text">
                    Bring to the table win-win survival strategies to ensure proactive domination...
                </div>
            </div>

            <style>
                /* FIXED IMAGE HEIGHT */
                .we-do-section .services-block .image img {
                    width: 100%;
                    height: 250px;
                    /* All images same height */
                    object-fit: cover;
                    /* Crop nicely */
                    border-radius: 6px;
                }

                /* FIXED TITLE HEIGHT */
                .we-do-section .services-block h3 {
                    min-height: 48px;
                    /* Equal title height (2 lines space) */
                    line-height: 24px;
                    overflow: hidden;
                }

                .we-do-section .inner-box {
                    background: #fff;
                    padding: 12px;
                    border-radius: 8px;
                    border: 1px solid #eee;
                    transition: .3s;
                }

                .we-do-section .inner-box:hover {
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                }
            </style>

            <div class="row clearfix">
                @foreach ($serviceCategoryList as $serviceCategory)
                    <div class="services-block col-md-4 col-sm-6 col-xs-12">
                        <div class="inner-box">

                            <div class="image">
                                <a href="{{ route('services.dynamic', $serviceCategory->slug) }}">
                                    <img src="{{ asset($serviceCategory->image) }}" alt="{{ $serviceCategory->name }}">
                                </a>
                            </div>

                            <div class="lower-content">
                                <h3>
                                    <a href="{{ route('services.dynamic', $serviceCategory->slug) }}">
                                        {{ $serviceCategory->name }}
                                    </a>
                                </h3>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>


    <!--Project Section-->
    <section class="project-section">
        <div class="auto-container">
            <!--Sec Title-->
            <div class="sec-title light">
                <div class="clearfix">
                    <div class="pull-left">
                        <h2>Our Projects</h2>
                    </div>
                    <div class="pull-right">
                        <a href="{{ route('projects') }}" class="projects">View all projects</a>
                    </div>
                </div>
            </div>
            <div class="row clearfix">
                @foreach ($projectList as $project)
                    <div class="services-block-two col-md-3 col-sm-6 col-xs-12">
                        <div class="inner-box">
                            <div class="image">
                                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" />
                                <div class="content-overlay">
                                    <div class="overlay-inner">
                                        <div class="content-box">
                                            <h4><a
                                                    href="{{ route('projectDetails', $project->slug) }}">{{ $project->title }}</a>
                                            </h4>
                                            <a href="{{ route('projectDetails', $project->slug) }}"
                                                class="detail">Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!--End Project Section-->

    <!--industries Section-->
    <section class="services-section">
        <div class="auto-container">
            <div class="sec-title">
                <h2>Industries We Serve</h2>
                <div class="title">Survival strategies to ensure proactive domination going forward, a new normal that has
                    evolved from generation</div>
            </div>

            <div class="four-item-carousel owl-carousel owl-theme">
                @foreach ($industriesList as $industry)
                    <!--Services Block-->
                    <div class="services-block-three">
                        <div class="inner-box">
                            <div class="image">
                                <a href="{{ route('industry.dynamic', $industry->slug) }}"><img
                                        src="{{ asset($industry->image) }}" alt="{{ $industry->title }}" /></a>
                            </div>
                            <div class="lower-content">
                                <h3><a href="{{ route('industry.dynamic', $industry->slug) }}">{{ $industry->title }}</a>
                                </h3>
                                <div class="text">{{ $industry->short_description }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
    <!--End industries Section-->

    <!--Testimonial Section-->
    <section class="testimonial-section">
        <div class="auto-container">
            <div class="single-item-carousel owl-carousel owl-theme">

                <div class="testimonial-block">
                    <div class="inner-box">

                        <div class="upper-box">
                            <div class="image">
                                <img src="{{ asset('frontend/images/resource/author.jpg') }}" alt="" />
                            </div>
                            <div class="quote-icon">
                                <span class="icon flaticon-left-quote-1"></span>
                            </div>
                        </div>
                        <div class="text">Proactively envisioned multimedia based expertise and cross-media
                            growth strategies. Seamlessly visualize quality intellectual capital without superior
                            collaboration and idea-sharing. Holistically pontificate installed base portals after
                            maintainable products hereas parallel platforms holisticly predominate.</div>
                        <div class="author">Michale Joe</div>
                    </div>
                </div>
                <div class="testimonial-block">
                    <div class="inner-box">

                        <div class="upper-box">
                            <div class="image">
                                <img src="{{ asset('frontend/images/resource/author.jpg') }}" alt="" />
                            </div>
                            <div class="quote-icon">
                                <span class="icon flaticon-left-quote-1"></span>
                            </div>
                        </div>
                        <div class="text">Proactively envisioned multimedia based expertise and cross-media
                            growth strategies. Seamlessly visualize quality intellectual capital without superior
                            collaboration and idea-sharing. Holistically pontificate installed base portals after
                            maintainable products hereas parallel platforms holisticly predominate.</div>
                        <div class="author">Michale Joe</div>
                    </div>
                </div>
                <div class="testimonial-block">
                    <div class="inner-box">

                        <div class="upper-box">
                            <div class="image">
                                <img src="{{ asset('frontend/images/resource/author.jpg') }}" alt="" />
                            </div>
                            <div class="quote-icon">
                                <span class="icon flaticon-left-quote-1"></span>
                            </div>
                        </div>
                        <div class="text">Proactively envisioned multimedia based expertise and cross-media
                            growth strategies. Seamlessly visualize quality intellectual capital without superior
                            collaboration and idea-sharing. Holistically pontificate installed base portals after
                            maintainable products hereas parallel platforms holisticly predominate.</div>
                        <div class="author">Michale Joe</div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--End Testimonial Section-->

    <!--Clients Section-->
    <section class="clients-section">
        <div class="auto-container">
            <div class="sec-title">
                <h2>Our Valueable Clients </h2>
                <div class="text">Bring to the table win-win survival strategies to ensure proactive domination.
                    At the end of the day, going forward, a new normal that has evolved from generation X is on the
                    runway heading towards a streamlined cloud solution. User generated content.</div>
            </div>

            <div class="sponsors-outer">
                <!--Sponsors Carousel-->
                <ul class="sponsors-carousel owl-carousel owl-theme">
                    @foreach ($clientList as $client)
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset($client->logo) }}"
                                        alt="{{ $client->name }}"></a></figure>
                        </li>
                    @endforeach

                </ul>
            </div>

        </div>
    </section>
    <!--End Clients Section-->

    <!--News Section-->
    <section class="news-section">
        <div class="auto-container">

            <div class="sec-title">
                <h2>Latest From Blogs</h2>
                <div class="title">News & Press Release</div>
            </div>

            <div class="row clearfix">

                <!--Column-->
                <div class="column col-md-8 col-sm-12 col-xs-12">
                    <div class="row clearfix">

                        <!--News Block-->
                        <div class="news-block col-md-6 col-sm-6 col-xs-12">
                            <div class="inner-box">
                                <div class="image">
                                    <a href="#"><img src="{{ asset('frontend/images/resource/news-1.jpg') }}"
                                            alt="" /></a>
                                </div>
                                <div class="lower-box">
                                    <div class="post-info">18 Jan 2019</div>
                                    <h3><a href="#">Podcasting operational change management inside
                                            of workflows to establish a framework taking seamless.</a></h3>
                                    <a href="#" class="theme-btn read-more">Read More</a>
                                </div>
                            </div>
                        </div>

                        <!--News Block-->
                        <div class="news-block col-md-6 col-sm-6 col-xs-12">
                            <div class="inner-box">
                                <div class="image">
                                    <a href="#"><img src="{{ asset('frontend/images/resource/news-2.jpg') }}"
                                            alt="" /></a>
                                </div>
                                <div class="lower-box">
                                    <div class="post-info">18 Jan 2019</div>
                                    <h3><a href="#">Podcasting operational change management inside
                                            of workflows to establish a framework taking seamless.</a></h3>
                                    <a href="#" class="theme-btn read-more">Read More</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!--Column-->
                <div class="column col-md-4 col-sm-12 col-xs-12">
                    <div class="sidebar-news">

                        <!--News Block Two-->
                        <div class="news-block-two">
                            <div class="inner-box">
                                <h3><a href="#">Override the digital divide with additional
                                        clickthroughs from ...</a></h3>
                                <div class="post-info">18 Jan 2019</div>
                            </div>
                        </div>

                        <!--News Block Two-->
                        <div class="news-block-two">
                            <div class="inner-box">
                                <h3><a href="#">Dynamically procrastinate B2C users after installed
                                        benefits...</a></h3>
                                <div class="post-info">18 Jan 2019</div>
                            </div>
                        </div>

                        <!--News Block Two-->
                        <div class="news-block-two">
                            <div class="inner-box">
                                <h3><a href="#">Capitalize on low hanging fruit to identify a
                                        ballpark value added ...</a></h3>
                                <div class="post-info">18 Jan 2019</div>
                            </div>
                        </div>

                        <a href="#" class="read-more">Read More</a>

                    </div>
                </div>

            </div>

        </div>
    </section>
    <!--End News Section-->

    <!--Subscribe Section-->
    <section class="subscribe-section">
        <div class="auto-container">
            <div class="inner-container">
                <div class="row clearfix">

                    <!--Title Column-->
                    <div class="title-column col-md-5 col-sm-12 col-xs-12">
                        <div class="inner-column">
                            <h2>Subscripbe Newsletter</h2>
                            <div class="text">Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                accusa nt ium doloremque laudantium totam.</div>
                        </div>
                    </div>
                    <!--Form Column-->
                    <div class="form-column col-md-7 col-sm-12 col-xs-12">
                        <div class="inner-column">
                            <div class="big-icon">
                                <span class="icon flaticon-note-1"></span>
                            </div>
                            <!--Subscribe Form-->
                            <div class="subscribe-form">
                                <form method="post" action="#">
                                    <div class="form-group">
                                        <input type="email" name="email" value=""
                                            placeholder="Enter your email address" required>
                                        <button type="submit" class="theme-btn">subscribe</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!--End Subscribe Section-->

    <!--Video Section-->
    <section class="video-section" style="background-image:url({{ asset('frontend/images/background/1.jpg') }})">
        <div class="auto-container">
            <div class="title">Working since 1992</div>
            <h2>We are leader <br> in Industrial market</h2>
            <a href="https://www.youtube.com/watch?v=kxPCFljwJws" class="lightbox-image play-btn">
                <span class="icon flaticon-play-button-2"></span>
                Watch intro video <br> about us
            </a>
        </div>
    </section>
    <!--End Video Section-->



@endsection
@push('js')
@endpush

@push('schema')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? 'QCLAB' }}",
        "url": "{{ url('/') }}",
        "logo": "{{ $siteInfo->logo ?? '' }}",
        "description": "QCLAB provides professional Testing, Inspection, and Calibration services in Bangladesh to ensure product and equipment quality.",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "{{ $siteInfo->phone ?? '' }}",
            "contactType": "Customer Support",
            "areaServed": "BD",
            "availableLanguage": ["en", "bn"]
        },
        "sameAs": [
            "{{ $siteInfo->facebook ?? '' }}",
            "{{ $siteInfo->linkedin ?? '' }}",
            "{{ $siteInfo->youtube ?? '' }}"
        ]
    }
    </script>
@endpush
