@extends('admins.layouts.master')
@section('title', 'Service Category Edit')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Service Category Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.service_category.index') }}">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.service_category.update') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name"
                                    value="{{ $dataInfo->name }}" required placeholder="Brand Name" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    value="{{ $dataInfo->sorting }}" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" id="slug" name="slug"
                                    value="{{ $dataInfo->slug }}" placeholder="Slug" required />
                                @if ($errors->has('slug'))
                                    <span class="error">{{ $errors->first('slug') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <input type="file" name="image" class="form-control custom-input" placeholder="Image">
                                @if ($errors->has('image'))
                                    <span class="error">{{ $errors->first('image') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Tagline</strong>
                                <input type="text" class="form-control custom-input" value="{{ $dataInfo->tagline }}"
                                    name="tagline" placeholder="Tag line" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title"
                                    value="{{ $dataInfo->meta_title }}" placeholder="Meta Title" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Keywords</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    value="{{ $dataInfo->meta_keywords }}" placeholder="Meta Keywords" />
                            </div>
                            <div class="col-md-12 form-group">
                                <strong>Meta Description</strong>
                                <textarea name="meta_description" class="form-control custom-input" rows="3" placeholder="Meta Description">{{ $dataInfo->meta_description }}</textarea>
                            </div>
                            <div class="col-md-12 col-sm-6 form-group" id="description">
                                <label class="form-label">Description</label>
                                <textarea class="form-control custom-input" name="description" id="description" rows="5"
                                    placeholder="Description"></textarea>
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
    <script type="text/javascript">
        $('#title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>

    <script>
        function previewImage(event) {
            const input = event.target;
            const reader = new FileReader();

            reader.onload = function() {
                const preview = document.getElementById('image-preview');
                preview.src = reader.result;
                preview.style.display = 'block';
            }

            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "300px",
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
    </script>
@endpush
