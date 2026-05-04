@extends('website.layouts.master')

@section('title', $categoryInfo->meta_title)
@section('description', $categoryInfo->meta_description)

@section('content')

    <!-- Page Banner -->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }}); height:150px;">
    </section>

    <!-- Breadcrumb -->
    <div class="page-info" style="background:#f8f8f8; border-bottom:1px solid #eee;">
        <div class="auto-container">
            <ul class="bread-crumb" style="padding:10px 0;">
                <li><a href="{{ url('/') }}">Home</a> / {{ $categoryInfo->name }}</li>
            </ul>
        </div>
    </div>

    <section class="category-section" style="padding:40px 0;">
        <div class="auto-container">

            <!-- Title -->
            <h2 style="font-weight:700;">{{ $categoryInfo->name }}</h2>
            <p>{!! $categoryInfo->description !!}</p>

            <!-- Child Category Filter -->
            @if ($childCategories->count() > 0)
                <div class="row" style="margin-bottom:30px;">
                    @foreach ($childCategories as $child)
                        <div class="col-md-3 col-sm-4 col-xs-6">
                            <a href="{{ url()->current() }}?child={{ $child->id }}" class="category-card"
                                style="
                            display:block;
                            padding:15px;
                            text-align:center;
                            background:#fff;
                            border:1px solid #eee;
                            border-radius:8px;
                            margin-bottom:20px;
                            {{ $filterChildId == $child->id ? 'border-color:#007bff; box-shadow:0 0 10px rgba(0,0,0,0.1);' : '' }}
                           ">
                                {{ $child->name }}
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Products Section -->
            <div class="row">
                @forelse($products as $product)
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
                        <h4>No products found in this category.</h4>
                    </div>
                @endforelse
            </div>

            {{ $products->links() }}
        </div>
    </section>

@endsection
