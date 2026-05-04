@extends('admins.layouts.master')
@section('title', 'Industry Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Industry Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.industry.index') }}"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.industry.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" id="title" name="title"
                                    required placeholder="Type Title" value="{{ $dataInfo->title }}">
                                @if ($errors->has('title'))
                                    <span class="error">{{ $errors->first('title') }}</span>
                                @endif
                            </div>


                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" id="slug" name="slug"
                                    required placeholder="Type slug" value="{{ $dataInfo->slug }}">
                                @if ($errors->has('slug'))
                                    <span class="error">{{ $errors->first('slug') }}</span>
                                @endif
                            </div>
                            <div class="form-group col-md-6 col-sm-6">
                                <strong> Category </strong>
                                <select class="form-control custom-input" name="category_id" id="category_id"
                                    onchange="loadChildCategory(this.value,'category_id','Select A Category')">
                                    <option value="">--Select Category--</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category->id == $dataInfo->category_id ? 'selected' : '' }}>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Type Meta Title" value="{{ $dataInfo->meta_title }}">
                                @if ($errors->has('meta_title'))
                                    <span class="error">{{ $errors->first('meta_title') }}</span>
                                @endif
                            </div>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Type Meta Keyword"
                                    value="{{ $dataInfo->meta_keywords }}">
                            </div>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Image</strong>

                                <div class="d-flex">
                                    <input type="file" name="image" class="form-control custom-input"
                                        onchange="previewImage(event)" placeholder="blog image" style="width:90%">
                                    @if ($errors->has('image'))
                                        <span class="error">{{ $errors->first('image') }}</span>
                                    @endif

                                    <img id="image-preview"
                                        src="{{ $dataInfo->image ? asset($dataInfo->image) : asset('no-image.png') }}"
                                        alt="Image Preview"
                                        style="display:block; margin-left:10px; height:50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Target Description">{{ $dataInfo->meta_description }}</textarea>
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Short Description</strong>
                                <textarea required class="form-control custom-input" name="short_description" id="short_description" rows="5"
                                    placeholder="Target Description">{{ $dataInfo->short_description }}</textarea>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea class=" form-control custom-input" name="content" id="Content" placeholder="Type Content">
                                    @foreach ($dataInfo->contents as $key => $contentInfo)
                                    {!! $contentInfo->details_segment !!}
                                    @endforeach
                                </textarea>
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
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div>
@endsection

@push('js')
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('content', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "600px",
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

            // extraPlugins:["justify"]
        });
    </script>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('image-preview');
                output.src = reader.result;
                output.style.display('block');

            }
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>

    <script>
        $('#title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>
@endpush
