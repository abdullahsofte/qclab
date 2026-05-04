@extends('admins.layouts.master')
@section('title', 'Slider Create')
@section('content')

    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Slider Create</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.slider.index') }}">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row">
            <div class="col-12" id="basic-table">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.slider.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" />
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title" required
                                    placeholder="Type Slider Name" />
                                @if ($errors->has('title'))
                                    <span class="error">{{ $errors->first('title') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Link</strong>
                                <input type="url" class="form-control custom-input" name="button_link"
                                    placeholder="Button link" />
                                @if ($errors->has('button_link'))
                                    <span class="error">{{ $errors->first('button_link') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Text</strong>
                                <input type="text" class="form-control custom-input" name="button_text"
                                    placeholder="text" />
                                @if ($errors->has('button_text'))
                                    <span class="error">{{ $errors->first('button_text') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Link 2</strong>
                                <input type="url" class="form-control custom-input" name="button_link2"
                                    placeholder="Button link" />
                                @if ($errors->has('button_link2'))
                                    <span class="error">{{ $errors->first('button_link2') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Text 2</strong>
                                <input type="text" class="form-control custom-input" name="button_text2"
                                    placeholder="button text" />
                                @if ($errors->has('button_text2'))
                                    <span class="error">{{ $errors->first('button_text2') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Url Type</strong>
                                <select class="form-control custom-input" name="url_type" id="">
                                    <option value="">--Select A Url Type--</option>
                                    <option value="_self">Self Window</option>
                                    <option value="_blank">Blank Window</option>
                                    <option value="_top">Top Window</option>
                                    <option value="_parent">Parent Window</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea required class="form-control custom-input" name="description" rows="5" placeholder="Description"></textarea>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" required class="form-control custom-input" name="sorting"
                                    placeholder="Type Sorting/">
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slider</strong>
                                <input type="file" name="slider" class="form-control custom-input"
                                    placeholder="Slider Image">
                                @if ($errors->has('slider'))
                                    <span class="error">{{ $errors->first('slider') }}</span>
                                @endif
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
        </div> <!-- end row -->
    </div>
@endsection
