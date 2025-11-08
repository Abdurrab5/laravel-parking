<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('page_title')</title>
    <link href="{{asset('admin_assets/css/font-face.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/font-awesome-4.7/css/font-awesome.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/font-awesome-5/css/fontawesome-all.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/mdi-font/css/material-design-iconic-font.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/bootstrap-4.1/bootstrap.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/css/theme.css')}}" rel="stylesheet" media="all">




</head>

<body>
<div class="page-wrapper">
      

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <h3> Vehicle Parking</he>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li>
                            <a href="{{url('parkadmin/dashboard')}}">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                        </li>
						<li>
                       <a href="{{url('parkadmin/userprofile')}}">
                            <i class="fas fa-user"></i>User Profile</a></li>
                        <li>
                            <a href="{{url('parkadmin/parking')}}">
                                <i class="zmdi zmdi-parking"></i>Parking Areas</a>
                        </li>
                        <li>
                            <a href="{{url('parkadmin/staff')}}">
                               <i class="fas fa-user"></i></i></i></i>Parking Areas Staff</a>
                        </li>
						<li>
                            <a href="{{url('parkadmin/vehiclecategory')}}">
                               <i class="fas fa-user"></i></i></i></i>Vehicle Category</a>
                        </li>
						 <li>
                            <a href="{{url('parkadmin/booking_Request')}} ">
                                <i class="fas fa-tachometer-alt"></i>Booking Request</a>
                        </li>
						 <li>
                            <a href="{{url('parkadmin/revenue_manangement')}}">
                                <i class="zmdi zmdi-money-box"></i>Revenue Manangement</a>
                        </li>
						 <li>
                            <a href="{{url('parkadmin/digital_receipt')}}">
                                <i class="zmdi zmdi-receipt"></i>Digital receipt </a>
                        </li>
						 <li>
                            <a href="{{url('parkadmin/revenue_report')}}">
                                <i class="zmdi zmdi-money-box"></i>revenue report </a>
                        </li> <li>
                            <a href="{{url('parkadmin/logout')}}">
                                                    <i class="zmdi zmdi-power"></i>Logout</a>
                        </li>
						
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <form class="form-header" action="" method="POST">
                              
                            </form>
                            <div class="header-button">
                                <div class="account-wrap">
                                    <div class="account-item clearfix js-item-menu">
                                        <div class="content">
                                            <a class="js-acc-btn" href="#">Parking Area Admin</a>
                                        </div>
                                        <div class="account-dropdown js-dropdown">
                                           
                                            <div class="account-dropdown__body">
                                                <div class="account-dropdown__item">
                                                    
                                                </div>
                                                
                                            </div>
                                             <div class="account-dropdown__footer">
                                                
                                            </div>
                                            <div class="account-dropdown__footer">
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- END HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        @section('container')
                        @show
                    </div>
                </div>
            </div>
        </div>
        <!-- END PAGE CONTAINER-->

    </div>

  <!-- jQuery library -->
  
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js" type="text/javascript"></script>
 <script type="text/javascript" src="{{asset('admin_assets/js/custom.js')}}"></script>
 <script src="{{asset('admin_assets/js/bootstrap.js')}}"></script>  
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.smartmenus.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.smartmenus.bootstrap.js')}}"></script>  
  <script src="{{asset('admin_assets/js/sequence.js')}}"></script>
  <script src="{{asset('admin_assets/js/sequence-theme.modern-slide-in.js')}}"></script>  
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.simpleGallery.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.simpleLens.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/slick.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/nouislider.js')}}"></script>
   

    </body>
</html>
