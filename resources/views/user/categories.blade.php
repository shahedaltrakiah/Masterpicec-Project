@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-3 mb-lg-5 h5 border-bottom border-gray-200">Categories</h5>
        <div class="row" style="margin-top: -30px;">
            @foreach ($categories as $category)
                <div class="col-lg-3 col-md-4 col-6" >
                    <figure class="my-3 my-md-4 text-center tstbite-card">

                        <a href="{{ route('user.category', $category->id) }}"
                           class="tstbite-animation stretched-link rounded-circle ">
                            <img src="{{ URL::asset('images/' . $category->image) }}" class="rounded-circle
                            img-fluid category" alt="{{ $category->name }}">
                        </a>
                        <figcaption class="mt-2">
                            <a href="{{ route('user.category', $category->id) }}"
                               class="tstbite-category-title">{{ $category->name }}</a>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    </section>

@endsection
