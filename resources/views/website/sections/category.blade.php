<style>
    .view-more-link {
        transition: color 0.3s ease, border-bottom-width 0.3s ease;
        border-bottom: 1.5px solid transparent;
    }
    .view-more-link:hover {
        color: #000;
        border-bottom-color: #000;
        border-bottom-width: 1.5px;
        text-decoration: none;
    }
</style>
<section class="common_widget_box">
    <div class="container px-lg-0">
        <!-- common title -->
        <div class="row mb-3">
            <div class="col-lg-12">
                <h4 class="common_title">All Departments</h4>
            </div>
        </div>

        <!-- all category -->
        <div class="common_widget_box_main_with_bg">
            <div class="row g-2">
                @foreach($categoryList as $key=>$categoryInfo)
                    <div class="col-6 col-sm-4 col-lg-2">
                        <div class="common_category_widget text-center">
                            <a href="{{ $categoryInfo->url }}" class="d-block w-100">
                                <div class="icon mb-2">
                                    <img src="{{ $categoryInfo->image }}" alt="{{ $categoryInfo->name }}" width="60" loading="lazy" onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                                </div>
                                <div class="title">
                                    <h4 class="h6">{{ $categoryInfo->name }}</h4>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- View More Button -->
           <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('departmentsPage') }}" class="view-more-link text-dark">
                    View More
                </a>
            </div>
        </div>
    </div>
</section>
