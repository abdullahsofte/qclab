@extends('admins.layouts.master')
@section('title','Product List')

@section('content')

    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Product List</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.product.create')}}">Add New</a>
        </div>
    </div>
    <div class="content-body">
        <!-- Basic Tables start -->
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">

                    <div class="card-body">
                        <form action=""  method="get" class="row">

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Product Name:</strong>
                                <input class="form-control custom-input" name="name" placeholder="name" value="{{request()->name}}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Main Category:</strong>
                                <select name="category_id">
                                    <option value="">-- Select Category --</option>
                                @foreach ($categories as $categoryKey=>$category)
                                    <option value="{{ $category->id }}" {{ $category->id==request()->category_id?'selected':''}}>{{ $category->name }}</option>
                                @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Brand:</strong>
                                <select name="brand_id">
                                    <option value="">-- Select Brand --</option>
                                @foreach ($brands as $brandKey=>$brand)
                                    <option value="{{ $brand->id }}" {{ $brand->id==request()->brand_id?'selected':''}}>{{ $brand->name }}</option>
                                @endforeach
                                </select>
                            </div>
                          
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong></strong><br>
                                <button type="submit" class="btn-icon btn btn-primary btn-round btn-sm ">
                                    <i data-feather='search'></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                    <x-pagination :datas="$datas"></x-pagination>
                </div>
            </div>
        </div>
        <!-- Basic Tables end -->
    </div>
@endsection
