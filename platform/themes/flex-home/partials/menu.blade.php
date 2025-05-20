<div class="fixed-top main-menu">
    <img src="{{ Theme::asset()->url('images/nav-building.webp') }}" class="nav-build">
    <div class="container-fluid">
        <div class="logo">
            <a href="{{ route('public.single') }}"><img src="{{ get_image_url(theme_option('logo')) }}" class="img-responsive  visible-xs"></a>
            <img src="{{ Theme::asset()->url('images/logo-white.svg') }}" class="img-responsive  d-n-xs">
        </div>
        <div class="flex-center d-n-xs">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <ul class="nav tab-menu nav-pills flex-column" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link  @if ('' == Request::segment(1) || Str::contains(Request::segment(1) . '?', '')) active @endif" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" data-url="{{route('public.index')}}" >Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  @if ('about' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'about'))  active @endif" id="profile-tab" data-toggle="tab"  href="#about" role="tab" data-url="{{route('public.about')}}"  aria-controls="about">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  @if ('properties' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'properties')) active @endif" id="property-tab" data-toggle="tab" href="#property" role="tab" aria-controls="property" data-url="{{route('public.properties')}}" >Properties </a>
                        </li>
                        <!-- <li class="nav-item">
                          <a class="nav-link @if ("social-wall" == Request::segment(1) || Str::contains(Request::segment(1) . '?', "social-wall"))  active @endif" id="social-tab" href="{{URL::to('/')}}/social-wall" @if ("social-wall" == Request::segment(1) || Str::contains(Request::segment(1) . '?', "social-wall")) aria-selected="true" @endif>Social Wall</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link  @if ('career' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'career')) show active @endif" id="career-tab" href="{{URL::to('/')}}/careers" data-url="{{route('public.careers')}}" >Career</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  @if ('services' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'services')) show active @endif" id="services-tab" data-toggle="tab"  href="#services" role="tab"  aria-controls="services" data-url="{{route('public.snagging')}}" >Services</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  @if ('blog' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'blog')) show active @endif" id="blog-tab" href="{{URL::to('/')}}/our-blog" data-url="{{route('public.blog')}}" >Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  @if ('contact' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'contact')) show active @endif" id="contact-tab" href="{{URL::to('/')}}/contact" data-url="{{route('public.contact')}}" >Contact Us</a>
                        </li>

                    </ul>
                </div>
                <!-- /.col-md-4 -->

                <div class="col-md-8"> 
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade @if ('services' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'services')) show active @endif" id="services" role="tabpanel" aria-labelledby="services-tab"> 
                            <div class="m-area">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h2>Services</h2>
                                        <ul class="v-list">
                                            <li><a href="{{URL::to('/')}}/developer-services">Developer Services</a></li>
                                            <li><a href="{{URL::to('/')}}/snagging-handover-services">Snagging & Handover Inspection Services</a></li>
                                            <li><a href="{{URL::to('/')}}/property-management-services">Property Management Services</a></li> 
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        {!! Theme::partial('menu-social') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade @if ('about' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'about') || Str::contains(Request::segment(1) . '?', 'team')) show active @endif" id="about" role="tabpanel" aria-labelledby="about-tab">
                            <div class="m-area">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h2>About Springfield</h2>
                                        <ul class="v-list">
                                            <li>
                                                <a href="{{URL::to('/')}}/about">About Us</a>
                                            </li>
                                            <li>
                                                <a href="{{URL::to('/')}}/team">Our Team</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        {!! Theme::partial('menu-social') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade @if ('' == Request::segment(1) || Str::contains(Request::segment(1) . '?', '')) show active @endif" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="m-area">
                                <div class="row">
                                    <div class="col-md-8">
                                        <a href="{{URL::to('/')}}"><h2>Springfield Home</h2></a>
                                        <p class="white">Springfield Real Estate is a family founded property services company based in Dubai. Our mandate is to provide quality service in a result-oriented fashion with a severe code of business conduct and complete transparency for our clients. Our staff and directors have been in the real estate business for decades with rich knowledge about Dubai and the surrounding Emirates.</p>

                                    </div>
                                    <div class="col-md-4">
                                        {!! Theme::partial('menu-social') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade   @if ('properties' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'properties')) show active @endif" id="property" role="tabpanel" aria-labelledby="property-tab">
                            <div class="m-area">
                                <div class="row">
                                    <div class="col-md-4">
                                        <b>Searching For</b>
                                        <ul class="v-list">
                                            <li><a href="{{URL::to('')}}/properties?type=properties&purpose=sale&property_type=&rent_cycle=&min_price=&max_price=&min_bed=&max_bed=&min_bathroom=&max_bathroom=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Sale</a></li>
                                            <li><a href="{{URL::to('')}}/properties?type=properties&purpose=rent&property_type=&rent_cycle=&min_price=&max_price=&min_bed=&max_bed=&min_bathroom=&max_bathroom=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Rent</a></li>
                                        </ul>
                                        <!-- <b>Developers</b>
                                        <ul class="v-list">
                                          <li><a href="{{URL::to('')}}/properties?location=Dubai Properties&k=Dubai Properties">Dubai Properties</a>
                                          </li>
                                          <li><a href="{{URL::to('')}}/properties?location=Meraas&k=Meraas">MERAAS</a></li>
                                          <li><a href="{{URL::to('')}}/properties?location=Akoya%20(Damac%20Hills)&k=Akoya%20(Damac%20Hills)">Damac Properties</a>
                                          </li>
                                        </ul> -->
                                        <!-- <b>FAQ’s</b>
                                        <ul class="v-list">
                                          <li><a href="#">Seller Guide</a></li>
                                          <li><a href="#">Buyer Guide</a></li>
                                          <li><a href="#">Buyer Guide</a></li>
                                        </ul> -->
                                    </div>
                                    <div class="col-md-4">
                                        <b>Dubai Areas</b>
                                        <ul class="v-list">
                                            <li><a href="{{URL::to('')}}/properties?location=Downtown%20Dubai&k=Downtown%20Dubai">Downtown Dubai</a></li>
                                            <li><a href="{{URL::to('')}}/properties?location=Akoya%20(Damac%20Hills)&k=Damac%20Hills">Damac Hills</a></li>
                                            <li><a href="{{URL::to('')}}/properties?location=Dubai%20Creek%20Harbour&k=Dubai%20Creek%20Harbour">Dubai Creek Harbour</a></li>
                                            <li><a href="{{URL::to('')}}/properties?location=Dubai%20Hills%20Estate&k=Dubai%20Hills%20Estate">Dubai Hills Estate</a></li>
                                            <li><a href="{{URL::to('')}}/properties?location=Dubai%20Marina&k=Dubai%20Marina">Dubai Marina</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        {!! Theme::partial('menu-social') !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
                          <h2>Social Wall</h2>
                          
                        </div> -->
                        <div class="tab-pane fade  @if ('career' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'career') ) show active @endif" id="career" role="tabpanel" aria-labelledby="career-tab">
                            <h2>Career</h2>

                        </div>
                        <div class="tab-pane fade @if ('contact' == Request::segment(1) || Str::contains(Request::segment(1) . '?', 'contact') ) show active @endif" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                            <h2>Contact Us</h2>
                        </div>

                    </div>

                </div>
                <!-- /.col-md-8 -->
            </div>
        </div>
        <div class="mob-menu visible-xs">
            <!--            @guest
                        <li class="">
                            <a href="#" class="button dropbtn" data-toggle="modal" data-target="#loginModal">Login</a>
                        </li>
                        @else
                        <li>
                            <div class="dropdown profile-dropdown">
                                <a class="dropdown-toggle" href="#" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <img src="{{ auth()->user()->avatar_url }}" class="br-100 v-mid mr1" >
                                    <span>Welcome, {{Auth()->user()->first_name}}</span>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="{{url('client/my-account')}}"><i class="fa fa-user-o mr-1" aria-hidden="true"></i> Profile</a>
                                    <a class="dropdown-item" href="{{url('client/bookings')}}><i class="fa fa-eye mr-1" aria-hidden="true"></i> Your viewings</a>
                                    <a class="dropdown-item" href="{{url('client/offers')}}"><i class="fa fa-calendar mr-1" aria-hidden="true"></i> Your Bookings</a>
                                    <a class="dropdown-item"  href="/client/logout"><i class="fa fa-sign-out mr-1" aria-hidden="true"></i> Logout</a>
                                </div>
                            </div>
                        </li>
                        @endguest
                        <ul class="top-area"><li><a href="tel:{{ theme_option('hotline') }}" class="number mob-pro-number-email"><img src="{{ Theme::asset()->url('images/phone.jpg') }}"> {{ theme_option('hotline') }}</a></li>
                            <li><a href="mailto:{{ theme_option('email') }}"  class="email mob-pro-number-email"><img src="{{ Theme::asset()->url('images/mail.png') }}"> {{ theme_option('email') }}</a></li>
                        </ul>-->
            <ul>
                 @guest
                 <li class="log-btn">
                    <a href="#" class="button dropbtn" data-toggle="modal" data-target="#loginModal">Login</a>
                </li>
                 @else
                <li><a  href="#" id="profile-menu">
                        <img src="{{ auth()->user()->avatar_url }}" width="10%" class="br- v-mid mr1" >
                        <span>Hi, {{Auth()->user()->first_name}}</span> 
                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                    </a>
                </li>
                <div class="item-content" id="profile-menu-dropdown">
                    <a href="#" class="arrow-left" id="pl-sv"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                    <h2>Hi, {{Auth()->user()->first_name}}</h2>
                    <hr>
                    <ul class="v-list">
                        <li><a href="{{url('client/my-account')}}"><span class="fa fa-user-o pro-menu-drop-icon" ></span> Profile</a></li>
                        <li><a href="{{url('client/bookings')}}"><span class="fa fa-eye pro-menu-drop-icon"></span> Your viewings</a></li>
                        <li><a href="{{url('client/offers')}}"><span class="fa fa-calendar pro-menu-drop-icon" ></span> Your Bookings</a></li>
                        <li><a href="/client/logout"><span class="fa fa-sign-out pro-menu-drop-icon"></span> Logout</a></li>
                    </ul>
                </div>
@endguest

                <li><a href="{{URL::to('/')}}">Home</a></li>

                <li>
                    <a href="#" id="ab-menu">About Us <i class="fa fa-angle-right" aria-hidden="true"></i>
                    </a>
                </li>
                <div class="item-content" id="ab-dropdown"><a href="#" class="arrow-left" id="cl-ab"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                    <h2>About</h2>
                    <hr>
                    <ul class="v-list">
                        <li><a href="{{URL::to('/')}}/about">About Us</a></li>
                        <li><a href="{{URL::to('/')}}/team">Our  Team</a></li>
                    </ul>
                </div>
 
                <li><a href="#" id="prop-menu">Properties <i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
                <div class="item-content" id="prop-dropdown"><a href="#" class="arrow-left" id="cl-prop"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                    <h2>Properties</h2>
                    <hr>
                    <div class="col-md-4">
                        <b>SEARCHING FOR</b>
                        <ul class="v-list">
                            <li><a href="{{URL::to('/')}}/properties?purpose=sale">All Properties for Sale
                                </a></li>
                            <li><a href="{{URL::to('/')}}/properties?purpose=rent">All Properties for Rent</a></li>
                        </ul>
                        <!-- <b>Developers</b>
                        <ul class="v-list">
                         <li><a href="{{URL::to('')}}/properties?location=Dubai Properties&k=Dubai Properties">Dubai Properties</a></li>
                         <li><a href="{{URL::to('')}}/properties?location=Meraas&k=Meraas">MERAAS</a></li>
                         <li><a href="{{URL::to('')}}/properties?location=Damac&k=Damac">Damac Properties</a></li>
                       </ul> -->
                        <!-- <b>FAQ’s</b>
                        <ul class="v-list">
                          <li><a href="#">Seller Guide</a></li>
                          <li><a href="#">Buyer Guide</a></li>
                          <li><a href="#">Buyer Guide</a></li>
              
                        </ul> -->
                    </div>
                    <!-- <div class="col-md-4">
                      <b>SEARCHING FOR</b>
                      <ul class="v-list">
            
                        <li><a href="#">   Seller Guide</a></li>
                        <li><a href="#">Buyer Guide</a></li>
                        <li><a href="#">Tenants & Landlord Guide</a></li>
            
            
                      </ul>
                    </div> -->
                    <div class="col-md-4">
                        <b>Dubai Areas</b>
                        <ul class="v-list">
                            <li><a href="{{URL::to('')}}/properties?location=Downtown%20Dubai&k=Downtown%20Dubai">Downtown Dubai</a></li>
                            <li><a href="{{URL::to('')}}/properties?location=Akoya%20(Damac%20Hills)&k=Damac%20Hills">Damac Hills</a></li>
                            <li><a href="{{URL::to('')}}/properties?location=Dubai%20Creek%20Harbour&k=Dubai%20Creek%20Harbour">Dubai Creek Harbour</a></li>
                            <li><a href="{{URL::to('')}}/properties?location=Dubai%20Hills%20Estate&k=Dubai%20Hills%20Estate">Dubai Hills Estate</a></li>
                            <li><a href="{{URL::to('')}}/properties?location=Dubai%20Marina&k=Dubai%20Marina">Dubai Marina</a></li>
                        </ul>
                    </div>
                </div>
                <!-- <li><a href="{{URL::to('')}}/social-wall">Social Wall</a></li> -->
                <li><a href="{{URL::to('')}}/careers">Careers</a> </li>
                <li>
                    <a href="#" id="sv-menu">Services<i class="fa fa-angle-right" aria-hidden="true"></i>
                    </a>
                </li>
                <div class="item-content" id="sv-dropdown"><a href="#" class="arrow-left" id="cl-sv"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                    <h2>Our Services</h2>
                    <hr>
                    <ul class="v-list">
                        <li><a href="{{URL::to('/')}}/developer-services">Developer Services</a></li>
                        <li><a href="{{URL::to('/')}}/snagging-handover-services">Snagging & Handover Inspection Services</a></li>
                        <li><a href="{{URL::to('/')}}/property-management-services">Property Management Services</a></li> 
                    </ul>
                </div>
                <li><a href="{{URL::to('')}}/our-blog">Blog</a></li>
                <li><a href="{{URL::to('')}}/contact">Contact Us</a></li>
            </ul>
            <div class="col-md-12" style="color: white;">
                {!! Theme::partial('menu-social') !!}
            </div>
        </div>

    </div>
</div> <!--main-menu end-->
