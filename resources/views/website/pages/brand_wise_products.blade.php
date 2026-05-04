@extends('website.layouts.master')

@section('title', $brandInfo->meta_title)
@section('description', $brandInfo->meta_description)
@section('keyword', $brandInfo->meta_keywords)
@section('image', $brandInfo->image)
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')
    <style>
        .category_sidebar_body ul li {
            list-style: none;
        }

        .category_sidebar_body ul li .form-check label {
            font-size: 14px;
            color: #333;
        }

        .category_sidebar_body ul li .form-check input[type="checkbox"] {
            margin-right: 5px;
        }

        .category_sidebar_body ul li .form-check input[type="checkbox"]:checked+label {
            color: #ff5624;
        }

        .category_sidebar_body ul li .form-check input[type="checkbox"]:checked+label::before {
            content: '';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            color: #ff5624;
        }

        .price-range-slider {
            position: relative;
            width: 100%;
            padding: 20px 0px;
        }

        .price-range-slider input[type="range"] {
            -webkit-appearance: none;
            width: 100%;
            height: 8px;
            background: #474747;
            border-radius: 5px;
            outline: none;
            position: absolute;
            top: 10px;
        }

        .price-range-slider input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 15px;
            height: 15px;
            background: white;
            border: 2px solid #ff5624;
            border-radius: 50%;
            cursor: pointer;
            pointer-events: auto;
            position: relative;
            z-index: 4;
        }

        .price-range-slider input[type="range"]::-moz-range-thumb {
            width: 20px;
            height: 20px;
            background: white;
            border: 2px solid #474747;
            border-radius: 50%;
            cursor: pointer;
        }

        .price-values {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            background: #f8f8f8;
            padding: 10px;
            border-radius: 5px;
        }
        @media (max-width: 767.98px) {
        .offcanvas-start.custom-width {
            width: 80% !important;
            max-width: 80% !important;
        }
    }
    </style>
    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;"> {{ $brandInfo->name }}</h1>
            </div>
        </div>
    </div>
    <section class="categories-page">
        <div class="container-fluid px-md-4 px-lg-5 px-sm-3 mt-4">
            <div class="row">
                <div class="col-lg-2 col-md-3 col-sm-4">
                    <!-- Filter Button (only visible on md and smaller) -->
                    <div class="d-md-none text-end my-3 px-3">
                        <button class="btn btn-outline-dark" data-bs-toggle="offcanvas" data-bs-target="#filterSidebar">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                    <!-- Filter Sidebar Offcanvas (only for small screen) -->
                    <div class="offcanvas offcanvas-start custom-width d-md-none" tabindex="-1" id="filterSidebar"
                        aria-labelledby="filterSidebarLabel">
                        <div class="offcanvas-header">
                            <h5 id="filterSidebarLabel">Filters</h5>
                            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            @include('website.layouts.partials.brandfilter-sidebar') <!-- Reuse code -->
                        </div>
                    </div>

                    <div class="category_sidebar d-none d-md-block">
                        @include('website.layouts.partials.brandfilter-sidebar') <!-- Reuse code -->
                    </div>
                </div>
                <div class="col-lg-10 col-md-9 col-sm-8">
                    <div class="common_widget_box">
                        <div class="common_widget_box_main_without_bg">
                            <div class="row g-1" id="initial-products">
                                @foreach ($brandInfo->products as $key => $productInfo)
                                    <div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">
                                        <x-product :productInfo="$productInfo"></x-product>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row g-1" id="data-row"></div>

                        </div>
                        <div class="row" id="initial-products-pagination">
                            <div class="col-12 float-right">
                                {{ $brandInfo->products->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>

                    <div class="description-area mt-4">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="common_title text-center">Description</h4>
                                <p>{!! $brandInfo->description !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            let minSlider = $('#min-price-range');
            let maxSlider = $('#max-price-range');
            let minValueDisplay = $('#min-price-value');
            let maxValueDisplay = $('#max-price-value');
            let sliderTrack = $('.slider-track');
            let manualMinPrice = $('#manual-min-price');
            let manualMaxPrice = $('#manual-max-price');

            function updateSliders() {
                let minPrice = parseInt(minSlider.val());
                let maxPrice = parseInt(maxSlider.val());

                if (minPrice >= maxPrice) {
                    minSlider.val(maxPrice - 50);
                    minPrice = maxPrice - 50;
                }

                minValueDisplay.text(minPrice.toLocaleString());
                maxValueDisplay.text(maxPrice.toLocaleString());

                let minPercent = (minPrice / 10000000) * 100;
                let maxPercent = (maxPrice / 10000000) * 100;
                sliderTrack.css({
                    left: minPercent + '%',
                    width: (maxPercent - minPercent) + '%'
                });

                if (minPrice > 0 || maxPrice < 10000000) {
                    filterProducts(minPrice, maxPrice);
                } else {
                    showAllProducts();
                }
            }

            minSlider.on('input', function() {
                updateSliders();
            });

            maxSlider.on('input', function() {
                updateSliders();
            });

            $('#apply-manual-price').on('click', function() {
                let minPrice = parseInt(manualMinPrice.val()) || 0;
                let maxPrice = parseInt(manualMaxPrice.val()) || 10000000;

                if (minPrice < 0 || minPrice > maxPrice) {
                    alert('Please enter valid price range.');
                    return;
                }

                minSlider.val(minPrice);
                maxSlider.val(maxPrice);
                updateSliders();
            });

            function filterProducts(minPrice, maxPrice) {
                let brandId = $('#current-brand').val();
                let subCategoryId = $('#current-sub-category').val();

                $.ajax({
                    url: "{{ route('products.filter.by.price') }}",
                    method: 'POST',
                    data: {
                        min_price: minPrice,
                        max_price: maxPrice,
                        brand_id: brandId,
                        sub_category_id: subCategoryId,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: "json",
                    success: function(res) {
                        console.log(res);

                        if (res.data.length > 0) {
                            $('#initial-products').hide();
                            $('#data-row').show();

                            let productHTML = res.data.map(product => {
                                return `<div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">
        <div class="common_product_widget">
            ${product.has_discount ? `<span class="discount">${product.discount} Off</span>` : ''}
            <div class="image">
                <a href="/product/${product.slug}" class="d-block w-100">
                    <img src="${product.thumbnail}" alt="${product.name}" class="img-fluid w-100 p-4" loading="lazy"
                        onerror="this.onerror=null;this.src='${product.image_not_found}';">
                </a>
            </div>
            <div class="text text-center">
                <a href="/product/${product.slug}" class="product_title line_limit_2">${product.name}</a>
                <div class="rating">` + [...Array(5)].map((_, i) => {
                                        const starIndex = i + 1;
                                        if (starIndex <= Math.floor(product
                                                .average_rating)) {
                                            return `<i class="fa-solid fa-star"></i>`;
                                        } else if (starIndex === Math.ceil(product
                                                .average_rating) && product.average_rating %
                                            1 > 0) {
                                            return `<i class="fa-solid fa-star-half"></i>`;
                                        } else {
                                            return `<i class="fa-regular fa-star"></i>`;
                                        }
                                    }).join('') +
                                    `</div>
                                     <span>BDT: <small>${product.sell_rate > 0 ? product.sell_rate : 'Ask for Price'}</small></span>
                                        <div class="product_action d-flex justify-content-between align-items-center">
                                            <button name="white-list-${product.id}" title="Add to Wishlist"
                                                class="wishlist whitelist-product favorite_btn_${product.id}"
                                                onclick="addToWhtieList(${product.id})"><i class="fa-regular fa-heart"></i></button>

                                            <a href="javascript:void(0)" class="get_quote" onclick="addToCart(${product.stock_id})">
                                                ${product.sell_rate > 0 ? 'Add To Cart' : 'Get Quote'}
                                            </a>

                                            <button name="cart-btn-${product.id}" class="cart" title="Add to Cart"
                                                onclick="addToCart(${product.stock_id})">
                                                <i class="fa-solid fa-cart-shopping"></i>
                                            </button>
                                        </div>

                                        <div class="compare-container py-1 px-2 mt-2">
                                            <input type="checkbox" id="compare_${product.id}" class="compare-checkbox"
                                                data-product-id="${product.id}">
                                            <label for="compare_${product.id}" class="compare-label p-0">
                                                Compare
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                            }).join('');


                            $('#data-row').html(productHTML);
                        } else {
                            $('#data-row').html(
                                '<p style="color:red; font-size:20px; text-align:center">No products found</p>'
                            );
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function showAllProducts() {
                $('#initial-products').show();
                $('#data-row').hide().html('');
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.category-filter').on('change', function() {
                let selectedCategories = [];
                $('.category-filter:checked').each(function() {
                    selectedCategories.push($(this).val());
                });

                if (selectedCategories.length == 0) {
                    $('#initial-products').show();
                    $('#initial-products-pagination').show();
                    $('#data-row').hide().html('');
                } else {
                    filterProductsByCategory(selectedCategories);
                }
            });

            function filterProductsByCategory(selectedCategories) {
                let brandId = $('#current-brand').val();

                $.ajax({
                    url: "{{ route('products.filter.by.category') }}",
                    method: 'POST',
                    data: {
                        brand_id: brandId,
                        category_id: selectedCategories,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: "json",

                    success: function(res) {
                        console.log(res);

                        if (res.data.length > 0) {
                            $('#initial-products').hide();
                            $('#initial-products-pagination').hide();
                            $('#data-row').show().html('');

                            let productHTML = res.data.map(product => {
                                return `<div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">
                                <div class="common_product_widget">
                                    ${product.has_discount ? `<span class="discount">${product.discount} Off</span>` : ''}
                                    <div class="image">
                                        <a href="/product/${product.slug}" class="d-block w-100">
                                            <img src="${product.thumbnail}" alt="${product.name}" class="img-fluid w-100 p-4" loading="lazy"
                                                onerror="this.onerror=null;this.src='${product.image_not_found}';">
                                        </a>
                                    </div>
                                    <div class="text text-center">
                                        <a href="/product/${product.slug}" class="product_title line_limit_2">${product.name}</a>
                                        <div class="rating">` + [...Array(5)].map((_, i) => {
                                        const starIndex = i + 1;
                                        if (starIndex <= Math.floor(product
                                                .average_rating)) {
                                            return `<i class="fa-solid fa-star"></i>`;
                                        } else if (starIndex === Math.ceil(product
                                                .average_rating) && product.average_rating %
                                            1 > 0) {
                                            return `<i class="fa-solid fa-star-half"></i>`;
                                        } else {
                                            return `<i class="fa-regular fa-star"></i>`;
                                        }
                                    }).join('') +
                                    `</div>
                                        <span>BDT: <small>${product.sell_rate > 0 ? product.sell_rate : 'Ask for Price'}</small></span>
                                        <div class="product_action d-flex justify-content-between align-items-center">
                                            <button name="white-list-${product.id}" title="Add to Wishlist"
                                                class="wishlist whitelist-product favorite_btn_${product.id}"
                                                onclick="addToWhtieList(${product.id})"><i class="fa-regular fa-heart"></i></button>

                                            <a href="javascript:void(0)" class="get_quote" onclick="addToCart(${product.stock_id})">
                                                ${product.sell_rate > 0 ? 'Add To Cart' : 'Get Quote'}
                                            </a>

                                            <button name="cart-btn-${product.id}" class="cart" title="Add to Cart"
                                                onclick="addToCart(${product.stock_id})">
                                                <i class="fa-solid fa-cart-shopping"></i>
                                            </button>
                                        </div>

                                        <div class="compare-container py-1 px-2 mt-2">
                                            <input type="checkbox" id="compare_${product.id}" class="compare-checkbox"
                                                data-product-id="${product.id}">
                                            <label for="compare_${product.id}" class="compare-label p-0">
                                                Compare
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                            }).join('');


                            $('#data-row').html(productHTML);
                        } else {
                            $('#data-row').html(
                                '<p style="color:red; font-size:20px; text-align:center">No products found</p>'
                            );
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }
        });
    </script>
@endpush
