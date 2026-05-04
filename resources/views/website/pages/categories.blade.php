@extends('website.layouts.master')

@section('title', $categoryInfo->meta_title)
@section('description', $categoryInfo->meta_description)
@section('keyword', $categoryInfo->meta_keywords)
@section('image', $categoryInfo->image)
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')

    <!-- Page Banner -->
     <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
        
        </div>
    </section>
    <!-- End Banner -->

    <!-- Breadcrumbs -->
    <div class="page-info" style="background:#f8f8f8; border-bottom:1px solid #eee;">
        <div class="auto-container">
            <div class="inner-container clearfix" style="padding:10px 0;">
                <ul class="bread-crumb pull-left" style="margin:0; padding:0; list-style:none;">
                    <li style="display:inline-block;"><a href="{{ url('/') }}">Home</a> <span class="sep">/</span></li>
                    <li style="display:inline-block;">{{ $categoryInfo->name }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Category Grid -->
    <section class="category-section" style="padding:60px 0; background:#fff;">
        <div class="auto-container">
            <div class="sec-title text-left" style="margin-bottom:40px;">
                <h2 style="font-weight:700; color:#222;">Explore Our {{ $categoryInfo->name }}</h2>
                <div class="text" style="color:#777;">{!! $categoryInfo->description !!}</div>
            </div>

            <div class="row clearfix">
                @forelse ($categoryInfo->childs ?? [] as $childCategory)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="category-card" style="margin-bottom:30px; background:#fff; border:1px solid #eee; border-radius:8px; overflow:hidden; transition:all 0.3s ease; position:relative;">
                            <div class="image-box" style="position:relative;">
                                <img src="{{ $childCategory->image }}" alt="{{ $childCategory->name }}" class="img-responsive center-block" style="width:100%; height:150px; object-fit:cover;" onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">

                                <div class="overlay" style="position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); opacity:0; transition:0.3s;">
                                    <div class="overlay-content text-center" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%);">
                                        <a href="{{ route('dynamicUrl', ['slug' => $childCategory->slug]) }}"
                                            class="btn btn-primary btn-sm" style="background:#ffb400; border:none; color:#fff;">View More</a>
                                    </div>
                                </div>
                            </div>
                            <div class="content text-center" style="padding:15px;">
                                <h4 style="margin:0; font-weight:600; color:#222;">
                                    <a href="{{ route('dynamicUrl', ['slug' => $childCategory->slug]) }}" style="color:#222; text-decoration:none;">
                                        {{ $childCategory->name }}
                                    </a>
                                </h4>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12 text-center">
                        <h4 style="color:#888;">No subcategories found under this category.</h4>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection

@push('js')
<script>
    // Simple hover animation
    $('.category-card').hover(function() {
        $(this).find('.overlay').css('opacity', '1');
        $(this).css({'transform':'translateY(-5px)', 'box-shadow':'0 8px 20px rgba(0,0,0,0.1)'});
    }, function() {
        $(this).find('.overlay').css('opacity', '0');
        $(this).css({'transform':'translateY(0)', 'box-shadow':'none'});
    });
</script>
@endpush
