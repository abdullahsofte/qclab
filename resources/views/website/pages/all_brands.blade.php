@extends('website.layouts.master')


@section('title', $brandList[0]->meta_title)
@section('description', $brandList[0]->meta_description)
@section('keyword', $brandList[0]->meta_keywords)
@section('image', $brandList[0]->image)
@section('url',  url()->current() )
@section('canonical',  url()->current() )


@section('content')
    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;"> All Brands</h1>
            </div>
        </div>
    </div>
  <section class="categories-page mb-5">
    <div class="container">
        <section class="common_widget_box">
            <div class="container">

                <!-- Section Title -->
                <div class="row mb-4">
                    <div class="col-lg-12 text-center">
                        <h4 class="common_title">All Brands</h4>
                        <hr style="width: 60px; height: 3px; background-color: #000; margin: 10px auto;">
                    </div>
                </div>

                <!-- Brands Grid -->
                <div class="row g-3 justify-content-center">
                    @foreach ($brandList as $brand)
                        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-4 col-6">
                            <a href="{{ route('dynamicUrl', ['slug' => $brand->slug]) }}" class="text-decoration-none">
                                <div class="border rounded-3 shadow-sm p-3 bg-white text-center h-100 brand-card hover-effect">
                                    <img src="{{ $brand->logo }}" alt="{{ $brand->name }}"
                                        class="img-fluid brand-img"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                                    {{-- <div class="fw-semibold small text-dark">{{ $brand->name }}</div> --}}
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
    </div>
</section>

@endsection


