@extends('layouts.admin')

@section('header', 'Transaction Detail')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.transactions.index') }}" class="text-indigo-600 hover:text-indigo-800">
        ← Back to Transactions
    </a>
</div>

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Transaction Details -->
            <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Transaction Details</h2>
                <p><span class="font-medium">Transaction ID:</span> #{{ $data['transaction']->id ?? '-' }}</p>
                <p><span class="font-medium">Date:</span> {{ $data['transaction_date'] }}</p>
                <p><span class="font-medium">Cashier:</span> {{ $data['cashier_name'] }}</p>
                @if($data['transaction']->point_used > 0)
                    <p><span class="font-medium">Points Used:</span> {{ number_format($data['transaction']->point_used, 0, ',', '.') }}</p>
                @endif
            </div>

            <!-- Customer Information -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Customer Information</h2>
                @if($data['customer_info'])
                    <p><span class="font-medium">Name:</span> {{ $data['customer_info']['name'] }}</p>
                    <p><span class="font-medium">Phone:</span> {{ $data['customer_info']['phone'] }}</p>
                    <p><span class="font-medium">Points Earned:</span> {{ $data['customer_info']['points'] }}</p>
                @else
                    <p class="text-gray-600">Non-Member Transaction</p>
                @endif
            </div>
        </div>

        <!-- Items -->
        <div class="mb-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Items</h2>
            <div class="bg-gray-50 rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(isset($data['details']) && count($data['details']) > 0)
                            @foreach($data['details'] as $detail)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $detail['product_name'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        Rp {{ number_format($detail['price'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $detail['amount'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        Rp {{ number_format($detail['sub_total'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                    No items found
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="bg-gray-50 rounded-lg p-4">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Payment Details</h2>
            <div class="space-y-2">
                <p class="flex justify-between">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($data['total'] + ($data['transaction']->point_used ?? 0), 0, ',', '.') }}</span>
                </p>
                @if(isset($data['transaction']->point_used) && $data['transaction']->point_used > 0)
                    <p class="flex justify-between text-green-600">
                        <span>Points Discount:</span>
                        <span>- Rp {{ number_format($data['transaction']->point_used, 0, ',', '.') }}</span>
                    </p>
                @endif
                <p class="flex justify-between font-bold text-lg border-t border-b py-2 my-2">
                    <span>Total:</span>
                    <span>Rp {{ number_format($data['total'], 0, ',', '.') }}</span>
                </p>
                <p class="flex justify-between">
                    <span>Paid Amount:</span>
                    <span>Rp {{ number_format($data['paid_amount'], 0, ',', '.') }}</span>
                </p>
                <p class="flex justify-between">
                    <span>Change:</span>
                    <span>Rp {{ number_format($data['change'], 0, ',', '.') }}</span>
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex justify-end space-x-4">
            <a href="{{ route('admin.transactions.index') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                Back
            </a>
            <a href="{{ route('admin.transactions.print', $data['transaction']->id) }}" 
               target="_blank"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                Print Receipt
            </a>
        </div>
    </div>
</div>
@endsection