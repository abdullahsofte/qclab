@extends('admins.layouts.master')
@section('title', 'Testing Category Edit')
@section('content')
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Testing Category Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.category.test.index') }}">
                        <i data-feather="list"></i> List View
                    </a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.category.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <input type="hidden" name="type" value="{{ $dataInfo->type }}">

                            {{-- Main Category --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Main Category</strong>
                                <select name="main_category" id="main_category" class="form-control">
                                    <option value="">--Select Main Category--</option>
                                    @foreach ($mainCategories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $mainCategoryId == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Sub Category --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sub Category</strong>
                                <select name="parent_id" id="sub_category" class="form-control">
                                    <option value="">--Select Sub Category--</option>
                                </select>
                            </div>

                            {{-- Child Category --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Child Category</strong>
                                <select name="child_id" id="child_category" class="form-control">
                                    <option value="">--Select Child Category--</option>
                                </select>
                            </div>

                            {{-- Title --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="name" id="category_title"
                                    required placeholder="Enter Category Name" value="{{ $dataInfo->name }}" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            {{-- Slug --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    placeholder="Enter Slug Here" value="{{ $dataInfo->slug }}" />
                            </div>

                            {{-- Meta Title --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Enter Meta Title" value="{{ $dataInfo->meta_title }}" />
                                @if ($errors->has('meta_title'))
                                    <span class="error">{{ $errors->first('meta_title') }}</span>
                                @endif
                            </div>

                            {{-- Meta Keywords --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Enter Meta Keyword"
                                    value="{{ $dataInfo->meta_keywords }}" />
                            </div>

                            {{-- Tagline --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Tagline</strong>
                                <input type="text" class="form-control custom-input" name="tagline" id="tagline"
                                    placeholder="Category Tag line " value="{{ $dataInfo->tagline }}" />
                            </div>

                            {{-- Image --}}
                            <div class="col-md-4 col-sm-6 form-group" id="image_field">
                                <strong>Image</strong>
                                <div class="d-flex align-items-center">
                                    <div style="width: 88%;">
                                        <input type="file" name="image" class="form-control custom-input"
                                            placeholder="Category Image" onchange="previewImage(event)">
                                        @if ($errors->has('image'))
                                            <span class="error">{{ $errors->first('image') }}</span>
                                        @endif
                                    </div>
                                    <div style="width: 12%; text-align: center;">
                                        <img id="image-preview"
                                            src="{{ $dataInfo->image ? asset($dataInfo->image) : asset('no-image.png') }}"
                                            alt="Image Preview"
                                            style="display:block; margin-left:10px; height:50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                    </div>
                                </div>
                                <small class="text-muted">Required size: 1040x694 px</small>
                            </div>

                            {{-- Meta Description --}}
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Target Description">{{ $dataInfo->meta_description }}</textarea>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="{{ route('admin.category.child.index') }}"
                                    class="btn btn-warning btn-icon mr-1">
                                    <i data-feather='refresh-ccw'></i> Cancel
                                </a>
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
    // Blade থেকে variable নাও এবং number এ convert করো
    let mainCategoryId = parseInt("{{ $mainCategoryId ?? 0 }}");
    let selectedSubCategoryId = parseInt("{{ $subCategoryId ?? 0 }}");
    let selectedChildCategoryId = parseInt("{{ $childCategoryId ?? 0 }}");

    console.log(mainCategoryId, selectedSubCategoryId, selectedChildCategoryId);

    // স্লাগ অটো জেনারেট
    $('#category_title').keyup(function() {
        $('#slug').val(convertToSlug($(this).val()));
    });

    function convertToSlug(Text) {
        return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
    }

    // Sub Category লোড
    function loadSubCategories(mainCatId, selectedSubCatId = null, selectedChildCatId = null) {
        if (!mainCatId) {
            $('#sub_category, #child_category').html('<option value="">--Select--</option>');
            return;
        }

        $.get("{{ route('admin.category.getSubCategories') }}", { parent_id: mainCatId }, function(response) {
            let html = '<option value="">--Select Sub Category--</option>';
            response.forEach(item => {
                let selected = (item.id === selectedSubCatId) ? 'selected' : '';
                html += `<option value="${item.id}" ${selected}>${item.name}</option>`;
            });
            $('#sub_category').html(html);

            // যদি selected sub category থাকে তবে child load করো
            if (selectedSubCatId) {
                loadChildCategories(selectedSubCatId, selectedChildCatId);
            } else {
                $('#child_category').html('<option value="">--Select Child Category--</option>');
            }
        });
    }

    // Child Category লোড
    function loadChildCategories(subCatId, selectedChildCatId = null) {
        if (!subCatId) {
            $('#child_category').html('<option value="">--Select Child Category--</option>');
            return;
        }

        $.get("{{ route('admin.category.getTestCategories') }}", { parent_id: subCatId }, function(response) {
            let html = '<option value="">--Select Child Category--</option>';
            response.forEach(item => {
                let selected = (item.id === selectedChildCatId) ? 'selected' : '';
                html += `<option value="${item.id}" ${selected}>${item.name}</option>`;
            });
            $('#child_category').html(html);
        });
    }

    $(document).ready(function() {
        // Page load এ Sub → Child load এবং selected set
        if (mainCategoryId) {
            loadSubCategories(mainCategoryId, selectedSubCategoryId, selectedChildCategoryId);
        }

        // Main Category change হলে sub reload
        $('#main_category').change(function() {
            let id = parseInt($(this).val());
            loadSubCategories(id);
        });

        // Sub Category change হলে child reload
        $('#sub_category').change(function() {
            let id = parseInt($(this).val());
            loadChildCategories(id);
        });
    });

    // ইমেজ প্রিভিউ
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('image-preview').src = reader.result;
        };
        if (event.target.files[0]) reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endpush



