@extends('admins.layouts.master')
@section('title','Banner Edit')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Banner Create</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.banner.index')}}">List View</a>
        </div>
    </div>



    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.banner.update', ['id' => $dataInfo->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner Title</strong>
                                <input type="text" class="form-control custom-input" name="title" value="{{ $dataInfo->title }}" required placeholder="Type Banner Name"/>
                                @if($errors->has('title'))
                                    <span class="error">{{ $errors->first('title') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>URL</strong>
                                <input type="text" required class="form-control custom-input" name="target_url" value="{{ $dataInfo->target_url }}" placeholder="Target URL"/>
                                @if($errors->has('target_url'))
                                    <span class="error">{{ $errors->first('target_url') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>URL Type</strong>
                                <select class="" name="url_type" id="">
                                    <option value="">--Select A Url Type--</option>
                                    <option value="_self" {{ $dataInfo->url_type == '_self' ? 'selected' : '' }}>Self Window</option>
                                    <option value="_blank" {{ $dataInfo->url_type == '_blank' ? 'selected' : '' }}>Blank Window</option>
                                    <option value="_top" {{ $dataInfo->url_type == '_top' ? 'selected' : '' }}>Top Window</option>
                                    <option value="_parent" {{ $dataInfo->url_type == '_parent' ? 'selected' : '' }}>Parent Window</option>
                                </select>
                            </div>
                              <div class="col-md-4 col-sm-6 form-group">
                                <strong>Type</strong>
                                <select class="" name="banner_type" id="">
                                    <option value="">--Select A Type--</option>
                                    <option value="Normal" {{ $dataInfo->banner_type == 'Normal' ? 'selected' : ''}} >Is Blog</option>
                                    <option value="Small" {{ $dataInfo->banner_type == 'Small' ? 'selected' : ''}} >Is Small</option>
                                    {{-- <option value="Medium" {{ $dataInfo->banner_type == 'Medium' ? 'selected' : ''}} >Is Medium</option> --}}
                                    <option value="Large" {{ $dataInfo->banner_type == 'Large' ? 'selected' : ''}} >Is Large</option>
                                </select>
                            </div>
                             <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner</strong>
                                <input type="file" name="banner" class="form-control custom-input"  placeholder="Banner Image">
                                 <small id="banner-dimension-note" class="text-muted d-none"></small>
                                @if($errors->has('banner'))
                                    <span class="error">{{ $errors->first('banner') }}</span>
                                @endif
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea name="description" required class="form-control custom-input" rows="5" placeholder="Description">{{ $dataInfo->description }}</textarea>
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

