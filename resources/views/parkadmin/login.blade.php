<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login</title>
    <link href="{{asset('admin_assets/css/font-face.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/font-awesome-4.7/css/font-awesome.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/font-awesome-5/css/fontawesome-all.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/mdi-font/css/material-design-iconic-font.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/vendor/bootstrap-4.1/bootstrap.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('admin_assets/css/theme.css')}}" rel="stylesheet" media="all">

</head>

<body class="animsition">
<div id="popup_login">
    <div class="page-wrapper">
        <div class="page-content--bge5">
            <div class="container">
                <div class="login-wrap">
                    <div class="login-content">
                        <div class="login-logo">
                            <h3> Parking Area Admin</h3>
                        </div>
                        <div class="login-form">
                            <form action="{{route('parkadmin.auth')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input class="au-input au-input--full" type="email" name="email" placeholder="Email" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input class="au-input au-input--full" type="password" name="password" placeholder="Password" required>
                                </div>
                                
                                <button class="au-btn au-btn--block au-btn--green m-b-20" type="submit">sign in</button>
                                <p class="aa-lost-password"><a href="javascript:void(0)" onclick="forgot_password()">Lost your password?</a><a href="{{url('parkadmin/register')}}"><span style="color:red">Register</span></a></p>
                                 @if(session()->has('error'))
                                <div class="sufee-alert alert with-close alert-danger alert-dismissible fade show">
                                    {{session('error')}}  
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div> 
                                @endif 	
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </div>
    
          <div id="popup_forgot" style="display:none;">
          <div class="page-wrapper">
        <div class="page-content--bge5">
            <div class="container">
                <div class="login-wrap">
                    <div class="login-content">
                        <div class="login-logo">
            <h4>Forgot Password</h4>
            <form class="aa-login-form" id="frmForgot">
            @csrf
            <div class="form-group">
              <label for="">Email address<span>*</span></label></div>
              <input type="email"class="au-input au-input--full" placeholder="Email" name="str_forgot_email" required>
              <button class="btn btn-primary" type="submit" id="btnForgot">Submit</button>
              <br><br>
              <div style="color:red" id="forgot_msg"></div>
             
              <div class="aa-register-now">
                Login Form?<a href="javascript:void(0)" onclick="show_login_popup()">Login now!</a>
              </div>
              @csrf
            </form>
          </div> </div>
                </div>
            </div>
        </div>

    </div>
    </div>

   
   <!-- jQuery library -->
 
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js" type="text/javascript"></script>
   <script type="text/javascript" src="{{asset('admin_assets/js/custom.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/bootstrap.js')}}"></script>  
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.smartmenus.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.smartmenus.bootstrap.js')}}"></script>  
  <script type="text/javascript" src="{{asset('admin_assets/js/sequence.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/sequence-theme.modern-slide-in.js')}}"></script>  
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.simpleGallery.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/jquery.simpleLens.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/slick.js')}}"></script>
  <script type="text/javascript" src="{{asset('admin_assets/js/nouislider.js')}}"></script>
 
      
</body>
</html>
