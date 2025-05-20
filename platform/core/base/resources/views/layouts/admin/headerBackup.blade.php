<header id="topnav">
    <!-- Topbar Start -->
    <div class="navbar-custom">
        <div class="container-fluid">
            <ul class="list-unstyled topnav-menu float-right mb-0">

                <li class="dropdown notification-list">
                    <!-- Mobile menu toggle-->
                    <a class="navbar-toggle nav-link">
                        <div class="lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </a>
                    <!-- End mobile menu toggle-->
                </li>

                            <!-- <li class="dropdown d-none d-lg-block">
                                <a class="nav-link dropdown-toggle mr-0" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <img src="{{asset('themes/new_theme/assets/images/flags/us.jpg')}}" alt="user-image" height="12"> <span class="align-middle d-none d-xl-inline-block ml-2">English <i class="mdi mdi-chevron-down"></i> </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <img src="{{asset('themes/new_theme/assets/images/flags/spain.jpg')}}" alt="user-image" class="mr-2" height="12"> <span class="align-middle">Spanish</span>
                                    </a>


                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <img src="{{asset('themes/new_theme/assets/images/flags/italy.jpg')}}" alt="user-image" class="mr-2" height="12"> <span class="align-middle">Italian</span>
                                    </a>
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <img src="{{asset('themes/new_theme/assets/images/flags/french.jpg')}}" alt="user-image" class="mr-2" height="12"> <span class="align-middle">French</span>
                                    </a>

                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <img src="{{asset('themes/new_theme/assets/images/flags/russia.jpg')}}" alt="user-image" class="mr-2" height="12"> <span class="align-middle">Russian</span>
                                    </a>
                                </div>
                            </li> -->

                            <!-- <li class="dropdown notification-list">
                                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <i class="mdi mdi-bell noti-icon"></i>
                                    <span class="badge badge-danger rounded-circle noti-icon-badge">4</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right dropdown-lg">

                                   
                                    <div class="dropdown-item noti-title">
                                        <h5 class="font-16 m-0">
                                                        <span class="float-right">
                                                            <a href="" class="text-dark">
                                                                <small>Clear All</small>
                                                            </a>
                                                        </span>Notification
                                                    </h5>
                                    </div>

                                    <div class="slimscroll noti-scroll">

                                       
                                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                                            <div class="notify-icon bg-success"><i class="mdi mdi-comment-account-outline"></i></div>
                                            <p class="notify-details">Caleb Flakelar commented on Admin<small class="text-muted">1 min ago</small></p>
                                        </a>

                                       
                                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                                            <div class="notify-icon bg-info"><i class="mdi mdi-account-plus"></i></div>
                                            <p class="notify-details">New user registered.<small class="text-muted">5 hours ago</small></p>
                                        </a>

                                       
                                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                                            <div class="notify-icon bg-danger"><i class="mdi mdi-heart"></i></div>
                                            <p class="notify-details">Carlos Crouch liked <b>Admin</b><small class="text-muted">3 days ago</small></p>
                                        </a>

                                       
                                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                                            <div class="notify-icon bg-warning"><i class="mdi mdi-comment-account-outline"></i></div>
                                            <p class="notify-details">Caleb Flakelar commented on Admin<small class="text-muted">4 days ago</small></p>
                                        </a>

                                       
                                        <a href="javascript:void(0);" class="dropdown-item notify-item">
                                            <div class="notify-icon bg-primary">
                                                <i class="mdi mdi-heart"></i>
                                            </div>
                                            <p class="notify-details">Carlos Crouch liked <b>Admin</b>
                                                <small class="text-muted">13 days ago</small>
                                            </p>
                                        </a>
                                    </div>

                                    
                                    <a href="javascript:void(0);" class="dropdown-item text-primary text-center notify-item notify-all">
                                                    View all
                                                    <i class="fi-arrow-right"></i>
                                                </a>

                                </div>
                            </li> -->

                            <li class="dropdown notification-list">
                                <a class="nav-link dropdown-toggle nav-user mr-0" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <!-- <img src="{{asset('themes/new_theme/assets/images/users/avatar-1.jpg')}}" alt="user-image" class="rounded-circle"> -->
                                    <span class="pro-user-name d-none d-xl-inline-block ml-2">
                                       <i class="fa fa-user"></i> &nbsp;&nbsp;@if(Auth::check()){{Auth::user()->username}}@endif 
                                   </span>
                               </a>
                               <!--  <div class="dropdown-menu dropdown-menu-right profile-dropdown ">
                                   
                                    <div class="dropdown-header noti-title">
                                        <h6 class="text-overflow m-0">Welcome !</h6>
                                    </div> -->

<!--                                    
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="mdi mdi-account-outline"></i>
                                        <span>Profile</span>
                                    </a>

                                   
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="mdi mdi-settings-outline"></i>
                                        <span>Settings</span>
                                    </a>

                                   
                                    <a href="javascript:void(0);" class="dropdown-item notify-item">
                                        <i class="mdi mdi-lock-outline"></i>
                                        <span>Lock Screen</span>
                                    </a>
                                -->
                                    <!-- <div class="dropdown-divider"></div>

                                   
                                    <a href="" class="dropdown-item notify-item">
                                        <i class="mdi mdi-logout-variant"></i>
                                        <span>Logout</span>
                                    </a> -->

                                    <!-- </div> -->
                                </li>

                                <li class="dropdown notification-list">
                                    <a href="{{route('custom_logout')}}" class="nav-link right-bar-toggle">
                                        <i class="fa fa-power-off"></i>
                                    </a>
                                </li>

                            </ul>

                            <!-- LOGO -->
                            <div class="logo-box">
                                <a href="index.html" class="logo text-center">
                                    <span class="logo-lg">
                                     <!--  <img src="{{asset('themes/new_theme/assets/images/logo-light.png')}}" alt="" height="26"> -->
                                     <span class="logo-lg-text-light"><img src="http://springfield-re.com/vendor/core/images/logo_white.png"></span>
                                 </span>
                                 <span class="logo-sm">
                                    <span class="logo-sm-text-dark"><img src="http://springfield-re.com/vendor/core/images/logo_white.png"></span>
                                    <!--                                 <img src="{{asset('themes/new_theme/assets/images/logo-sm.png')}}" alt="" height="22"> -->
                                </span>
                            </a>
                        </div>

                        <div id="navigation">
                            <!-- Navigation Menu-->
                            <ul class="navigation-menu">

                                <li class="has-submenu">
                                    <a href="{{url('admin')}}">
                                        <i class="fa fa-home"></i>Dashboard
                                    </a>
                                </li>                                

                                <li class="has-submenu">
                                    <a href="#"><i class="fa fa-edit"></i> Real Estate <div class="arrow-down"></div></a>
                                    <ul class="submenu">
                                        <li><a href="{{url('admin/properties')}}">Properties</a></li>
                                    </ul>
                                </li>



                            </ul>
                            <!-- End navigation menu -->

                            <div class="clearfix"></div>
                        </div>
                        <!-- end #navigation -->

                        <div class="clearfix"></div>
                    </div>
                </div>
                <!-- end Topbar -->
            </header>



