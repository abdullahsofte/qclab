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
<header class="main-header header-style-three">
    <!--Header-Upper-->
    <div class="header-upper">
        <div class="auto-container clearfix">
            <div class="pull-left logo-outer">
                <div class="logo"><a href="{{ route('home') }}"><img src="{{ asset($siteInfo->logo) }}" alt="{{ $siteInfo->name }}" title="{{ $siteInfo->name }}"></a></div>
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
                    <a href="#" class="theme-btn btn-style-one">Request a call back</a>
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
                        <button type="button" class="navbar-toggle" data-toggle="collapse"
                            data-target=".navbar-collapse">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <div class="navbar-collapse collapse clearfix">
                        <ul class="navigation clearfix">
                            @foreach ($parentCategories as $parent)
                                <li class="dropdown mega-menu">
                                    <a href="javascript:void(0)">{{ $parent->name }}</a>
                                    @if ($parent->childs && $parent->childs->count())
                                        <div class="mega-menu-content">
                                            <div class="row">
                                                @foreach ($parent->childs as $sub)
                                                    <div class="col-md-4">
                                                        <h5>
                                                            <a href="{{ route('dynamicUrl', ['slug' => $sub->slug]) }}">
                                                                {{ $sub->name }}
                                                            </a>
                                                        </h5>
                                                        @if ($sub->childs && $sub->childs->count())
                                                            <ul>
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
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                            <li><a href="#">Contact us</a></li>
                        </ul>
                    </div>
                </nav>
                <!--Search Box-->
                <div class="search-box-outer">
                    <div class="dropdown">
                        <button class="search-box-btn dropdown-toggle" type="button" id="dropdownMenu3"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span
                                class="flaticon-search"></span></button>
                        <ul class="dropdown-menu pull-right search-panel" aria-labelledby="dropdownMenu3">
                            <li class="panel-outer">
                                <div class="form-container">
                                    <form method="post" action="https://t.commonsupport.com/nortech/blog.html">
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
                    <a href="{{ route('home') }}" class="img-responsive"><img src="{{ asset($siteInfo->logo) }}" alt="{{ $siteInfo->name }}" title="{{ $siteInfo->name }}"></a>
                </div>

                <!--Right Col-->
                <div class="right-col pull-right">
                    <!-- Main Menu -->
                    <nav class="main-menu">
                        <div class="navbar-header">
                            <!-- Toggle Button -->
                            <button type="button" class="navbar-toggle" data-toggle="collapse"
                                data-target=".navbar-collapse">
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>

                        <div class="navbar-collapse collapse clearfix">
                            <ul class="navigation clearfix">
                                @foreach ($parentCategories as $parent)
                                    <li class="dropdown mega-menu">
                                        <a href="javascript:void(0)">{{ $parent->name }}</a>

                                        @if ($parent->childs && $parent->childs->count())
                                            <div class="mega-menu-content">
                                                <div class="row">
                                                    @foreach ($parent->childs as $sub)
                                                        <div class="col-md-4">
                                                            <h5>
                                                                <a
                                                                    href="{{ route('dynamicUrl', ['slug' => $sub->slug]) }}">
                                                                    {{ $sub->name }}
                                                                </a>
                                                            </h5>

                                                            @if ($sub->childs && $sub->childs->count())
                                                                <ul>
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
                                            </div>
                                        @endif
                                    </li>
                                @endforeach
                                <li><a href="#">Contact us</a></li>
                            </ul>
                        </div>
                    </nav>
                    <!-- Main Menu End-->
                    <!--Outer Box-->
                    <div class="outer-box">
                        <!--Search Box-->
                        <div class="search-box-outer">
                            <div class="dropdown">
                                <button class="search-box-btn dropdown-toggle" type="button" id="dropdownMenu4"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span
                                        class="fa fa-search"></span></button>
                                <ul class="dropdown-menu pull-right search-panel" aria-labelledby="dropdownMenu4">
                                    <li class="panel-outer">
                                        <div class="form-container">
                                            <form method="post"
                                                action="https://t.commonsupport.com/nortech/blog.html">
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
            </div>
        </div>
    </div>
    <!--End Sticky Header-->
</header>
<!--End Main Header -->
