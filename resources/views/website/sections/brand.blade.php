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
        <div class="row">
            <div class="col-12">
                <h4 class="common_title">Brands</h4>
            </div>
        </div>
        <!-- all brands -->
        <div class="common_widget_box_main_without_bg">
            <div class="row brands_slider g-1">
                @foreach ($brandList as $key => $brand)
                    <div class="col-lg-2 col-md-4 col-sm-6 px-1">
                        <div class="common_brand_widget mx-1">
                            <a href="{{ route('dynamicUrl', ['slug' => $brand->slug]) }}" class="d-block w-100">
                                <div class="img">
                                    <img src="{{ $brand->logo }}" alt="{{ $brand->name }}" class="img-fluid w-100"
                                        onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">

                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
             <!-- View More Button -->
           <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('allBrands') }}" class="view-more-link text-dark">
                    View More
                </a>
            </div>
        </div>
    </div>
</section>
