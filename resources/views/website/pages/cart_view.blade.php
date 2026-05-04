@extends('website.layouts.master')
@section('title', 'Shopping-Cart')
@section('description', 'Shopping-Cart')
@section('content')

    <style>
        .quantity {
            gap: 5px;
        }

        .quantity_btn {
            padding: 4px 10px;
            height: 32px;
            border: 1px solid #ccc;
            background: #fff;
            border-radius: 4px;
            font-size: 14px;
        }

        .quantity input {
            width: 40px;
            height: 32px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin: 0 5px;
        }

        @media (max-width: 767px) {
            .table {
                font-size: 12px;
            }

            .quantity_btn,
            .quantity input {
                height: 28px;
                font-size: 12px;
            }

            .table td,
            .table th {
                padding: 6px;
            }
        }
    </style>

    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;">Enjoy Shopping</h1>
            </div>
        </div>
    </div>

    <!-- cart page start -->
    <section class="cart_page py-5">
        <div class="container">
            <div class="row">
                <!-- Left: Cart Products -->
                <h3 class="mb-4">Your Cart</h3>
                <div class="col-lg-8">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Products</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="cart-body">
                                @foreach ($cartInfos['items'] as $key => $cartInfo)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($cartInfo['thumbnail'] ?? '/default.jpg') }}"
                                                    alt="{{ $cartInfo['name'] }}" width="70" height="50"
                                                    class="me-2 rounded">
                                                <div style="font-size: 12px;">
                                                    <a href="{{ route('dynamicUrl', ['slug' => $cartInfo['slug'] ?? 'not-found']) }}"
                                                        class="text-dark">{{ $cartInfo['name'] }}</a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center quantity">
                                                <button class="quantity_btn"
                                                    onclick="reductQuantity({{ $cartInfo['stock_id'] }})">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                                <input type="text" value="{{ $cartInfo['quantity'] }}" readonly>
                                                <button class="quantity_btn"
                                                    onclick="increaseQuantity({{ $cartInfo['stock_id'] }})">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="text-center">৳ {{ $cartInfo['unit_price'] ?? 0 }}</td>
                                        <td class="text-center">৳ {{ $cartInfo['net_price'] ?? 0 }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-danger"
                                                onclick="removeProduct({{ $cartInfo['stock_id'] }})">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-center">
                        <a href="{{route('home')}}" class="btn fw-bold py-2"
                            style="width: 250px; background-color:#474747; color:#fff">
                            <i class="fa fa-arrow-left me-1"></i> CONTINUE SHOPPING
                        </a>
                    </div>


                </div>

                <!-- Right: Totals and Estimate -->
                <div class="col-lg-4">

                    <div class="border p-3 mb-4 rounded">
                        <h5 class="border-bottom pb-2">Item Totals</h5>
                        <div class="d-flex justify-content-between">
                            <span>Product Total</span>
                            <strong id="cart-total-price">৳ {{ $cartInfos['totalPrice'] ?? 0.0 }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <span>Discount</span>
                            <strong id="cart-discount">৳ {{ $cartInfos['discount'] ?? 0.0 }}</strong>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-2">
                            <span>Total</span>
                            <strong id="cart-grand-total">৳ {{ $cartInfos['totalPrice'] ?? 0.0 }}</strong>
                        </div>
                    </div>
                    @if (($cartInfos['totalItem'] ?? 0) > 0)
                        <a href="{{ auth('customer')->check() ? route('customer.checkoutPage') : route('checkout.login') }}"
                            class="btn btn-dark w-100 fw-bold py-2" style="background-color:#474747; color:#fff">
                            <i class="fa fa-lock me-1"></i> PROCEED TO CHECKOUT
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- cart page end -->
@endsection

@push('js')
    <script>
        function reloadCart(view) {
            $('#cart-body').html(view);
            window.location.reload();
            loadCartInfo();
        }

        function increaseQuantity(stockId) {
            $.ajax({
                url: "{{ route('ajax.increaseProductQuantity') }}",
                type: 'GET',
                data: {
                    stockId
                },
                success: function(res) {
                    $('#cart-body').replaceWith(res.html);
                },
                error: function(err) {
                    console.log('Error:', err);
                }
            });
        }

        function reductQuantity(stockId) {
            $.ajax({
                url: "{{ route('ajax.reductProductQuantity') }}",
                type: 'GET',
                data: {
                    stockId
                },
                success: function(res) {
                    $('#cart-body').replaceWith(res.html);
                },
                error: function(err) {
                    console.log('Error:', err);
                }
            });
        }
        // Remove product from cart
        function removeProduct(stockId) {
            if (!confirm('Are you sure you want to remove this item?')) return;

            $.ajax({
                url: "{{ route('ajax.removeItem') }}",
                method: "GET",
                data: {
                    stockId
                },
                success: function(view) {
                    reloadCart(view);
                },
                error: function(err) {
                    console.error('Remove Error:', err);
                }
            });
        }
        // Load cart info
        function loadCartInfo() {
            $.ajax({
                url: "{{ route('ajax.cartInfo') }}",
                method: "GET",
                success: function(response) {
                    $('#cart-totals').html(response);
                },
                error: function(err) {
                    console.error('Cart Info Error:', err);
                }
            });
        }
    </script>
@endpush
