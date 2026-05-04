@extends('website.layouts.master')

@section('title', $categoryInfo->meta_title)
@section('description', $categoryInfo->meta_description)
@section('keyword', $categoryInfo->meta_keywords)
@section('image', $categoryInfo->image)
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }}); height:150px;">
    </section>
    <div class="page-info" style="background:#f8f8f8; border-bottom:1px solid #eee;">
        <div class="auto-container">
            <ul class="bread-crumb" style="padding:10px 0;">
                <li><a href="{{ url('/') }}">Home</a> /
                    {{ $categoryInfo->parent->name ?? '' }} /
                    <strong>{{ $categoryInfo->name }}</strong>
                </li>
            </ul>
        </div>
    </div>
    <section class="category-section" style="padding:40px 0;">
        <div class="auto-container">
            <h2 style="font-weight:700;">{{ $categoryInfo->name }}</h2>
            <p>{!! $categoryInfo->description !!}</p>
            <div class="category-buttons-list">
                <a class="" href="/contact-us">
                    <span class="">
                        <svg viewBox="0 0 8 8" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M0 0v5l1-1h1v-3h3v-1h-5zm3 2v4h4l1 1v-5h-5z"></path>
                        </svg>
                    </span>
                    <span class="">Enquire Now</span>
                </a>
            </div>
            <div class="row">
                @forelse($categoryInfo->childProducts as $product)
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <a href="{{ route('productDetails', $product->slug) }}"
                            style="text-decoration:none; color:inherit; display:block;">

                            <div class="product-card">

                                <img src="{{ $product->thumbnail }}" class="img-responsive"
                                    onerror="this.src='{{ imageNotFound() }}'">

                                <h4 style="margin-top:10px; margin-bottom:10px;">
                                    {{ $product->name }}
                                </h4>

                                <p class="short-description">{{ $product->short_description }}</p>
                            </div>

                        </a>
                    </div>
                @empty
                    <div class="col-md-12 text-center">
                        <h4>No products found in this child category.</h4>
                    </div>
                @endforelse


            </div>
        </div>
    </section>
@endsection
