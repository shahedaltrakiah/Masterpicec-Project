@extends('layouts.userNavigation')

@section('content')

    <!-- Tstbite Components, My 4, My Md 5 -->
    <section class="tstbite-components" style="margin-top: -20px;">
        <div class="d-flex">
            <div class="row">
                <div class="col-11">
                    <h5 class="h3">{{$kitchenTip->title}}</h5>
                </div>
                <div class="col-1 align-items-center">
                    <div class="tstbite-svg justify-content-end">
                        <div class="tstbite-feature pt-0">
                            <a href="#shareModal" data-toggle="modal" class="d-inline-block mx-1">
                                <svg data-name="feather-icon/share" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
                                    <rect data-name="Bounding Box" width="32" height="32" fill="rgba(255,255,255,0)"/>
                                    <path
                                        d="M4,29.333a4,4,0,0,1-4-4V14.666a1.333,1.333,0,1,1,2.666,0V25.333A1.333,1.333,0,0,0,4,26.666H20a1.333,1.333,0,0,0,1.333-1.333V14.666a1.333,1.333,0,1,1,2.666,0V25.333a4,4,0,0,1-4,4Zm6.667-10.666V4.552L7.609,7.609A1.333,1.333,0,0,1,5.724,5.724L11.057.39a1.333,1.333,0,0,1,.307-.229h0l.025-.013.008,0,.018-.009.015-.007.011-.005.024-.011h0a1.338,1.338,0,0,1,1.062,0h0l.024.011.011,0,.016.008L12.6.143l.008,0,.025.013h0a1.333,1.333,0,0,1,.307.229l5.333,5.334a1.333,1.333,0,1,1-1.885,1.885L13.333,4.552V18.667a1.333,1.333,0,0,1-2.666,0Z"
                                        transform="translate(4 1.333)"/>
                                </svg>
                            </a>

                            <a href="#0"
                               class="d-inline-block mx-1 wishlist-btn"
                               data-recipe-id="{{ $kitchenTip->id }}">
                                <svg data-name="feather-icon/share copy" xmlns="http://www.w3.org/2000/svg"
                                     width="32" height="32" viewBox="0 0 32 32">
                                    <rect data-name="Bounding Box" width="32" height="32" fill="rgba(255,255,255,0)"/>
                                    <path d="M20,26.669a1.318,1.318,0,0,1-.77-.251l-8.558-6.113L2.108,26.418a1.319,1.319,0,0,1-.77.251A1.362,1.362,0,0,1,.41,26.3,1.314,1.314,0,0,1,0,25.333V4A4,4,0,0,1,4,0H17.333a4,4,0,0,1,4,4V25.333A1.34,1.34,0,0,1,20,26.669Zm-9.329-9.336a1.329,1.329,0,0,1,.776.248l7.225,5.161V4a1.335,1.335,0,0,0-1.334-1.333H4A1.335,1.335,0,0,0,2.666,4V22.742l7.225-5.161A1.324,1.324,0,0,1,10.666,17.333Z"
                                          transform="translate(5.333 2.667)"/>
                                </svg>
                            </a>
                        </div>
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
                    <img src="{{ URL::asset('images/' . $kitchenTip->image) }}"  class="w-50 rounded"
                         alt="{{$kitchenTip->title}}">
                </div>
            </div>
            <br>
            <hr>
            <h5>Before you begin</h5>
            <p>Food qualities braise chicken cuts bowl through slices butternut snack. Tender meat juicy dinners.
                One-pot low heat plenty of time adobo fat raw soften fruit. sweet renders bone-in marrow richness
                kitchen, fricassee basted pork shoulder. Delicious butternut squash hunk.</p>
            <hr>
            <br>
            <div class="row">
                <div class="col-lg-6">
                    <h5>Here are the basics</h5>
                    <p>Juicy meatballs brisket slammin' baked shoulder. Juicy smoker soy sauce burgers brisket. polenta
                        mustard hunk greens. Wine technique snack skewers chuck excess. Oil heat slowly.</p><br>
                    <p>slices natural delicious, set aside magic tbsp skillet, bay leaves brown centerpiece. fruit
                        soften edges frond slices onion snack pork steem on wines excess technique cup; Cover smoker soy
                        sauce fruit snack. Sweet one-dozen scrape delicious, non sheet raw crunch mustard. Minutes
                        clever slotted tongs scrape, brown steem undisturbed rice.</p>
                </div>
                <div class="col-lg-6">
                    <img src="{{ URL::asset('images/menus/menu142.jpg')}}" class="w-100" alt="Menu">
                </div>
            </div>
            <br>
            <hr>
            <br>
            <h5>In the kitchen</h5>
            <p>Gastronomy atmosphere set aside. Slice butternut cooking home. Delicious romantic undisturbed raw platter
                will meld. Thick Skewers skillet natural, smoker soy sauce wait roux. slices rosette bone-in simmer
                precision alongside baby leeks. Crafting renders aromatic enjoyment, then slices taco. Minutes
                undisturbed cuisine lunch magnificent mustard curry. Juicy share baking sheet pork. Meals ramen rarities
                selection, raw pastries richness magnificent atmosphere. Sweet soften dinners, cover mustard infused
                skillet, Skewers on culinary experience.</p>
            <br>
            <hr>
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
