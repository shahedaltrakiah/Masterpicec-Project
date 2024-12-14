@extends('layouts.userNavigation')

@section('content')

    <!-- Tstbite Components, My 4, My Md 5 -->
    <section class="tstbite-components" style="margin-top: -10px;">
        <div class="row align-items-center">
            <div class="col-11">
                <h5 class="h3">{{$kitchenTip->title}}</h5>
            </div>
            <div class="col-1 align-items-end" >
                <div class="tstbite-svg justify-content-end">
                    <div class="tstbite-feature pt-0">
                        <a href="#shareModal" data-toggle="modal" class="d-inline-block mx-1">
                            <svg data-name="feather-icon/share" xmlns="http://www.w3.org/2000/svg" width="32"
                                 height="32" viewBox="0 0 32 32">
                                <rect data-name="Bounding Box" width="32" height="32" fill="rgba(255,255,255,0)"/>
                                <path
                                    d="M4,29.333a4,4,0,0,1-4-4V14.666a1.333,1.333,0,1,1,2.666,0V25.333A1.333,1.333,0,0,0,4,26.666H20a1.333,1.333,0,0,0,1.333-1.333V14.666a1.333,1.333,0,1,1,2.666,0V25.333a4,4,0,0,1-4,4Zm6.667-10.666V4.552L7.609,7.609A1.333,1.333,0,0,1,5.724,5.724L11.057.39a1.333,1.333,0,0,1,.307-.229h0l.025-.013.008,0,.018-.009.015-.007.011-.005.024-.011h0a1.338,1.338,0,0,1,1.062,0h0l.024.011.011,0,.016.008L12.6.143l.008,0,.025.013h0a1.333,1.333,0,0,1,.307.229l5.333,5.334a1.333,1.333,0,1,1-1.885,1.885L13.333,4.552V18.667a1.333,1.333,0,0,1-2.666,0Z"
                                    transform="translate(4 1.333)"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div id="shareModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="shareModalLabel">Share Recipe</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="font-size: 30px;">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body d-flex justify-content-between text-center">
                        <!-- Facebook -->
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('user.kitchenTip', $kitchenTip->id)) }}"
                           target="_blank" class="btn btn-facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <!-- Twitter -->
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode('Check out this recipe: ' . $kitchenTip->title) }}&url={{ urlencode(route('user.kitchenTip', $kitchenTip->id)) }}"
                           target="_blank" class="btn btn-twitter">
                            <i class="fab fa-twitter"></i>
                        </a>

                        <!-- WhatsApp -->
                        <a href="https://wa.me/?text={{ urlencode('Check out this recipe: ' . route('user.kitchenTip', $kitchenTip->id)) }}"
                           target="_blank" class="btn btn-whatsapp">
                            <i class="fab fa-whatsapp"></i>
                        </a>

                        <!-- Email -->
                        <a href="mailto:?subject=Check out this recipe&body={{ urlencode(route('user.kitchenTip', $kitchenTip->id)) }}"
                           target="_blank" class="btn btn-email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="blog-detail">
            <hr>
            <div class="row">
                <div class="col-lg-6">
                    <p>{{$kitchenTip->description}}</p>
                </div>
                <div class="col-lg-6">
                    <img src="{{ URL::asset('images/' . $kitchenTip->image) }}" class="rounded"
                         alt="{{$kitchenTip->title}}"
                    style="max-width: 550px;">
                </div>
            </div>
{{--            <h5>Before you begin</h5>--}}
            <p class="mt-5">{{$kitchenTip->description}}</p>
        </div>
    </section>

    <!-- Tstbite Components, My 4, My Md 5 -->
    <section class="tstbite-components my-4 my-md-5">
        <h5 class="py-3 mb-0">You might also like</h5>
        <div class="row">
            @foreach($latestKitchenTip as $kitchenTip)
                <div class="col-lg-3 col-md-4 col-6">
                    <figure class="my-3 my-md-4 tstbite-card">
                        <a href="{{ route('user.kitchenTip', $kitchenTip->id) }}"
                           class="tstbite-animation stretched-link rounded-6">
                            <img src="{{ URL::asset('images/' . $kitchenTip->image) }}"
                                 class="w-100 recipe-img" alt="{{$kitchenTip->title}}">
                        </a>
                        <figcaption class="mt-2">
                            <a href="{{ route('user.kitchenTip', $kitchenTip->id) }}"
                               class="text-black d-block mt-1 font-weight-semibold big">
                                {{$kitchenTip->title}}</a>
                        </figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    </section>

@endsection
