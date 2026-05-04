@extends('website.layouts.master')
@section('title', isset($projectType) ? $projectType . ' Projects' : 'Projects')
@section('description', isset($projectType) ? $projectType . ' type projects list' : 'All running, upcoming and completed projects')
@section('content')

<!--Page Title-->
<section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
    <div class="auto-container">
        <h1>
            @if(isset($projectType))
                {{ $projectType }} Projects
            @else
                All Projects
            @endif
        </h1>
    </div>
</section>
<!--End Page Title-->
<!--Breadcrumb-->
<div class="page-info">
    <div class="auto-container">
        <div class="inner-container clearfix">
            <ul class="bread-crumb pull-left">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>
                    @if(isset($projectType))
                        {{ $projectType }} Projects
                    @else
                        Projects
                    @endif
                </li>
            </ul>
            <!-- Filter Buttons -->
            <ul class="bread-crumb pull-right">
                <li><a href="{{ route('projects') }}">View All</a></li>
                <li><a href="{{ route('projects.type', 'Ongoing') }}">Ongoing</a></li>
                <li><a href="{{ route('projects.type', 'Upcoming') }}">Upcoming</a></li>
                <li><a href="{{ route('projects.type', 'Completed') }}">Completed</a></li>
            </ul>
        </div>
    </div>
</div>
<!-- End Breadcrumb -->
<!-- Project List Section -->
<section class="project-grid-section">
    <div class="auto-container">
        <div class="row clearfix">
            @forelse ($projectList as $project)
            <div class="gallery-item col-md-4 col-sm-6 col-xs-12">
                <div class="inner-box">
                    <figure class="image-box">
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}">
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <div class="content">
                                    <a href="{{ route('projectDetails', $project->slug) }}" class="link">
                                        <span class="icon flaticon-unlink"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </figure>
                    <h3><a href="{{ route('projectDetails', $project->slug) }}">{{ $project->title }}</a></h3>
                    <div class="text">{{ $project->type }}</div>
                </div>
            </div>
            @empty
                <div class="col-12">
                    <h3 class="text-center">No Projects Found</h3>
                </div>
            @endforelse

        </div>
    </div>
</section>
<!-- End Project List Section -->
@endsection
