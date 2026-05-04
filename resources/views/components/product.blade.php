
<div class="col-md-4 col-sm-6 col-xs-12">
    <div class="product-card" style="padding:15px; border:1px solid #eee; border-radius:8px; margin-bottom:25px;">
        <img src="{{ $productInfo->thumbnail }}" class="img-responsive" onerror="this.src='{{ imageNotFound() }}'">
        <h4 style="margin-top:10px;">
            <a href="{{ route('productDetails', $productInfo->slug) }}">{{ $productInfo->name }}</a>
        </h4>
        <p class="short-description">{{ $productInfo->short_description }}</p>
    </div>
</div>
