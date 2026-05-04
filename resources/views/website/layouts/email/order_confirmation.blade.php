<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .wrapper {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #065c06;
            color: #fff;
            padding: 25px 0;
            text-align: center;
        }

        .header h2 {
            font-size: 25px;
            font-weight: 600;
            margin: 0;
        }

        .order-details {
            padding: 20px;
        }

        .order-info {
            margin-bottom: 15px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f9f9f9;
        }

        .order-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        .order-info strong {
            font-weight: bold;
        }

        .item-list {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .item-list th,
        .item-list td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }

        .item-list th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .total {
            text-align: right;
            padding: 10px;
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            padding: 20px 0;
            background-color: #f2f2f2;
            border-top: 1px solid #ddd;
        }

        .footer a {
            color: #065c06;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="header">
            <h2>Your Order Has Been Confirmed!</h2>
        </div>
        <div class="order-details">
            <div class="order-info">
                <p><strong>Order Number:</strong> {{ $orderInfo->order_no ?? 'N/A' }}</p>
                <p><strong>Order Date:</strong> {{ $orderInfo->order_date ?? 'N/A' }}</p>
                <p><strong>Name:</strong> {{ $orderInfo->customerInfo?->name ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $orderInfo->deliveryAddress?->phone ?? 'N/A' }}</p>
                <p><strong>Delivery Address:</strong> {{ $orderInfo->deliveryAddress?->address ?? 'N/A' }}</p>
            </div>

            <h3>Order Summary</h3>
            <table class="item-list">
                <thead>
                    <tr>
                        <th>Sl/No</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orderInfo->orderItems as $key => $orderItem)
                    <tr>
                        <td>{{ ++$key }}</td>
                        <td>{{ $orderItem->product_name ?? 'N/A' }}</td>
                        <td>{{ $orderItem->quantity ?? '0' }}</td>
                        <td>{{ priceFormat($orderItem->sell_price ?? '0.00') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="total"><strong>Sub Total:</strong></td>
                        <td class="total">{{ priceFormat($orderInfo->product_price ?? '0.00') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="total"><strong>Discount:</strong></td>
                        <td class="total">{{ priceFormat($orderInfo->invoice_discount ?? '0.00') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="total"><strong>Shipping:</strong></td>
                        <td class="total">{{ priceFormat($orderInfo->delivery_charge ?? '0.00') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="total"><strong>Grand Total:</strong></td>
                        <td class="total">{{ priceFormat($orderInfo->total_amount ?? '0.00') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="footer">
            <p>Thank you for shopping with <a href="https://tools.com.bd/">Tools Bangladesh</a></p>
        </div>
    </div>
</body>

</html>
