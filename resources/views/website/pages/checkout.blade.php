@extends('website.layouts.master')
@section('title', ' Checkout')
@section('description', 'Checkout')
@section('content')

    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;">Checkout</h1>
            </div>
        </div>
    </div>

    <!-- about checkout start -->
    <section class="checkout_latest_page">
        <div class="checkout_title_bg">
            <div class="container">
                <h3 class="checkout_title py-3">Checkout</h3>
            </div>
        </div>
        <div class="container">
            <form action="{{ route('customer.checkout') }}" method="POST" id="checkout-form">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <div class="checkout_latest_form">
                            <div class="row">
                                <div id="delivery_address_info">
                                    <div class="col-lg-12">
                                        <div class="input_groups">
                                            <label>Name </label>
                                            <input type="hidden" name="address_id" id="address_id">
                                            <input type="text" id="name">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input_groups">
                                            <label>Phone Number </label>
                                            <input type="text" id="phone">
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input_groups">
                                            <label>Delivery Area </label>
                                            <input type="hidden" name="union_id" id="union_id">
                                            <input type="text" id="area">
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="input_groups">
                                            <label>Address </label>
                                            <textarea rows="3" id="address"></textarea>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Note </label>
                                        <textarea rows="6" name="order_note"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <button type="button" class="add_delivery_address" data-bs-toggle="modal"
                                        data-bs-target="#addressModal"><i class="fas fa-plus"></i><span
                                            id="add_delivery_address"> Add Another Address</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="billing_address">
                            <h3 class="checkout_title">Bill Info</h3>
                            <div class="bill_information mt-4">
                                <table class="table table-borderless">
                                    <tbody>

                                        <tr>
                                            <td>Product Price</td>
                                            <td>:</td>
                                            <td class="text-right" id="product_price">
                                                {{ $cartInfos['totalPrice'] ?? 0.0 }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Product Discount</td>
                                            <td>:</td>
                                            <td class="text-right" id="product_discount">
                                                {{ $cartInfos['totalDiscount'] ?? 0.0 }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Voucher Code</td>
                                            <td>:</td>
                                            <td>
                                                <input type="text" placeholder="Type Voucher Code If Any"
                                                    value="{{ session()->has('voucher_code') ? session()->get('voucher_code') : '' }}"
                                                    name="voucher_code" id="voucher_code" oninput="checkVouhcerCode()">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Voucher Discount</td>
                                            <td>:</td>
                                            <td class="text-right" id="voucher_discount">
                                                {{ session()->has('voucher_discount') ? session()->get('voucher_discount') : 0.0 }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Delivery Charge</td>
                                            <td>:</td>
                                            <td class="text-right" id="delivery_charge">
                                                0.00
                                            </td>
                                        </tr>

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td>
                                                <h4><b>Grand Total</b></h4>
                                            </td>
                                            <td>:</td>
                                            <td class="text-right" id="grand_total">
                                                {{ ($cartInfos['totalPrice'] ?? 0) - ($cartInfos['totalDiscount'] ?? 0) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="payment_option">
                                    <h3 class="title">Choose your payment option</h3>
                                    {{-- <div class="form-check">
                                        <input class="form-check-input shadow-none" type="radio" name="payment_method"
                                            id="exampleRadios1" value="option1" >
                                        <label class="form-check-label" for="exampleRadios1">
                                            <img src="{{ asset('frontend/images/payment1.png') }}" alt="payment1"
                                                width="90">
                                        </label>
                                    </div> --}}
                                    <div class="form-check">
                                        <input class="form-check-input shadow-none" type="radio" name="payment_method"
                                            id="exampleRadios2" value="cash_on_delivery" checked>
                                        <label class="form-check-label" for="exampleRadios2">
                                            Cash on delivery
                                        </label>
                                    </div>

                                </div>
                            </div>
                            <div class="submit_checkout_btn text-center mt-5">
                                <button type="submit" id="checkout-btn">Confirm Order</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>


    <!-- Modal -->
    <div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addressModalLabel">Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="addresses">
                        {{-- <div id="addresses"> --}}
                        {{-- <div class="col-md-4">
                            <form>
                                <!-- Name Field -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name:</label>
                                    <input type="text" class="form-control" value="">
                                </div>

                                <!-- Phone Field -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone:</label>
                                    <input type="text" class="form-control" >
                                </div>

                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Delivery Area </label>
                                        <input type="text" >
                                    </div>
                                </div>

                                <!-- Address Field -->
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address:</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your address"></textarea>
                                </div>


                                <!-- Submit Button -->

                            </form>
                        </div> --}}
                        {{-- </div> --}}
                        <div class="col-md-6">
                            <form class="card card-body" id="new-address-form"
                                action="{{ route('customer.storeNewAddress') }}" method="post">
                                @csrf
                                <!-- Name Field -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name:</label>
                                    <input type="text" class="form-control" name="name"
                                        placeholder="Enter your name">
                                </div>

                                <!-- Phone Field -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone:</label>
                                    <input type="text" class="form-control" name="phone"
                                        placeholder="Enter your phone number">
                                </div>
                                <!-- Phone Field -->
                                <div class="mb-3">
                                    <label for="delivery_area" class="form-label">Delivery Area:</label>
                                    <input class="form-control" list="delivery_areas" id="delivery_area" name="union_id"
                                        oninput="loadDeliveryAreas()">

                                    <datalist id="delivery_areas">
                                    </datalist>
                                </div>



                                <!-- Address Field -->
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address:</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your address"></textarea>
                                </div>



                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-warning" id="add-new-adddress-btn">Add New
                                    Address</a>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                </div>
            </div>
        </div>
    </div>

    <!-- about checkout end -->

@endsection

@push('js')
    <script>
        var addressInfo = @json($lastDeliveryAddress ?? null);
        var addresses = @json($latestAddresses ?? []);
        $(document).ready(function() {
            calculatGrandTotal();
            loadAddressInfo(addressInfo);
            addresses.forEach(address => {
                appendAddress(address);
            });


            $(document).on('submit', 'form#new-address-form', function(e) {
                // alert("okay");
                e.preventDefault();
                $('span.textdanger').text('');
                var url = $(this).attr('action');
                var method = $(this).attr('method');
                var formData = new FormData($(this)[0]);
                // formData.append("_token","{{ csrf_token() }}");
                // console.dir(formData);
                document.getElementById("add-new-adddress-btn").disabled = true;
                setTimeout(function() {
                    document.getElementById("add-new-adddress-btn").disabled = false;
                }, 1500);
                $.ajax({
                    type: method,
                    url: url,
                    data: formData,
                    async: false,
                    processData: false,
                    contentType: false,
                    success: function(responseData) {
                        if (responseData.status == true) {
                            loadAddressInfo(responseData.data);
                            successMessage(responseData.message);
                            if (responseData.redirectUrl)
                                setTimeout(function() {
                                    document.location.href = responseData.redirectUrl;
                                }, 1500);
                            // loadAddressInfo(responseData.data);
                        } else if (responseData.status == false) {
                            if (responseData.errorMessage)
                                errorMessage(responseData.errorMessage);
                            if (responseData.warningMessage)
                                warningMessage(responseData.warningMessage)
                            if (responseData.redirectUrl)
                                setTimeout(function() {
                                    document.location.href = responseData.redirectUrl;
                                }, 1500)

                        }

                        $("#addressModal .btn-close").click();
                    },
                    error: function(response) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            // $(document).find('[name='+field_name+'] span').remove();
                            // $(document).find('[name='+field_name+']').after('<span class="text-danger">' +error+ '</span>');
                            errorMessage(error);
                        })
                    }
                });
            });



            $(document).on('submit', 'form#checkout-form', function(e) {
                // alert("okay");
                e.preventDefault();
                $('span.textdanger').text('');
                var url = $(this).attr('action');
                var method = $(this).attr('method');
                var formData = new FormData($(this)[0]);

                document.getElementById("checkout-btn").disabled = true;
                setTimeout(function() {
                    document.getElementById("checkout-btn").disabled = false;
                }, 1500);
                $.ajax({
                    type: method,
                    url: url,
                    data: formData,
                    async: false,
                    processData: false,
                    contentType: false,
                    success: function(responseData) {
                        if (responseData.status == true) {
                            successMessage(responseData.message);
                            if (responseData.redirectUrl)
                                setTimeout(function() {
                                    document.location.href = responseData
                                        .redirectUrl;
                                }, 1500);

                        } else if (responseData.status == false) {
                            if (responseData.errorMessage)
                                errorMessage(responseData.errorMessage);
                            if (responseData.warningMessage)
                                warningMessage(responseData.warningMessage)
                            if (responseData.redirectUrl)
                                setTimeout(function() {
                                    document.location.href = responseData
                                        .redirectUrl;
                                }, 1500)

                        }
                    },
                    error: function(response) {
                        $.each(response.responseJSON.errors, function(field_name,
                            error) {
                            errorMessage(error);
                        })
                    }
                });



            });

        });

        function loadAddressInfo(addressInfo) {
            if (addressInfo != null) {
                // console.dir(addressInfo);
                $("#delivery_address_info").show();
                $("#address_id").val(addressInfo.id);
                $("#union_id").val(addressInfo.union_id);
                $("#name").val(addressInfo.name);
                $("#name").val(addressInfo.name);
                $("#phone").val(addressInfo.phone);
                $("#area").val(addressInfo.union_name + ',' + addressInfo.thana_name + ',' +
                    addressInfo.district_name +
                    ',' + addressInfo.division_name);
                $("#address").val(addressInfo.address);
                $("#delivery_charge").text(addressInfo.delivery_charge);
                $("#add_delivery_address").text("Add New Addrees");
            } else {
                $("#delivery_address_info").hide();
                $("#add_delivery_address").text("Add Addrees");
                $("#delivery_charge").text(200);
            }

            calculatGrandTotal();
        }

        function appendAddress(address) {
            // console.dir(address);
            $html = ` <div class="col-md-6">
                            <form class="card card-body">
                                <!-- Name Field -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name:</label>
                                    <input type="text" class="form-control" value="` + address.name + `">
                                </div>

                                <!-- Phone Field -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone:</label>
                                    <input type="text" class="form-control" value="` + address.phone + `">
                                </div>

                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Delivery Area </label>
                                        <input type="text" class="form-control" value="` + address.union_name + `,` +
                address.thana_name + `,` + address.district_name + `,` + address.division_name +
                `">
                                    </div>
                                </div>

                                <!-- Address Field -->
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address:</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your address">` +
                address.address + `</textarea>
                                </div>


                                <!-- Submit Button -->

                                <a href="javascript:void(0)" class="btn btn-info" onclick="useAddressInfo(` +
                address.id + `)">Use this address</a>

                            </form>
                        </div>`;
            $("#addresses").append($html);
        }

        function loadDeliveryAreas() {
            var intputText = $("#delivery_area").val();
            var areas = $("#delivery_areas").html("");

            if (intputText.length > 2) {
                $.ajax({
                    url: "{{ route('ajax.loadDeliveryAreas') }}",
                    type: 'GET',
                    data: {
                        name: intputText,
                    },
                    success: function(datas) {
                        datas.forEach(dataInfo => {
                            areas += `<option value="` + dataInfo.union_id +
                                `">` + dataInfo
                                .union_name + `,` + dataInfo.thana_name + `,` +
                                dataInfo.district_name +
                                `,` + dataInfo.division_name + `</option>`;
                        });
                        $("#delivery_areas").html(areas);
                    },
                    error: function(err) {
                        console.log('Error:', err);
                    }
                });
            }
        }

        function useAddressInfo(addressId) {
            addresses.forEach(address => {
                if (addressId == address.id) {
                    loadAddressInfo(address);
                    $("#addressModal .btn-close").click();
                }
            });
        }

        function checkVouhcerCode() {
            let voucher_code = $("#voucher_code").val();
            if (voucher_code.length > 3) {
                //load voucher discount

                $.ajax({
                    url: "{{ route('customer.checkVouhcerCode') }}",
                    type: 'GET',
                    data: {
                        voucher_code: voucher_code,
                    },
                    success: function(data) {
                        $("voucher_discount").text(data.voucher_discount);
                        calculatGrandTotal();
                    },
                    error: function(err) {
                        console.log('Error:', err);
                    }
                });
            }
        }

        function calculatGrandTotal() {

            let productPrice = parseFloat($("#product_price").text()) ?? 0;
            let productDiscount = parseFloat($("#product_discount").text()) ?? 0;
            let voucherDiscount = parseFloat($("#voucher_discount").text()) ?? 0;
            let deliveryCharge = parseFloat($("#delivery_charge").text()) ?? 0;


            let grandTotal = productPrice - productDiscount - voucherDiscount + deliveryCharge;


            $("#grand_total").text(grandTotal.toFixed(2));
        }
    </script>
@endpush
