@extends('website.layouts.master')
@section('title', $project->meta_title)
@section('description', $project->meta_description)
@section('content')

    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>{{ $project->title }}</h1>
        </div>
    </section>

    <!--Breadcrumb-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('projects') }}">Projects</a></li>
                    <li>{{ $project->title }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Project Details Section -->
    <section class="project-detail-section">
        <div class="description-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <!-- Image Column -->
                    <div class="image-column col-md-8 col-sm-12 col-xs-12">
                        <div class="image">
                            <img src="{{ asset($project->image) }}" alt="{{ $project->title }}">
                        </div>

                        <!-- Dynamic Content Sections -->
                        @if ($project->contents && count($project->contents) > 0)
                            @foreach ($project->contents as $content)
                                <div class="text">
                                    {!! $content->details_segment !!}
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <!-- Info Column -->
                    <div class="info-column col-md-4 col-sm-12 col-xs-12">
                        <div class="inner-column">
                            <ul class="list-none m-0 p-0">
                                @foreach ($relatedProject as $projectItem)
                                    <li class="border-b pb-3 mb-3">
                                        <a href="{{ route('projectDetails', $projectItem->slug) }}"
                                            class="flex items-center hover:text-primary transition">
                                            <img src="{{ asset($projectItem->image) }}" alt="{{ $projectItem->title }}"
                                                class="w-12 h-12 object-cover mr-3 rounded">
                                            <span class="text-base font-medium">{{ $projectItem->title }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>


                </div>
            </div>
        </div>



    </section>
@endsection
