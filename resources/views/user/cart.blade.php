@extends('layouts.userNavigation')

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

@section('content')
    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-3 mb-lg-5 h4 border-bottom border-gray-200">Your Cart</h5>

    <!-- Cart Section -->
    <div class="row cart-container mb-5" style="margin-top: -20px;">
        <div class="col-8">
            <table class="table table-hover align-items-center text-center" id="cartItems">
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <img src="/api/placeholder/100/100" alt="Product Image" class="img-fluid" style="max-width: 100px;">
                    </td>
                    <td>
                        <p class="mb-1">Sample Product</p>
                    </td>
                    <td>
                        <input type="number" value="1" min="1" class="form-control quantity-input" style="width: 70px;">
                    </td>
                    <td>
                        <strong>$49.99</strong>
                    </td>
                    <td>
                        <button class="btn btn-danger remove-item"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class=" col-4 order-summary mt-4">
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
                <span>$49.99</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Shipping</span>
                <span>$5.00</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <strong>Total</strong>
                <strong>$54.99</strong>
            </div>
            <button class="btn btn-primary w-100 mt-3" onclick="">Proceed to Checkout</button>
        </div>
    </div>

    </section>

@endsection
