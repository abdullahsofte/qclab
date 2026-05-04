@extends('website.layouts.master')
@section('title', $products[0]->meta_title??'')
@section('description', $products[0]->meta_description??'')
@section('keyword', $products[0]->meta_key??'')
@section('image', $products[0]->thumbnail??imageNotFound())
@section('url', url()->current() )
@section('canonical',  url()->current() )


@section('content')
    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;"> {{request()->search??''}}</h1>
            </div>
        </div>
    </div>
    <section class="categories-page">
        <div class="container">
            <div class="common_widget_box">

                <div class="common_widget_box_main_without_bg">
                    <div class="row g-1">
                    @foreach($products as $key=>$productInfo)
                        <div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">

                        <x-product :productInfo="$productInfo"></x-product>

                    </div>
                    @endforeach
                  </div>
                </div>

                <div class="row">
                  <div class="co-12 float-right">
                    {{ $products->links("pagination::bootstrap-4") }}
                  </div>
                </div>
              </div>

        </div>
    </section>
@endsection
