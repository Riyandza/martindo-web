<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $data['transaction']->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .store-name {
            font-size: 18px;
            font-weight: bold;
        }
        .receipt-details, .customer-info {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .total-section {
            margin-top: 15px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .total-row {
            margin: 8px 0;
            display: table;
            width: 100%;
        }
        .total-row span {
            display: table-cell;
        }
        .total-row span:last-child {
            text-align: right;
        }
        .total-row.discount span:last-child {
            color: #22c55e; /* green color for discount */
        }
        .total-row.total {
            font-size: 14px;
            font-weight: bold;
            margin: 12px 0;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            padding: 8px 0;
        }
    </style>
</head>
<body>
    <div class="receipt-header">
        <div class="store-name">{{ config('app.name') }}</div>
        <div>Receipt #{{ $data['transaction']->id }}</div>
        <div>{{ $data['transaction_date'] }}</div>
    </div>

    <div class="receipt-details">
        <div>Cashier: {{ $data['cashier_name'] }}</div>
        @if($data['transaction']->point_used > 0)
            <div>Points Used: {{ number_format($data['transaction']->point_used, 0, ',', '.') }}</div>
        @endif
    </div>

    @if($data['customer_info'])
    <div class="customer-info">
        <div class="bold">Customer Information:</div>
        <div>Name: {{ $data['customer_info']['name'] }}</div>
        <div>Phone: {{ $data['customer_info']['phone'] }}</div>
        <div>Points Earned: {{ $data['customer_info']['points'] }}</div>
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['details'] as $detail)
            <tr>
                <td>{{ $detail['product_name'] }}</td>
                <td>Rp {{ number_format($detail['price'], 0, ',', '.') }}</td>
                <td>{{ $detail['amount'] }}</td>
                <td>Rp {{ number_format($detail['sub_total'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($data['total'] + ($data['transaction']->point_used ?? 0), 0, ',', '.') }}</span>
        </div>
        
        @if(isset($data['transaction']->point_used) && $data['transaction']->point_used > 0)
        <div class="total-row discount">
            <span>Points Discount:</span>
            <span>- Rp {{ number_format($data['transaction']->point_used, 0, ',', '.') }}</span>
        </div>
        @endif
        
        <div class="total-row total">
            <span>Total:</span>
            <span>Rp {{ number_format($data['total'], 0, ',', '.') }}</span>
        </div>
        
        <div class="total-row">
            <span>Paid Amount:</span>
            <span>Rp {{ number_format($data['paid_amount'], 0, ',', '.') }}</span>
        </div>
        
        <div class="total-row">
            <span>Change:</span>
            <span>Rp {{ number_format($data['change'], 0, ',', '.') }}</span>
        </div>
    </div>
</body>
</html>