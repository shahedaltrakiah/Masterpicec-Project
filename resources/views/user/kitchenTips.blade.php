@extends('layouts.userNavigation')

@section('content')
    <section class="tstbite-components" style="margin-top: -20px;">

        <div class="row align-items-end mb-0 mb-md-4 pt-0 ">
            <div>
                <h5 class="py-3 mb-3 mb-lg-5 border-bottom border-gray-200">Kitchen Tips</h5>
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

        @if ($kitchenTips->hasMorePages())
            <!-- Only show this button if there are more pages -->
            <div class="text-center py-3">
                <button id="load-more"
                        class="btn btn-outline-dark px-4 px-md-5 py-1 py-md-2 big font-weight-medium">
                    Load More
                </button>
            </div>
        @endif


        <!-- Add jQuery for AJAX -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script>
            let page = 1; // Current page number

            $(document).ready(function () {
                // Load more button functionality
                $('#load-more').click(function () {
                    page++;
                    $.ajax({
                        url: '{{ route("user.kitchenTips") }}',
                        method: 'GET',
                        data: {
                            page: page,
                        },
                        success: function (data) {
                            // Check if HTML content is empty
                            if (data.html.trim() === '') {
                                $('#load-more').hide(); // Hide button if no more content
                            } else {
                                // Append new recipes to the container
                                $('#recipes-container').append($(data.html).find('#recipes-container').html());

                                // Hide the button if no more pages are available
                                if (!data.hasMoreTips) {
                                    $('#load-more').hide();
                                }
                            }
                        },
                        error: function () {
                            alert('Failed to load more recipes. Please try again later.');
                        }
                    });
                });
            });

        </script>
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
