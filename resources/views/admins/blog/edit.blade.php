@extends('admins.layouts.master')
@section('title', 'Blog Edit')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Blog Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.blog.index') }}">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.blog.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title" required
                                    placeholder="Type Title" value="{{ $dataInfo->title }}" id="blog_title">
                                @if($errors->has('title'))
                                    <span class="error">{{ $errors->first('title') }}</span>
                                @endif
                            </div>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Blog Type</strong>
                                <select class="form-control custom-input" name="type" required>
                                    <option value="">-- Select A Blog Type --</option>
                                    <option value="Blog" {{  ($dataInfo->type === 'Blog') ? 'selected' : ''}}>Blog</option>
                                    <option value="Content" {{  ($dataInfo->type === 'Content') ? 'selected' : ''}}>Content</option>
                                    <option value="Events" {{ ($dataInfo->type === 'Events') ? 'selected' : ''}}>Events</option>
                                    <option value="News" {{($dataInfo->type === 'News') ? 'selected' : ''}}>News</option> </select>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" required
                                    placeholder="Type slug" value="{{ $dataInfo->slug }}" id="slug">
                                @if($errors->has('slug'))
                                    <span class="error">{{ $errors->first('slug') }}</span>
                                @endif
                            </div>

                              <div class="col-md-6 col-sm-6 form-group">
                                <strong>Blog Segment</strong>
                                <input type="text" class="form-control custom-input" name="segment" id="segment"
                                    placeholder="Blog Segment" value="{{ $dataInfo->segment}}" />
                                @if ($errors->has('segment'))
                                    <span class="error">{{ $errors->first('segment') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Type Meta Title" value="{{ $dataInfo->meta_title }}">
                                @if($errors->has('meta_title'))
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
                                <strong>Writer Name</strong>
                                <input type="text" class="form-control custom-input" name="writer_name" placeholder="Type Writer Name" value="{{ $dataInfo->writer_name }}" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <input type="file" class="form-control custom-input" name="image" id="image">

                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                @if($dataInfo->image)
                                <img src="{{ asset($dataInfo->image) }}" alt="Blog Image" class="img-thumbnail mt-2" width="150">
                            @endif
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description"
                                    id="meta_description" rows="5"
                                    placeholder="Target Description">{{ $dataInfo->meta_description }}</textarea>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Content</strong>
                                <textarea class=" form-control custom-input" name="content" id="Content"
                                    placeholder="Type Content">
                                @foreach ($dataInfo->contents as $key=>$contentInfo)
                                    {!! $contentInfo->details_segment !!}
                                @endforeach</textarea>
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
        filebrowserUploadUrl: "{{route('admin.imageUpload', ['_token' => csrf_token() ])}}",
        filebrowserUploadMethod: 'form',
         width: "100%",
         height: "600px",
         toolbar :
            [
                { name: 'document', items : [ 'Preview' ] },
                { name: 'clipboard', items : [ 'Cut','Copy','Paste','PasteText','PasteFromWord','-','Undo','Redo' ] },
                { name: 'editing', items : [ 'Find','Replace','-','SelectAll','-','Scayt' ] },
                { name: 'insert', items : [ 'Image','Table','HorizontalRule','Smiley','SpecialChar','PageBreak'] },
                        '/',
                { name: 'styles', items : [ 'Styles','Format' ] },
                { name: 'basicstyles', items : [ 'Bold','Italic','Strike','-','RemoveFormat' ] },
                { name: 'paragraph', items : [ 'NumberedList','BulletedList','-','Outdent','Indent','-','Blockquote','list', 'blocks', 'align', 'bidi', 'paragraph', 'justify','left','right'] },
                { name: 'links', items : [ 'Link','Unlink','Anchor' ] },
                { name: 'tools', items : [ 'Maximize','-','About' ] },

            ],

            // extraPlugins:["justify"]
    });
    </script>

    <script>
            $('#blog_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>
@endpush
