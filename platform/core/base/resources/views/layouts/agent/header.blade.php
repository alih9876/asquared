<style type="text/css">
    .navbar-custom{
        background: #312c36;
        height: 57px;
    }
    #wrapper{
        width: 100%;
    }
    .logo-lg img{
        width: 85px;
        margin-top: -20px;
    }
    .log-lg{
        border-right:
    }
    .logo .logo-lg-text-dark {
    color: white;
    font-weight: 700;
    border-left: 1px solid;
    font-size: 22px;
    text-transform: uppercase;
    padding-left: 5px;
}
.navbar-custom .button-menu-mobile{
    line-height: 57px;
    color: white;
    height: 57px;
}
.left-side-menu {
    width: 180px;
    background: #413C46;
}
.logo-box {
    width: 180px;
    background-color: #08567b;
    height: 57px;
}
.logo {
    display: block;
    line-height: 67px;
}
.content-page {
    margin-left: 180px;
    }
    #sidebar-menu>ul>li>a i {
    display: inline-block;
    line-height: 1.0625rem;
        margin: -4px 2px 0 3px;
    text-align: center;
    vertical-align: middle;
    width: 18px;
    font-size: 18px;

}
#sidebar-menu>ul>li>a{

    color: #c3cad5;
    min-height: auto;
    padding: 10px;
    text-align: left;

}
#sidebar-menu>ul>li>a.active {
    /* color: #458bc4; */
        background: #312c36;
    color: #ffffff;
}
.dropdown-menu.show{
    padding: 10px;
    position: absolute;
    left: -149px;
    min-width: 200px;
    transform: translate3d(-99px, -106px, 0px);
    top: 0px;
    will-change: transform;
}
.dropdown-menu.show li{
    padding: 5px 5px;
}
.dropdown-menu.show li:hover{
    background: lightgray;
    cursor: pointer;
    color: white;
}
.img-sf{
    width: 8rem;
    padding: 0;
}
.images-count{
    position: absolute;
        right: 15px;
    top: -21px;
    }
    .mb-10{
        margin-bottom: 10px;
    }
    #tableLocation{
            max-height: 300px;
            min-height: 300px;
    overflow: auto;
    }
    .deleteImg{
    cursor: pointer;
}



.panel {
  box-shadow: 0 2px 0 rgba(0,0,0,0.05);
  border-radius: 0;
  border: 0;
  margin-bottom: 24px;
}

.panel-dark.panel-colorful {
  background-color: #3b4146;
  border-color: #3b4146;
  color: #fff;
}

.panel-danger.panel-colorful {
  background-color: #f76c51;
  border-color: #f76c51;
  color: #fff;
}

.panel-primary.panel-colorful {
  background-color: #5fa2dd;
  border-color: #5fa2dd;
  color: #fff;
}

.panel-info.panel-colorful {
  background-color: #4ebcda;
  border-color: #4ebcda;
  color: #fff;
}

.panel-body {
  padding: 25px 20px;
}

.panel hr {
  border-color: rgba(0,0,0,0.1);
}

.mar-btm {
  margin-bottom: 15px;
}

.small, small {
  font-size: 85%;
}

.text-sm {
  font-size: .9em;
}

.text-thin {
  font-weight: 300;
}

.text-semibold {
  font-weight: 600;
}
</style>
<div class="navbar-custom">
    <ul class="list-unstyled topnav-menu float-right mb-0">
        <li class="dropdown notification-list">
            <a style="color: white;background-image: linear-gradient(#b1b1a6,white);line-height: 57px !important;" class="nav-link dropdown-toggle nav-user mr-0" data-toggle="dropdown" href="{{route('access.logout')}}" role="button" aria-haspopup="false" aria-expanded="false"> <i class="fa fa-power-off"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right profile-dropdown " style="background-image: linear-gradient(#b1b1a6,white);">
            <!-- item-->
<!--                             <div class="dropdown-header noti-title">
                                <h6 class="text-overflow m-0">Welcome !</h6>
                            </div> -->

                            <!-- item-->
<!--                             <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="mdi mdi-account-outline"></i>
                                <span>Profile</span>
                            </a> -->

                            <!-- item-->
<!--                             <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="mdi mdi-settings-outline"></i>
                                <span>Settings</span>
                            </a> -->

                            <!-- item-->
                           <!--  <a href="javascript:void(0);" class="dropdown-item notify-item">
                                <i class="mdi mdi-lock-outline"></i>
                                <span>Lock Screen</span>
                            </a> -->

                            <!--                             <div class="dropdown-divider"></div> -->

                            <!-- item-->
                            <a href="/admin/logout" class="dropdown-item notify-item">
                                <i class="mdi mdi-logout-variant"></i>
                                <span>Logout</span>
                            </a>

                        </div>
                    </li>

                    <!-- <li class="dropdown notification-list">
                        <a href="javascript:void(0);" class="nav-link right-bar-toggle">
                            <i class="mdi mdi-settings-outline noti-icon"></i>
                        </a>
                    </li> -->


                </ul>

                <!-- LOGO -->
                <div class="logo-box">
                    <a href="{{config('app.url')}}/admin" class="logo text-center logo-dark">
                        <span class="logo-lg">
                            <!-- <img src="{{ Theme::asset()->url('images/logo-white-new.png') }}" alt=""> -->
                            <img src="{{ setting('admin_logo') ? get_image_url(setting('admin_logo')) : url(config('core.base.general.logo')) }}" alt="">
                            {{--<span class="logo-lg-text-dark">--}}
                                {{--@if(Auth::check()){{Auth::user()->username}}@endif--}}
                            {{--</span>--}}
                        </span>
                        LOGO
                        <!-- <span class="logo-sm">
                            <span class="logo-lg-text-dark">Spring Field</span>
                        </span> -->
                    </a>
                </div>

                <ul class="list-unstyled topnav-menu topnav-menu-left m-0" style="background-image: linear-gradient(#b1b1a6,white);">
                    <li>
                        <button class="button-menu-mobile">
                            <i class="mdi mdi-menu"></i>
                        </button>
                    </li>

                    <!-- <li class="d-none d-sm-block">
                        <form class="app-search">
                            <div class="app-search-box">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search...">
                                    <div class="input-group-append">
                                        <button class="btn" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </li> -->
                </ul>
            </div>
