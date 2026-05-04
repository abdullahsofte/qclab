@php
    $hasLarge = $bannerLarge->count() > 0;
    $hasSmall = $bannerSmall->count() > 0;
@endphp

<section class="offer-banner-section py-4">
    <div class="container px-lg-0">
        @if ($hasLarge)
            @foreach ($bannerLarge as $banner)
                <a href="{{ $banner->target_url ?? '#' }}" target="_blank" class="d-block mb-4">
                    <div class="large-banner-wrapper">
                        <img src="{{ $banner->banner }}" alt="Large Banner"
                             onerror="this.onerror=null;this.src='{{ imageNotFound() }}';" loading="lazy">
                    </div>
                </a>
            @endforeach
        @elseif ($hasSmall)
            <div class="row g-3">
                @foreach ($bannerSmall as $banner)
                    <div class="col-12 col-md-4">
                        <a href="{{ $banner->target_url ?? '#' }}" target="_blank" class="d-block">
                            <div class="small-banner-wrapper">
                                <img src="{{ $banner->banner }}" alt="Small Banner"
                                     onerror="this.onerror=null;this.src='{{ imageNotFound() }}';" loading="lazy">
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>


<style>
/* Common structure */
.large-banner-wrapper,
.small-banner-wrapper {
    width: 100%;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Fixed height */
.large-banner-wrapper {
    height: 300px; /* You can change this if needed */
}

.small-banner-wrapper {
    height: 250px; /* You can adjust this too */
}

/* Image styling */
.large-banner-wrapper img,
.small-banner-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: transform 0.3s ease;
}

.large-banner-wrapper:hover img,
.small-banner-wrapper:hover img {
    transform: scale(1.03);
}

/* Responsive */
@media (max-width: 768px) {
    .large-banner-wrapper {
        height: 220px;
    }

    .small-banner-wrapper {
        height: 180px;
    }
}


</style>
