<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="keywords" content="" />
    <title>Dashboard | Login Page </title>
    <link rel="shortcut icon" href="{{asset('image/logo.png')}}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/login.css') }}">
        <link href="{{ URL::to('admin/assets/css/app.min.css') }}" rel="stylesheet" />
        <style>
         
        </style>
</head>

<body>
    <div class="trail">
        <canvas id="world"></canvas>
    </div>
   <div class="main">

        <!-- Sing in  Form -->
        <section class="sign-in">
            <div class="container">
               <div class="main_bg">
                  <div class="site_logo">
                    <center>
                      <img src="{{ asset('logo.png') }}" alt="">
                    </center>
                     <h4>IT Plan BD</h4>
                  </div>
                   <div class="signin-content">
                    <div class="signin-image">
                        <figure><img src="{{ asset('si.jpg') }}" alt="sing up image"></figure>
                    </div>

                    <div class="signin-form">
                        <h2 class="form-title">Login</h2>
                                 <form method="POST" action="{{ route('login') }}" class="register-form" id="login-form">
                                    @csrf
                                    <div class="form-group">
                                       <label for="email">👤</label>
                                       <input type="text" name="email" id="email" class="@error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Your Email"/>
                                       @error('email')
                                             <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                             </span>
                                       @enderror
                                    </div> <!-- This closing div was missing -->
                                    
                                    <div class="form-group">
                                       <label for="password">🔒</label>
                                       <input type="password" class="@error('password') is-invalid @enderror" name="password" id="password" placeholder="Password"/>
                                       @error('password')
                                             <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                             </span>
                                       @enderror
                                    </div>
                                    
                                    <div class="form-group remember-me-container">
                                       <input type="checkbox" name="remember-me" id="remember-me" class="remember-me-checkbox" />
                                       <label for="remember-me" class="remember-me-label">Remember me</label>
                                    </div>
                                    
                                    <div class="form-group form-button">
                                       <input type="submit" name="signin" id="signin" class="form-submit" value="Log in"/>
                                    </div>
                                 </form>

                    </div>
                </div>
               </div>
            </div>
        </section>

    </div>
    <script src="{{ asset('admin/assets/js/login.js') }}"></script>
</body>

</html>

