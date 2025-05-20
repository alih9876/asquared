

<div class="left-side-menu" style="left: 0px;top: 55px; background-image: linear-gradient(#005780, #00dcfff5);">

<!--
                <div class="user-box">
                        <div>
                            <img src="{{asset('public/themes/flex-home/images/logo.png')}}" alt="" class="avatar-md rounded-circle">
                        </div>
                    </div> -->

            <!--- Sidemenu -->
            <div id="sidebar-menu">

                <ul class="metismenu" id="side-menu" style="border-bottom:0">

                    <!-- <li class="menu-title">Navigation</li> -->
    <?php  $user = auth()->user()->role_id;?>
                    <li>

                        <a href="{{url('admin')}}">
                            <i class="ti-home"></i>
                            <span>{{$user}} Dashboard </span>
                        </a>

                    </li>
                    @if($user != 5)
                    <li>
                        <a href="{{url('admin/properties')}}">
                            <i class="fa fa-home"></i>
                            <span> Properties </span>
                        </a>
                    </li>
                    @endif
                    <li>
                        <a href="{{url('admin/bookings')}}">
                            <i class="fa fa-home"></i>
                            <span> Bookings </span>
                        </a>
                    </li>
                    <li>
                        <a href="{{url('admin/offers')}}">
                            <i class="fa fa-home"></i>
                            <span> Offers </span>
                        </a>
                    </li>

                </ul>

            </div>
            <!-- End Sidebar -->

            <div class="clearfix"></div>


    </div>
