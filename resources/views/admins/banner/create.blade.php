@extends('admins.layouts.master')
@section('title', 'Banner Create')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Banner Create</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.banner.index') }}">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.banner.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner Title</strong>
                                <input type="text" class="form-control custom-input" name="title" required
                                    placeholder="Type Banner Name" />
                                @if ($errors->has('banner'))
                                    <span class="error">{{ $errors->first('banner') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>URL</strong>
                                <input type="text" required class="form-control custom-input" name="target_url"
                                    placeholder="Target URL" />
                                @if ($errors->has('target_url'))
                                    <span class="error">{{ $errors->first('target_url') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>URL Type</strong>
                                <select class="" name="url_type" id="">
                                    <option value="">--Select A Url Type--</option>
                                    <option value="_self">Self Window</option>
                                    <option value="_blank">Blank Window</option>
                                    <option value="_top">Top Window</option>
                                    <option value="_parent">Parent Window</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Type</strong>
                                <select class="" name="banner_type" id="">
                                    <option value="">--Select A Type--</option>
                                    <option value="Normal">Is Blog</option>
                                    <option value="Small">Is Small</option>
                                    <option value="Large">Is Large</option>


                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner</strong>
                                <input type="file" name="banner" class="form-control custom-input"
                                    placeholder="Banner Image">
                                <small id="banner-dimension-note" class="text-muted d-none"></small> {{-- dynamic note --}}
                                @if ($errors->has('banner'))
                                    <span class="error">{{ $errors->first('banner') }}</span>
                                @endif
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea name="description" required class="form-control custom-input" rows="5" placeholder="Description"></textarea>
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

@push('js')

<script>
    $(document).ready(function () {
        const bannerTypeSelect = $('select[name="banner_type"]');
        const dimensionNote = $('#banner-dimension-note');

        function toggleBannerNote() {
            const selectedType = bannerTypeSelect.val();

            if (selectedType === 'Large') {
                dimensionNote.removeClass('d-none').text('Recommended: 1500×350 px');
            } else if (selectedType === 'Small') {
                dimensionNote.removeClass('d-none').text('Recommended: 500×250 px');
            } else {
                dimensionNote.addClass('d-none').text('');
            }
        }

        // Initial check on page load
        toggleBannerNote();

        // Change event
        bannerTypeSelect.on('change', function () {
            toggleBannerNote();
        });
    });
</script>
@endpush

