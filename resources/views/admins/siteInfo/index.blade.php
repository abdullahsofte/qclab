@extends('admins.layouts.master')

@section('title', 'Site Info Update')

@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Site Info Update</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm" href="#">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.siteInfo.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name"
                                    value="{{ $dataInfo->name??'' }}" placeholder="Enter Name" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Address</strong>
                                <input type="text" class="form-control custom-input" name="address"
                                    value="{{ $dataInfo->address??'' }}" placeholder="Enter Address" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Phone</strong>
                                <input type="text" class="form-control custom-input" name="phone"
                                    value="{{ $dataInfo->phone??'' }}" placeholder="Enter Phone" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Email</strong>
                                <input type="text" class="form-control custom-input" name="email"
                                    value="{{ $dataInfo->email??'' }}" placeholder="Enter Email" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Logo</strong>
                                <input type="file" accept="image/*"class="form-control custom-input" name="logo" id="logoInput" onchange="previewImage('logoInput', 'logoPreview')" />
                                @if ($dataInfo->logo??false)
                                    <img id="logoPreview" src="{{ $dataInfo->logo??'' }}" alt="Logo"
                                        class="img-fluid mt-2" style="max-height: 100px;" />
                                @else
                                    <img id="logoPreview" src="#" alt="Logo Preview" class="img-fluid mt-2"
                                        style="max-height: 100px; display: none;" />
                                @endif
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Favicon</strong>
                                <input type="file" accept="image/*"class="form-control custom-input" name="favicon" id="faviconInput" onchange="previewImage('faviconInput', 'faviconPreview')" />
                                @if ($dataInfo->favicon??false)
                                    <img id="faviconPreview" src="{{  $dataInfo->favicon??'' }}" alt="Favicon"
                                        class="img-fluid mt-2" style="max-height: 50px;" />
                                @else
                                    <img id="faviconPreview" src="#" alt="Favicon Preview" class="img-fluid mt-2"
                                        style="max-height: 50px; display: none;" />
                                @endif
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Facebook URL</strong>
                                <input type="text" class="form-control custom-input" name="facebook_url"
                                    value="{{ $dataInfo->facebook_url??'' }}" placeholder="Enter Facebook URL" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Twitter URL</strong>
                                <input type="text" class="form-control custom-input" name="twitter_url"
                                    value="{{ $dataInfo->twitter_url??'' }}" placeholder="Enter Twitter URL" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>LinkedIn URL</strong>
                                <input type="text" class="form-control custom-input" name="linkedin_url"
                                    value="{{ $dataInfo->linkedin_url??'' }}" placeholder="Enter LinkedIn URL" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Instagram URL</strong>
                                <input type="text" class="form-control custom-input" name="instagram_url"
                                    value="{{ $dataInfo->instagram_url??'' }}" placeholder="Enter Instagram URL" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Pinterest URL</strong>
                                <input type="text" class="form-control custom-input" name="pinterest_url"
                                    value="{{ $dataInfo->pinterest_url??'' }}" placeholder="Enter Pinterest URL" />
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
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

    <script>
        function previewImage(inputId, previewId) {
            var input = document.getElementById(inputId);
            var preview = document.getElementById(previewId);

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        }
    </script>
@endsection
