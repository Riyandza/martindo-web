<script>
let cart = {};
let currentMember = null;
const formatter = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
});

// Handle search products
document.getElementById('searchProduct').addEventListener('input', debounce(function(e) {
    const searchTerm = e.target.value;
    fetch(`{{ route('staff.transactions.search') }}?q=${searchTerm}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateProductsGrid(data.products);
        }
    });
}, 300));

// Update quantity
function updateQuantity(productId, change) {
    const qtyElement = document.getElementById(`qty-${productId}`);
    const productCard = document.querySelector(`.product-card[data-id="${productId}"]`);
    const maxStock = parseInt(productCard.dataset.stock);

    let currentQty = parseInt(qtyElement.textContent);
    let newQty = currentQty + change;

    if (newQty < 0) newQty = 0;
    if (newQty > maxStock) {
        showAlert('Insufficient stock!', 'error');
        return;
    }

    qtyElement.textContent = newQty;
}

// Add to cart
function addToCart(productId) {
    const qty = parseInt(document.getElementById(`qty-${productId}`).textContent);
    if (qty <= 0) return;

    const productCard = document.querySelector(`.product-card[data-id="${productId}"]`);
    const price = parseInt(productCard.dataset.price);
    const name = productCard.querySelector('h3').textContent;

    cart[productId] = {
        id: productId,
        name: name,
        price: price,
        quantity: qty // Use quantity consistently
    };

    updateCartDisplay();
    document.getElementById(`qty-${productId}`).textContent = '0';
    showAlert('Product added to cart!', 'success');
}

// Update cart display
function updateCartDisplay() {
    const cartContainer = document.getElementById('cartItems');
    let html = '';
    let subtotal = 0;

    Object.values(cart).forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;

        html += `
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h4 class="font-medium">${item.name}</h4>
                    <p class="text-sm text-gray-500">
                        ${formatter.format(item.price)} × ${item.quantity}
                    </p>
                </div>
                <div class="text-right">
                    <p class="font-medium">${formatter.format(itemTotal)}</p>
                    <button onclick="removeFromCart(${item.id})"
                            class="text-red-600 text-sm hover:text-red-700">
                        Remove
                    </button>
                </div>
            </div>
        `;
    });

    cartContainer.innerHTML = html;
    document.getElementById('subtotal').textContent = formatter.format(subtotal);
    calculateTotal(); // Changed from updateTotal() to calculateTotal()

    // Enable/disable checkout button
    document.getElementById('checkoutBtn').disabled = Object.keys(cart).length === 0;
}

// Handle member type change
document.getElementById('memberType').addEventListener('change', function(e) {
    const memberFields = document.getElementById('memberFields');
    const newMemberForm = document.getElementById('newMemberForm');
    const pointsSection = document.getElementById('pointsSection');
    const memberPointsInfo = document.getElementById('memberPointsInfo');

    // Reset form fields
    document.getElementById('memberPhone').value = '';
    document.getElementById('memberName').value = '';
    currentMember = null;

    switch(e.target.value) {
        case 'non-member':
            memberFields.classList.add('hidden');
            newMemberForm.classList.add('hidden');
            pointsSection.classList.add('hidden');
            memberPointsInfo.classList.add('hidden');
            break;
        case 'member':
            memberFields.classList.remove('hidden');
            newMemberForm.classList.add('hidden');
            // Points section will be shown only after member verification
            pointsSection.classList.add('hidden');
            memberPointsInfo.classList.add('hidden');
            break;
        case 'new-member':
            memberFields.classList.remove('hidden');
            newMemberForm.classList.remove('hidden');
            // New members shouldn't see points section
            pointsSection.classList.add('hidden');
            memberPointsInfo.classList.add('hidden');
            break;
    }
});

// Handle member type change
document.getElementById('memberType').addEventListener('change', async function(e) {
    const memberFields = document.getElementById('memberFields');
    const newMemberField = document.getElementById('newMemberField');
    const pointsSection = document.getElementById('pointsSection');
    const memberPointsInfo = document.getElementById('memberPointsInfo');

    memberFields.classList.toggle('hidden', e.target.value === 'non-member');
    newMemberField.classList.toggle('hidden', e.target.value !== 'new-member');

    // Reset points display
    pointsSection.classList.add('hidden');
    memberPointsInfo.classList.add('hidden');
    document.getElementById('pointsAmount').textContent = '0';

    // Clear member info if switching to non-member
    if (e.target.value === 'non-member') {
        currentMember = null;
    }
});

// Handle phone number input for existing members
document.getElementById('memberPhone').addEventListener('blur', async function(e) {
    if (document.getElementById('memberType').value === 'member') {
        const phone = e.target.value;
        if (!phone) return;

        try {
            // Gunakan URLSearchParams untuk membuat query string
            const params = new URLSearchParams({ phone: phone });
            const response = await fetch(`{{ route('staff.transactions.member.check') }}?${params}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }

            const data = await response.json();

            if (data.success) {
                if (data.customer) {
                    currentMember = data.customer;
                    document.getElementById('memberPoints').textContent = data.customer.poin;
                    document.getElementById('memberPointsInfo').classList.remove('hidden');
                    document.getElementById('pointsSection').classList.toggle('hidden', !data.customer.poin);
                    
                    showAlert(`Welcome back, ${data.customer.name}!`, 'success');
                } else {
                    showAlert('Member not found', 'error');
                    currentMember = null;
                    document.getElementById('memberPointsInfo').classList.add('hidden');
                    document.getElementById('pointsSection').classList.add('hidden');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showAlert('Error checking member status', 'error');
        }
    }
});

function calculateChange(amount) {
    const total = calculateTotal();
    const change = amount - total;

    document.getElementById('changeAmount').textContent =
        `Change: ${formatter.format(Math.max(0, change))}`;

    document.getElementById('checkoutBtn').disabled = amount < total;
}

async function processCheckout() {
    try {
        const memberType = document.getElementById('memberType').value;
        const paymentAmount = document.getElementById('paymentAmount').value;

        // Validate payment amount  
        const total = calculateTotal();
        if (!paymentAmount || parseFloat(paymentAmount) < total) {
            showAlert('Payment amount must be greater than or equal to total', 'error');
            return;
        }

        // Format cart data correctly
        const products = Object.values(cart).map(item => ({
            id: parseInt(item.id),
            price: parseInt(item.price),
            quantity: parseInt(item.quantity), // Make sure we use quantity consistently
            name: item.name
        }));

        if (products.length === 0) {
            showAlert('Cart is empty', 'error');
            return;
        }

        const data = {
            products: products,
            member_type: memberType,
            payment_amount: parseFloat(paymentAmount),
            use_points: false // default value
        };

        if (memberType === 'member' && currentMember) {
            const usePointsElement = document.getElementById('usePoints');
            data.use_points = usePointsElement && usePointsElement.checked;
            
            // Debug log
            console.log('Checkout data:', {
                memberPoints: currentMember.poin,
                usePoints: data.use_points,
                total: calculateTotal()
            });
        }

        // Handle member data
        if (memberType !== 'non-member') {
            const phone = document.getElementById('memberPhone').value;
            if (!phone) {
                showAlert('Phone number is required for members', 'error');
                return;
            }
            data.customer_phone = phone;

            if (memberType === 'new-member') {
                const name = document.getElementById('memberName').value;
                if (!name) {
                    showAlert('Name is required for new members', 'error');
                    return;
                }
                data.customer_name = name;
                // Ensure points are not used for new members
                data.use_points = false;
            }

            // Handle points only for existing members
            if (memberType === 'member' && currentMember) {
                const usePointsElement = document.getElementById('usePoints');
                if (usePointsElement && usePointsElement.checked) {
                    data.use_points = true;
                }
            }
        }

        console.log('Sending data:', data); // Debug log

        const response = await fetch('{{ route("staff.transactions.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || Object.values(result.errors)[0][0]);
        }

        if (result.success) {
            window.location.href = result.redirect;
        } else {
            throw new Error(result.message || 'Transaction failed');
        }

    } catch (error) {
        console.error('Error:', error);
        showAlert(error.message, 'error');
    }
}

// Utility functions
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `fixed top-4 right-4 p-4 rounded-lg ${
        type === 'success' ? 'bg-green-100 text-green-700' :
        type === 'error' ? 'bg-red-100 text-red-700' :
        'bg-blue-100 text-blue-700'
    }`;
    alertDiv.textContent = message;
    document.body.appendChild(alertDiv);
    setTimeout(() => alertDiv.remove(), 3000);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Initialize cart if exists in session
@if(session()->has('cart'))
    cart = @json(session('cart'));
    updateCartDisplay();
@endif

// Calculate total price with discounts
function calculateTotal() {
    let subtotal = 0;
    Object.values(cart).forEach(item => {
        subtotal += item.price * item.quantity;
    });

    // Apply points discount if applicable (1 point = Rp 1)
    let pointsDiscount = 0;
    const usePoints = document.getElementById('usePoints');
    if (usePoints && usePoints.checked && currentMember && currentMember.poin > 0) {
        pointsDiscount = Math.min(subtotal, currentMember.poin); // Cannot exceed subtotal
    }

    // Update display
    const pointsDiscountElement = document.getElementById('pointsDiscount');
    if (pointsDiscountElement) {
        pointsDiscountElement.textContent = formatter.format(pointsDiscount);
    }

    const total = Math.max(0, subtotal - pointsDiscount);
    const totalElement = document.getElementById('total');
    if (totalElement) {
        totalElement.textContent = formatter.format(total);
    }

    // Update subtotal display
    const subtotalElement = document.getElementById('subtotal');
    if (subtotalElement) {
        subtotalElement.textContent = formatter.format(subtotal);
    }

    return total;
}

// Clear cart
function clearCart() {
    cart = {};
    updateCartDisplay();
    showAlert('Cart cleared!', 'info');
}

// Remove from cart
function removeFromCart(productId) {
    delete cart[productId];
    updateCartDisplay();
    showAlert('Product removed from cart!', 'success');
}

// Handle points usage change
function handlePointsChange(checkbox) {
    if (!currentMember) {
        checkbox.checked = false;
        showAlert('No member selected!', 'error');
        return;
    }

    if (currentMember.poin <= 0) {
        checkbox.checked = false;
        showAlert('Member has no points!', 'error');
        return;
    }

    // Recalculate total with points discount
    calculateTotal();

    // Reset payment amount when points usage changes
    document.getElementById('paymentAmount').value = '';
    document.getElementById('changeAmount').textContent = 'Change: ' + formatter.format(0);
    document.getElementById('checkoutBtn').disabled = true;

    // Debug log
    console.log('Points usage changed:', {
        checked: checkbox.checked,
        memberPoints: currentMember.poin,
        newTotal: calculateTotal()
    });
}

// Update other fetch calls to include CSRF token
document.addEventListener('DOMContentLoaded', function() {
    // Add CSRF token to all fetch requests
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const defaultFetchOptions = {
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    };

    // Update existing fetch calls
    const originalFetch = window.fetch;
    window.fetch = function(...args) {
        let [resource, config] = args;

        // Only add headers for same-origin requests
        if (resource.startsWith(window.location.origin) || resource.startsWith('/')) {
            config = {
                ...config,
                headers: {
                    ...defaultFetchOptions.headers,
                    ...(config?.headers || {})
                }
            };
        }

        return originalFetch(resource, config);
    };
});
</script>