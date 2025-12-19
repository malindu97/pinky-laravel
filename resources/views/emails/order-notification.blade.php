<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #a34b56;
        }
        .header h1 {
            color: #a34b56;
            margin: 0;
            font-size: 28px;
        }
        .alert-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 5px;
        }
        .alert-box strong {
            color: #856404;
        }
        .order-info {
            background-color: #f9e6eb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .order-info h2 {
            color: #a34b56;
            margin-top: 0;
            font-size: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        .items-table th {
            background-color: #a34b56;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        .items-table tr:last-child td {
            border-bottom: none;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            background-color: #f9e6eb;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
        }
        .total-row.grand-total {
            font-size: 20px;
            font-weight: bold;
            color: #a34b56;
            border-top: 2px solid #a34b56;
            padding-top: 15px;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            color: #777;
            font-size: 14px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-paid {
            background-color: #28a745;
            color: white;
        }
        .status-pending {
            background-color: #ffc107;
            color: #333;
        }
        .status-failed {
            background-color: #dc3545;
            color: white;
        }
        .action-button {
            display: inline-block;
            background-color: #a34b56;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Order Received</h1>
            <p style="color: #777; margin: 5px 0;">A new order has been placed on Pinky E-Commerce</p>
        </div>

        <div class="alert-box">
            <strong>Action Required:</strong> Please review and process this order as soon as possible.
        </div>

        <div class="order-info">
            <h2>Order Details</h2>
            <div class="info-row">
                <span class="info-label">Order ID:</span>
                <span class="info-value">#{{ $order->order_id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Order Date:</span>
                <span class="info-value">{{ $order->order_date ? $order->order_date->format('F d, Y h:i A') : 'N/A' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Customer Name:</span>
                <span class="info-value">{{ $order->username }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Contact:</span>
                <span class="info-value">{{ $order->contact }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Delivery Address:</span>
                <span class="info-value">{{ $order->address }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Payment Method:</span>
                <span class="info-value">{{ $order->payment_method }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Payment Status:</span>
                <span class="info-value">
                    <span class="status-badge status-{{ $order->payment_status }}">
                        {{ ucfirst($order->payment_status ?? 'pending') }}
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Order Status:</span>
                <span class="info-value">{{ $order->status }}</span>
            </div>
        </div>

        <h3 style="color: #a34b56; margin-top: 30px;">Order Items</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product->product_title ?? 'N/A' }}</strong>
                    </td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">Rs. {{ number_format($item->price, 2) }}</td>
                    <td class="text-right">Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row grand-total">
                <span>Total Amount:</span>
                <span>Rs. {{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ url('/admin/orders/' . $order->order_id) }}" class="action-button">View Order Details</a>
        </div>

        <div class="footer">
            <p>This is an automated notification from Pinky E-Commerce system.</p>
            <p style="margin-top: 10px;">© {{ date('Y') }} Pinky E-Commerce. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
