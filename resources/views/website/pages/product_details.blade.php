@extends('website.layouts.master')


@section('title', $productInfo->meta_title)
@section('description', $productInfo->meta_description)
@section('keyword', $productInfo->meta_key)
@section('image', $productInfo->thumbnail)
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')

    <!-- Page Banner -->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }}); height:150px;">
    </section>

    <!-- Breadcrumb -->
    <div class="page-info" style="background:#f8f8f8; border-bottom:1px solid #eee;">
        <div class="auto-container">
            <ul class="bread-crumb" style="padding:10px 0;">
                <li><a href="{{ url('/') }}">Home</a> / {{ $productInfo->name }}</li>
            </ul>
        </div>
    </div>

    <!--Shop Single Section-->
    <section class="shop-single-section">
        <div class="auto-container">

            <div class="shop-single">
                <div class="product-details">
                    <!--Basic Details-->
                    <div class="basic-details">
                        <div class="row clearfix">
                            <div class="image-column col-md-6 col-sm-6 col-xs-12">
                                <figure class="image-box"><a href="{{ asset($productInfo->thumbnail) }}"
                                        class="lightbox-image" title="Image Caption Here"><img
                                            src="{{ asset($productInfo->thumbnail) }}" alt=""></a></figure>
                            </div>
                            <div class="info-column col-md-6 col-sm-6 col-xs-12">
                                <div class="inner-column">
                                    <h4>{{ $productInfo->name }}</h4>
                                    <div class="text">{!! $productInfo->short_description !!} </div>

                                    <div class="other-options clearfix">
                                        <div class="category-buttons-list">
                                            <a class="" href="#requestForServicesForm">
                                                <span class="">
                                                    <svg viewBox="0 0 8 8" fill="currentColor"
                                                        xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <path d="M0 0v5l1-1h1v-3h3v-1h-5zm3 2v4h4l1 1v-5h-5z"></path>
                                                    </svg>
                                                </span>
                                                <span class="">Enquire Now</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Basic Details-->

                    <!--Product Info Tabs-->
                    <div class="product-info-tabs">
                        <!--Product Tabs-->
                        <div class="prod-tabs tabs-box">
                            <!--Tab Btns-->
                            <ul class="tab-btns tab-buttons clearfix">
                                <li data-tab="#prod-details" class="tab-btn active-btn"> Highlights</li>
                                <li data-tab="#prod-feature" class="tab-btn">Features</li>
                                <li data-tab="#prod-spec" class="tab-btn">Specification</li>
                                <li data-tab="#prod-include" class="tab-btn">Models</li>
                                <li data-tab="#prod-accessories" class="tab-btn"> Standards</li>
                                <li data-tab="#prod-reviews" class="tab-btn">Review (2)</li>
                            </ul>
                            <!--Tabs Container-->
                            <div class="tabs-content">
                                <!--Tab / Active Tab-->
                                <div class="tab active-tab" id="prod-details">
                                    <div class="content">
                                        @foreach ($productInfo->descriptions as $descriptionInfo)
                                            {!! $descriptionInfo->details_segment !!}
                                        @endforeach
                                    </div>
                                </div>
                                <!--Tab-->
                                <div class="tab" id="prod-spec">
                                    <div class="content">
                                        @foreach ($productInfo->features as $featureInfo)
                                            {!! $featureInfo->details_segment !!}
                                        @endforeach
                                    </div>
                                </div>
                                <!--Tab-->
                                <div class="tab" id="prod-feature">
                                    <div class="content">
                                        @foreach ($productInfo->specifications as $specificationInfo)
                                            {!! $specificationInfo->details_segment !!}
                                        @endforeach
                                    </div>
                                </div>
                                <!--Tab-->
                                <div class="tab" id="prod-include">
                                    <div class="content">
                                        @foreach ($productInfo->includes as $includeInfo)
                                            {!! $includeInfo->details_segment !!}
                                        @endforeach
                                    </div>
                                </div>
                                <!--Tab-->
                                <div class="tab" id="prod-accessories">
                                    <div class="content">
                                        @foreach ($productInfo->accessories as $accessoryInfo)
                                            {!! $accessoryInfo->details_segment !!}
                                        @endforeach
                                    </div>
                                </div>

                                <!--Tab-->
                                <div class="tab" id="prod-reviews">
                                    <h2 class="title">2 Reviews For win Your Friends</h2>
                                    <!-- Comment Form -->
                                    <div class="shop-comment-form">
                                        <h2>Add Your Review</h2>
                                        <div class="rating-box">
                                            <div class="text"> Your Rating:</div>
                                            <div class="rating">
                                                <a href="#">
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                </a>
                                            </div>
                                        </div>
                                        <form method="post" action="">
                                            <div class="row clearfix">
                                                <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                                    <label>Full Name *</label>
                                                    <input type="text" name="username" placeholder="" required>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                    <label>Email*</label>
                                                    <input type="text" name="number" placeholder="" required>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                                                    <label>Your Comments*</label>
                                                    <textarea name="message" placeholder=""></textarea>
                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                                                    <button class="theme-btn btn-style-one" type="submit"
                                                        name="submit-form">Submit now</button>
                                                </div>

                                            </div>
                                        </form>

                                    </div>
                                    <!--Reviews Container-->
                                    <div class="comments-area">
                                        <!--Comment Box-->
                                        <div class="comment-box">
                                            <div class="comment">
                                                <div class="author-thumb"><img
                                                        src="{{ asset('frontend/images/resource/author-1.jpg') }}"
                                                        alt=""></div>
                                                <div class="comment-inner">
                                                    <div class="comment-info clearfix">Steven Rich – Sep 17, 2016:</div>
                                                    <div class="rating">
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star light"></span>
                                                    </div>
                                                    <div class="text">How all this mistaken idea of denouncing pleasure
                                                        and praising pain was born and I will give you a complete account of
                                                        the system, and expound the actual teachings.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--Comment Box-->
                                        <div class="comment-box reply-comment">
                                            <div class="comment">
                                                <div class="author-thumb"><img
                                                        src="{{ asset('frontend/images/resource/author-2.jpg') }}"
                                                        alt=""></div>
                                                <div class="comment-inner">
                                                    <div class="comment-info clearfix">William Cobus – Aug 21, 2016:</div>
                                                    <div class="rating">
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star"></span>
                                                        <span class="fa fa-star-half-empty"></span>
                                                    </div>
                                                    <div class="text">There anyone who loves or pursues or desires to
                                                        obtain pain itself, because it is pain sed, because occasionally
                                                        circumstances occur some great pleasure.</div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Product Info Tabs-->
                </div>
            </div>
        </div>
    </section>
    <!--End Shop Single Section-->

    {{-- <section class="related-products">
        <div class="auto-container">
            <div class="sec-title">
                <h2>Similar Products</h2>
            </div>
            <div class="row clearfix">
                @foreach ($productInfo->relatedProducts as $key => $relatedProduct)
                    <div class="shop-item col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <x-product :productInfo="$relatedProduct"></x-product>
                    </div>
                @endforeach

            </div>

        </div>
    </section> --}}

    <div class="contact-section">
        <div class="auto-container" id="requestForServicesForm" >
            <div class="contact-form"
                style="background:#ffffff; padding:30px; border-radius:8px; 
                    box-shadow:0 4px 20px rgba(0,0,0,0.08); border:1px solid #eee;">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <h3 style="font-weight:600; margin-bottom:20px;">
                    Any question about the {{ $productInfo->name }} ?
                </h3>
                <p style="font-size:13px; margin-bottom:25px; color:#666;">
                    <strong style="color:red">*</strong> indicates required fields
                </p>
                <form id="ajax_form" action="{{ route('requestForServices.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name <strong style="color:red">*</strong></label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control"
                                style="height:45px; border-radius:4px;" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <strong style="color:red">*</strong></label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                style="height:45px; border-radius:4px;" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone <strong style="color:red">*</strong></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control"
                                style="height:45px; border-radius:4px;" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name <strong style="color:red">*</strong></label>
                            <input type="text" name="company" value="{{ old('company') }}" class="form-control"
                                style="height:45px; border-radius:4px;">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address <strong style="color:red">*</strong></label>
                            <input type="text" name="address" value="{{ old('address') }}" class="form-control"
                                style="height:45px; border-radius:4px;">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Message <strong style="color:red">*</strong></label>
                            <textarea name="problem_details" class="form-control" rows="5" style="border-radius:4px; resize:none;"
                                required></textarea>
                        </div>
                        <!-- Optional Consent Checkbox -->
                        <div class="col-md-12 mb-3">
                            <label style="font-size:14px;">
                                <input type="checkbox" style="margin-right:5px;"> I consent
                            </label>
                        </div>
                        <!-- reCAPTCHA (optional placeholder) -->
                        <div class="col-md-12">
                            <div
                                style="background:#f7f7f7; border:1px solid #ddd; 
                                    padding:15px; border-radius:6px;">
                                <p style="margin-bottom:5px; font-size:13px;">
                                    CAPTCHA
                                </p>
                                <div
                                    style="height:78px; width:100%; 
                                        background:#eaeaea; border-radius:4px;">
                                    <img src="/mnt/data/12353ca0-3ce9-4d2d-9730-f994642826ba.png"
                                        style="height:100%; object-fit:cover;">
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="col-md-12 ">
                            <button type="submit" id="submit-btn" class="btn btn-primary" style="padding:10px 25px;">
                                Submit
                            </button>

                            <button type="reset" class="btn btn-secondary"
                                style="padding:10px 25px; margin-left:10px;">
                                Reset Form
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection


@push('schema')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "{{ $productInfo->name }}",
        "description": "{{ $productInfo->meta_description }}",
        "url": "{{ url()->current() }}",
        "sku": "{{ $productInfo->sku }}",
        "image": "{{ $productInfo->thumbnail }}",

    }
</script>
@endpush

@push('js')
    <script>
        // Initialize xzoom with smaller preview
        $(document).ready(function() {
            var initXZoom = function() {
                $(".xzoom").xzoom({
                    tint: '#f8f9fa',
                    tintOpacity: 0.7,
                    Xoffset: 15,
                    Yoffset: 0,
                    position: 'right',
                    defaultScale: 0.5,
                    adaptive: true,
                    zoomWidth: 400, // Smaller zoom box width
                    zoomHeight: 400, // Smaller zoom box height
                    title: false,
                    bgOpacity: 0.9,
                    smoothZoomMove: 3,

                });
            };

            // Check if image is already loaded
            if ($(".xzoom")[0].complete) {
                initXZoom();
            } else {
                $(".xzoom").on('load', initXZoom);
            }

            // Thumbnail click handler
            $('.xzoom-gallery').on('click', function(e) {
                e.preventDefault();
                var $this = $(this);
                var $xzoom = $('.xzoom');

                // Update main image sources
                $xzoom.attr('src', $this.attr('src'));
                $xzoom.attr('xoriginal', $this.data('original') || $this.parent().attr('href'));

                // Refresh xzoom
                $xzoom.trigger('xzoom.destroy');
                initXZoom();
            });
        });
    </script>


    <script>
        const helpSlider = document.getElementById('helpSlider');
        const toggleTab = document.getElementById('helpSliderToggle');
        const helpBtn = document.getElementById('helpButton');

        helpBtn.addEventListener('click', () => {
            helpSlider.classList.add('open');
            helpBtn.style.display = 'none';
        });

        toggleTab.addEventListener('click', () => {
            helpSlider.classList.remove('open');
            helpBtn.style.display = 'block';
        });
    </script>
@endpush
