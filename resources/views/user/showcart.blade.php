<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="Sistem Photocard Terpadu">
    <meta name="keywords" content="photocard, card, grup, beli">

    <!-- SITE TITLE -->
    <title>@yield('title', 'Binggo Photocard')</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/bootstrap.min.css') }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assetsUser/webfonts/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/webfonts/themify-icons.css') }}">

    <!-- Owl Carousel -->
    <link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.theme.css') }}">

    <!-- Mobile Menu -->
    <link rel="stylesheet" href="{{ asset('assetsUser/js/jquery-simple-mobilemenu.css') }}">

    <!-- Magnific -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/magnific-popup.css') }}">

    <!-- Animate -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/animate.css') }}">

    <!-- Style -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">

    <style type ="text/css">
    
    .center{
        margin: auto;
        width: 50%;
        text-align: center;
        padding: 30px;
    }
    table,th,td{
        border: 1px solid grey;
    }
    .th_deg
    {
        font-size: 30px;
        padding: 10px;
        background-color: skyblue;
    }
    .img_deg
    {
        height: 200px;
        width: 200px;
    }
    .total_deg
    {
        font-size: 20px;
        padding: 40px;
    }



    </style>

    @stack('styles')
</head>

<body data-spy="scroll" data-offset="80">

    <!-- START PRELOADER -->
    <div class="preloaders">
        <span class="loader"></span>
    </div>
    <!-- END PRELOADER -->


    <!-- ============================================================
         NAVBAR
    ============================================================ -->

    <nav class="navbar navbar-expand-lg" id="nav">
        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="{{ route('user.beranda') }}">
                <div class="blogo">
                    <div class="bico">
                        <img src="{{ asset('assetsUser/img/logo-hxh.jpg') }}"
                              alt="Binggo Logo"
                              class="navbar-logo">
                     </div>
                    <div>
                        <div class="bname">Bing<span>go</span></div>
                        <div class="bsub">Photocard Selling</div>
                    </div>
                </div>
            </a>

            <!-- MOBILE BUTTON -->
            <button class="navbar-toggler border-0"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navmenu">

                <i class="fas fa-bars"
                   style="color:var(--primary);font-size:1.35rem;"></i>
            </button>

            <div class="collapse navbar-collapse" id="navmenu">

                <!-- MENU NAVBAR -->
                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('user.beranda') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#menu">
                            Card
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">
                            Reviews
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact-section">
                            Contact
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{url('show_cart')}}">
                            Cart
                        </a>
                    </li>

                </ul>


                <!-- SEARCH DAN ORDER -->
                <div class="d-flex align-items-center gap-1 flex-wrap">

                    <button id="navSearchBtn" title="Search">
                        <i class="fas fa-search"></i>
                    </button>

                    <a href="#menu" class="nav-link nav-cta">
                        <i class="fas fa-shopping-bag me-1"></i>
                        Order Now
                    </a>

                </div>


                <!-- LOGIN / REGISTER / USER / LOGOUT -->
                <div class="d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0 flex-wrap">

                    {{-- Tampil hanya untuk tamu --}}
                    @guest

                        <a href="{{ route('login') }}" class="header-btn">
                            Sign In
                        </a>

                        <a href="{{ route('register') }}" class="btn_one">
                            Sign Up
                        </a>

                    @endguest


                    {{-- Tampil hanya untuk pengguna yang sudah login --}}
                    @auth

                        @if (Auth::user()->isAdmin())

                            <a href="{{ route('admin.dashboard') }}"
                               class="header-btn">
                                Admin
                            </a>

                        @else

                             <span class="header-btn">
                                <a href="{{ route('profile.edit') }}">Halo, {{ Str::before(Auth::user()->name, ' ') }}</a>
                            </span>

                        @endif


                        <!-- LOGOUT -->
                        <form action="{{ route('logout') }}"
                              method="POST"
                              class="d-inline">

                            @csrf

                            <a href="{{ route('logout') }}"
                               class="btn_one"
                               style="padding: 12px 20px;"
                               onclick="event.preventDefault(); this.closest('form').submit();">

                                Logout

                            </a>

                        </form>

                    @endauth

                </div>

            </div>
        </div>
    </nav>


    <!-- START MAIN CONTENT -->
    @yield('content')
    @if (session()->has('message'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <div class="center">
        <table>
            <tr>
                <th class="th_deg">Photocard nama</th>
                <th class="th_deg">Quantity</th>
                <th class="th_deg">Harga</th>
                <th class="th_deg">Gambar</th>
                <th class="th_deg">Aksi</th>
            </tr>
            <?php $totalharga = 0; ?>

            @foreach($cart as $cart)

            <tr>
                <td>{{ $cart->nama_member }}</td>
                <td>{{ $cart->quantity }}</td>
                <td>Rp {{ $cart->harga }}</td>
                <td><img class="img_deg" src="{{ $cart->image_url }}" alt="{{ $cart->nama_member }}" style="width: 100px; height: auto;"></td>
                <td>
                    <a href="{{url('remove_cart/'.$cart->id)}}" onclick="return confirm('Apakah Anda yakin ingin menghapus card ini dari keranjang?');" class="btn btn-danger btn-sm" >Hapus</a>
                </td>
            </tr>

            <?php $totalharga += $cart->quantity * $cart->harga; ?>
            @endforeach
        </table>

        <div>
            <h1 class = "total_deg">Total Harga : Rp {{ $totalharga }}</h1>

        </div>

        <div>
            <h1 style="font-size: 25px; padding-bottom: 15px;">Pembayaran</h1>
            <form action="{{ url('cod') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger">COD</button>
            </form>

            <form action="{{ url('card') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger">Card</button>
            </form>
        </div>


    </div>
    <!-- END MAIN CONTENT -->


    <!-- FOOTER -->
    <footer>
        <div class="container">

            <div class="row g-5">

                <!-- FOOTER BRAND -->
                <div class="col-lg-4">

                    <div class="fnm">Bing<span>go</span></div>

                    <p class="fdesc">
                        We bring the best photocard selling in the world,
                        we sell with love.
                    </p>

                    <div class="fsoc">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>

                </div>


                <!-- QUICK LINKS -->
                <div class="col-sm-6 col-lg-2">

                    <div class="ftit">Quick Links</div>

                    <ul class="flinks ps-0">
                        <li><a href="#hero"><i class="fas fa-chevron-right"></i>Home</a></li>
                        <li><a href="#about"><i class="fas fa-chevron-right"></i>About Us</a></li>
                        <li><a href="#menu"><i class="fas fa-chevron-right"></i>Our Card</a></li>
                        <li><a href="#contact-section"><i class="fas fa-chevron-right"></i>Contact</a></li>
                    </ul>

                </div>


                <!-- COLLECTION -->
                <div class="col-sm-6 col-lg-2">

                    <div class="ftit">Our Colection</div>

                    <ul class="flinks ps-0">
                        <li><a href="#menu"><i class="fas fa-chevron-right"></i>NCT</a></li>
                        <li><a href="#menu"><i class="fas fa-chevron-right"></i>Lngshot</a></li>
                        <li><a href="#menu"><i class="fas fa-chevron-right"></i>Anime</a></li>
                        <li><a href="#menu"><i class="fas fa-chevron-right"></i>Donghua</a></li>
                        <li><a href="#menu"><i class="fas fa-chevron-right"></i>Thai</a></li>
                    </ul>

                </div>


                <!-- CONTACT -->
                <div class="col-lg-4">

                    <div class="ftit">Get In Touch</div>

                    <div class="fci">
                        <div class="fciico">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="fciinfo">
                            <strong>Address</strong>
                            42 Flavor Street, Manhattan, NY 10001
                        </div>
                    </div>

                    <div class="fci">
                        <div class="fciico">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="fciinfo">
                            <strong>Phone</strong>
                            +1 (800) 123-4567
                        </div>
                    </div>

                    <div class="fci">
                        <div class="fciico">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="fciinfo">
                            <strong>Email</strong>
                            hello@binggo.com
                        </div>
                    </div>

                    <div class="fci">
                        <div class="fciico">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="fciinfo">
                            <strong>Hours</strong>
                            Wed - Sun: 09 AM - 11 PM
                        </div>
                    </div>

                </div>

            </div>
        </div>


        <!-- FOOTER BOTTOM -->
        <div class="fbot">

            <div class="container">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <p>
                        &copy; 2026 <span>Binggo Card</span>.
                        All Rights Reserved by
                        <a target="_blank"
                           class="mx-0 fw-bold text-success"
                           href="https://bestwpware.com/">
                            Bestwpware
                        </a>.

                        Made with <span><i class="fas fa-heart"></i></span>

                        <br>

                        Distributed by
                        <a target="_blank"
                           class="mx-0 fw-bold text-success"
                           href="https://themewagon.com">
                            ThemeWagon
                        </a>
                    </p>

                    <div>
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms</a>
                        <a href="#">Cookies</a>
                    </div>

                </div>

            </div>
        </div>

    </footer>

    <!-- BACK TO TOP -->
    <button id="btt" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <i class="fas fa-chevron-up"></i>
    </button>


    <!-- JAVASCRIPT -->

    <!-- jQuery -->
    <script src="{{ asset('assetsUser/js/jquery-3.7.1.min.js') }}"></script>

    <!-- Bootstrap 5 -->
    <script src="{{ asset('assetsUser/js/bootstrap.bundle.min.js') }}"></script>

    <!-- AOS -->
    <script src="{{ asset('assetsUser/js/aos.js') }}"></script>

    <!-- Swiper -->
    <script src="{{ asset('assetsUser/js/swiper-bundle.min.js') }}"></script>

    <!-- Magnific Popup -->
    <script src="{{ asset('assetsUser/js/jquery.magnific-popup.min.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assetsUser/js/main.js') }}"></script>

</body>
</html>
