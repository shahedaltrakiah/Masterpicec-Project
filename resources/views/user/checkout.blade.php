@extends('layouts.userNavigation')

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

@section('content')
    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-3 mb-lg-5 h4 border-bottom border-gray-200">Checkout</h5>
        <!-- Checkout Section -->
        <form action="{{ route('user.checkout') }}" method="POST" id="checkout-form">
            @csrf
            <input type="hidden" name="total_price" value="{{ $total }}">
            <div class="row checkout-container mb-5">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-3">Shipping Information</h6>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name"
                                   value="{{ Auth::user()->full_name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email"
                                   value="{{ Auth::user()->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" name="phone_number"
                                   value="{{ Auth::user()->phone_number }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="mb-3">Payment Method</h6>
                        <div class="payment-method">
                            <div class="mb-3 order-summary">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span>{{ number_format($subtotal, 2) }} JD</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping</span>
                                    <span>{{ number_format($shipping, 2) }} JD</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>Total</strong>
                                    <span>{{ number_format($total, 2) }} JD</span>
                                </div>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="cashOnDelivery"
                                       value="cash_on_delivery" checked>
                                <label class="form-check-label" for="cashOnDelivery">
                                    Cash on Delivery
                                </label>
                            </div>
                            <div class="alert alert-info">
                                <i class="bi bi-cash"></i> Pay the exact amount to the delivery person upon receiving
                                your
                                package.
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Confirm Order</button>
                    </div>

                </div>
            </div>
        </form>
    </section>

    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff672f',
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#ff672f',
            });
        </script>
    @endif

@endsection
