<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin | Sujanix</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/favicon.png') }}">
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.css" integrity="sha256-bLNUHzSMEvxBhoysBE7EXYlIrmo7+n7F4oJra1IgOaM=" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    @stack('styles')
    @stack('angular')
</head>

<body>
    <!-- Begin: Main -->
    <main class="_ad-main">
        <!-- Admin Side Nav -->
        @include('layouts.sidenav')

        <!-- Admin body -->
        <div class="_ad-main-cont">

            <!-- Admin Header -->
            <header class="_ad-hdr">
                <div class="_ad-hdr-top">
                    <div class="_ad-hdr-left">
                        @isset($header_title)
                        <h2 class="_ad-title">{{ $header_title }}</h2>
                        @endisset
                    </div>
                    <div class="_ad-hdr-right">
                        <!-- Profile Div  -->
                        <div class="_user-div">
                            <div class="_userDiv-cont">
                                <span class="_ad-user-txt">
                                    <span class="_ad-user-name">{{ Auth::user()->name }}</span><br>
                                </span>
                                <span class="_ad-user-icon">
                                    <img src="{{ asset('images/user_icon.png') }}" alt="">
                                    <span class="_userLogin"></span>
                                </span>

                                <div class="_ad-user-profile">
                                    <div class="_dropDown-btn">
                                        <p class="_dropDown-text">
                                            <span class="_note-icon"><i class="fas fa-angle-down"></i></span>
                                        </p>
                                        <div class="_dropDown _ad-dropDow">
                                            <div class="_dropDown-hdr">Admin Panel</div>
                                            <div class="_dropDown-body text-center">
                                                <ul class="_notification-List" style="height: 72px">
                                                    <li><a href="{{ route('changePass') }}">Change Password</a></li>
                                                    <li>
                                                        <a href="{{ route('logout') }}"  onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">Log Out</a>
                                                        <form id="frm-logout" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                            {{ csrf_field() }}
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Admin Body  -->
            <div class="_ad-body">
                <!-- Admin Body Main -->
                @yield('content')
            </div>
        </div>
    </main>
    <!-- End: Main -->

    <!-- Footer : Begin  -->


    <!-- Jquery-->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.2.2/jquery.form.js"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/wow.js') }}"></script>
    <script src="{{ asset('js/moment.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.js" integrity="sha256-JIBDRWRB0n67sjMusTy4xZ9L09V8BINF0nd/UUUOi48=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    <script src="{{ asset('js/jquery.table2excel.js') }}"></script>

    @stack('scripts')
</body>

</html>