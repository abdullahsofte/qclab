@extends('website.layouts.master')


@section('title', $productInfo->meta_title)
@section('description', $productInfo->meta_description)
@section('keyword', $productInfo->meta_key)
@section('image', $productInfo->thumbnail)
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')

    <div class="bread-crumb text-center" style="background-image: url(images/bread-crumb.jpg);">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;">{{ $productInfo->product_name }}</h1>
            </div>
        </div>
    </div>

    <section class="product-details-page">
        <div class="container">
            <div class="text-sm font-medium text-gray-500 flex items-center space-x-2" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" style="color: #000" class="hover:text-gray-700">Home</a>
                <span class="text-gray-400"> › </span>
                <a href="" style="color: #000" class="hover:text-gray-700">
                    @if ($productInfo->brand_name)
                        {{ $productInfo->brand_name }}
                    @else
                        N/A
                    @endif
                </a>
            </div>
        </div>
        <div class="container">
            <div class="product-widget">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="product-images">
                            <div class="ag-format-container">
                                <div class="layout">
                                    <!-- Main zoomable image container -->
                                    <div class="xzoom-container" style="max-width: 400px; margin: 0 auto;">
                                        <img class="xzoom img-fluid" src="{{ asset($productInfo->thumbnail) }}"
                                            xoriginal="{{ asset($productInfo->thumbnail) }}" alt="{{ $productInfo->name }}"
                                            loading="lazy" onerror="this.onerror=null;this.src='{{ imageNotFound() }}';" />
                                    </div>

                                    <!-- Thumbnail navigation -->
                                    <div class="xzoom-thumbs mt-3 d-flex flex-wrap gap-2">
                                        <!-- Thumbnail -->
                                        <a href="{{ asset($productInfo->thumbnail) }}">
                                            <img class="xzoom-gallery rounded border" width="60" height="60"
                                                src="{{ asset($productInfo->thumbnail) }}"
                                                xpreview="{{ asset($productInfo->thumbnail) }}"
                                                data-original="{{ asset($productInfo->thumbnail) }}" alt="Thumbnail">
                                        </a>

                                        <!-- Product Images -->
                                        @foreach ($productInfo->productImages as $image)
                                            <a href="{{ asset($image->thumbnail ?? $image->image) }}">
                                                <img class="xzoom-gallery rounded border" width="60" height="60"
                                                    src="{{ asset($image->image) }}"
                                                    data-original="{{ asset($image->thumbnail ?? $image->image) }}"
                                                    alt="{{ $productInfo->name }}">
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="product-info">
                            {{-- <h4> {{ $productInfo->product_name }}</h4> --}}
                            <div class="info-table">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <th style="padding-bottom: 1rem !important"><i class="fa-solid fa-shop"></i>
                                                Shop</th>
                                            <th style="padding-bottom: 1rem !important">:</th>
                                            <td style="padding-bottom: 1rem !important">
                                                @if ($productInfo->seller_name)
                                                    {{ $productInfo->seller_name }}
                                                @else
                                                    Tools Bangladesh
                                                @endif

                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="padding-bottom: 1rem !important"><i
                                                    class="fa-solid fa-basket-shopping"></i> Product ID</th>
                                            <th style="padding-bottom: 1rem !important">:</th>
                                            <td style="padding-bottom: 1rem !important">{{ $productInfo->product_id }}</td>
                                        </tr>
                                        <tr>
                                            <th style="padding-bottom: 1rem !important"><i class="fa-regular fa-sun"></i>
                                                Brand</th>
                                            <th style="padding-bottom: 1rem !important">:</th>
                                            <td style="padding-bottom: 1rem !important">
                                                @if ($productInfo->brand_name)
                                                    {{ $productInfo->brand_name }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="padding-bottom: 1rem !important"><i class="fa-solid fa-spinner"></i>
                                                Availability</th>
                                            <th style="padding-bottom: 1rem !important">:</th>
                                            <td style="padding-bottom: 1rem !important">
                                                {{-- In Stock --}}
                                                @if ($productInfo->current_quantity > 0)
                                                    <span style="color: green;">In Stock
                                                        ({{ $productInfo->current_quantity }})</span>
                                                @else
                                                    <span style="color: red;">Out of Stock</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="padding-bottom: 1rem !important"><i
                                                    class="fa-solid fa-bangladeshi-taka-sign"></i> Price BDT</th>
                                            <th style="padding-bottom: 1rem !important">:</th>
                                            <td style="padding-bottom: 1rem !important">
                                                {{ $productInfo->sell_rate > 0 ? $productInfo->sell_rate . ' Taka' : 'Ask for Price' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="padding-bottom: 1rem !important"><i class="fa-regular fa-star"></i>
                                                Reviews</th>
                                            <th style="padding-bottom: 1rem !important">:</th>
                                            <td style="padding-bottom: 1rem !important">
                                                <span class="star">
                                                    @php
                                                        $averageRating = $productInfo->rating[0]?->average_rating ?? 0;
                                                        $integerPart = floor($averageRating);
                                                        $decimalPart = $averageRating - $integerPart;
                                                    @endphp

                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $integerPart)
                                                            <i class="fa-solid fa-star"></i>
                                                        @elseif ($i == ceil($averageRating) && $decimalPart > 0)
                                                            <i class="fa-solid fa-star-half"></i>
                                                        @else
                                                            <i class="fa-regular fa-star"></i>
                                                        @endif
                                                    @endfor
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th style="padding-bottom: 1rem !important"><i
                                                    class="fa-regular fa-share-from-square"></i> Share</th>
                                            <th style="padding-bottom: 1rem !important">:</th>
                                            <td style="padding-bottom: 1rem !important">
                                                <span class="social">
                                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}"
                                                        target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                                    <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}"
                                                        target="_blank"><i class="fa-brands fa-twitter"></i></a>
                                                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}"
                                                        target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                                                    <a href="https://www.instagram.com/?url={{ url()->current() }}"
                                                        target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                                    <a href="https://api.whatsapp.com/send?text={{ url()->current() }}"
                                                        target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            {{-- Wishlist, Compare, Add to Cart, Quote Buttons --}}
                            <div class="mb-3">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input type="checkbox" class="form-check-input"
                                        id="compare_{{ $productInfo->product_id }}"
                                        data-product-id="{{ $productInfo->product_id }}">
                                    <label for="compare_{{ $productInfo->product_id }}" class="form-check-label">
                                        <i class="fa-solid fa-code-compare me-1"></i> Compare
                                    </label>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 justify-content-start align-items-center">
                                {{-- Wishlist --}}
                                <button class="btn btn-outline-danger d-flex align-items-center gap-1"
                                    onclick="addToWhtieList({{ $productInfo->stock_id }})">
                                    <i class="fa-regular fa-heart"></i> Wishlist
                                </button>

                                {{-- Add to Cart / Get Quote --}}
                                <button class="btn btn-primary d-flex align-items-center gap-1 cartAddBtn"
                                    onclick="addToCart({{ $productInfo->stock_id }})">
                                    <i class="fa-solid fa-cart-plus"></i>
                                    {{ $productInfo->sell_rate > 0 ? 'Add to Cart' : 'Get Quote' }}
                                </button>

                                {{-- Request for Quote --}}
                                <a href="{{ route('requestForServices') }}"
                                    class="btn btn-outline-secondary d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-paper-plane"></i> Request Quote
                                </a>

                            </div>

                            {{-- ✅ Review Button (Conditionally Visible) --}}
                            @if (auth('customer')->check() && in_array($productInfo->stock_id, $stockIds))
                                <div class="mt-3">
                                    <button class="btn btn-info w-100" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">
                                        <i class="fa-solid fa-star"></i> Review this Product
                                    </button>
                                </div>
                            @endif



                        </div>

                    </div>
                    <div class="col-lg-3">
                        <div class="product-facility">
                            <ul class="list-unstyled">
                                <li>
                                    <div class="icon">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Customer Support</h4>
                                        <span>{{ $siteInfo->phone ?? '+8801965656380' }}</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <i class="fa-solid fa-money-bill"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Cash One Delivery</h4>
                                        <span>Pay after getting the product on hand</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <i class="fa-solid fa-certificate"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Warranty</h4>
                                        <span>1 Year warranty by manufacturer</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Secured Payment Method</h4>
                                        <span>Your cart is always secure to shop</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <i class="fa-solid fa-arrow-rotate-left"></i>
                                    </div>
                                    <div class="info">
                                        <h4>Easy Return Policy</h4>
                                        <span>24 hours return without physical defect.</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tech Support Toggle Button -->
        {{-- <div class="help-slider" id="helpSlider">
            <div class="help-content">
                <div class="help-item">
                    <div class="icon">💬</div>
                    <h5>Live Chat</h5>
                    <a href="#">Start Chat</a>
                </div>
                <div class="help-item">
                    <div class="icon">📧</div>
                    <h5>Email Us</h5>
                    <a href="mailto:support@example.com">support@example.com</a>
                </div>
                <div class="help-item">
                    <div class="icon">📞</div>
                    <h5>Call</h5>
                    <a href="tel:+1234567890">+1234567890</a>
                </div>
            </div>

            <div class="help-tag" id="helpSliderToggle">
                <div class="tag-top">▶</div>
                <div class="tag-bottom">
                    <h4>Tech&nbsp;Support</h4>
                </div>
            </div>
        </div>
        <button id="helpButton" class="tech-support-btn">Tech Support</button> --}}



        <style>
            .help-slider {
                position: fixed;
                top: 30%;
                right: -750px;
                width: 750px;
                background: #fff;
                border: 1px solid #ddd;
                box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
                transition: right 0.3s ease-in-out;
                z-index: 1080;
            }

            .help-slider.open {
                right: 0;
            }

            .help-content {
                display: flex;
                flex-direction: row;
                justify-content: space-between;
            }

            .help-item {
                flex: 1;
                padding: 20px;
                border-right: 1px solid #eee;
                text-align: center;
            }

            .help-item:last-child {
                border-right: none;
            }

            .icon {
                font-size: 2em;
                margin-bottom: 10px;
            }

            .help-item h5 {
                margin: 10px 0;
                font-size: 1.1em;
                color: #333;
            }

            .help-item a {
                color: #007bff;
                font-size: 0.95em;
                text-decoration: none;
            }

            .help-item a:hover {
                text-decoration: underline;
            }

            .help-tag {
                position: absolute;
                left: -40px;
                width: 40px;
                height: 120px;
                background-color: #004d99;
                color: white;
                display: flex;
                flex-direction: column;
                justify-content: center;
                text-align: center;
                cursor: pointer;
            }

            .help-tag:hover {
                background-color: #003366;
            }

            .tag-bottom h4 {
                writing-mode: vertical-rl;
                transform: rotate(180deg);
                margin: 0;
                font-size: 0.9em;
            }

            /* Toggle Button */
            .tech-support-btn {
                position: fixed;
                top: 50%;
                right: 0;
                transform: translateY(-50%);
                writing-mode: vertical-rl;
                background-color: #004d99;
                color: white;
                border: none;
                padding: 15px 10px;
                font-size: 1.1em;
                cursor: pointer;
                z-index: 1070;
            }

            /* Mobile View */
            @media (max-width: 768px) {
                .help-slider {
                    top: 0;
                    bottom: 0;
                    height: 100vh;
                    width: 100%;
                    right: -100%;
                }

                .help-slider.open {
                    right: 0;
                }

                .help-content {
                    flex-direction: column;
                }

                .help-item {
                    border-right: none;
                    border-bottom: 1px solid #ccc;
                }

                .help-item:last-child {
                    border-bottom: none;
                }

                .help-tag {
                    height: 100px;
                }

                .tech-support-btn {
                    top: auto;
                    bottom: 80px;
                    right: 20px;
                    transform: none;
                    writing-mode: horizontal-tb;
                    padding: 10px 16px;
                    border-radius: 6px;
                }
            }



            .product-details-page .product-images .slick-dots {
                margin-top: 0px;
            }

            .menus .nav-pills {
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                width: 100%;
                background-color: #f5f5f5;
                margin-bottom: 0;
            }

            @media (max-width: 768px) {
                .menus .nav-pills {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            .menus .nav-pills .nav-link {
                width: 100%;
                background-color: #f9f9f9;
                border: 1px solid #ddd;
                border-bottom: none;
                color: #333;
                font-weight: 500;
                font-size: 14px;
                padding: 12px 0;
                text-align: center;
                height: 48px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 20px 20px 0 0;
                transition: all 0.3s ease;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            }

            .product-details-page .overview-and-specification .menus .nav-link {
                background-color: #eaeaea;
                border-radius: 15px 15px 0 0;
            }

            .menus .nav-pills .nav-link:hover {
                background-color: #ffffff;
                color: #000;
            }

            .menus .nav-pills .nav-link.active {
                background-color: #ffffff;
                color: #000;
                font-weight: 600;
                border: 1px solid #ccc;
                border-bottom: none;
                height: 48px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                border-radius: 20px 20px 0 0;

            }

            .information {
                padding: 20px;
                background-color: #eaeaea;
                border-radius: 0 0 8px 8px;
            }

            .product-details-page .overview-and-specification .information {
                margin-top: -2px;
                position: relative;
            }

            .accordion-button {
                background-color: #f8f9fa;
                box-shadow: none;
                border: none;
                font-weight: 600;
                position: relative;
                padding-right: 40px;
            }

            .accordion-button:focus {
                box-shadow: none;
            }

            .accordion-button::after {
                display: none;
                /* Remove default Bootstrap arrow */
            }

            .accordion-button .symbol {
                font-size: 28px;
                font-weight: bold;
                line-height: 1;
                transition: all 0.2s ease-in-out;
            }

            .accordion-button:not(.collapsed) .symbol {
                content: "-";
                transform: rotate(0deg);
            }

            .accordion-button.collapsed .symbol::before {
                content: "+";
            }

            .accordion-button:not(.collapsed) .symbol::before {
                content: "-";
            }

            .accordion-body {
                background-color: #fafafa;
            }
        </style>

        {{-- Desktop Tabs --}}
        <div class="overview-and-specification d-none d-md-block">
            <div class="container">
                <div class="menus">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation" style="background-color: white;">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                aria-selected="true">Description</button>
                        </li>
                        <li class="nav-item" role="presentation" style="background-color: white;">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-profile" type="button" role="tab"
                                aria-controls="pills-profile" aria-selected="false">Features</button>
                        </li>
                        <li class="nav-item" role="presentation" style="background-color: white;">
                            <button class="nav-link" id="pills-specifications-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-specifications" type="button" role="tab"
                                aria-controls="pills-specifications" aria-selected="false">Specifications</button>
                        </li>
                        <li class="nav-item" role="presentation" style="background-color: white;">
                            <button class="nav-link" id="pills-includes-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-includes" type="button" role="tab"
                                aria-controls="pills-includes" aria-selected="false">Includes</button>
                        </li>
                        <li class="nav-item" role="presentation" style="background-color: white;">
                            <button class="nav-link" id="pills-accessories-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-accessories" type="button" role="tab"
                                aria-controls="pills-accessories" aria-selected="false">Accessories</button>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="information ml-1">
                <div class="container">
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab">
                            <div class="details">
                                @foreach ($productInfo->descriptions as $descriptionInfo)
                                    {!! $descriptionInfo->details_segment !!}
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                            aria-labelledby="pills-profile-tab">
                            <div class="details">
                                @foreach ($productInfo->features as $featureInfo)
                                    {!! $featureInfo->details_segment !!}
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-specifications" role="tabpanel"
                            aria-labelledby="pills-specifications-tab">
                            <div class="details">
                                @foreach ($productInfo->specifications as $specificationInfo)
                                    {!! $specificationInfo->details_segment !!}
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-includes" role="tabpanel"
                            aria-labelledby="pills-includes-tab">
                            <div class="details">
                                @foreach ($productInfo->includes as $includeInfo)
                                    {!! $includeInfo->details_segment !!}
                                @endforeach
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-accessories" role="tabpanel"
                            aria-labelledby="pills-accessories-tab">
                            <div class="details">
                                @foreach ($productInfo->accessories as $accessoryInfo)
                                    {!! $accessoryInfo->details_segment !!}
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Accordion for mobile view --}}
        <div class="accordion d-md-none my-4" id="productAccordion">
            @php
                $accordionItems = [
                    ['id' => 'desc', 'title' => 'Description', 'data' => $productInfo->descriptions],
                    ['id' => 'features', 'title' => 'Features', 'data' => $productInfo->features],
                    ['id' => 'specifications', 'title' => 'Specifications', 'data' => $productInfo->specifications],
                    ['id' => 'includes', 'title' => 'Includes', 'data' => $productInfo->includes],
                    ['id' => 'accessories', 'title' => 'Accessories', 'data' => $productInfo->accessories],
                ];
            @endphp

            @foreach ($accordionItems as $index => $item)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-{{ $item['id'] }}">
                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item['id'] }}"
                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="collapse-{{ $item['id'] }}">
                            {{ $item['title'] }}
                            <span class="symbol position-absolute end-0 me-3"></span>
                        </button>
                    </h2>
                    <div id="collapse-{{ $item['id'] }}"
                        class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                        aria-labelledby="heading-{{ $item['id'] }}" data-bs-parent="#productAccordion">
                        <div class="accordion-body">
                            @foreach ($item['data'] as $segment)
                                {!! $segment->details_segment !!}
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="container">
            <div class="common_widget_box">
                <div class="row">
                    @foreach ($productInfo->productRatting as $item)
                        <div class="col-md-12 py-2 px-4 row">
                            <div class="col-md-1 px-0" style="width: 60px">
                                <img src="user-avater" class="img-thumbnail" alt="Avater"
                                    onerror="this.onerror=null;this.src='https:png.pngtree.com/png-vector/20220709/ourmid/pngtree-businessman-user-avatar-wearing-suit-with-red-tie-png-image_5809521.png';">
                            </div>
                            <div class="col-md-11">
                                <h3 style="font-size: 18px">{{ $item->customer->name }}</h3>
                                <p class="star" style="color: rgb(244, 143, 20);  font-size: 13px;">
                                    @php
                                        $averageRating = $item->rating ?? 0; // Default to 0 if average_rating is not set
                                        $integerPart = floor($averageRating);
                                        $decimalPart = $averageRating - $integerPart;
                                    @endphp

                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $integerPart)
                                            <i class="fa-solid fa-star"></i>
                                        @elseif ($i == ceil($averageRating) && $decimalPart > 0)
                                            <i class="fa-solid fa-star-half"></i>
                                        @else
                                            <i class="fa-regular fa-star"></i>
                                        @endif
                                    @endfor
                                </p>
                                <small>{{ dateFormat($item->created_at) . ' ' . time12HoursFormat($item->created_at) }}
                                </small>
                            </div>
                            <div class="col-md-12 px-0 mb-1">
                                <p>{{ $item->review }}</p>
                            </div>
                            <hr style="margin-bottom: 5px; margin-top: 5px;">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="common_widget_box">
                <!-- common title -->
                <div class="row">
                    <div class="co-lg-12">
                        <h4 class="common_title">Related Products</h4>
                    </div>
                </div>
                <!-- all brands -->
                <div class="common_widget_box_main_without_bg">
                    <div class="row g-1">
                        @foreach ($productInfo->relatedProducts as $key => $relatedProduct)
                            <div class="col-6 col-lg-3 col-xl-2 col-sm-6 col-md-4">

                                <x-product :productInfo="$relatedProduct"></x-product>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="common_widget_box mb-5">
                <!-- common title -->
                <div class="row">
                    <div class="co-lg-12">
                        <h4 class="common_title">Most Viewed</h4>
                    </div>
                </div>
                <!-- all brands -->
                <div class="common_widget_box_main_without_bg">
                    <div class="row g-1">

                        @foreach ($productInfo->mostVisitedProducts as $key => $mostVisitedProduct)
                            <div class="col-lg-3 col-xl-2 col-sm-6 col-md-4">
                                <x-product :productInfo="$mostVisitedProduct"></x-product>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>
    </section>



@endsection

@push('model')
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Product Review</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('customer.review') }}" method="post">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $productInfo->product_id }}">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <div class="input_groups">
                                    <label for="rating">Product Rating</label>
                                    <select class="form-control custom-input" name="rating" id="rating">
                                        <option value="" selected disabled>--Select Rating--</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label for="review">Product Review</label>
                                <textarea name="review" id="review" class="form-control custom-input"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush


@push('css')
    <style>
        .details ul {
            margin-left: 20px;
        }
    </style>
@endpush
@push('schema')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "{{ $productInfo->product_name }}",
        "description": "{{ $productInfo->meta_description }}",
        "url": "{{ url()->current() }}",
        "sku": "{{ $productInfo->sku }}",
        "image": "{{ $productInfo->thumbnail }}",
        "brand": {
            "@type": "Brand",
            "name": "{{ $productInfo->brand_name }}"
        },
        "offers": {
            "@type": "Offer",
            "price": "{{ productCurrentPrice($productInfo) }}",
            "priceCurrency": "BDT",
            "availability": "{{ ($productInfo->current_quantity>0)?'InStock':'OutOfStock' }}"
        }
    }
</script>
@endpush

@push('js')
    <script>
        // Initialize xzoom with smaller preview
        $(document).ready(function() {
            var initXZoom = function() {
                $(".xzoom").xzoom({
                    tint: '#f8f9fa',
                    tintOpacity: 0.7,
                    Xoffset: 15,
                    Yoffset: 0,
                    position: 'right',
                    defaultScale: 0.5,
                    adaptive: true,
                    zoomWidth: 400, // Smaller zoom box width
                    zoomHeight: 400, // Smaller zoom box height
                    title: false,
                    bgOpacity: 0.9,
                    smoothZoomMove: 3,

                });
            };

            // Check if image is already loaded
            if ($(".xzoom")[0].complete) {
                initXZoom();
            } else {
                $(".xzoom").on('load', initXZoom);
            }

            // Thumbnail click handler
            $('.xzoom-gallery').on('click', function(e) {
                e.preventDefault();
                var $this = $(this);
                var $xzoom = $('.xzoom');

                // Update main image sources
                $xzoom.attr('src', $this.attr('src'));
                $xzoom.attr('xoriginal', $this.data('original') || $this.parent().attr('href'));

                // Refresh xzoom
                $xzoom.trigger('xzoom.destroy');
                initXZoom();
            });
        });
    </script>


    <script>
        const helpSlider = document.getElementById('helpSlider');
        const toggleTab = document.getElementById('helpSliderToggle');
        const helpBtn = document.getElementById('helpButton');

        helpBtn.addEventListener('click', () => {
            helpSlider.classList.add('open');
            helpBtn.style.display = 'none';
        });

        toggleTab.addEventListener('click', () => {
            helpSlider.classList.remove('open');
            helpBtn.style.display = 'block';
        });
    </script>
@endpush
