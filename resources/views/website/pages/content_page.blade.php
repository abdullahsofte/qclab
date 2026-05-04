@extends('website.layouts.master')

@section('title', $blogInfo->title)
@section('description', $blogInfo->meta_description)
@section('keyword', $blogInfo->meta_keywords)
@section('image', $blogInfo->image)
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    {{-- Hero Section with background image --}}
    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;">{{ $blogInfo->title }}</h1>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <section class="about_us_page">
        <div class="container">
            {{-- Article Content --}}
            <article class="typography">
                @foreach ($blogInfo->contents as $segment)
                    <div class="segment mb-4">
                        {!! $segment->details_segment !!}
                    </div>
                @endforeach
            </article>
        </div>
    </section>
@endsection

@push('schema')
    <script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "BlogPosting",
    "headline": "{{ $blogInfo->title }}",
    "description": "{{ $blogInfo->meta_description }}",
    "image": "{{ $blogInfo->image }}",
    "url": "{{ url()->current() }}",
    "author": {
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? '' }}"
    },
    "publisher": {
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? '' }}",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ $siteInfo->logo ?? '' }}"
        }
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ url()->current() }}"
    }
}
</script>
@endpush
