@extends('layouts.userNavigation')

@section('content')
    <section class="tstbite-components" style="margin-top: -20px;">

        <div class="row align-items-end mb-0 mb-md-4 pt-0 ">
            <div class="col-lg-9 col-md-8">
                <h5 class="py-3 mb-3 mb-lg-5 h4 border-bottom border-gray-200">Kitchen Tips</h5>
            </div>

            <div class="col-lg-3 col-md-4">
                <div class="sort-filter">
                    <select id="sort-by" class="form-control">
                        <option value="latest">Sort by: Latest</option>
                        <option value="top_rated">Sort by: Top Rated</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row" id="recipes-container" style="margin-top: -40px;">
            @foreach($kitchenTips as $kitchenTip)
            <div class="col-lg-3 col-md-4 col-6">
                <figure class="my-3 my-md-4 tstbite-card rounded-6 overflow-hidden">
                    <a href="{{ route('user.kitchenTip', $kitchenTip->id) }}"
                       class="tstbite-animation stretched-link rounded-6">
                        <img src="{{ URL::asset('images/' . $kitchenTip->image) }}" class="w-100 recipe-img"
                             alt="{{$kitchenTip->title}}">
                    </a>
                    <figcaption class="tstbite-delicious border-0">
                        <div class="text-black pt-3 mb-2 ">
                            <a href="{{ route('user.kitchenTip', $kitchenTip->id) }}"
                               class="text-black d-block mt-1 font-weight-semibold big">
                                {{$kitchenTip->title}}
                            </a>
                        </div>
                    </figcaption>
                </figure>
            </div>
            @endforeach
        </div>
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
