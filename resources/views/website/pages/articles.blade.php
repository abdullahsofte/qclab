@extends('website.layouts.master')

@section('title', 'Blog')
@section('description',
    'Tools Bangladesh is an all types of equipment exclusive supplier in Bangladesh. Discover the
    initiative and reliable tool for the best performance in your work.')
@section('keyword', 'tools.com.bd')
@section('image', asset('frontend/images/logo-1.png'))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    {{-- latest blog slider section --}}
    <section class="common_widget_box">
        <!-- all blog -->
        <div class="common_widget_box_main_without_bg">
            <div class="row blog_slider">
                @foreach ($sliderArticles as $key => $blog)
                    <div class="col-lg-2 col-md-4 col-sm-6 px-1">
                        <div class="common_blog_widget mx-1">
                            <a href="{{ route('article', ['slug' => $blog->slug]) }}" class="d-block w-100">
                                <div class="img position-relative">
                                    <span class="atricle-type">{{ $blog->type }}</span>
                                    <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="img-fluid w-100"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ imageNotFound() }}'; this.style.height='170px'">
                                    <div class="image-title-overlay">
                                        {{ $blog->title }}
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- latest blog slider section --}}

    <section class="blog-page pt-5 bg-light">
        <div class="container">
            <div class="blog-title text-center mb-3">
                <h1 class="fw-bold">Blog</h1>
                <p class="text-muted">Read tips, trends, and reviews to help you choose the right tool.</p>
            </div>

            @if (request()->has('search'))
                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-12">
                        <form action="{{ route('articles') }}" method="GET" class="position-relative">
                            <input type="text" name="search"
                                class="form-control form-control-lg shadow-sm px-5 search-input"
                                placeholder="🔍 Search blog articles by title or description..."
                                value="{{ request('search') }}">
                            <button type="submit" class="btn position-absolute top-0 end-0 h-100 px-4 bg-dark text-white"
                                style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                                Search
                            </button>
                        </form>
                    </div>
                </div>

                <div class="row my-3">
                    <div class="col text-center">
                        <p class="text-muted fst-italic">
                            Showing results for:
                            <span class="fw-semibold text-dark">"{{ request('search') }}"</span>
                        </p>
                    </div>
                </div>
            @endif


            <div class="row">
                @foreach ($articles as $key => $articleInfo)
                    <div class="col-lg-3 col-md-6 mb-4 px-1">
                        <div class="card h-100 shadow-sm border-0 blog-card overflow-hidden position-relative">
                            <span class="atricle-type">{{ $articleInfo->type }}</span>
                            <div class="position-relative blog-image-wrapper">
                                <a href="{{ route('article', ['slug' => $articleInfo->slug]) }}">
                                    <img src="{{ $articleInfo->image }}" alt="{{ $articleInfo->title }}"
                                        class="card-img-top img-fluid blog-img"
                                        onerror="this.onerror=null;this.src='{{ imageNotFound() }}'; this.style.height='180px';">
                                </a>

                                {{-- Hover Overlay --}}
                                <a href="{{ route('article', ['slug' => $articleInfo->slug]) }}"
                                    class="image-hover-overlay d-flex align-items-center justify-content-center">
                                    <div class="go-icon-bg">
                                        <i class="fas fa-arrow-right go-icon"></i>
                                    </div>
                                </a>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-2">
                                    <a href="{{ route('article', ['slug' => $articleInfo->slug]) }}"
                                        class="text-dark text-decoration-none line_limit_1">
                                        {{ $articleInfo->title }}
                                    </a>
                                </h5>
                                <p class="card-text text-muted small line_limit_3">
                                    {{ $articleInfo->meta_description }}
                                </p>
                                <div
                                    class="mt-auto pt-3 border-top small text-muted d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-person-fill me-1 text-muted"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                                        </svg>
                                        <span class="ms-1">{{ $articleInfo->writer_name ?? 'Tools Bangladesh' }}</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('frontend/images/calendar.png') }}" alt="calendar"
                                            class="me-2" style="width: 16px;">
                                        <span>{{ \Carbon\Carbon::parse($articleInfo->created_at)->format('d-m-Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            {{-- Pagination --}}
            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-center">
                    {{ $articles->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </section>

    {{-- banner section  --}}

    @if (!empty($bannerInfo) && !empty($bannerInfo->banner))
        <section class="blog-banner pt-2 pb-5 bg-light">
            <div class="container">
                {{-- Title & Description --}}
                <div class="text-center mb-4">
                    <h1 class="fw-bold">{{ $bannerInfo->title }}</h1>
                    <p class="text-muted">{{ $bannerInfo->description }}</p>
                </div>

                {{-- Banner Image --}}
                <div class="blog-banner-image text-center" style="overflow: hidden;">
                    <img src="{{ $bannerInfo->banner }}" alt="{{ $bannerInfo->title ?? 'Blog Banner' }}"
                        class="img-fluid blog-banner-img mx-auto d-block"
                        style="max-height: 400px; object-fit: contain; object-position: center;" loading="lazy"
                        onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                </div>
            </div>
        </section>
    @endif




@endsection
