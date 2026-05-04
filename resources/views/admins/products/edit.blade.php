@extends('admins.layouts.master')
@section('title', 'Product Edit')

@push('css')
    <style>
        .img-div {
            position: relative;
            width: 46%;
            float: left;
            margin-right: 5px;
            margin-left: 5px;
            margin-bottom: 10px;
            border: 1px solid;
            margin-top: 10px;
        }

        .image {
            opacity: 1;
            display: block;
            width: 100%;
            max-width: auto;
            transition: .5s ease;
            backface-visibility: hidden;
        }

        .middle {
            transition: .5s ease;
            opacity: 0;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            -ms-transform: translate(-50%, -50%);
            text-align: center;
        }

        .img-div:hover .image {
            opacity: 0.3;
        }

        .img-div:hover .middle {
            opacity: 1;
        }
    </style>
@endpush
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Product Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.product.index') }}">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form class="row" id="ajax_form" action="{{ route('admin.product.update') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $dataInfo->id }}">

                            <div class="form-group col-md-12 col-sm-6">
                                <strong>Product Name</strong>
                                <input type="text" class="form-control custom-input" name="name" id="product_title"
                                    value="{{ $dataInfo->name }}" required placeholder="Product Name" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="col-sm-4 col-md-12 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    value="{{ $dataInfo->slug }}" placeholder="Slug Here" />
                            </div>

                            <div class="col-sm-6 col-md-12 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder=" Meta Title" value="{{ $dataInfo->meta_title }}" />
                                @if ($errors->has('meta_title'))
                                    <span class="error">{{ $errors->first('meta_title') }}</span>
                                @endif
                            </div>
                            <div class=" col-sm-6 col-md-12 form-group">
                                <strong>Meta Keywords</strong>
                                <input type="text" class="form-control custom-input" name="meta_key" id="meta_key"
                                    value="{{ $dataInfo->meta_key }}" placeholder=" Meta Keywords" />
                            </div>
                            <div class="col-sm-6 col-md-12 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Meta Description">{{ $dataInfo->meta_description }}</textarea>
                            </div>
                              <div class="col-sm-6 col-md-12 form-group">
                                <strong>Short Description</strong>
                                <textarea required class="form-control custom-input" name="short_description" id="short_description" rows="5"
                                    placeholder="Short Description">{{ $dataInfo->short_description }}</textarea>
                            </div>

                            <div class="col-sm-12 col-md-6 form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <img src="{{ $dataInfo->thumbnail }}" style="width: 100%" alt="thumbnail"
                                            onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}';">
                                    </div>
                                </div>

                                {{-- <input type="hidden" name="thumbnail" value="{{ $dataInfo->thumbnail }}"> --}}

                                <strong>Thumbnail</strong>
                                <input type="file" name="thumbnailNew" class="form-control custom-input" accept="image/*"
                                    placeholder="Thumbnail Image">
                                @if ($errors->has('thumbnailNew'))
                                    <span class="error">{{ $errors->first('thumbnailNew') }}</span>
                                @endif
                            </div>

                            <div class="col-sm-12 col-md-6 form-group">
                                <div class="row" id="image_preview">
                                    @if (empty($dataInfo->productImage[0]->image))
                                        <div class="col-md-3">
                                            <img src="{{ asset('images/no-image.png') }}" style="width: 100%"
                                                alt="Product">
                                        </div>
                                    @endif
                                </div>
                                <div class="row">
                                    {{-- {{$dataInfo->productImage }} --}}
                                    @foreach ($dataInfo->productImage as $item)
                                        <div class="col-md-3">
                                            <img src="{{ $item->image }}" style="width: 100%" alt="Product"
                                                onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}';">
                                        </div>
                                    @endforeach

                                </div>

                                <strong for="images"> Product Images</strong>
                                <input type="file" name="images[]" class="form-control custom-input" id="images"
                                    accept="image/*" multiple placeholder="image Image">
                                @if ($errors->has('image'))
                                    <span class="error">{{ $errors->first('image') }}</span>
                                @endif
                            </div>

                            <div class="col-md-3 col-sm-6 form-group d-none">
                                <strong>Unit</strong>
                                <select class="form-control custom-input" name="unit_id" id="unit_id">
                                    <option value="">--Select Unit--</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}"
                                            {{ $unit->id == $dataInfo->unit_id ? 'selected' : '' }}>{{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 col-sm-6 d-none">
                                <strong>Brand Name</strong>
                                <select class="form-control custom-input" name="brand_id" id="">
                                    <option value="">--Select Brand--</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            {{ $brand->id == $dataInfo->brand_id ? 'selected' : '' }}>{{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Main Category </strong>
                                <select class="form-control custom-input" name="category_id" id="category_id"
                                    onchange="loadChildCategory(this.value,'sub_category_id','Select A Sub Category')">
                                    <option value="">--Select Category--</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category->id == $dataInfo->category_id ? 'selected' : '' }}>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Sub Category</strong>
                                <select class="form-control custom-input" name="sub_category_id" id="sub_category_id"
                                    onchange="loadChildCategory(this.value,'child_category_id','Select A Normal Category')">
                                    <option value="">--Select A Sub Category--</option>
                                    @foreach ($subCategories as $subCategory)
                                        <option value="{{ $subCategory->id }}"
                                            {{ $subCategory->id == $dataInfo->sub_category_id ? 'selected' : '' }}>
                                            {{ $subCategory->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Child Category</strong>
                                <select class="form-control custom-input" name="child_category_id" id="child_category_id">
                                    <option selected disabled>--Select A Child Category--</option>
                                    @foreach ($childCategories as $childCategory)
                                        <option value="{{ $childCategory->id }}"
                                            {{ $childCategory->id == $dataInfo->child_category_id ? 'selected' : '' }}>
                                            {{ $childCategory->name }}</option>
                                    @endforeach
                                </select>
                            </div>



                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Product Purchase Rate</strong>
                                <input type="number" class="form-control custom-input" name="purchase_rate"
                                    id="" value="{{ $purchaseData->purchase_rate ?? 0 }}">
                            </div>

                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Product Sell Rate</strong>
                                <input type="number" class="form-control custom-input" name="sell_rate" id=""
                                    value="{{ $purchaseData->sell_rate ?? 0 }}">
                            </div>

                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Product Quantity</strong>
                                <input type="number" class="form-control custom-input" name="quantity" id=""
                                    value="{{ $purchaseData->quantity ?? 0 }}">
                            </div>

                            <div class="form-group col-md-3 col-sm-6">
                                <strong>Product Is Special</strong>
                                <select class="form-control custom-input" name="is_special" id="">
                                    <option value="0" {{ $dataInfo->is_special == 0 ? 'selected' : '' }}>No </option>
                                    <option value="1" {{ $dataInfo->is_special == 1 ? 'selected' : '' }}>Yes
                                    </option>
                                </select>
                            </div>
                            <div class="form-group col-md-6 col-sm-6 d-none">
                                <div class="">
                                    <strong>Item </strong>
                                    <select class="form-control custom-input" name="item_id" id="item_attribute"
                                        data-selected-id="{{ $dataInfo->item_id }}"
                                        onchange="setItemAttributes(this.value)">
                                        <option value="">--Select An Item--</option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $dataInfo->item_id == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="col-md-12 p-0 mt-2" id="item_attrributes_list">
                                    </div>
                                </div>
                            </div>

                            <div class="overview-and-specification col-md-12">
                                <div class="menus">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-home" type="button" role="tab"
                                                aria-controls="pills-home" aria-selected="true"> Highlights </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-profile" type="button" role="tab"
                                                aria-controls="pills-profile" aria-selected="false">Features</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-specifications-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-specifications" type="button" role="tab"
                                                aria-controls="pills-specifications"
                                                aria-selected="false">Specifications</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-includes-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-includes" type="button" role="tab"
                                                aria-controls="pills-includes" aria-selected="false">Models</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-accessories-tab" data-bs-toggle="pill"
                                                data-bs-target="#pills-accessories" type="button" role="tab"
                                                aria-controls="pills-accessories"
                                                aria-selected="false"> Standards </button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="information">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active row" id="pills-home" role="tabpanel"
                                            aria-labelledby="pills-home-tab" tabindex="0">
                                            <div class="col-md-12">
                                                <div class="col-sm-6 col-md-12 form-group">
                                                    <strong> Highlights </strong>
                                                    <textarea required class="form-control custom-input" name="description" id="description" rows="5"
                                                        placeholder="Description">
                                                    @foreach ($dataInfo->descriptions as $key => $descriptionInfo)
{!! $descriptionInfo->details_segment !!}
@endforeach
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                            aria-labelledby="pills-profile-tab" tabindex="0">
                                            <div class="col-md-12">
                                                <div class="col-sm-6 col-md-12 form-group">
                                                    <strong>Features</strong>
                                                    <textarea required class="form-control custom-input" name="features" id="features" rows="5"
                                                        placeholder="features">
                                                        @foreach ($dataInfo->features as $key => $featureInfo)
{!! $featureInfo->details_segment !!}
@endforeach
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="pills-specifications" role="tabpanel"
                                            aria-labelledby="pills-specifications-tab" tabindex="0">
                                            <div class="col-md-12">
                                                <div class="col-sm-6 col-md-12 form-group">
                                                    <strong>Specifications</strong>
                                                    <textarea required class="form-control custom-input" name="specifications" id="specifications" rows="5"
                                                        placeholder="Specifications">
                                                        @foreach ($dataInfo->specifications as $key => $specificationInfo)
{!! $specificationInfo->details_segment !!}
@endforeach
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-includes" role="tabpanel"
                                            aria-labelledby="pills-includes-tab" tabindex="0">
                                            <div class="col-md-12">
                                                <strong>Models</strong>
                                                <textarea required class="form-control custom-input" name="includes" id="includes" rows="5"
                                                    placeholder="Includes">
                                                    @foreach ($dataInfo->includes as $key => $includeInfo)
{!! $includeInfo->details_segment !!}
@endforeach
                                                </textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="pills-accessories" role="tabpanel"
                                            aria-labelledby="pills-accessories-tab" tabindex="0">
                                            <div class="col-md-12">
                                                <div class="col-sm-6 col-md-12 form-group">
                                                    <strong> Standards </strong>
                                                    <textarea required class="form-control custom-input" name="accessories" id="accessories" rows="5"
                                                        placeholder=" Accessories">
                                                        @foreach ($dataInfo->accessories as $key => $accessoryInfo)
{!! $accessoryInfo->details_segment !!}
@endforeach
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
@endsection

@push('js')
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "350px",
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        CKEDITOR.replace('features', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "350px",
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        CKEDITOR.replace('specifications', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "350px",
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        CKEDITOR.replace('includes', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "350px",
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });
        CKEDITOR.replace('accessories', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "350px",
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],
        });

        // var items=[];
        $('#product_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));

        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }

        function loadChildCategory(categoryId, childCategoryId, placeHolder) {
            var options = '<option value="">' + placeHolder + '</option>';
            $.ajax({
                url: '{{ route('admin.category.loadSubCategory') }}', // Adjust this route to match your Laravel route
                method: 'GET',
                data: {
                    dataId: categoryId
                },
                success: function(data) {
                    data.forEach((dataInfo, dataIndex) => {
                        options += '<option value="' + dataInfo.id + '">' + dataInfo.name + '</option>';
                    });
                    $("#" + childCategoryId).html(options);
                },
                error: function(error) {
                    console.log(error);
                }
            });
            $("#" + childCategoryId).html(options);
        }
        document.addEventListener("DOMContentLoaded", function() {
            let selectedItemId = document.getElementById('item_attribute').dataset.selectedId;
            if (selectedItemId) {
                setItemAttributes(selectedItemId);
            }
        });

        // function setItemAttributes(itemId) {
        //     $("#item_attrributes_list").html('<p>Loading attributes...</p>');
        //     $.ajax({
        //         url: '{{ route('admin.item.loadItemFeatures') }}',
        //         method: 'GET',
        //         data: {
        //             id: itemId
        //         },
        //         success: function(view) {
        //             $("#item_attrributes_list").html(view);
        //             setItemFeatures(itemId);
        //         },
        //         error: function(error) {
        //             console.log(error);
        //             $("#item_attrributes_list").html('<p class="text-danger">Failed to load attributes.</p>');
        //         }
        //     });
        // }

        function setItemAttributes(itemId) {
            const productId = "{{ $dataInfo->id ?? '' }}";

            $.ajax({
                url: '{{ route('admin.item.loadItemFeatures') }}',
                method: 'GET',
                data: {
                    id: itemId,
                    product_id: productId
                },
                success: function(view) {
                    $("#item_attrributes_list").html(view);
                    setItemFeatures(itemId);
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }
        function setItemFeatures(itemId) {
            $("#item_features").html('<p>Loading features...</p>');
            $.ajax({
                url: '{{ route('admin.item.loadItemFeatures') }}',
                method: 'GET',
                data: {
                    id: itemId
                },
                success: function(view) {
                    $("#item_features").html(view);
                },
                error: function(error) {
                    console.log(error);
                    $("#item_features").html('<p class="text-danger">Failed to load features.</p>');
                }
            });
        }
    </script>

    {{-- multipul image preview  --}}
    <script>
        $(document).ready(function() {
            var fileArr = [];
            $("#images").change(function() {
                if (fileArr.length > 0) fileArr = [];

                $('#image_preview').html("");
                var total_file = document.getElementById("images").files;
                if (!total_file.length) return;
                for (var i = 0; i < total_file.length; i++) {
                    if (total_file[i].size > 1048576) {
                        return false;
                    } else {
                        fileArr.push(total_file[i]);
                        $('#image_preview').append("<div class='col-md-2 img-div' id='img-div" + i +
                            "'><img src='" + URL.createObjectURL(event.target.files[i]) +
                            "' class='img-responsive image img-thumbnail' title='" + total_file[i]
                            .name + "'><div class='middle'><button id='action-icon' value='img-div" +
                            i + "' class='btn btn-danger' role='" + total_file[i].name +
                            "'>X</button></div></div>");
                    }
                }
            });
            $('body').on('click', '#action-icon', function(evt) {
                var divName = this.value;
                var fileName = $(this).attr('role');
                $(`#${divName}`).remove();

                for (var i = 0; i < fileArr.length; i++) {
                    if (fileArr[i].name === fileName) {
                        fileArr.splice(i, 1);
                    }
                }
                document.getElementById('images').files = FileListItem(fileArr);
                evt.preventDefault();
            });

            function FileListItem(file) {
                file = [].slice.call(Array.isArray(file) ? file : arguments)
                for (var c, b = c = file.length, d = !0; b-- && d;) d = file[b] instanceof File
                if (!d) throw new TypeError("expected argument to FileList is File or array of File objects")
                for (b = (new ClipboardEvent("")).clipboardData || new DataTransfer; c--;) b.items.add(file[c])
                return b.files
            }
        });
    </script>

    <script>
        $('#pills-home-tab').on('click', function() {
            activeTab('pills-home');
        });
        $('#pills-profile-tab').on('click', function() {
            activeTab('pills-profile');
        });
        $('#pills-specifications-tab').on('click', function() {
            activeTab('pills-specifications');
        });
        $('#pills-includes-tab').on('click', function() {
            activeTab('pills-includes');
        });
        $('#pills-accessories-tab').on('click', function() {
            activeTab('pills-accessories');
        });

        function activeTab(params) {
            $('button').removeClass('active');
            $('#' + params + '-tab').addClass('active');
            $('#pills-home').removeClass('show active');
            $('#pills-profile').removeClass('show active');
            $('#pills-specifications').removeClass('show active');
            $('#pills-includes').removeClass('show active');
            $('#pills-accessories').removeClass('show active');
            $('#' + params).addClass('show active');
        }
    </script>
@endpush
