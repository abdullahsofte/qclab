@extends('customers.layouts.master')
@section('description', 'Tools E-commerce')
@section('title', 'Tools')
@section('customer_content')

<div class="dashboard_main_content py-4">
    <!-- Statistics Header -->
    <div class="content_widget_title mb-3">
        <h4 class="fw-semibold">📊 Statistics Overview</h4>
    </div>

    <!-- Statistics Cards -->
    <div class="statistics_widget row g-4">
        <!-- Total Orders -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-shopping-cart fs-4"></i>
                    </div>
                    <div class="text">
                        <h3 class="mb-1">{{ $totalOrders }}</h3>
                        <p class="mb-0 text-muted">Total Orders</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Favourites -->
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="fa-solid fa-heart fs-4"></i>
                    </div>
                    <div class="text">
                        <h3 class="mb-1">{{ $totalFavoriteProducts }}</h3>
                        <p class="mb-0 text-muted">Favourites</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
