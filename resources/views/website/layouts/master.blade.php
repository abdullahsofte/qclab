<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <!-- For Google -->
    <meta name="title" content="@yield('title')" />
    <meta name="description" content="@yield('description')" />
    <meta name="keywords" content="@yield('keyword')" />

    <meta name="author" content="{{ env('APP_NAME') }}" />
    <meta name="copyright" content="Copyright ©  {{ date('Y') . '  ' . env('APP_NAME') }}" />
    <meta name="application-name" content="{{ env('APP_NAME') }}" />

    <!-- For Facebook -->
    <meta property="og:title" content="@yield('title')" />
    <meta property="og:type" content="product" />
    <meta property="og:image" content="@yield('image')" />
    <meta property="og:url" content="@yield('url')" />
    <meta property="og:description" content="@yield('description')" />
    <link rel="canonical" href="@yield('canonical')" />
    <!-- For Twitter -->
    <meta name="twitter:card" content="@yield('image')" />
    <meta name="twitter:title" content="@yield('title')" />
    <meta name="twitter:description" content="@yield('description')" />
    <meta name="twitter:image" content="@yield('image')" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <!-- fevicon -->
    <link rel="shortcut icon" href="{{ $siteInfo->favicon }}" type="image/x-icon">

    @include('website.layouts.partials.style')

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-8CS9B9YXJW"></script>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-8CS9B9YXJW');
    </script>

</head>

<body>

    <div class="page-wrapper">
        <!-- Preloader -->
        {{-- <div class="preloader"></div> --}}
        @include('website.layouts.partials.header')

        @yield('content')
        <!--Main Footer-->
        @include('website.layouts.partials.footer')

    </div>
    <!--End pagewrapper-->
    <!--Scroll to top-->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="icon fa fa-angle-double-up"></span>
    </div>
    <!-- /.End Of Color Palate -->
    @include('website.layouts.partials.script')
</body>

</html>
