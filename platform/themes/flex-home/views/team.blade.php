<style>
    .container {
        max-width: 100%;
        margin-left: auto;
        width: 100%;
        padding: 0px;
    }




    .iner-box2.pb-0.pb-md-5.mb-5 , .row.fp-div3{

        width: 70%;
        margin: 0 auto !important;

    }


    @media (min-width: 768px) {
        div#owl-demotwo {
            overflow: hidden;
            height: 200px !important;
        }
    }

    ul.v-social {
        top: 100% !important;
    }
</style>

<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}

    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}
</header>
<div class="ab-cover team-cover text-center hight-auto">
    <h3>Meet Our <b>Management</b></h3>
    <div class="iner-box pb-5">
        @if($Management->count() > 0)
        @php $i = 0; @endphp
        <div class="row fp-div justify-content-center">
            @foreach($Management as $mgmt)
            @php
            $i++; 
            @endphp
            <div class="col-md-6 mbr50 bg-transparent  mt-2  p-1 @if($i > 4) extra-fp d-n-xs @endif">
                <div class="img-thumbnail bg-white">
                    <div class="row mt-3">
                        <div class="col-md-5   ">
                            <a href="{{$mgmt->url}}/team/{{$mgmt->id}}">
                                @if($mgmt->profile_image)
                                <img src="{{ get_object_image($mgmt->profile_image) }}"  class="img-fluid img-thumbnail" alt="" style="border: none;">
                                @else
                                <img src="{{ Theme::asset()->url('images/tm-profile.png') }}"  class="img-fluid img-thumbnail" alt="" style="border: none;">
                                @endif
                            </a>
                        </div>
                        <div class="col-md-7  text-left">
                            <a href="{{$mgmt->url}}/team/{{$mgmt->id}}"><h4>{{$mgmt->name}}</h4></a>
                            <span class="position">{{$mgmt->title}}</span>
                            <ul class="address-lists1">
                                <li class="phone d-n-xs"> <a href="tel:{{$mgmt->phone}}" target="_blank">{{$mgmt->phone}}</a></li>
                                <li class="message d-n-xs"> <a href="mailto:{{$mgmt->email}}"  target="_blank">{{$mgmt->email}}</a></li>
                            </ul>
                            @if($mgmt->facebook)
                            <a class="d-n-xs" href="{{$mgmt->facebook}}" target="_blank">
                                <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($mgmt->instagram)
                            <a class="d-n-xs" href="{{$mgmt->instagram}}" target="_blank">
                                <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($mgmt->linkedin)
                            <a class="d-n-xs" href="{{$mgmt->linkedin}}" target="_blank">
                                <img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($mgmt->twitter)
                            <a class="d-n-xs" href="{{$mgmt->twitter}}" target="_blank">
                                <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            <div align="center" class="team-mobile-icons visible-xs">
                                @if($mgmt->phone)
                                <a target="_blank" href="https://api.whatsapp.com/send?phone=971{{$mgmt->phone}}">
                                    <i class="fa fa-whatsapp"></i>
                                </a>
                                @endif
                                @if($mgmt->phone)
                                <a href="tel:{{$mgmt->phone}}" target="_blank">
                                    <i class="fa fa-phone"></i>
                                </a>
                                @endif
                                @if($mgmt->email)
                                <a href="tel:{{$mgmt->email}}" target="_blank">
                                    <i class="fa fa-envelope"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>

                </div> 

            </div>
            @endforeach
        </div>
        @endif
    </div>
    @if($i > 4)
    <div class="text-center visible-xs" align="center" style="margin-top: 22px;">
        <a class="green-btn m-b shadow p-t less text-white" id="vm-fp">View More</a>
    </div>
    <script type="text/javascript">
        $(document).ready(function () {
            $("#vm-fp").on('click', function () {
                if ($(this).hasClass("less")) {
                    $(".fp-div .extra-fp").removeClass("d-n-xs");
                    $(this).removeClass("less");
                    $(this).text("View Less");

                } else {
                    $(".fp-div .extra-fp").addClass("d-n-xs");
                    $(this).addClass("less");
                    $(this).text("View More");

                }

            });
        });
    </script>
    @endif
</div>
<div class="container pt-50">
    <h3 class="text-center mb-5 mt-5">Meet Our <b> Directors</b></h3>
    <div class="iner-box2 pb-0 pb-md-5 mb-5">
        @if($Directors->count() > 0)
        @php $i = 0; @endphp
        <div class="row fp-div2 justify-content-center">
            @foreach($Directors as $director)
            @php
            $i++; 
            @endphp
            <div class="col-md-4 mbr33 bg-transparent  mt-2  p-1 @if($i > 3) extra-fp d-n-xs @endif">
                {{-- style="height: 240px;" --}}
                <div class="img-thumbnail bg-white" >
                    <div class="row mt-3">
                        <div class="col-md-12 col-lg-6 pt-md-1">
                            <a href="{{$director->url}}/team/{{$director->id}}">
                                @if($director->profile_image)
                                <img src="{{ get_object_image($director->profile_image) }}" class="img-fluid img-thumbnail" alt="" style="
                                     height: auto;
                                     border: none;
                                     ">
                                @else
                                <img src="{{ Theme::asset()->url('images/tm-profile.png') }}" class="img-fluid img-thumbnail" alt="" style="
                                     height: auto;
                                     border: none;
                                     ">
                                @endif
                            </a>
                        </div>
                        <div class="col-md-12 col-lg-6 pl-md-0  text-left">
                            <a href="{{$director->url}}/team/{{$director->id}}"><h4 style=" height: 52px; overflow: hidden;">{{$director->name}}</h4></a>
                            <span class="position" style="
                                  height: 20px !important;
                                  overflow: hidden;
                                  ">{{$director->title}}</span>
                            <ul class="address-lists1">
                                <li class="phone d-n-xs" style="height: 20px;overflow: hidden;"> <a href="tel:{{$director->phone}}" >{{$director->phone}}</a></li>
                                <li class="message d-n-xs" style="height: 40px;overflow: hidden;"> <a href="mailto:{{$director->email}}" >{{$director->email}}</a></li>
                            </ul>
                            @if($director->facebook)
                            <a class="d-n-xs" href="{{$director->facebook}}">
                                <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($director->instagram)
                            <a class="d-n-xs" href="{{$director->instagram}}">
                                <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($director->linkedin)
                            <a class="d-n-xs" href="{{$director->linkedin}}">
                                <img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($director->twitter)
                            <a class="d-n-xs" href="{{$director->twitter}}">
                                <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            <div align="center" class="team-mobile-icons visible-xs">
                                @if($director->phone)
                                <a target="_blank" href="https://api.whatsapp.com/send?phone=971{{$director->phone}}">
                                    <i class="fa fa-whatsapp"></i>
                                </a>
                                @endif
                                @if($director->phone)
                                <a href="tel:{{$director->phone}}">
                                    <i class="fa fa-phone"></i>
                                </a>
                                @endif
                                @if($director->email)
                                <a href="tel:{{$director->email}}">
                                    <i class="fa fa-envelope"></i>
                                </a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            @endforeach
        </div>
        @endif


    </div>
    @if($i > 3)
    <div class="text-center visible-xs" align="center" style="margin-top: 22px;">
        <a class="green-btn m-b shadow p-t less text-white" id="vm-fp2">View More</a>
    </div>
    <script type="text/javascript">
        $(document).ready(function () {
            $("#vm-fp2").on('click', function () {
                if ($(this).hasClass("less")) {
                    $(".fp-div2 .extra-fp").removeClass("d-n-xs");
                    $(this).removeClass("less");
                    $(this).text("View Less");

                } else {
                    $(".fp-div2 .extra-fp").addClass("d-n-xs");
                    $(this).addClass("less");
                    $(this).text("View More");

                }

            });
        });
    </script>
    @endif

<!-- Sales Managers Section -->
   <h3 class="text-center mb-5 mt-5">Meet Our <b> Sales Managers</b></h3>
    <div class="iner-box2 pb-0 pb-md-5 mb-5">
        @if($sales_managers->count() > 0)
        @php $i = 0; @endphp
        <div class="row fp-div5 justify-content-center">
            @foreach($sales_managers as $sales_manager)
            @php
            $i++; 
            @endphp
            <div class="col-md-4 mbr33 bg-transparent  mt-2  p-1 @if($i > 3) extra-fp d-n-xs @endif">
                {{-- style="height: 240px;" --}}
                <div class="img-thumbnail bg-white" >
                    <div class="row mt-3">
                        <div class="col-md-12 col-lg-6 pt-md-1">
                            <a href="{{$sales_manager->url}}/team/{{$sales_manager->id}}">
                                @if($sales_manager->profile_image)
                                <img src="{{ get_object_image($sales_manager->profile_image) }}" class="img-fluid img-thumbnail" alt="" style="
                                     height: auto;
                                     border: none;
                                     ">
                                @else
                                <img src="{{ Theme::asset()->url('images/tm-profile.png') }}" class="img-fluid img-thumbnail" alt="" style="
                                     height: auto;
                                     border: none;
                                     ">
                                @endif
                            </a>
                        </div>
                        <div class="col-md-12 col-lg-6 pl-md-0  text-left">
                            <a href="{{$sales_manager->url}}/team/{{$sales_manager->id}}"><h4 style="  height: 52px; overflow: hidden;">{{$sales_manager->name}}</h4></a>
                            <span class="position" style="
                                  height: 20px !important;
                                  overflow: hidden;
                                  ">{{$sales_manager->title}}</span>
                            <ul class="address-lists1">
                                <li class="phone d-n-xs" style="height: 20px;overflow: hidden;"> <a href="tel:{{$sales_manager->phone}}" >{{$sales_manager->phone}}</a></li>
                                <li class="message d-n-xs" style="height: 40px;overflow: hidden;"> <a href="mailto:{{$sales_manager->email}}" >{{$sales_manager->email}}</a></li>
                            </ul>
                            @if($sales_manager->facebook)
                            <a class="d-n-xs" href="{{$sales_manager->facebook}}">
                                <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($sales_manager->instagram)
                            <a class="d-n-xs" href="{{$sales_manager->instagram}}">
                                <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($sales_manager->linkedin)
                            <a class="d-n-xs" href="{{$sales_manager->linkedin}}">
                                <img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            @if($sales_manager->twitter)
                            <a class="d-n-xs" href="{{$sales_manager->twitter}}">
                                <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            @endif
                            <div align="center" class="team-mobile-icons visible-xs">
                                @if($sales_manager->phone)
                                <a target="_blank" href="https://api.whatsapp.com/send?phone=971{{$director->phone}}">
                                    <i class="fa fa-whatsapp"></i>
                                </a>
                                @endif
                                @if($sales_manager->phone)
                                <a href="tel:{{$sales_manager->phone}}">
                                    <i class="fa fa-phone"></i>
                                </a>
                                @endif
                                @if($sales_manager->email)
                                <a href="tel:{{$sales_manager->email}}">
                                    <i class="fa fa-envelope"></i>
                                </a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            @endforeach
        </div>
        @endif


    </div>
    @if($i > 3)
    <div class="text-center visible-xs" align="center" style="margin-top: 22px;">
        <a class="green-btn m-b shadow p-t less text-white" id="vm-fp5">View More</a>
    </div>
    <script type="text/javascript">
        $(document).ready(function () {
            $("#vm-fp5").on('click', function () {
                if ($(this).hasClass("less")) {
                    $(".fp-div5 .extra-fp").removeClass("d-n-xs");
                    $(this).removeClass("less");
                    $(this).text("View Less");

                } else {
                    $(".fp-div5 .extra-fp").addClass("d-n-xs");
                    $(this).addClass("less");
                    $(this).text("View More");

                }

            });
        });
    </script>
    @endif
<!-- End Sales Manager Section -->
    @if($Senior_Advisors->count() > 0)
    <h3 class="text-center mb-5 mt-5 pt-0 pt-md-5 ">Meet Our <b>Senior Advisors</b></h3>

    <div class="container iner-box2">
        <div class="row fp-div3 justify-content-center">
            @php $i = 0; @endphp


            @foreach($Senior_Advisors as $advisor)
            @php
            $i++; 
            @endphp
            <div class="col-md-4 mbr33 bg-transparent  mt-2  p-1 @if($i > 3) extra-fp d-n-xs @endif">
                <div class="img-thumbnail bg-white">

                    <div class="row mt-3">
                        <div class="col-md-12 col-lg-6 pt-md-1">
                            <a href="{{$advisor->url}}/team/{{$advisor->id}}">
                                @if($advisor->profile_image)
                                <img src="{{ get_object_image($advisor->profile_image) }}" class="img-fluid img-thumbnail" alt="" style="
                                     height: auto;
                                     border: none;
                                     ">
                                @else
                                <img src="{{ Theme::asset()->url('images/tm-profile.png') }}" class="img-fluid img-thumbnail" alt="" style="
                                     height: auto;
                                     border: none;
                                     ">
                                @endif
                                <a href="{{$advisor->url}}/team/{{$advisor->id}}">
                                    </div>
                                    <div class="col-md-12 col-lg-6 pl-md-0  text-left">
                                        <a href="{{$advisor->url}}/team/{{$advisor->id}}"><h4 style=" height: 52px; overflow: hidden;">{{$advisor->name}}</h4></a>
                                        <span class="position" style="
                                              height: 20px !important;
                                              overflow: hidden;
                                              ">{{$advisor->title}}</span>
                                        <ul class="address-lists1">
                                            <li class="phone d-n-xs" style="height: 20px; overflow: hidden;"> <a href="tel:{{$advisor->phone}}" >{{$advisor->phone}}</a></li>
                                            <li class="message d-n-xs" style="height: 40px; overflow: hidden;"> <a href="mailto:{{$advisor->email}}" >{{$advisor->email}}</a></li>
                                        </ul>
                                        @if($advisor->facebook)
                                        <a class="d-n-xs" href="{{$advisor->facebook}}">
                                            <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                        </a>
                                        @endif
                                        @if($advisor->instagram)
                                        <a class="d-n-xs" href="{{$advisor->instagram}}">
                                            <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                        </a>
                                        @endif
                                        @if($advisor->linkedin)
                                        <a class="d-n-xs" href="{{$advisor->linkedin}}">
                                            <img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                        </a>
                                        @endif
                                        @if($advisor->twitter)
                                        <a class="d-n-xs" href="{{$advisor->twitter}}">
                                            <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                        </a>
                                        @endif
                                        <div align="center" class="team-mobile-icons visible-xs">
                                            @if($advisor->phone)
                                            <a target="_blank" href="https://api.whatsapp.com/send?phone=971{{$advisor->phone}}">
                                                <i class="fa fa-whatsapp"></i>
                                            </a>
                                            @endif
                                            @if($advisor->phone)
                                            <a href="tel:{{$advisor->phone}}">
                                                <i class="fa fa-phone"></i>
                                            </a>
                                            @endif
                                            @if($advisor->email)
                                            <a href="tel:{{$advisor->email}}">
                                                <i class="fa fa-envelope"></i>
                                            </a>
                                            @endif
                                        </div>

                                    </div>
                                    </div>
                                    </div>

                                    </div>
                                    @endforeach
                                    </div>
                                    </div>
                                    @endif

                                    @if($i > 3)
                                    <!--                                    <div class="text-center visible-xs" align="center" style="margin-top: 22px;">
                                                                            <a class="green-btn m-b shadow p-t less text-white" id="vm-fp3">View More</a>
                                                                        </div>-->
                                    <script type="text/javascript">
                                        $(document).ready(function () {
                                            $("#vm-fp3").on('click', function () {
                                                if ($(this).hasClass("less")) {
                                                    $(".fp-div3 .extra-fp").removeClass("d-n-xs");
                                                    $(this).removeClass("less");
                                                    $(this).text("View Less");

                                                } else {
                                                    $(".fp-div3 .extra-fp").addClass("d-n-xs");
                                                    $(this).addClass("less");
                                                    $(this).text("View More");

                                                }

                                            });
                                        });
                                    </script>
                                    @endif
                                    </div>


                                    <div class="w-100 inner-bg pb-5 mb-0 mb-md-5">
                                        <div class="container inner-bg">
                                            <h3 class="text-center mb-5 pt-5">Meet Our <b>Advisors</b></h3>


                                            <div class="iner-box2 mb-5 pb-0 pb-md-5">
                                                @if($Advisors->count() > 0)
                                                @php $i = 0; @endphp


                                                <div class="row fp-div4 justify-content-center">
                                                    @foreach($Advisors as $advisor)
                                                    @php
                                                    $i++; 
                                                    @endphp
                                                    <div class="col-md-4 mbr33 bg-transparent  mt-2  p-1 @if($i > 3) extra-fp d-n-xs @endif">
                                                        <div class="img-thumbnail bg-white">
                                                            <div class="row">
                                                                <div class="col-md-12 col-lg-6 pt-md-1">
                                                                    <a href="{{$advisor->url}}/team/{{$advisor->id}}">
                                                                        @if($advisor->profile_image)
                                                                        <img src="{{ get_object_image($advisor->profile_image) }}" class="img-fluid img-thumbnail" alt="" style="
                                                                             height: auto;
                                                                             border: none;
                                                                             ">
                                                                        @else
                                                                        <img src="{{ Theme::asset()->url('images/tm-profile.png') }}" class="img-fluid img-thumbnail" alt="" style="
                                                                             height: auto;
                                                                             border: none;
                                                                             ">
                                                                        @endif
                                                                    </a>
                                                                </div>
                                                                <div class="col-md-12 col-lg-6 pl-md-0  text-left">
                                                                    <a href="{{$advisor->url}}/team/{{$advisor->id}}"><h4 style="height: 52px; overflow: hidden;">{{$advisor->name}}</h4></a>
                                                                    <span class="position" style="height: 20px;overflow: hidden;">{{$advisor->title}}</span>
                                                                    <ul class="address-lists1">
                                                                        <li class="phone d-n-xs" style="height: 20px;overflow: hidden;"> <a href="tel:{{$advisor->phone}}" >{{$advisor->phone}}</a></li>
                                                                        <li class="message d-n-xs" style="height: 20px;overflow: hidden;"> <a href="mailto:{{$advisor->email}}" >{{$advisor->email}}</a></li>
                                                                    </ul>
                                                                    @if($advisor->facebook)
                                                                    <a class="d-n-xs" href="{{$advisor->facebook}}">
                                                                        <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                                                    </a>
                                                                    @endif
                                                                    @if($advisor->instagram)
                                                                    <a class="d-n-xs" href="{{$advisor->instagram}}">
                                                                        <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                                                    </a>
                                                                    @endif
                                                                    @if($advisor->linkedin)
                                                                    <a class="d-n-xs" href="{{$advisor->linkedin}}">
                                                                        <img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                                                    </a>
                                                                    @endif
                                                                    @if($advisor->twitter)
                                                                    <a class="d-n-xs" href="{{$advisor->twitter}}">
                                                                        <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                                                                    </a>
                                                                    @endif
                                                                    <div align="center" class="team-mobile-icons visible-xs">
                                                                        @if($advisor->phone)
                                                                        <a target="_blank" href="https://api.whatsapp.com/send?phone=971{{$advisor->phone}}">
                                                                            <i class="fa fa-whatsapp"></i>
                                                                        </a>
                                                                        @endif
                                                                        @if($advisor->phone)
                                                                        <a href="tel:{{$advisor->phone}}">
                                                                            <i class="fa fa-phone"></i>
                                                                        </a>
                                                                        @endif
                                                                        @if($advisor->email)
                                                                        <a href="tel:{{$advisor->email}}">
                                                                            <i class="fa fa-envelope"></i>
                                                                        </a>
                                                                        @endif
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    @endforeach
                                                </div>
                                                @endif

                                            </div>
                                            @if($i > 3)
                                            <div class="text-center visible-xs" align="center" style="margin-top: 22px;">
                                                <a class="green-btn m-b shadow p-t less text-white" id="vm-fp4">View More</a>
                                            </div>
                                            <script type="text/javascript">
                                                $(document).ready(function () {
                                                    $("#vm-fp4").on('click', function () {
                                                        if ($(this).hasClass("less")) {
                                                            $(".fp-div4 .extra-fp").removeClass("d-n-xs");
                                                            $(this).removeClass("less");
                                                            $(this).text("View Less");

                                                        } else {
                                                            $(".fp-div4 .extra-fp").addClass("d-n-xs");
                                                            $(this).addClass("less");
                                                            $(this).text("View More");

                                                        }

                                                    });
                                                });
                                            </script>
                                            @endif
                                        </div>

                                    </div>





                                    <div class="clearfix"></div>