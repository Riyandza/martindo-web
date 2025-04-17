<div class="product-card border rounded-lg overflow-hidden"
     data-id="{{ $product->id }}"
     data-stock="{{ $product->stock }}"
     data-price="{{ $product->price }}">
    <div class="aspect-w-1 aspect-h-1">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 class="object-cover w-full h-full">
        @else
            <div class="bg-gray-100 w-full h-full flex items-center justify-center">
                <svg class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="font-medium text-gray-900">{{ $product->name }}</h3>
        <p class="text-gray-500 text-sm">Stock: {{ $product->stock }}</p>
        <p class="text-indigo-600 font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

        <div class="mt-4 flex items-center justify-between space-x-2">
            <div class="flex items-center border rounded-lg">
                <button type="button"
                        class="px-3 py-1 text-gray-600 hover:bg-gray-100"
                        onclick="updateQuantity({{ $product->id }}, -1)">-</button>
                <span id="qty-{{ $product->id }}"
                      class="px-3 py-1 border-x">0</span>
                <button type="button"
                        class="px-3 py-1 text-gray-600 hover:bg-gray-100"
                        onclick="updateQuantity({{ $product->id }}, 1)">+</button>
            </div>
            <button type="button"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700"
                    onclick="addToCart({{ $product->id }})">
                Add
            </button>
        </div>
    </div>
</div>
