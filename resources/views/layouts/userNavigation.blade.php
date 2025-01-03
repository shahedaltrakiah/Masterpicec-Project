<!DOCTYPE html>
<html dir="ltr" lang="en-US">

<meta http-equiv="content-type" content="text/html;charset=UTF-8"/>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="icon" type="image/png" href="{{ URL::asset('images/logo-icon.png')}}">

    <title>Taste & Chef</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Bootstrap JS (with Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

    <link href="{{ URL::asset('css/tastebite-styles.css')}}" rel="stylesheet" type="text/css" media="all">
</head>

<body>

<section class="tstbite-section p-0">
    <div class="container">
        <!--  Header, Bg White -->
        <header class="tstbite-header bg-white">
            <nav class="navbar navbar-expand-lg has-header-inner px-0">
                <a class="navbar-brand" href="/">
                    <img src="{{ URL::asset('images/logo.png')}}" style="max-width: 150px;" alt="Taste & Chef">
                </a>

                <div class="tstbite-header-links d-flex align-items-center ml-auto order-0 order-lg-2">
                    <a href="{{route ('user.recipes')}}" class="search-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                             viewBox="0 0 26.667 26.667">
                            <path
                                d="M24.39,26.276l-4.9-4.9a12.012,12.012,0,1,1,1.885-1.885l4.9,4.9a1.334,1.334,0,0,1-1.886,1.886ZM2.666,12a9.329,9.329,0,0,0,15.827,6.7,1.338,1.338,0,0,1,.206-.206A9.332,9.332,0,1,0,2.666,12Z"/>
                        </svg>
                    </a>

                    @if(Auth::check())

                        <!-- View Cart Icon -->
                        <a href="{{ route('user.cart') }}" class="icon-link" id="view-cart-icon"
                           style="margin-right: -10px; margin-left: 14px;">
                            <svg width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path
                                    d="M8.99999998,19 C10.1045695,19 11,19.8954305 11,21 C11,22.1045695 10.1045695,23 8.99999998,23 C7.89543048,23 6.99999998,22.1045695 6.99999998,21 C6.99999998,19.8954305 7.89543048,19 8.99999998,19 Z M20,19 C21.1045695,19 22,19.8954305 22,21 C22,22.1045695 21.1045695,23 20,23 C18.8954305,23 18,22.1045695 18,21 C18,19.8954305 18.8954305,19 20,19 Z M4.99999995,-4.99998674e-08 C5.476627,-4.99998674e-08 5.8870111,0.336385165 5.98055248,0.803742993 L5.98055248,0.803742993 L6.8204303,4.99999995 L23,4.99999995 C23.6273967,4.99999995 24.0998261,5.57103708 23.9822976,6.18732728 L23.9822976,6.18732728 L22.3808398,14.5848164 C22.0977343,16.0101638 20.8337639,17.02766 19.4,17 L19.4,17 L9.69916027,16.9998164 C8.24623617,17.02766 6.98226571,16.0101638 6.69944748,14.586257 L6.69944748,14.586257 L4.18031613,1.99999995 L0.99999995,1.99999995 C0.447715202,1.99999995 -4.99999899e-08,1.55228471 -4.99999899e-08,0.99999995 C-4.99999899e-08,0.447715202 0.447715202,-4.99998674e-08 0.99999995,-4.99998674e-08 L0.99999995,-4.99998674e-08 Z M21.7912754,6.99999998 L7.22072887,6.99999998 L8.66083971,14.1951836 C8.75520819,14.6702994 9.17653168,15.0094648 9.67999999,15 L9.67999999,15 L19.4191603,15.0001836 C19.9034683,15.0094648 20.3247918,14.6702994 20.4177025,14.2026727 L20.4177025,14.2026727 L21.7912754,6.99999998 Z"
                                    fill="#000000"/>
                            </svg>
                        </a>

                        <a href="{{ route('user.favourite') }}" class="ml-4 ml-md-4 mr-2 mr-md-0">
                            <svg width="24px" height="24px" viewBox="0 0 24 24" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12,4.25578642 L12.3527273,3.90305917 C13.5718013,2.68341272 15.2255642,1.99817434 16.95,1.99817434 C18.6744359,1.99817434 20.3281987,2.68341272 21.5469408,3.90272724 C22.7665873,5.1218013 23.4518257,6.77556413 23.4518257,8.49999999 C23.4518257,10.2244358 22.7665873,11.8781987 21.5471068,13.0971068 L12.7071068,21.9371068 C12.3165825,22.3276311 11.6834175,22.3276311 11.2928932,21.9371068 L2.45289317,13.0971068 C-0.0860187461,10.5581948 -0.0860187154,6.4418052 2.45289324,3.90289324 C4.99180519,1.36398129 9.10819478,1.36398126 11.6471068,3.90289319 L12,4.25578642 Z M20.1330592,11.6827273 C20.9774299,10.8387529 21.4518257,9.69384019 21.4518257,8.49999999 C21.4518257,7.30615978 20.9774299,6.16124705 20.1327273,5.31694077 C19.288753,4.47257015 18.1438402,3.99817435 16.95,3.99817435 C15.7561598,3.99817435 14.6112471,4.47257015 13.7671068,5.31710675 L12.7071068,6.37710676 C12.3165825,6.76763105 11.6834175,6.76763105 11.2928932,6.37710676 L10.2328932,5.31710676 C8.47502982,3.55924342 5.62497018,3.55924344 3.86710681,5.31710681 C2.10924343,7.07497019 2.10924341,9.92502983 3.86710675,11.6828932 L12,19.8157865 L20.1330592,11.6827273 Z"
                                    fill="#000000"></path>
                            </svg>
                        </a>

                    @endif

                    <div class="dropdown" style="margin-left: -10px">
                        <a href="{{ route('login') }}" class="ml-4 circle dropdown-toggle"
                           id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(Auth::check())
                                <!-- Show user's profile icon -->
                                <img
                                    src="{{ Auth::user()->profile_image ? URL::asset('/images/' .Auth::user()->profile_image) : URL::asset('/images/user.png') }}"
                                    alt="User Profile"
                                    class="rounded-circle"
                                    style="width: 40px;">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" width="30" height="30"
                                     viewBox="0 0 30 30" style="margin-top: 4px;">
                                    <g clip-rule="evenodd" fill="#030d45" fill-rule="evenodd">
                                        <path
                                            d="m5.07692 5.92648c0-1.5374 1.26279-2.7837 2.82052-2.7837h4.10256c.4248 0 .7692.3399.7692.75919s-.3444.75919-.7692.75919h-4.10256c-.70806 0-1.28205.5665-1.28205 1.26532v1.01225c0 .41929-.3444.75919-.76924.75919-.42483 0-.76923-.3399-.76923-.75919zm.76923 10.37562c.42484 0 .76924.3399.76924.7592v1.0122c0 .6988.57399 1.2653 1.28205 1.2653h4.10256c.4248 0 .7692.34.7692.7592 0 .4193-.3444.7592-.7692.7592h-4.10256c-1.55773 0-2.82052-1.2463-2.82052-2.7837v-1.0122c0-.4193.3444-.7592.76923-.7592z"
                                            fill="#000000"/>
                                        <path
                                            d="m12.7692 4.78618c0-.88127.89-1.49263 1.7274-1.18656l5.1282 1.87454c.5029.18384.8367.65723.8367 1.18655v10.67859c0 .5293-.3338 1.0027-.8367 1.1865l-5.1282 1.8746c-.8374.3061-1.7274-.3053-1.7274-1.1866zm2.2617-2.61042c-1.8422-.67336-3.8001.67162-3.8001 2.61042v14.42762c0 1.9388 1.9579 3.2838 3.8001 2.6104l5.1282-1.8745c1.1065-.4045 1.8409-1.4459 1.8409-2.6104v-10.67859c0-1.16451-.7344-2.20596-1.8409-2.61041z"
                                            fill="#000000"/>
                                        <path
                                            d="m6.32787 9.43867c.3004-.29649.78745-.29649 1.08785 0l2.05129 2.02453c.3004.2965.3004.7771 0 1.0736l-2.05129 2.0245c-.3004.2965-.78745.2965-1.08785 0-.30041-.2964-.30041-.7771 0-1.0736l.73812-.7285h-4.29676c-.42483 0-.76923-.3399-.76923-.7592s.3444-.7592.76923-.7592h4.29676l-.73812-.7285c-.30041-.2965-.30041-.77715 0-1.07363z"
                                            fill="#000000"/>
                                    </g>
                                </svg>
                            @endif
                        </a>

                        @if(Auth::check())
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.userInfo') }}">Profile</a>
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        @endif
                    </div>
                </div>

                <button class="navbar-toggler pr-0 ml-2 ml-md-3" type="button" data-toggle="collapse"
                        data-target="#menu-4"
                        aria-controls="menu-4" aria-expanded="false" aria-label="Toggle navigation">
                    <svg data-name="Icon/Hamburger" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24">
                        <path data-name="Icon Color"
                              d="M1.033,14a1.2,1.2,0,0,1-.409-.069.947.947,0,0,1-.337-.207,1.2,1.2,0,0,1-.216-.333,1.046,1.046,0,0,1-.072-.4A1.072,1.072,0,0,1,.072,12.6a.892.892,0,0,1,.216-.321.947.947,0,0,1,.337-.207A1.2,1.2,0,0,1,1.033,12H22.967a1.206,1.206,0,0,1,.409.069.935.935,0,0,1,.336.207.9.9,0,0,1,.217.321,1.072,1.072,0,0,1,.072.391,1.046,1.046,0,0,1-.072.4,1.206,1.206,0,0,1-.217.333.935.935,0,0,1-.336.207,1.206,1.206,0,0,1-.409.069Zm0-6a1.2,1.2,0,0,1-.409-.069.934.934,0,0,1-.337-.207,1.189,1.189,0,0,1-.216-.333A1.046,1.046,0,0,1,0,6.989,1.068,1.068,0,0,1,.072,6.6a.9.9,0,0,1,.216-.322.947.947,0,0,1,.337-.207A1.2,1.2,0,0,1,1.033,6H22.967a1.206,1.206,0,0,1,.409.068.935.935,0,0,1,.336.207.9.9,0,0,1,.217.322A1.068,1.068,0,0,1,24,6.989a1.046,1.046,0,0,1-.072.4,1.193,1.193,0,0,1-.217.333.923.923,0,0,1-.336.207A1.206,1.206,0,0,1,22.967,8Zm0-6a1.2,1.2,0,0,1-.409-.068.947.947,0,0,1-.337-.207,1.193,1.193,0,0,1-.216-.334A1.039,1.039,0,0,1,0,.988,1.068,1.068,0,0,1,.072.6.892.892,0,0,1,.288.276.934.934,0,0,1,.625.069,1.2,1.2,0,0,1,1.033,0H22.967a1.206,1.206,0,0,1,.409.069.923.923,0,0,1,.336.207A.9.9,0,0,1,23.928.6,1.068,1.068,0,0,1,24,.988a1.039,1.039,0,0,1-.072.4,1.2,1.2,0,0,1-.217.334.935.935,0,0,1-.336.207A1.206,1.206,0,0,1,22.967,2Z"
                              transform="translate(0 5)" fill="#000">
                        </path>
                    </svg>
                </button>

                <div class="collapse navbar-collapse" id="menu-4" style="margin-left: -25px;">
                    <ul class="navbar-nav m-auto pt-3 pt-lg-0">

                        <li class=" nav-item {{ Route::is('user.index') ? 'active' : '' }}">
                            <a class="nav-link" href="/">Home</a>
                        </li>

                        <li class=" nav-item {{ Route::is('user.categories') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('user.categories') }}">
                                Categories
                            </a>
                        </li>

                        <li class=" nav-item {{ Route::is('user.recipes') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('user.recipes') }}">
                                Recipes
                            </a>
                        </li>

                        <li class=" nav-item {{ Route::is('user.whatToCook') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('user.whatToCook') }}"> What to cook</a>
                        </li>

                        <li class=" nav-item {{ Route::is('user.kitchenTips') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('user.kitchenTips') }}">Kitchen Tips</a>
                        </li>

                        @if(Auth::check())
                            <li class=" nav-item {{ Route::is('user.userFollowing') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('user.userFollowing') }}">Following </a>
                            </li>
                        @else
                            <li class=" nav-item {{ Route::is('user.about') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('user.about') }}">About</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </nav>
        </header>

        @yield('content')

    </div>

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

    <!-- Tstbite Footer-->
    <footer class="tstbite-footer pt-3 pt-md-5 bg-lightest-gray">
        <div class="container">
            <div class="row pt-4 pb-0 pb-md-5">
                <div class="col-md-6">
                    <div class="tastebite-footer-contnet pr-0 pr-lg-5 mr-0 mr-md-5">
                        <a href="/">
                            <img src="{{ URL::asset('images/logo.png')}}" style="max-width: 130px; margin-top: -20px;"
                                 alt="Taste & Chef">
                        </a>
                        <p class="mt-3 text-gray-300 pr-0 pr-lg-5 mr-0 mr-lg-4">
                            "Discover a variety of delicious recipes for every occasion! Simple, tasty, and
                            easy-to-follow dishes to inspire your cooking journey."
                        </p>
                    </div>
                </div>
                <div class="col-md-2">
                    <h6 class="caption font-weight-medium mb-2 inter-font">
                        <span>Taste & Chef</span>
                        <span class="d-inline-block d-md-none float-right">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="8" viewBox="0 0 9.333 5.333">
                  <path
                      d="M1.138.2A.667.667,0,0,0,.2,1.138l4,4a.667.667,0,0,0,.943,0l4-4A.667.667,0,1,0,8.2.2L4.667,3.724Z"/>
                </svg>
              </span>
                    </h6>
                    <ul>
                        <li><a href="{{ route('user.about') }}">About us</a></li>
                        <li><a href="{{ route('user.contact') }}">Contact us</a></li>
                        <li><a href="{{route ('user.fqa')}}">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6 class="caption font-weight-medium mb-2 inter-font">
                        <span>Explore</span>
                        <span class="d-inline-block d-md-none float-right">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="8" viewBox="0 0 9.333 5.333">
                  <path
                      d="M1.138.2A.667.667,0,0,0,.2,1.138l4,4a.667.667,0,0,0,.943,0l4-4A.667.667,0,1,0,8.2.2L4.667,3.724Z"/>
                </svg>
              </span>
                    </h6>
                    <ul>
                        <li><a href="{{ route('user.categories') }}"> Categories </a></li>
                        <li><a href="{{ route('user.recipes') }}"> Recipes </a></li>
                        <li><a href="{{ route('user.kitchenTips') }}"> Kitchen Tips </a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6 class="caption font-weight-medium mb-2 inter-font">
                        <span>Legal</span>
                        <span class="d-inline-block d-md-none float-right">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="8" viewBox="0 0 9.333 5.333">
                  <path
                      d="M1.138.2A.667.667,0,0,0,.2,1.138l4,4a.667.667,0,0,0,.943,0l4-4A.667.667,0,1,0,8.2.2L4.667,3.724Z"/>
                </svg>
              </span>
                    </h6>
                    <ul>
                        <li><a href="/#subscribe">Newsletter</a></li>
                        <li><a href="{{ route('user.termsOfService') }}">Terms of Service </a></li>
                        <li><a href="{{ route('user.privacyPolicy') }}">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container" style="margin-top: -30px;">
            <hr>
            <div class="row pb-4 pt-2 align-items-center">
                <div class="col-md-6 order-2 order-md-0">
                    <p class="text-gray-300 small text-left mb-0">&copy; 2024 Taste & Chef - All rights reserved</p>
                </div>
                <div class="col-md-6">
                    <div class="tstbite-social text-left text-md-right my-4 my-md-0">
                        <a href="https://www.facebook.com">
                            <svg data-name="feather-icon/facebook" xmlns="http://www.w3.org/2000/svg" width="20"
                                 height="20"
                                 viewBox="0 0 20 20">
                                <rect data-name="Bounding Box" width="20" height="20" fill="rgba(255,255,255,0)"/>
                                <path
                                    d="M6.667,18.333H3.333A.834.834,0,0,1,2.5,17.5V11.667H.833A.835.835,0,0,1,0,10.833V7.5a.834.834,0,0,1,.833-.833H2.5V5a5.006,5.006,0,0,1,5-5H10a.834.834,0,0,1,.833.833V4.167A.834.834,0,0,1,10,5H7.5V6.667H10A.833.833,0,0,1,10.808,7.7l-.833,3.334a.831.831,0,0,1-.809.631H7.5V17.5A.834.834,0,0,1,6.667,18.333Zm-5-10V10H3.333a.835.835,0,0,1,.834.833v5.834H5.833V10.833A.834.834,0,0,1,6.667,10h1.85l.416-1.667H6.667A.834.834,0,0,1,5.833,7.5V5A1.669,1.669,0,0,1,7.5,3.333H9.166V1.666H7.5A3.337,3.337,0,0,0,4.167,5V7.5a.835.835,0,0,1-.834.833Z"
                                    transform="translate(5 0.833)" fill="#7f7f7f"/>
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/">
                            <svg data-name="feather-icon/instagram" xmlns="http://www.w3.org/2000/svg" width="20"
                                 height="20"
                                 viewBox="0 0 20 20">
                                <rect data-name="Bounding Box" width="20" height="20" fill="rgba(255,255,255,0)"/>
                                <path
                                    d="M5,18.333a5.005,5.005,0,0,1-5-5V5A5.006,5.006,0,0,1,5,0h8.333a5.005,5.005,0,0,1,5,5v8.333a5,5,0,0,1-5,5ZM1.667,5v8.333A3.337,3.337,0,0,0,5,16.667h8.333a3.337,3.337,0,0,0,3.333-3.333V5a3.337,3.337,0,0,0-3.333-3.334H5A3.338,3.338,0,0,0,1.667,5Zm4.59,7.076A4.164,4.164,0,1,1,9.2,13.3,4.161,4.161,0,0,1,6.256,12.076Zm.713-4.07a2.5,2.5,0,1,0,2.6-1.348A2.527,2.527,0,0,0,9.2,6.631,2.487,2.487,0,0,0,6.97,8.006Zm6.191-2.833a.833.833,0,1,1,.589.244A.834.834,0,0,1,13.161,5.173Z"
                                    transform="translate(0.833 0.833)" fill="#7f7f7f"/>
                            </svg>
                        </a>
                        <a href="https://x.com/?lang=en">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20.004" height="20" viewBox="0 0 20.004 20">
                                <g data-name="feather-icon/twitter" transform="translate(0.002)">
                                    <rect data-name="Bounding Box" width="20" height="20" fill="rgba(255,255,255,0)"/>
                                    <path
                                        d="M6.894,16.644A13.387,13.387,0,0,1,.431,14.9a.834.834,0,0,1,.4-1.562H.869c.118,0,.237.007.354.007a8.925,8.925,0,0,0,3.708-.813,8.043,8.043,0,0,1-3.59-4.4A9.651,9.651,0,0,1,1.329,2.55a8.74,8.74,0,0,1,.412-1.214A.833.833,0,0,1,3.184,1.2,8.049,8.049,0,0,0,8.914,4.574l.255.023,0-.2A4.567,4.567,0,0,1,16.78,1.162a8.239,8.239,0,0,0,1.909-1,.827.827,0,0,1,.478-.155.852.852,0,0,1,.663.326.811.811,0,0,1,.149.707,7.28,7.28,0,0,1-1.662,3.145c.012.138.019.276.019.408a13.328,13.328,0,0,1-.922,4.987A11.157,11.157,0,0,1,6.894,16.644ZM2.839,3.378a7.847,7.847,0,0,0,.086,4.238,6.928,6.928,0,0,0,4.081,4.131.833.833,0,0,1,.13,1.451,10.505,10.505,0,0,1-3.025,1.414,10.962,10.962,0,0,0,2.786.367,9.566,9.566,0,0,0,6.869-2.807,10.5,10.5,0,0,0,2.9-7.576,2.817,2.817,0,0,0-.052-.538.834.834,0,0,1,.233-.75,5.6,5.6,0,0,0,.515-.583l-.285.1-.288.091a.831.831,0,0,1-.868-.25,2.9,2.9,0,0,0-5.088,1.953V5.45a.829.829,0,0,1-.812.833c-.084,0-.169,0-.253,0A9.659,9.659,0,0,1,6,5.525,9.669,9.669,0,0,1,2.839,3.378Z"
                                        transform="translate(-0.002 1.658)" fill="#7f7f7f"/>
                                </g>
                            </svg>
                        </a>
                        <a href="https://www.youtube.com/">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20.001" height="20" viewBox="0 0 20.001 20">
                                <g data-name="feather-icon/youtube" transform="translate(0)">
                                    <rect data-name="Bounding Box" width="20" height="20" fill="rgba(255,255,255,0)"/>
                                    <path
                                        d="M9.475,14.547,8.157,14.53c-.7-.013-1.348-.031-1.934-.053l-.592-.025a16.853,16.853,0,0,1-3.019-.316A3.189,3.189,0,0,1,.4,11.881,25.065,25.065,0,0,1,0,7.3,24.913,24.913,0,0,1,.408,2.681,3.168,3.168,0,0,1,2.618.411,17.815,17.815,0,0,1,5.8.089L6.887.049C7.536.029,8.205.016,8.876.008L9.8,0h.484L11.4.01c.584.007,1.173.02,1.748.036l.583.018a21.6,21.6,0,0,1,3.668.317A3.158,3.158,0,0,1,19.6,2.7,25.076,25.076,0,0,1,20,7.289a24.8,24.8,0,0,1-.408,4.58,3.164,3.164,0,0,1-2.209,2.269,16.78,16.78,0,0,1-3.014.315l-.592.025c-.586.023-1.237.041-1.934.053l-1.318.017ZM9.358,1.669c-.816.007-1.6.021-2.32.042l-1.109.04a18.192,18.192,0,0,0-2.868.266A1.468,1.468,0,0,0,2.037,3.031,23.455,23.455,0,0,0,1.667,7.3,23.669,23.669,0,0,0,2.018,11.5a1.488,1.488,0,0,0,1.031,1.024,18.758,18.758,0,0,0,2.977.273l.881.032c.374.011.793.022,1.282.031l1.3.017h1.026l1.3-.017c.488-.009.907-.019,1.282-.031l.881-.032.736-.035a14.14,14.14,0,0,0,2.228-.235,1.468,1.468,0,0,0,1.024-1.012,23.446,23.446,0,0,0,.37-4.232,23.255,23.255,0,0,0-.358-4.234,1.483,1.483,0,0,0-1.006-1.06,17.158,17.158,0,0,0-2.524-.232l-.776-.031c-.681-.023-1.453-.041-2.3-.053l-1.092-.009H9.8ZM7.545,10.616a.823.823,0,0,1-.254-.6V4.566a.835.835,0,0,1,.835-.834.822.822,0,0,1,.41.11l4.792,2.725a.833.833,0,0,1,0,1.449L8.537,10.74a.821.821,0,0,1-.411.111A.845.845,0,0,1,7.545,10.616ZM8.958,8.583l2.272-1.292L8.958,6Z"
                                        transform="translate(0 2.501)" fill="#7f7f7f"/>
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</section>

<!-- Tastebite Scripts -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/html5.min.js') }}"></script>
<script src="{{ asset('js/sticky.min.js') }}"></script>
<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('js/masonry.min.js') }}"></script>
<script src="{{ asset('js/tastebite-scripts.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dropdownLinks = document.querySelectorAll('[data-bs-toggle="dropdown"]');
        dropdownLinks.forEach(link => {
            link.addEventListener('click', function (event) {
                // If the href is set and not '#', follow the link
                if (this.getAttribute('href') && this.getAttribute('href') !== '#') {
                    window.location.href = this.getAttribute('href');
                } else {
                    event.preventDefault(); // Keep default dropdown behavior
                }
            });
        });
    });

</script>

</body>
</html>
