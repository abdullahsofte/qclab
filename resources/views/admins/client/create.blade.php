@extends('admins.layouts.master')
@section('title', 'Client Create')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Client Create</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.client.index') }}">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.client.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name" id="client_title"
                                    required placeholder="Client Name" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting" value="1" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Logo</strong>
                                <input type="file" name="logo" class="form-control custom-input"
                                    placeholder="Client Logo">
                                @if ($errors->has('logo'))
                                    <span class="error">{{ $errors->first('logo') }}</span>
                                @endif
                                <small>Recommended size: 300x90px</small>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Save
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>
    </div>
@endsection
