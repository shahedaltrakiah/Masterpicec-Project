@extends('layouts.userNavigation')

@section('content')
    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-3 mb-lg-5 h4 border-bottom border-gray-200">Your Cart</h5>

        <!-- Cart Section -->
        <div class="row cart-container mb-5" style="margin-top: -20px;">
            <div class="col-8">
                <table class="table table-hover align-items-center text-center" id="cartItems">
                    <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody id="cartItemsBody">
                    <tr id="empty-cart" style="display: none;">
                        <td colspan="4">No items in your cart</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-4 order-summary mt-4" style="max-height: 200px;">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span id="subtotal">0.00 JD</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping</span>
                    <span>3.00 JD</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <strong>Total</strong>
                    <strong id="total">0.00 JD</strong>
                </div>
                <a href="{{route('user.checkout')}}" class="btn btn-primary w-100 mt-3" id="checkout-btn">Proceed to
                    Checkout</a>
            </div>
        </div>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cartItems = getCartFromCookies();
            const cartItemsBody = document.getElementById('cartItemsBody');
            const emptyCartRow = document.getElementById('empty-cart');
            const subtotalElement = document.getElementById('subtotal');
            const totalElement = document.getElementById('total');

            if (cartItems.length === 0) {
                emptyCartRow.style.display = 'table-row';
            } else {
                let subtotal = 0;
                cartItems.forEach(item => {
                    const row = document.createElement('tr');
                    row.setAttribute('data-id', item.id); // Set data-id for easy identification
                    row.innerHTML = `
                        <td>
                            <img src="/images/${item.image}"
                             alt="${item.name}" style="max-width: 90px;">
                        </td>
                        <td>${item.name}</td>
                        <td style="width: 180px;">
                            <div class="input-group">
                                <button class="btn btn-outline-primary decrease-quantity" type="button" data-id="${item.id}">-</button>
                                <input type="number" class="form-control border-primary quantity-input text-center" value="${item.quantity || 1}" min="1" data-id="${item.id}">
                                <button class="btn btn-outline-primary increase-quantity" type="button" data-id="${item.id}">+</button>
                            </div>
                        </td>
                        <td class="price">${item.price} JD</td>

                        <td><button type="button" class="btn btn-link remove-btn" data-id="${item.id}"">
                            <i class="fas fa-trash"></i>
                        </button></td>
                    `;
                    cartItemsBody.appendChild(row);
                    subtotal += parseFloat(item.price) * (item.quantity || 1);
                });

                subtotalElement.textContent = `${subtotal.toFixed(2)} JD`;
                totalElement.textContent = `${(subtotal + 3).toFixed(2)} JD`; // Add shipping
            }

            // Add event listener for remove item buttons
            document.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const itemId = this.getAttribute('data-id');
                    removeItemFromCart(itemId);
                });
            });

            // Add event listener for quantity change buttons
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function () {
                    const itemId = this.getAttribute('data-id');
                    const newQuantity = parseInt(this.value);
                    updateItemQuantity(itemId, newQuantity);
                });
            });

            // Add event listener for increase/decrease quantity buttons
            document.querySelectorAll('.increase-quantity').forEach(button => {
                button.addEventListener('click', function () {
                    const itemId = this.getAttribute('data-id');
                    adjustQuantity(itemId, 1);
                });
            });

            document.querySelectorAll('.decrease-quantity').forEach(button => {
                button.addEventListener('click', function () {
                    const itemId = this.getAttribute('data-id');
                    adjustQuantity(itemId, -1);
                });
            });

            // Store subtotal in cookies before checkout
            const checkoutBtn = document.getElementById('checkout-btn');
            checkoutBtn.addEventListener('click', function () {
                const subtotal = parseFloat(subtotalElement.textContent.split(' ')[0]);
                document.cookie = "subtotal=" + subtotal.toFixed(2) + "; path=/; max-age=31536000"; // Store for 1 year
            });
        });

        // Function to get the cart from cookies
        function getCartFromCookies() {
            const cart = document.cookie.split('; ').find(row => row.startsWith('cart='));
            if (cart) {
                return JSON.parse(decodeURIComponent(cart.split('=')[1]));
            }
            return [];
        }

        // Function to update the cart in cookies
        function updateCartInCookies(cartItems) {
            document.cookie = "cart=" + encodeURIComponent(JSON.stringify(cartItems)) + ";path=/;max-age=31536000"; // 1 year expiration
        }

        // Remove item from the cart
        function removeItemFromCart(itemId) {
            let cartItems = getCartFromCookies();
            cartItems = cartItems.filter(item => item.id !== itemId);
            updateCartInCookies(cartItems);
            location.reload(); // Reload the page to reflect changes
        }

        // Update item quantity in the cart
        function updateItemQuantity(itemId, newQuantity) {
            let cartItems = getCartFromCookies();
            cartItems = cartItems.map(item => {
                if (item.id === itemId) {
                    item.quantity = newQuantity;
                }
                return item;
            });
            updateCartInCookies(cartItems);
            location.reload(); // Reload the page to reflect changes
        }

        // Adjust quantity for increase or decrease buttons
        function adjustQuantity(itemId, change) {
            let cartItems = getCartFromCookies();
            cartItems = cartItems.map(item => {
                if (item.id === itemId) {
                    item.quantity = Math.max(1, (item.quantity || 1) + change); // Prevent quantity from going below 1
                }
                return item;
            });
            updateCartInCookies(cartItems);
            location.reload(); // Reload the page to reflect changes
        }
    </script>

@endsection
