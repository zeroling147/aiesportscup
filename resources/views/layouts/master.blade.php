<!DOCTYPE html>

<html lang="en" dir="auto">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="{{__('IE=edge')}}">
    <meta name="viewport" content="{{__('width=device-width, initial-scale=1.0')}}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title') @yield('title') | @endif {{ getvalue('site_name', config('app.name')) }}</title>
    @include('layouts.partials.css')
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @yield('extracsslibrary')

   
</head>
<body id="page-top">
    <div id="wrapper">

<!-- Side Bar Start -->
@include('layouts.partials.side-bar')
<!-- Side Bar End -->
<div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                    <!-- header start -->
                    @include('layouts.partials.header')
                    <!-- header end -->
                    <!-- erp-state-overview-section start -->
                    <main class="content-wrapper">
                    @yield('main_content')
                    </main>
            </div>
            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto text-muted">
                        <span>Copyright &copy; {{ getvalue('site_name', 'Your Website') }} {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
          
    <!-- erp-state-overview-section end -->
    @stack('modal')

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


     <!-- Scroll to Top Button-->
     <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
</div>
<script>
    var site_url = "{{url('')}}";
</script>
@include('layouts.partials.script')
@yield('extraJs')


<script>
    $(document).ready(function() {
        // Toggle the side navigation
        $("#sidebarToggle, #sidebarToggleTop").on('click', function(e) {
            e.preventDefault();
            $("body").toggleClass("sidebar-toggled");
            $("#adminSidebar").toggleClass("collapsed");
            $("#adminTopbar").toggleClass("sidebar-collapsed");
            $("#content-wrapper").toggleClass("sidebar-collapsed");
            
            if ($("body").hasClass("sidebar-toggled")) {
                $('.sidebar .collapse').collapse('hide');
            }
        });
        
        // Mobile responsiveness
        function checkScreenSize() {
            if (window.innerWidth < 768) {
                $("#adminSidebar").addClass("collapsed");
                $("#adminTopbar").addClass("sidebar-collapsed");
                $("#content-wrapper").addClass("sidebar-collapsed");
            }
        }
        
        // Call on page load
        checkScreenSize();
        
        // Call on window resize
        $(window).resize(checkScreenSize);
       
        // Scroll to top button appear
        $(document).on('scroll', function() {
            var scrollDistance = $(this).scrollTop();
            if (scrollDistance > 100) {
                $('.scroll-to-top').fadeIn();
            } else {
                $('.scroll-to-top').fadeOut();
            }
        });
        
        // Smooth scrolling using jQuery easing
        $(document).on('click', 'a.scroll-to-top', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 'easeInOutExpo');
        });

        
    });
    </script>


    </div>
</body>
</html>
