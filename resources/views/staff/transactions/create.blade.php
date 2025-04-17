@extends('layouts.staff')

@section('header', 'New Transaction')

@section('content')
<div class="grid grid-cols-12 gap-6">
    <!-- Products Section -->
    <div class="col-span-8">
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Search -->
            <div class="mb-6">
                <input type="text" id="searchProduct" placeholder="Search products..."
                       class="w-full rounded-lg border-gray-300">
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="productsGrid">
                @foreach($products as $product)
                    <!-- Product Card -->
                    @include('staff.transactions.partials.product-card')
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Cart Section -->
    <div class="col-span-4">
        <div class="bg-white rounded-lg shadow p-6">
            <!-- Cart Header -->
            @include('staff.transactions.partials.cart-header')

            <!-- Cart Items -->
            <div id="cartItems" class="space-y-4 mb-6"></div>

            <!-- Member Section -->
            @include('staff.transactions.partials.member-section')

            <!-- Payment Section -->
            @include('staff.transactions.partials.payment-section')
        </div>
    </div>
</div>

@push('scripts')
    @include('staff.transactions.partials.transaction-scripts')
@endpush
@endsection
