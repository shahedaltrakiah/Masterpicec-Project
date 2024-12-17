@extends('profile.partials.profile-header')

@section('profileContent')

    <!-- Personal Info Tab -->
{{--    <div class="tab-pane fade show active mt-3" id="personal" role="tabpanel">--}}
{{--        <form method="post" action="{{ route('profile.update') }}">--}}
{{--            @csrf--}}
{{--            @method('patch')--}}

{{--            <div class="row">--}}
{{--                <div class="col-md-6 mb-3">--}}
{{--                    <label class="form-label" for="full_name">Full Name</label>--}}
{{--                    <input id="name" name="full_name" type="text" class="form-control"--}}
{{--                           value="{{ Auth::user()->full_name }}">--}}
{{--                </div>--}}
{{--                <div class="col-md-6 mb-3">--}}
{{--                    <label class="form-label" for="email">Email</label>--}}
{{--                    <input id="email" name="email" type="email" class="form-control"--}}
{{--                           value="{{ Auth::user()->email }}">--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="row">--}}
{{--                <div class="col-md-6 mb-3">--}}
{{--                    <label class="form-label" for="phone_number">Phone Number</label>--}}
{{--                    <input type="tel" id="phone_number" name="phone_number" class="form-control"--}}
{{--                           value="{{ Auth::user()->phone_number }}">--}}
{{--                </div>--}}
{{--                <div class="col-md-6 mb-3">--}}
{{--                    <label class="form-label" for="address">Address</label>--}}
{{--                    <input type="text" id="address" name="address" class="form-control"--}}
{{--                           value="{{ Auth::user()->address }}">--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            <div class="mb-3">--}}
{{--                <label class="form-label" for="bio">Bio</label>--}}
{{--                <textarea class="form-control" id="bio" name="bio" rows="3">{{ Auth::user()->bio }}</textarea>--}}
{{--            </div>--}}

{{--            <div class="text-right">--}}
{{--                <button type="submit" class="btn btn-primary">Save Changes</button>--}}
{{--            </div>--}}
{{--        </form>--}}
{{--    </div>--}}

@endsection

