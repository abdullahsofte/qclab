@foreach ($products as $productInfo)
    <div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">
        <x-product :productInfo="$productInfo" />
    </div>
@endforeach
