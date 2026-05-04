<style>
  #trendyProductSection {
    transition: opacity 0.9s ease;
    opacity: 1;
  }
  #trendyProductSection.fade-out {
    opacity: 0;
  }
</style>
<section class="common_widget_box">
    <div class="container px-lg-0">
        <!-- common title -->
        <div class="row">
            <div class="col-lg-12">
                <h4 class="common_title">Trendy Items</h4>
            </div>
        </div>
        <!-- all brands -->
        <div class="common_widget_box_main_without_bg">
            <div class="row g-1"  id="trendyProductSection">
            @foreach ($trendyProducts as $productInfo)
                <div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">
                   <x-product :productInfo="$productInfo"></x-product>
                </div>
            @endforeach
            </div>
        </div>
    </div>
</section>
