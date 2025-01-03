@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -40px;">

        <section id="contact-us" class="tstbite-components bg-primary-light my-5 py-5 rounded">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h3 class="text-center mb-4">Contact Us</h3>

                        <form action="{{ route('user.contact') }}" method="POST" novalidate>
                            @csrf

                            <input type="hidden" name="sender_id" value="{{ Auth::check() ? Auth::id() : '' }}">

                            <!-- Name Input -->
                            <div class="form-group">
                                <label for="nameInput">Name</label>
                                <input
                                    type="text"
                                    class="form-control rounded @error('name') is-invalid @enderror"
                                    id="nameInput"
                                    name="name"
                                    placeholder="Your Name"
                                    value="{{ old('name') }}"
                                    required
                                >
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email Input -->
                            <div class="form-group mt-3">
                                <label for="emailInput">Email</label>
                                <input
                                    type="email"
                                    class="form-control rounded @error('email') is-invalid @enderror"
                                    id="emailInput"
                                    name="email"
                                    placeholder="Your Email"
                                    value="{{ old('email') }}"
                                    required
                                >
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Message Input -->
                            <div class="form-group mt-3">
                                <label for="messageInput">Message</label>
                                <textarea
                                    class="form-control my-textarea rounded @error('message') is-invalid @enderror"
                                    id="messageInput"
                                    name="message"
                                    rows="4"
                                    placeholder="Type your message here..."
                                    required
                                >{{ old('message') }}</textarea>
                                @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group mt-5 text-center">
                                <button type="submit" class="btn btn-primary">Send Message</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </section>

    </section>

@endsection
