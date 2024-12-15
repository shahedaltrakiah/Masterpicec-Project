@extends('layouts.userNavigation')

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

@section('content')
    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-3 mb-lg-5 h4 border-bottom border-gray-200">Checkout</h5>
        <!-- Checkout Section -->
        <div class="row checkout-container mb-5">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="mb-3">Shipping Information</h6>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="mb-3">Payment Method</h6>
                    <div class="payment-method">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="paymentMethod" id="cashOnDelivery" checked>
                            <label class="form-check-label" for="cashOnDelivery">
                                Cash on Delivery
                            </label>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-cash"></i> Pay the exact amount to the delivery person upon receiving your package.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Additional Delivery Instructions (Optional)</label>
                            <textarea class="form-control" rows="3" placeholder="e.g., Call before arrival, Leave with neighbor, etc."></textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" onclick="completeOrder()">Confirm Order</button>
                </div>
            </div>
        </div>

    </section>

    <!-- Bootstrap JS and Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function proceedToCheckout() {
            document.querySelector('.cart-container').style.display = 'none';
            document.getElementById('checkoutSection').style.display = 'block';
        }

        function completeOrder() {
            // Basic form validation
            const requiredFields = document.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (isValid) {
                alert('Order Placed Successfully! Our delivery partner will contact you soon. Thank you for your purchase.');
            }
        }

        // Remove item functionality
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.cart-item').remove();
            });
        });

        // Quantity input functionality
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                // You could add logic to update total price here
                if (this.value < 1) this.value = 1;
            });
        });
    </script>

@endsection
