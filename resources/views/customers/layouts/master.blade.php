@extends('website.layouts.master')
@section('description', 'Tools Bangladesh')
@section('title', 'Tools')
<style>
    .menu-link {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
}

.menu-link:hover, .active .menu-link {
    background-color: #6f42c1;
    color: #fff;
}

.profile_widget .hover_dropdown_menu {
    width: 220px;
    z-index: 1000;
}

.profile_widget .hover_dropdown_menu ul li a {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
    transition: 0.3s;
}

.profile_widget .hover_dropdown_menu ul li a:hover {
    background-color: #f0f0f0;
}

/* Dropdown toggle */
.profile_widget:hover .hover_dropdown_menu {
    display: block !important;
}
/* If you want a smoother hover effect */
.card:hover {
    transform: translateY(-2px);
    transition: 0.3s ease;
}


</style>
@section('content')

    <section class="container">
        <div class="dashboard px-0">
            <!-- this is dashboard topbar -->
            @include('customers.layouts.header')
            <!-- this is dashboard main -->
            <div class="dashboard_main_widget">
                <div class="row">
                    <!-- this is dashboard sidebar menu -->
                    <div class="col-lg-3">
                        @include('customers.layouts.sidemenu')

                    </div>
                    <!-- this is dashboard main content -->
                    <div class="col-lg-9">

                        @yield('customer_content')

                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
