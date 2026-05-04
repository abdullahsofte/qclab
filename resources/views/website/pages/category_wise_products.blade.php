@extends('website.layouts.master')


@section('title', $categoryInfo->meta_title)
@section('description', $categoryInfo->meta_description)
@section('keyword', $categoryInfo->meta_keywords)
@section('image', $categoryInfo->image)
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')

    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;"> {{ $categoryInfo->name }}</h1>
                <h6 style="color:#ffffff;"> {{ $categoryInfo->tagline }}</h4>
            </div>
        </div>
    </div>
    <section class="categories-page mt-4">
        <div class="container-fluid px-md-4 px-lg-5 px-sm-3">
            <div class="row">


                <div class="col-lg-2 col-md-3 col-sm-4">
                    <!-- Filter Button (only visible on md and smaller) -->
                    <div class="d-md-none text-end my-3 px-3">
                        <button class="btn btn-outline-dark" data-bs-toggle="offcanvas" data-bs-target="#filterSidebar">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                    <!-- Filter Sidebar Offcanvas (only for small screen) -->
                    <div class="offcanvas offcanvas-start custom-width d-md-none" tabindex="-1" id="filterSidebar"
                        aria-labelledby="filterSidebarLabel">
                        <div class="offcanvas-header">
                            <h5 id="filterSidebarLabel">Filters</h5>
                            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            @include('website.layouts.partials.filter-sidebar') <!-- Reuse code -->
                        </div>
                    </div>

                    <div class="category_sidebar d-none d-md-block">
                        @include('website.layouts.partials.filter-sidebar')
                    </div>

                </div>
                <!-- Offcanvas Filter Sidebar -->
                <div class="col-lg-10 col-md-9 col-sm-8">
                    <div class="common_widget_box">
                        <div class="common_widget_box_main_without_bg">
                            <div class="row g-1" id="initial-products">
                                @foreach ($categoryInfo->products as $key => $productInfo)
                                    <div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">
                                        <x-product :productInfo="$productInfo"></x-product>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row g-1" id="data-row"></div>

                        </div>
                        <div class="row" id="initial-products-pagination">
                            <div class="col-12 float-right">
                                {{ $categoryInfo->products->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>


                    <div class="description-area my-4">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="common_title text-center">Description</h4>
                                <p>{!! $categoryInfo->description !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('js')

@endpush
