@extends('admins.layouts.master')
@section('title','blog List')

@section('content')

<div class="row mb-1">
    <div class="col-8">
    <h2 class="content-header-title float-left mb-0">Blog List</h2>
    </div>
    <div class="col-4 d-flex flex-row-reverse">
    <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.blog.create')}}">Add New</a>
    </div>
</div>
<div class="content-body">
    <!-- Basic Tables start -->
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">  
               
                <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                 <x-pagination :datas="$datas"></x-pagination>
            </div>
        </div>
    </div>
    <!-- Basic Tables end -->
</div>
@endsection
