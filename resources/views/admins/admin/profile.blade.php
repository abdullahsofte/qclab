@extends('admins.layouts.master')
@section('title', 'User Profile')
@push('css')
    <style>
        .table th,
        .table td {
            padding: 0.2rem 0.2rem;
            !important;
        }

    </style>
@endpush
@section('content')

    <div class="content-body">
        <div class="row match-height">
            <!-- Medal Card -->
            <div class="col-xl-4 col-md-4 col-4">
                <div class="card">
                    <div class="card-body">
                        <img style="width: 100%" src="{{auth('admin')->user()->photo }}" class="mb-1" alt="Medal Pic"  onerror="this.onerror=null;this.src='https://thinksport.com.au/wp-content/uploads/2020/01/avatar-.jpg';">
                        <form  id="profileAvater" action="{{ route('admin.profile.update.avater') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input id="upload" name="photo" hidden type="file"/>
                            <label for="upload" class="btn btn-primary waves-effect waves-float waves-light col-12" tabindex="0">Upload File</label>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-xl-8 col-md-8 col-8">
                <div class="card">
                    <div class="card-body">
                        <form  id="ajax_form" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <h2>Profile Info</h2>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="button" class="btn btn-primary waves-effect waves-float waves-light" id="eidtProfile">Edit Profile</button>
                                    <button type="submit" style="display: none;" class="btn btn-primary waves-effect waves-float waves-light" id="save-btn">Update Profile</button>
                                </div>
                            </div>

                            <div class="row mt-1" id="profileData">
                                <div class="col-md-6 form-group">
                                    <strong>First Name :</strong>
                                    <input type="text" name="first_name" placeholder="First Name" class="form-control custom-input" value="{{ auth('admin')->user()->first_name }}" readonly>
                                     <span style="color:red" ></span>
                                </div>
                                <div class="col-md-6 form-group">
                                    <strong>Last Name :</strong>
                                    <input type="text" name="last_name" placeholder="First Name" class="form-control custom-input" value="{{ auth('admin')->user()->last_name }}" readonly>
                                     <span style="color:red" ></span>
                                </div>
                                <div class="col-md-12 form-group">
                                    <strong>Phone :</strong>
                                    <input type="text" name="phone" placeholder="First Name" class="form-control custom-input" value="{{ auth('admin')->user()->phone }}" readonly>
                                     <span style="color:red" ></span>
                                </div>
                                <div class="col-md-12 form-group">
                                    <strong>Email :</strong>
                                    <input type="text" name="email" placeholder="First Name" class="form-control custom-input" value="{{ auth('admin')->user()->email }}" readonly>
                                     <span style="color:red" ></span>
                                </div>
                                <div class="col-md-12 form-group">
                                    <strong>Address :</strong>
                                    <textarea class="form-control custom-input" name="address" id="" rows="2" readonly>{{ auth('admin')->user()->address ?? 'Update your address' }}</textarea>
                                     <span style="color:red" ></span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--/ Medal Card -->

        </div>
    @endsection
@push('js')
<script>
    $("#eidtProfile").click(function(){
        $("#profileData textarea").attr("readonly", false);
        $("#profileData input").attr("readonly", false);
        $('#save-btn').show();
        $('#eidtProfile').hide();
    });

    $("#save-btn").click(function(){
        $("#profileData textarea").attr("readonly", true);
        $("#profileData input").attr("readonly", true);
        $('#eidtProfile').hide();
    });

    $("#upload").change(function(){
        $("#profileAvater").submit();
    });

</script>
@endpush
