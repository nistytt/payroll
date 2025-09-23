<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | Sujanix</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/favicon.png') }}">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>

<body>
    <!-- Begin: Main -->
    <main class="_bg-offwhite">
        <header class="_joiningHeader">
            <div class="container-fluid">
                <div class="_jHeader-inner row">
                    <div class="col-4">
                    <a href="{{ url('/') }}" class="_jLogo"><img src="{{ asset('images/logo-dark.png') }}" alt=""></a>
                    </div>
                    <div class="_jRight-sec col-8 ml-auto">
                        <div class="_btnGroup text-right">
                            @if(!Request::is('login'))
                            <a href="{{ url('login') }}" class="btn _btn">Login</a>
                            @endif
                            {{-- <a href="joining" class="btn _btn active">Joining Form</a> --}}
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section class="_sectionPadding _pageBody-height">
            @yield('content')
        </section>


   </main>


    <!-- Jquery-->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/wow.js') }}"></script>
    <script src="{{ asset('js/particles.min.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    @stack('scripts')
</body>

</html>