@php
    $parentCategories = \App\Models\Category::with(['childs.childs'])
        ->whereNull('deleted_at')
        ->where('status', 'Active')
        ->where('type', 'Main')
        ->orderBy('sorting', 'asc')
        ->get();

    $serviceCategories = App\Models\ServiceCategory::whereNull('deleted_at')
        ->where('status', 'Active')
        ->orderBy('sorting', 'asc')
        ->get();

    $supportCategories = App\Models\SupportCategory::whereNull('deleted_at')
        ->where('status', 'Active')
        ->orderBy('sorting', 'asc')
        ->get();

@endphp
<!-- Main Header-->
<header class="main-header">
    <!-- Header Top -->
    <div class="header-top">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <!--Top Left-->
                <div class="top-left">
                    <ul class="links clearfix">
                        <li><a href="#">{{ $siteInfo->phone }}</a></li>
                        <li><a href="#"><span class="icon flaticon-note-1"></span>{{ $siteInfo->email }}</a></li>
                    </ul>
                </div>
                <!--Top Right-->
                <div class="top-right clearfix">
                    <!--social-icon-->
                    <div class="social-icon">
                        <ul class="clearfix">
                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                            <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                            <li><a href="#"><span class="fa fa-google-plus"></span></a></li>
                            <li><a href="#"><span class="fa fa-linkedin"></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header Top End -->
    <!-- Main Box -->
    <div class="main-box">
        <div class="auto-container">
            <div class="outer-container clearfix">
                <!--Logo Box-->
                <div class="logo-box d-none d-md-block">
                    <div class="logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ $siteInfo->logo }}" alt="{{ $siteInfo->name }}">
                        </a>
                    </div>
                </div>
                <!--Nav Outer-->
                <div class="nav-outer clearfix">
                    <!-- Main Menu -->
                    <nav class="main-menu">
                        <div class="navbar-header d-flex align-items-center justify-content-between w-100">

                            <!-- Empty left space (optional) -->
                            <div class="d-block d-md-none" style="width:40px;"></div>

                            <!-- Center Logo (Mobile only) -->
                            <div class="mobile-logo d-block d-md-none text-center flex-grow-1">
                                <a href="{{ route('home') }}">
                                    <img src="{{ $siteInfo->logo }}" alt="{{ $siteInfo->name }}" style="height:40px;">
                                </a>
                            </div>

                            <!-- Toggle Button (Right side) -->
                            <button type="button" class="navbar-toggle d-block d-md-none" data-toggle="collapse"
                                data-target=".navbar-collapse">
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>
                        <div class="navbar-collapse collapse clearfix">
                            <ul class="navigation clearfix">
                                {{-- <li class="current"><a href="{{ route('home') }}">Home</a></li> --}}
                                <li class="current dropdown mega-menu">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">Products <span
                                            class="caret"></span></a>

                                    <!-- Mega Menu -->
                                    <div class="dropdown-menu mega-menu-content">
                                        <div class="row no-gutter">
                                            <!-- Left column (Main Categories) -->
                                            <div class="col-md-3 col-sm-4 col-xs-12 mega-left">
                                                <ul class="list-unstyled" id="mainCategoryList">
                                                    @foreach ($parentCategories as $parent)
                                                        <li class="main-category-item"
                                                            data-target="sub-panel-{{ $parent->id }}">
                                                            <a
                                                                href="{{ route('dynamicUrl', ['slug' => $parent->slug]) }}">
                                                                {{ $parent->name }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>

                                            <!-- Right column (Sub + Child) -->
                                            <div class="col-md-9 col-sm-8 col-xs-12 mega-right">
                                                @foreach ($parentCategories as $parent)
                                                    <div id="sub-panel-{{ $parent->id }}" class="sub-panel"
                                                        style="display:none;">
                                                        @if ($parent->childs && $parent->childs->count())
                                                            <div class="row">
                                                                @foreach ($parent->childs as $sub)
                                                                    <div class="col-md-4 col-sm-6">
                                                                        <h5>
                                                                            <a
                                                                                href="{{ route('dynamicUrl', ['slug' => $sub->slug]) }}">
                                                                                {{ $sub->name }}
                                                                            </a>
                                                                        </h5>
                                                                        @if ($sub->childs && $sub->childs->count())
                                                                            <ul class="list-unstyled">
                                                                                @foreach ($sub->childs as $child)
                                                                                    <li>
                                                                                        <a
                                                                                            href="{{ route('dynamicUrl', ['slug' => $child->slug]) }}">
                                                                                            {{ $child->name }}
                                                                                        </a>
                                                                                    </li>
                                                                                @endforeach
                                                                            </ul>
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <p>No subcategories available.</p>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="dropdown"><a href="#">About Us</a>
                                    <ul>
                                        <li><a href="#">About Us</a></li>
                                        <li><a href="#">Company History</a></li>
                                        <li><a href="#">Team</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="{{ route('services') }}">Services</a>
                                    <ul>
                                        <li><a href="{{ route('services') }}">All Services</a></li>
                                        @foreach ($serviceCategories as $serviceCategory)
                                            <li><a
                                                    href="{{ route('services.dynamic', $serviceCategory->slug) }}">{{ $serviceCategory->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="{{ route('projects') }}">Projects</a>
                                    <ul>
                                        <li><a href="{{ route('projects.type', 'Ongoing') }}">Ongoing</a></li>
                                        <li><a href="{{ route('projects.type', 'Upcoming') }}">Upcoming</a></li>
                                        <li><a href="{{ route('projects.type', 'Completed') }}">Completed</a></li>
                                        <li><a href="{{ route('projects') }}">View All</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="{{ route('support') }}">Support</a>
                                    <ul>
                                        <li><a href="{{ route('support') }}">All Support</a></li>
                                        @foreach ($supportCategories as $support)
                                            <li><a href="#">{{ $support->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">Industries</a>
                                    @php
                                        $industryCategories = App\Models\IndustryCategory::latest()->get();
                                    @endphp
                                    <ul>
                                        <li><a href="{{ route('industries') }}">All Industries</a></li>
                                        @foreach ($industryCategories as $industryCategory)
                                            <li><a
                                                    href="{{ route('industry.dynamic', $industryCategory->slug) }}">{{ $industryCategory->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">Resource</a>
                                    <ul>
                                        <li><a href="#">Blogs</a></li>
                                        <li><a href="#">FAQs</a></li>
                                        <li><a href="#">Gallery</a></li>
                                    </ul>
                                </li>
                                <li><a href="{{ route('contactUs') }}">Contact us</a></li>
                            </ul>
                        </div>
                    </nav>
                    <!-- Main Menu End-->
                    <div class="outer-box">
                        <!--Search Box-->
                        <div class="search-box-outer">
                            <div class="dropdown">
                                <button class="search-box-btn dropdown-toggle" type="button" id="dropdownMenu3"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span
                                        class="fa fa-search"></span></button>
                                <ul class="dropdown-menu pull-right search-panel" aria-labelledby="dropdownMenu3">
                                    <li class="panel-outer">
                                        <div class="form-container">
                                            <form method="post" action="">
                                                <div class="form-group">
                                                    <input type="search" name="field-name" value=""
                                                        placeholder="Search Here" required>
                                                    <button type="submit" class="search-btn"><span
                                                            class="fa fa-search"></span></button>
                                                </div>
                                            </form>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Nav Outer End-->
            </div>
        </div>
    </div>
</header>
<!--End Main Header -->

 <!-- Main Header-->
    <header class="main-header header-style-three">

    	<!--Header-Upper-->
        <div class="header-upper">
        	<div class="auto-container clearfix">

                <div class="pull-left logo-outer">
                    <div class="logo"><a href="index.html"><img src="images/logo-2.png" alt="" title=""></a></div>
                </div>

                <div class="pull-right upper-right clearfix">

                    <!--Info Box-->
                    <div class="upper-column info-box">
                        <div class="icon-box"><span class="flaticon-placeholder-3"></span></div>
                        <ul>
                            <li>13005 Greenville Avenue <br> California, TX 70240</li>
                        </ul>
                    </div>

                    <!--Info Box-->
                    <div class="upper-column info-box">
                        <div class="icon-box"><span class="flaticon-technology-1"></span></div>
                        <ul>
                            <li>(1800) 456 7890 <span>Toll Free</span></li>
                        </ul>
                    </div>

                    <!--Info Box-->
                    <div class="upper-column info-box">
                        <a href="contact.html" class="theme-btn btn-style-one">Request a call back</a>
                    </div>

                </div>

            </div>
        </div>
        <!--End Header Upper-->

        <!--Header Lower-->
        <div class="header-lower">
        	<div class="auto-container">
            	<div class="nav-outer clearfix">
                    <!-- Main Menu -->
                    <nav class="main-menu">
                        <div class="navbar-header">
                            <!-- Toggle Button -->
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            </button>
                        </div>

                        <div class="navbar-collapse collapse clearfix">
                            <ul class="navigation clearfix">
                                <li class="current dropdown"><a href="#">Home</a>
                                    <ul>
                                        <li><a href="index.html">Home One</a></li>
                                        <li><a href="index-2.html">Home Two</a></li>
                                        <li><a href="index-3.html">Home Three</a></li>
                                        <li><a href="index-4.html">Home Four</a></li>
                                        <li class="dropdown"><a href="#">Header Styles</a>
                                            <ul>
                                                <li><a href="index.html">Header Style One</a></li>
                                                <li><a href="index-2.html">Header Style Two</a></li>
                                                <li><a href="index-3.html">Header Style Three</a></li>
                                                <li><a href="index-4.html">Header Style Four</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">About Us</a>
                                    <ul>
                                        <li><a href="about.html">About Us</a></li>
                                        <li><a href="company-history.html">Company History</a></li>
                                        <li><a href="team.html">Team</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">Services</a>
                                    <ul>
                                        <li><a href="services.html">All Services</a></li>
                                        <li><a href="mechanical-engineering.html">Mechanical Engineering</a></li>
                                        <li><a href="agricultural-processing.html">Agricultural Processing</a></li>
                                        <li><a href="petrolium.html">Petrolium & Gas</a></li>
                                        <li><a href="material-engineering.html">Material Engineering</a></li>
                                        <li><a href="chemical-engineering.html">Chemical Engineering</a></li>
                                        <li><a href="power-energy.html">Power & Energy</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">Projects</a>
                                    <ul>
                                        <li><a href="project-classic.html">Projects Classic</a></li>
                                        <li><a href="project-fullscreen.html">Projects Full Screen</a></li>
                                        <li><a href="project-detail.html">Projects Details</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">Pages</a>
                                    <ul>
                                        <li><a href="error-page.html">404 page</a></li>
                                        <li><a href="comming-soon.html">Comming Soon page</a></li>
                                        <li><a href="testimonial.html">Testimonial</a></li>
                                        <li><a href="faq.html">Faq</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">Blog</a>
                                    <ul>
                                        <li><a href="blog.html">Blog 2 Column</a></li>
                                        <li><a href="blog-sidebar.html">Blog With Sidebar</a></li>
                                        <li><a href="blog-detail.html">Blog Details</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown"><a href="#">Shop</a>
                                    <ul>
                                        <li><a href="shop.html">Shop</a></li>
                                        <li><a href="shop-detail.html">Product Details</a></li>
                                        <li><a href="shoping-cart.html">Cart Page</a></li>
                                        <li><a href="checkout.html">Checkout Page</a></li>
                                    </ul>
                                </li>
                                <li><a href="contact.html">Contact us</a></li>
                             </ul>
                        </div>
                    </nav>

                    <!--Search Box-->
                    <div class="search-box-outer">
                        <div class="dropdown">
                            <button class="search-box-btn dropdown-toggle" type="button" id="dropdownMenu3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="flaticon-search"></span></button>
                            <ul class="dropdown-menu pull-right search-panel" aria-labelledby="dropdownMenu3">
                                <li class="panel-outer">
                                    <div class="form-container">
                                        <form method="post" action="https://t.commonsupport.com/nortech/blog.html">
                                            <div class="form-group">
                                                <input type="search" name="field-name" value="" placeholder="Search Here" required>
                                                <button type="submit" class="search-btn"><span class="fa fa-search"></span></button>
                                            </div>
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Main Menu End-->
                    <div class="outer-box">

                        <ul class="social-icon-two">
                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                            <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                            <li><a href="#"><span class="fa fa-google-plus"></span></a></li>
                            <li><a href="#"><span class="fa fa-linkedin"></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--End Header Lower-->

        <!--Sticky Header-->
        <div class="sticky-header">
        	<div class="auto-container">
                <div class="sticky-inner-container clearfix">
                    <!--Logo-->
                    <div class="logo pull-left">
                        <a href="index.html" class="img-responsive"><img src="images/logo-small.png" alt="" title=""></a>
                    </div>

                    <!--Right Col-->
                    <div class="right-col pull-right">
                        <!-- Main Menu -->
                        <nav class="main-menu">
                            <div class="navbar-header">
                                <!-- Toggle Button -->
                                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>

                            <div class="navbar-collapse collapse clearfix">
                                <ul class="navigation clearfix">
                                    <li class="current dropdown"><a href="#">Home</a>
                                        <ul>
                                            <li><a href="index.html">Home 01</a></li>
                                            <li><a href="index-2.html">Home 02</a></li>
                                            <li><a href="index-3.html">Home 03</a></li>
                                            <li><a href="index-4.html">Home 04</a></li>
                                            <li class="dropdown"><a href="#">Header Styles</a>
                                                <ul>
                                                    <li><a href="index.html">Header Style One</a></li>
                                                    <li><a href="index-2.html">Header Style Two</a></li>
                                                    <li><a href="index-3.html">Header Style Three</a></li>
                                                    <li><a href="index-4.html">Header Style Four</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">About Us</a>
                                        <ul>
                                            <li><a href="about.html">About Us</a></li>
                                            <li><a href="company-history.html">Company History</a></li>
                                            <li><a href="team.html">Team</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">Services</a>
                                        <ul>
                                            <li><a href="services.html">All Services</a></li>
                                            <li><a href="mechanical-engineering.html">Mechanical Engineering</a></li>
                                            <li><a href="agricultural-processing.html">Agricultural Processing</a></li>
                                            <li><a href="petrolium.html">Petrolium & Gas</a></li>
                                            <li><a href="material-engineering.html">Material Engineering</a></li>
                                            <li><a href="chemical-engineering.html">Chemical Engineering</a></li>
                                            <li><a href="power-energy.html">Power & Energy</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">Projects</a>
                                        <ul>
                                            <li><a href="project-classic.html">Project Classic</a></li>
                                            <li><a href="project-fullscreen.html">Project Full Width</a></li>
                                            <li><a href="project-detail.html">Project Details Page</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">Pages</a>
                                        <ul>
                                            <li><a href="error-page.html">404 page</a></li>
                                            <li><a href="comming-soon.html">Comming Soon page</a></li>
                                            <li><a href="testimonial.html">Testimonial</a></li>
                                            <li><a href="faq.html">Faq</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">Blog</a>
                                        <ul>
                                            <li><a href="blog.html">Blog 2 Column</a></li>
                                            <li><a href="blog-sidebar.html">Blog With Sidebar</a></li>
                                            <li><a href="blog-detail.html">Blog Details</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">Shop</a>
                                        <ul>
                                            <li><a href="shop.html">Shop</a></li>
                                            <li><a href="shop-detail.html">Product Details</a></li>
                                            <li><a href="shoping-cart.html">Cart Page</a></li>
                                            <li><a href="checkout.html">Checkout Page</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="contact.html">Contact us</a></li>
                                </ul>
                            </div>
                        </nav>
                        <!-- Main Menu End-->

                        <!--Outer Box-->
                        <div class="outer-box">
                            <!--Search Box-->
                            <div class="search-box-outer">
                                <div class="dropdown">
                                    <button class="search-box-btn dropdown-toggle" type="button" id="dropdownMenu4" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-search"></span></button>
                                    <ul class="dropdown-menu pull-right search-panel" aria-labelledby="dropdownMenu4">
                                        <li class="panel-outer">
                                            <div class="form-container">
                                                <form method="post" action="https://t.commonsupport.com/nortech/blog.html">
                                                    <div class="form-group">
                                                        <input type="search" name="field-name" value="" placeholder="Search Here" required>
                                                        <button type="submit" class="search-btn"><span class="fa fa-search"></span></button>
                                                    </div>
                                                </form>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!--End Sticky Header-->

    </header>
    <!--End Main Header -->

 
