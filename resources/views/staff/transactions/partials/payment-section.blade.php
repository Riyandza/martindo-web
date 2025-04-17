<div class="border-t pt-4">
    <div class="flex justify-between mb-2">
        <span class="font-medium">Subtotal:</span>
        <span id="subtotal" class="font-medium">Rp 0</span>
    </div>

    <div class="flex justify-between mb-4">
        <span class="font-medium">Points Discount:</span>
        <span id="pointsDiscount" class="font-medium">Rp 0</span>
    </div>

    <div class="flex justify-between mb-4">
        <span class="font-medium">Total:</span>
        <span id="total" class="font-medium">Rp 0</span>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Payment Amount</label>
        <input type="number"
               id="paymentAmount"
               class="w-full rounded-lg border-gray-300"
               onchange="calculateChange(this.value)">
        <p id="changeAmount" class="text-sm text-gray-600 mt-1">Change: Rp 0</p>
    </div>

    <button type="button"
            id="checkoutBtn"
            onclick="processCheckout()"
            class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 disabled:opacity-50"
            disabled>
        Complete Transaction
    </button>
</div>
