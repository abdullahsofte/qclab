@extends('website.layouts.master')

@section('title', $blogInfo->title)
@section('description', $blogInfo->meta_description)
@section('keyword', $blogInfo->meta_keywords)
@section('image', $blogInfo->image)
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
  <!--====================  breadcrumb area ====================-->
    <div class="breadcrumb-area breadcrumb-area-bg section-space--inner--80 bg-img" data-bg="assets/img/backgrounds/19.jpg">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-page-title">Blog Details</h2>
                </div>
                <div class="col-sm-6">
                    <ul class="breadcrumb-page-list text-uppercase">
                        <li class="has-children"><a href="{{route('home')}}">Home</a></li>
                        <li>Blog Details</li>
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
                <div class="col-lg-8">
                    <!-- blog content wrapper -->
                    <div class="blog-content-wrapper">
                        <div class="single-list-blog-post mb-0">
                            <div class="single-list-blog-post__media section-space--bottom--50">
                                <img src="{{asset('frontend/img/blog/5-117x684.jp0g')}}" class="img-fluid" alt="">
                            </div>
                            <div class="single-list-blog-post__content single-list-blog-post__content--style2">
                                <ul class="tag-list">
                                    <li><a href="#">Material Engineering</a></li>
                                    <li><a href="#">Delivery</a></li>
                                </ul>
                                <h1 class="title">Influencing the influencers with your creative strategies</h1>
                                <div class="meta-list">
                                    <div class="single-meta">
                                        <p class="date">AUGUST 4, 2022</p>
                                    </div>
                                    <div class="single-meta">
                                        <p class="author">BY <a href="#">EAGER-KOWALEVSKI</a></p>
                                    </div>
                                    <div class="single-meta">
                                        <p class="comment-info"><a href="#">0 COMMENTS</a></p>
                                    </div>
                                    <div class="single-meta">
                                        <p class="view-info">0 VIEWS</p>
                                    </div>
                                </div>
                                <div class="post-text">
                                    When your team needs to collaborate with the right creator through powerful insights, establish lasting creator relationships, receive beautiful content, manage a campaign from start to finish, measure a campaign ROI effectively, and more, Influencer has you covered. We’re simply where Influencer Marketing is done right.

                                    <br>
                                    <br>

                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam efficitur rutrum diam, ut commodo ipsum elementum. Duis quis iaculis purus, eget mattis urna. Quisque consectetur odio ac ante fermentum malesuada. Nullam eget lectus euismod, rutrum quam quis, venenatis ligula.

                                    <br>
                                    <br>

                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam efficitur rutrum diam, ut commodo ipsum elementum. Duis quis iaculis purus, eget mattis urna. Quisque consectetur odio ac ante fermentum malesuada. Nullam eget lectus euismod, rutrum quam quis, venenatis ligula.

                                    <br>
                                To link your Facebook and Twitter accounts, open the Instagram app on your phone or tablet, and select the Profile tab in the bottom-right corner of the screen. In the top-right corner of the profile screen, tap the gear icon on the iOS or Windows Phone version of the Instagram app; Android users should press the three vertical dots for the app’s Options menu. On the Linked Accounts screen, select Facebook and follow the instructions.

                                    <div class="quote-text">
                                        Many people has the notion that enlightenment is one state. Many also believe that when it is attained, a person is forever in that state.
                                    </div>

                                    After you have connected your Facebook, Twitter and any other services to your Instagram account, if you want to post a photo to all (or some) of them select the photo and apply your filters. WTyou get to the caption screen, tap the Facebook and Twitter buttons to include them in the upload.

                                    <div class="image-list-text">
                                        <div class="image-wrapper">
                                            <div class="image">
                                                <img src="{{asset('frontend/img/blog/7.jpg')}}" class="img-fluid" alt="">
                                            </div>
                                            <div class="image-text">Improving agricultural productivity will be an essential aspect in the future.</div>
                                        </div>
                                        <div class="text-wrapper">
                                            As expert consultants, Consulting HTML Template know the intricacies of bonds and commodities. Bonds and commodities are much more
                                            <ul class="text-feature-list">
                                                <li>Production techniques (e.g., irrigation management, recommended nitrogen inputs)</li>
                                                <li>Improving agricultural productivity in terms of quantity and quality (e.g., selection of drought-resistant crops and animals)</li>
                                                <li>Minimizing the effects of pests (weeds, insects, pathogens, nematodes) on crop or animal production systems.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tag-list-wrapper">
                            <span class="tag-title">TAGS</span>
                            <ul class="tag-list">
                                <li><a href="#">Engineering</a></li>
                                <li><a href="#">Transport</a></li>
                            </ul>
                        </div>
                        <div class="blog-post-author">
                            <div class="blog-post-author__image">
                                <img src="{{asset('frontend/img/blog/profile.jpg')}}" class="img-fluid" alt="">
                            </div>
                            <div class="blog-post-author__content">
                                <h3 class="author-name">eager-kowalevski</h3>
                                <p class="author-bio">Aliquam pellentesque tincidunt turpis, in consectetur purus congue sit amet. Donec a nulla mi. Quisque tincidunt arcu eu varius vestibulum. Phasellus sem urna, efficitur non ex vitae, vestibulum tincidunt dolor.</p>
                                <div class="social-links social-links--style4">
                                    <ul>
                                        <li><a href="http://facebook.com/" data-tippy="Facebook" data-tippy-inertia="false" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder__black" data-tippy-placement="top"><i class="ion-social-facebook"></i></a></li>
                                        <li><a href="http://twitter.com/" data-tippy="Twitter" data-tippy-inertia="false" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder__black" data-tippy-placement="top"><i class="ion-social-twitter"></i></a></li>
                                        <li><a href="http://vimeo.com/" data-tippy="Vimeo" data-tippy-inertia="false" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder__black" data-tippy-placement="top"><i class="ion-social-vimeo"></i></a></li>
                                        <li><a href="http://linkedin.com/" data-tippy="Linkedin" data-tippy-inertia="false" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder__black" data-tippy-placement="top"><i class="ion-social-linkedin"></i></a></li>
                                        <li><a href="http://skype.com/" data-tippy="Skype" data-tippy-inertia="false" data-tippy-animation="shift-away" data-tippy-delay="50" data-tippy-arrow="true" data-tippy-theme="sharpborder__black" data-tippy-placement="top"><i class="ion-social-skype"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="blog-post-nav">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="blog-post-nav__prev">
                                        <a href="blog-post-image.html">
                                            <div class="post-nav-link"><i class="ion-chevron-left"></i> PREVIOUS </div>
                                            <div class="post-nav-title">Influencing the influencers with your creative strategies</div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog-post-nav__next text-start text-md-end">
                                        <a href="blog-post-image.html">
                                            <div class="post-nav-link">NEXT <i class="ion-chevron-right"></i></div>
                                            <div class="post-nav-title">Stock buybacks hurt workers and the economy</div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="blog-post-comment">
                            <div class="comment-title section-space--bottom--60">
                                <h2 class="title">Write a Comment</h2>
                                <p class="subtitle">Your email address will not be published. Required fields are marked *</p>
                            </div>
                            <div class="contact-form-wrapper comment-form-wrapper mb-0">
                                <form id="contact-form" action="#" method="post">
                                    <div class="row">
                                        <div class="col-lg-6 comment-icon comment-name section-space--bottom--20">
                                            <input type="text" placeholder="Your Name *" required>
                                        </div>
                                        <div class="col-lg-6 comment-icon comment-email section-space--bottom--20">
                                            <input type="email" placeholder="Your Email *" required>
                                        </div>

                                        <div class="col-lg-12">
                                            <textarea placeholder="Comment"></textarea>
                                        </div>
                                        <div class="col-lg-12">
                                            <button type="submit" value="submit" id="submit" name="submit" class="ht-btn ht-btn--default">SUBMIT NOW</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- page sidebar -->
                    <div class="page-sidebar">
                        <!-- single sidebar widget -->
                        <div class="single-sidebar-widget">
                            <h2 class="widget-title">Search</h2>
                            <div class="sidebar-search">
                                <form action="#">
                                    <input type="text" placeholder="Keyword search ...">
                                    <button type="submit"><i class="ion-ios-search-strong"></i></button>
                                </form>
                            </div>
                        </div>
                        <!-- single sidebar widget -->
                        <div class="single-sidebar-widget">
                            <h2 class="widget-title">Categories</h2>
                            <ul class="sidebar-category">
                                <li><a href="blog-list.html">Delivery <span class="counter">4</span></a></li>
                                <li><a href="blog-list.html">Material Engineering <span class="counter">3</span></a></li>
                                <li><a href="blog-list.html">Oil & gas <span class="counter">1</span></a></li>
                                <li><a href="blog-list.html">Power and Energy <span class="counter">2</span></a></li>
                            </ul>
                        </div>
                        <!-- single sidebar widget -->
                        <div class="single-sidebar-widget">
                            <h2 class="widget-title">Recent News</h2>
                            <div class="sidebar-recent-post-list">
                                <div class="sidebar-recent-post">
                                    <div class="sidebar-recent-post__image">
                                        <a href="blog-post-image.html">
                                            <img src="{{asset('frontend/img/blog/1-80x80.jpg')}}" class="img-fluid" alt="">
                                        </a>
                                    </div>
                                    <div class="sidebar-recent-post__content">
                                        <h3 class="title">
                                            <a href="blog-post-image.html">Commercial Ministry to Hike Import Duty on Aluminium</a>
                                        </h3>
                                        <p class="post-date">AUGUST 04, 2022</p>
                                    </div>
                                </div>
                                <div class="sidebar-recent-post">
                                    <div class="sidebar-recent-post__image">
                                        <a href="blog-post-image.html">
                                            <img src="{{asset('frontend/img/blog/2-80x80.jpg')}}" class="img-fluid" alt="">
                                        </a>
                                    </div>
                                    <div class="sidebar-recent-post__content">
                                        <h3 class="title">
                                            <a href="blog-post-image.html">Steels’ Safety: India Appeals Against WTO’s Panel Ruling</a>
                                        </h3>
                                        <p class="post-date">AUGUST 04, 2022</p>
                                    </div>
                                </div>
                                <div class="sidebar-recent-post">
                                    <div class="sidebar-recent-post__image">
                                        <a href="blog-post-image.html">
                                            <img src="{{asset('frontend/img/blog/3-80x80.jpg')}}" class="img-fluid" alt="">
                                        </a>
                                    </div>
                                    <div class="sidebar-recent-post__content">
                                        <h3 class="title">
                                            <a href="blog-post-image.html">Default Interest Rate in Small Loans Now is Lowest</a>
                                        </h3>
                                        <p class="post-date">AUGUST 04, 2022</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single sidebar widget -->
                        <div class="single-sidebar-widget">
                            <h2 class="widget-title">Tag Cloud</h2>
                            <ul class="sidebar-tag-list">
                                <li><a href="#">Engineering (6)</a></li>
                                <li><a href="#">Transport (6)</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--====================  End of page content wrapper  ====================-->
@endsection

@push('schema')
    <script type="application/ld+json">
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
</script>
@endpush
