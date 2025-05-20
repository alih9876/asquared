<style>
    #spinner-login, #tick-login{
        display: none;
    }
    #spinner-login{
        position: absolute;
        /* top: 0; */
        width: 25px;
        height: 25px;
    }
    .btn {
        width: 15%;
        padding: 5px;
        border: none;
        border-radius: 4px;
        margin: 5px 0;
        opacity: 0.85;
        display: inline-block;
        font-size: 17px;
        line-height: 20px;
        text-decoration: none; /* remove underline from anchors */
    }
    .separator {
        display: flex;
        align-items: center;
        text-align: center;
    }

    .separator::before,
    .separator::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e6e8ec;
    }

    .separator:not(:empty)::before {
        margin-right: .25em;
    }

    .separator:not(:empty)::after {
        margin-left: .25em;
    }
    /* add appropriate colors to fb, twitter and google buttons */
    .fb {
        background-color: #3B5998;
        color: white;
    }

    .twitter {
        background-color: #55ACEE;
        color: white;
    }

    .google {
        background-color: #dd4b39;
        color: white;
    }
</style>

<div class="visible-xs">
    <div class="top-bar fixed">
        <div class="logo-left">
            <a href="{{ route('public.single') }}">
                <img  alt="{{ theme_option('site_name') }}"  title="{{ theme_option('site_name') }}"  src="{{ Theme::asset()->url('images/logo-blue.svg') }}" class="img-responsive">
            </a>
        </div>
        <div class="logo-right">

            <ul class="mobile-view clearfix">
                <!-- <li>
                  <div class="dropdown">
                    <button type="button" class="btn btn-transparent dropdown-toggle" id="lang-sres" data-toggle="dropdown">
                      <img src="{{ Theme::asset()->url('images/lang.png') }}" class="flag"> EN
                    </button>
                    <div class="dropdown-menu" id="english-res">
                      <a class="dropdown-item" href="#"> <img src="{{ Theme::asset()->url('images/lang.png') }}" class="flag"> EN</a>
                      <a class="dropdown-item" href="#"><img src="{{ Theme::asset()->url('images/flag-2.png') }}" class="flag"> UAE</a>
        
                    </div>
                  </div>
                </li> -->
                <li class="log-btn">
                    <a href="#" class="button dropbtn" data-toggle="modal" data-target="#contactModal">Get In Touch</a>
                </li>
                    @guest
                
                
                @endguest  
                <li>  <a class="nav-button"><span id="nav-icon3"><span class="wid"></span><span></span><span class="white"></span><span class="wid"></span></span></a></li>


        <!-- <li>  <a href="#"><i class="fa fa-user-circle-o" aria-hidden="true"></i></a></li> -->
            </ul>
        </div>
    </div>
    <div class="clearfix"></div>
</div>
<div class="mr pl-0">
    <div class="fix">
        <div class="row" style="width: 100%; margin-left:0px !important;">
            <div class="col-md-4 col-sm-4 d-n-xs">
                <div class="top-logo">
                    <a href="{{ route('public.single') }}">
                        <img  alt="{{ theme_option('site_name') }}"  title="{{ theme_option('site_name') }}"  src="{{ Theme::asset()->url('images/logo-blue.svg') }}" class="img-responsive">
                    </a>
                </div>
            </div>
            <div class="col-md-8 col-sm-8 d-n-xs ">
                <ul class="top-area"><li><a href="tel:{{ theme_option('hotline') }}" class="number"><i class="fa fa-phone"></i>&nbsp;&nbsp;{{ theme_option('hotline') }}</a></li>
                    <li><a href="mailto:{{ theme_option('email') }}"  class="email"><i class="fa fa-envelope"></i>&nbsp;&nbsp; {{ theme_option('email') }}</a></li>
                    <li class="">
                    <a href="#" class="button dropbtn" data-toggle="modal" data-target="#contactModal">Get In Touch</a>
                </li>


                    @guest
                    <li class="">
                        <a href="#" class="button dropbtn" data-toggle="modal" data-target="#loginModal">Login</a>
                        <!-- <ul class="dropdown">
                          <li class="mr-0"><p>Sign in or register to sync your favorite properties across devices</p></li>
                          <li class="mr-0 mt-4 mb-4"><a href="#"  class="loginbtn">Login</a></li>
                          <li class="mr-0"><a href="#"  class="mt-3 atag" data-toggle="modal" data-target="#registerModal">Create account</a></li>
                        </ul> -->

                    </li>


                    @else
                    <li>
                        <div class="dropdown profile-dropdown">
                            <!--<a class="dropdown-toggle" href="#" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ auth()->user()->avatar_url }}" class="br-100 v-mid mr1" >
                                <span>Welcome, {{Auth()->user()->first_name}}</span>
                            </a>-->
                            <a class="dropdown-select profile-dropdown-toggle" href="#" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ auth()->user()->avatar_url }}" class="br-100 v-mid mr1" >
                                <span>Welcome, {{Auth()->user()->first_name}}</span>
                            </a>

                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" href="{{url('client/my-account')}}"><i class="fa fa-user-o mr-1" aria-hidden="true"></i> Profile</a>
                                <a class="dropdown-item" href="{{url('client/bookings')}}"><i class="fa fa-eye mr-1" aria-hidden="true"></i> Your viewings</a>
                                <a class="dropdown-item" href="{{url('client/offers')}}"><i class="fa fa-calendar mr-1" aria-hidden="true"></i> Your Bookings</a>
                                <a class="dropdown-item"  href="/client/logout"><i class="fa fa-sign-out mr-1" aria-hidden="true"></i> Logout</a>
                            </div>
                        </div>
                    </li>



                    @endguest

                    <!-- <li>
                     <div class="dropdown">
                      <button type="button" class="btn btn-transparent dropdown-toggle" id="lang-s" data-toggle="dropdown">
                        <img src="{{ Theme::asset()->url('images/lang.png') }}" class="flag"> EN
                      </button>
                      <div class="dropdown-menu" id="english">
                        <a class="dropdown-item" href="#"> <img src="{{ Theme::asset()->url('images/lang.png') }}" class="flag"> EN</a>
                        <a class="dropdown-item" href="#"><img src="{{ Theme::asset()->url('images/flag-2.png') }}" class="flag"> UAE</a>
                  
                      </div>
                    </div>
                  </li> -->
                </ul>

            </div>

            <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">

                        <div class="">
                            <h5 class="modal-title" id="exampleModalLabel">Sign in</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">X</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="" id="loginForm" method="post" >
                                @csrf
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <a href="{{route('public.index')}}/auth/facebook" class="fb btn">
                                                <i class="fa fa-facebook fa-fw"></i> Login with Facebook
                                            </a>
                                            <a href="{{route('public.index')}}/auth/google" class="google btn"><i class="fa fa-google fa-fw">
                                                </i> Login with Google
                                            </a>
                                        </div>
                                    </div>
                                    <div class="separator">Or</div>
                                    <label for="uname"><b>Email</b></label>
                                    <input class="mb-3" type="text" placeholder="Enter Username" name="email" required>

                                    <label for="psw"><b>Password</b></label>
                                    <input class="mb-3" type="password" placeholder="Enter Password" name="password" required>
                                    <div class="alert alert-success" style="display:none;" id="alert-success">Logged in successfully!</div>
                                    <div class="alert alert-danger" style="display:none;" id="alert-danger"></div>
                                    <div align="center" style="display: none;" id="resend-link"><a class="" href="#"><h6>Resend Activation Link</h6></a></div>
                                    <button type="button" class="button loginbutton" onclick="doLogin()">
                                        <div class="spinner-border" id="spinner-login" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        <svg id="tick-login" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                        <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                                        </svg>
                                        Login
                                    </button>

                                </div>
                            </form>
                        </div>
                        <div class="container text-center mt-5">
                            <span>Need an account? </span>
                            <a href="#" data-toggle="modal" data-target="#registerModal" class="mt-3 atag">Register Now</a>
                        </div>

                    </div>
                </div>
            </div>


            <div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="">
                            <h5 class="modal-title" id="exampleModalLabel">Create New Account</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">X</span>
                            </button>
                        </div>
                        <div class="modal-header"></div>
                        <div class="modal-body">
                            <form id="registerForm"  method="post">
                                @csrf
                                <div  class="alert  alert-danger" id="registerFormErrors" style="display:none;">
                                </div>
                                <div  class="alert  alert-success" id="registerFormSuccess" style="display:none;">
                                </div>
                                <div class="container d-flex">

                                    <div>
                                        <label for="uname"><b>First Name</b></label>
                                        <input class="mb-3" type="text" placeholder="Enter First name" name="first_name" required>
                                    </div>

                                    <div class="ml-3">
                                        <label for="psw"><b>Last Name</b></label>
                                        <input class="mb-3" type="text" placeholder="Enter Last name" name="last_name" required>
                                    </div>

                                </div>
                                <div class="container">
                                    <label for="uname"><b>Email</b></label>
                                    <input class="mb-3" type="text" placeholder="Enter your email" name="email" required>

                                    <label for="psw"><b>Password</b></label>
                                    <input class="mb-3" type="password" placeholder="Enter Password" name="password" required>

                                    <button type="button" id="registerModalBtn" class="button loginbutton">Create Account</button>

                                </div>
                            </form>
                        </div>
                        <div class="container text-center mt-5">
                            <span>Already registered?</span>
                            <a href="#" data-toggle="modal" data-target="#loginModal">Login Here</a>
                        </div>
                    </div>
                </div>
            </div>

            <!--</div>-->

             <div class="modal fade" id="contactModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">X</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {!! Theme::partial('contact-partial') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
