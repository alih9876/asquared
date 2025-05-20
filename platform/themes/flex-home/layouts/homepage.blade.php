<!-- Theme Header -->
{!! Theme::partial('header') !!}
<script>
    var paused = false;
    // Load the IFrame Player API code asynchronously.
    var tag = document.createElement('script');
    tag.src = "https://www.youtube.com/player_api";
    var firstScriptTag = document.getElementsByTagName('script')[0];
    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

    // Replace the 'ytplayer' element with an <iframe> and
    // YouTube player after the API code downloads.
    var player;
    function onYouTubePlayerAPIReady() {
        player = new YT.Player('ytplayer', {
            height: '270',
            width: '437',
            playerVars: {
                autoplay: 0
            },
            videoId: 'OD7PQ1V5Vsg'
        });
    }

    $(window).scroll(function () {
        $("iframe").each(function () {
            if ($(window).scrollTop() > $(this).offset().top - 200) {
                $(this).css('opacity', 1);
                player.playVideo();
            } else {
                player.mute();
                player.playVideo();
                player.mute();
                /*$(this).css('opacity',0);
                player.stopVideo();*/
            }
        });
    });

</script>
<style type="text/css">
    .left-bar{
        background: transparent;
    }
    ul.v-social{

    }
    ul.top-area img{
        display: none;
    }
    .dropdown{
        background: transparent;
    }
</style>
<!-- theme_option('home_banner') ? RvMedia::getImageUrl(theme_option('home_banner')) : Theme::asset()->url('images/banner.jpg') -->
<header class="head-main" @if(theme_option('home_banner_on') != 1) style="background: url({{RvMedia::getImageUrl(theme_option('home_banner'))}}) no-repeat;"  @endif >
    @if(theme_option('home_banner_on') == 1)
    <video autoplay muted loop id="myVideo" class="video-home">
      <source src="{{RvMedia::getImageUrl(theme_option('home_video'))}}" type="video/mp4">
          Your browser does not support HTML5 video.
      </video>
      @endif
     <div id="home-slider" class="owl-carousel owl-theme" style="z-index:-1; margin-top:80px; top:0; position: absolute;">
      <div class="item" style="width: 100%;">
        <img src="{{ Theme::asset()->url('images/banner-1.jpg') }}" >
      </div>
      <div class="item" style="width: 100%">
        <img src="{{ Theme::asset()->url('images/banner-2.jpg') }} " >
      </div>
  </div>
  <div class="visible-xs">
    <div class="find-home" id="find-head">
        <h1>Find your home in Dubai</h1>
        <div class="row">
            <div class="col-4 p-r"><a href="#" id="a2" class="mobile-btn">Buy</a></div>
            <div class="col-4 p-l"><a href="#" id="a1" class="mobile-btn">Rent</a></div>
            <div class="col-4 p-l"><a href="#" id="a4" class="mobile-btn">Off-Plan</a></div>
        </div>
        <p>Search our vast information database for comprehensive data on 200+ projects in Dubai.</p>
    </div>
</div>
{!! Theme::partial('side-bar') !!}
<!-- Top Bar -->
{!! Theme::partial('header-bar') !!}
<!-- Search Area -->
<div class="container-fluid pt-127 mt-0">


    {!! Theme::partial('home-search', ['categoriess' => $categoriess, 'features' => $features, 'categories' => $categories, 'master_locations' => $master_locations, 'master_projects' => $master_projects]) !!}


</div>
</div>
<!-- Main Menu -->
{!! Theme::partial('menu') !!}
</header>


<!-- Featured Proeprties Mobile -->

<!-- End Featured Mobile  Properites -->


<!-- Featured Properties Desktop Shortcode-->

@if(isset($nouman)) 
<section class="featured-property ">
    <div class="buildings"></div>
    <div class="container-fluid paddz" id="navigation-pills">
        <h1>Featured Properties</h1>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="navulpills">
                    <ul class="nav nav-pills nav-pills-primary" role="tablist" id="myTabs">
                        @if ($villas->count() > 0)
                        <li class="nav-item">
                            <div class="nav-link active show" data-toggle="tab" href="#tabvilla" style="cursor: pointer;" role="tablist" aria-expanded="true">Villa</div>
                        </li>
                        @endif
                        @if ($townhouse->count() > 0)
                        <li class="nav-item">
                            <div class="nav-link" data-toggle="tab" href="#tabtownhouse" style="cursor: pointer;" role="tablist" aria-expanded="true">Townhouse</div>
                        </li>
                        @endif

                        @if ($apartments->count() > 0)
                        <li class="nav-item">
                            <div class="nav-link" data-toggle="tab" href="#tabapartment" style="cursor: pointer;" role="tablist" aria-expanded="true">Apartment</div>
                        </li>
                        @endif
                        @if ($penthouse->count() > 0)
                        <li class="nav-item">
                            <div class="nav-link" data-toggle="tab" href="#tabpenthouse" style="cursor: pointer;" role="tablist" aria-expanded="true">Penthouse</div>
                        </li>
                        @endif
                        @if ($op_properties->count() > 0)
                        <li class="nav-item">
                            <div class="nav-link" data-toggle="tab" href="#taboff_plan" style="cursor: pointer;" role="tablist" aria-expanded="true">Off Plan</div>
                        </li>
                        @endif
                    </ul>
                </div>
                <div class="tab-content tab-space propertyTabs">
                    <!-- Villa Tab -->
                    <div class="tab-pane active show" id="tabvilla" aria-expanded="true" >
                        <div id="cvilla" class="htabss">
                            @foreach($villas as $property)
                            <div class="vitem">
                                <div class="vbox-items">
                                    <a href="{{$property->url}}" title="{{$property->name}}">
                                        @if(file_exists(public_path('storage/'.get_object_image_thumb($property->image,250) ) ) )
                                        <img src="{{ get_object_image(get_object_image_thumb($property->image,250)) }}" class="img-responsive" width="285px" height="250px">
                                        @else
                                        <img src="{{ get_object_image($property->image) }}" class="img-responsive" width="285px" height="250px">
                                        @endif
                                        <div class="box-desc">
                                            <div class="p-area">
                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <h6 >
                                                            @if(strlen($property->name) > 19 )
                                                            {{substr($property->name,0,19).'...'}}
                                                            @else
                                                            {{$property->name}}
                                                            @endif
                                                        </h6>
                                                        <p><i class="fa fa-map-marker" aria-hidden="true"></i>
                                                            @if(strlen($property->location) > 15 )
                                                            {{substr($property->location,0,15).'...'}}
                                                            @else
                                                            {{$property->location}}
                                                            @endif
                                                        </p>
                                                        <h5 class="green"> {{ format_price($property->price, $property->currency) }} </h5>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="img-area">
                                                            <img data-src="{{ Theme::asset()->url('images/logo-blue.svg') }}" class="flight lazy">
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <ul class="specs clearfix">
                                                <li>

                                                    <img src="{{ Theme::asset()->url('images/square.png') }}" >
                                                    {{$property->square}} Sqft
                                                </li>
                                                <li><img style="height: 28px;" src="{{ Theme::asset()->url('images/bed.png') }}" >
                                                    {{$property->number_bedroom}} Beds</li>

                                                    <li>
                                                        <img src="{{ Theme::asset()->url('images/hut.png') }}" >
                                                        {!! Theme::partial('completion-status', ['status' => $property->completion_status, 'purpose' => $property->purpose]) !!}
                                                    </li>
                                                </ul>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                @endforeach

                            </div>
                        </div>
                        <!-- End Villa Tab -->

                        <!-- Townhouse Tab -->
                        <div class="tab-pane" id="tabtownhouse" aria-expanded="true" >
                            <div id="vtownhouse" class="htabss">
                                @foreach($townhouse as $property)
                                <div class="vitem">
                                    <div class="vbox-items">
                                        <a href="{{$property->url}}" title="{{$property->name}}">
                                            @if(file_exists(public_path('storage/'.get_object_image_thumb($property->image,250) ) ) )
                                            <img src="{{ get_object_image(get_object_image_thumb($property->image,250)) }}" class="img-responsive" width="285px" height="250px">
                                            @else
                                            <img src="{{ get_object_image($property->image) }}" class="img-responsive" width="285px" height="250px">
                                            @endif
                                            <div class="box-desc">
                                                <div class="p-area">
                                                    <div class="row">
                                                        <div class="col-md-9">
                                                            <h6 >
                                                                @if(strlen($property->name) > 19 )
                                                                {{substr($property->name,0,19).'...'}}
                                                                @else
                                                                {{$property->name}}
                                                                @endif
                                                            </h6>
                                                            <p><i class="fa fa-map-marker" aria-hidden="true"></i>
                                                                @if(strlen($property->location) > 15 )
                                                                {{substr($property->location,0,15).'...'}}
                                                                @else
                                                                {{$property->location}}
                                                                @endif
                                                            </p>
                                                            <h5 class="green"> {{ format_price($property->price, $property->currency) }} </h5>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="img-area">
                                                                <img data-src="{{ Theme::asset()->url('images/logo-blue.svg') }}" class="flight lazy">
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <ul class="specs clearfix">
                                                    <li>

                                                        <img src="{{ Theme::asset()->url('images/square.png') }}" >
                                                        {{$property->square}} Sqft
                                                    </li>
                                                    <li><img style="height: 28px;" src="{{ Theme::asset()->url('images/bed.png') }}" >
                                                        {{$property->number_bedroom}} Beds</li>

                                                        <li>
                                                            <img src="{{ Theme::asset()->url('images/hut.png') }}" >
                                                            {!! Theme::partial('completion-status', ['status' => $property->completion_status, 'purpose' => $property->purpose]) !!}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach

                                </div>
                            </div>
                            <!-- End Offplan Tab -->

                            <!-- Apartment Tab -->
                            <div class="tab-pane" id="tabapartment" aria-expanded="true" >
                                <div id="capartment" class="htabss">
                                    @foreach($apartments as $property)
                                    <div class="vitem">
                                        <div class="vbox-items">
                                            <a href="{{$property->url}}" title="{{$property->name}}">
                                                @if(file_exists(public_path('storage/'.get_object_image_thumb($property->image,250) ) ) )
                                                <img src="{{ get_object_image(get_object_image_thumb($property->image,250)) }}" class="img-responsive" width="285px" height="250px">
                                                @else
                                                <img src="{{ get_object_image($property->image) }}" class="img-responsive" width="285px" height="250px">
                                                @endif
                                                <div class="box-desc">
                                                    <div class="p-area">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <h6 >
                                                                    @if(strlen($property->name) > 19 )
                                                                    {{substr($property->name,0,19).'...'}}
                                                                    @else
                                                                    {{$property->name}}
                                                                    @endif
                                                                </h6>
                                                                <p><i class="fa fa-map-marker" aria-hidden="true"></i>
                                                                    @if(strlen($property->location) > 15 )
                                                                    {{substr($property->location,0,15).'...'}}
                                                                    @else
                                                                    {{$property->location}}
                                                                    @endif
                                                                </p>
                                                                <h5 class="green"> {{ format_price($property->price, $property->currency) }} </h5>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="img-area">
                                                                    <img data-src="{{ Theme::asset()->url('images/logo-blue.svg') }}" class="flight lazy">
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <ul class="specs clearfix">
                                                        <li>

                                                            <img src="{{ Theme::asset()->url('images/square.png') }}" >
                                                            {{$property->square}} Sqft
                                                        </li>
                                                        <li><img style="height: 28px;" src="{{ Theme::asset()->url('images/bed.png') }}" >
                                                            {{$property->number_bedroom}} Beds</li>

                                                            <li>
                                                                <img src="{{ Theme::asset()->url('images/hut.png') }}" >
                                                                {!! Theme::partial('completion-status', ['status' => $property->completion_status, 'purpose' => $property->purpose]) !!}
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        @endforeach

                                    </div>
                                </div>
                                <!-- End Apartment Tab -->

                                <!-- Penthouse Tab -->
                                <div class="tab-pane" id="tabpenthouse" aria-expanded="true" >
                                    <div id="cpenthouse" class="htabss">
                                        @foreach($penthouse as $property)
                                        <div class="item">
                                            <div class="box-items">
                                                <input type="hidden" name="nomi" value="{{get_object_image_thumb($property->image,250)}}">
                                                <a href="{{$property->url}}" title="{{$property->name}}">
                                                    @if(file_exists(public_path('storage/'.get_object_image_thumb($property->image,250) ) ) )
                                                    <img src="{{ get_object_image(get_object_image_thumb($property->image,250)) }}" class="img-responsive" width="285px" height="250px">
                                                    @else
                                                    <img src="{{ get_object_image($property->image) }}" class="img-responsive" width="285px" height="250px">
                                                    @endif
                                                    <div class="box-desc">
                                                        <div class="p-area">
                                                            <div class="row">
                                                                <div class="col-md-9">
                                                                    <h6 >
                                                                        @if(strlen($property->name) > 19 )
                                                                        {{substr($property->name,0,19).'...'}}
                                                                        @else
                                                                        {{$property->name}}
                                                                        @endif
                                                                    </h6>
                                                                    <p><i class="fa fa-map-marker" aria-hidden="true"></i>
                                                                        @if(strlen($property->location) > 15 )
                                                                        {{substr($property->location,0,15).'...'}}
                                                                        @else
                                                                        {{$property->location}}
                                                                        @endif
                                                                    </p>
                                                                    <h5 class="green"> {{ format_price($property->price, $property->currency) }} </h5>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="img-area">
                                                                        <img data-src="{{ Theme::asset()->url('images/logo-blue.svg') }}" class="flight lazy">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <ul class="specs clearfix">
                                                            <li>

                                                                <img src="{{ Theme::asset()->url('images/square.png') }}" >
                                                                {{$property->square}} Sqft
                                                            </li>
                                                            <li><img src="{{ Theme::asset()->url('images/bed.webp') }}" >
                                                                {{$property->number_bedroom}} Beds</li>

                                                                <li>
                                                                    <img src="{{ Theme::asset()->url('images/hut.png') }}" >
                                                                    {!! Theme::partial('completion-status', ['status' => $property->completion_status, 'purpose' => $property->purpose]) !!}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            @endforeach

                                        </div>
                                    </div>
                                    <!-- End Penthouse Tab -->


                                    <!-- Offplan Tab -->
                                    <div class="tab-pane" id="taboff_plan" aria-expanded="true" >
                                        <div id="coffplan" class="htabss">
                                            @foreach($op_properties as $property)
                                            <div class="vitem">
                                                <div class="vbox-items">
                                                    <a href="{{$property->url}}" title="{{$property->name}}">
                                                        @if(file_exists(public_path('storage/'.get_object_image_thumb($property->image,250) ) ) )
                                                        <img src="{{ get_object_image(get_object_image_thumb($property->image,250)) }}" class="img-responsive" width="285px" height="250px">
                                                        @else
                                                        <img src="{{ get_object_image($property->image) }}" class="img-responsive" width="285px" height="250px">
                                                        @endif
                                                        <div class="box-desc">
                                                            <div class="p-area">
                                                                <div class="row">
                                                                    <div class="col-md-9">
                                                                        <h6 >
                                                                            @if(strlen($property->name) > 19 )
                                                                            {{substr($property->name,0,19).'...'}}
                                                                            @else
                                                                            {{$property->name}}
                                                                            @endif
                                                                        </h6>
                                                                        <p><i class="fa fa-map-marker" aria-hidden="true"></i>
                                                                            @if(strlen($property->location) > 15 )
                                                                            {{substr($property->location,0,15).'...'}}
                                                                            @else
                                                                            {{$property->location}}
                                                                            @endif
                                                                        </p>
                                                                        <h5 class="green"> {{ format_price($property->price, $property->currency) }} </h5>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="img-area">
                                                                            <img data-src="{{ Theme::asset()->url('images/logo-blue.svg') }}" class="flight lazy">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <ul class="specs clearfix">
                                                                <li>

                                                                    <img src="{{ Theme::asset()->url('images/square.png') }}" >
                                                                    {{$property->square}} Sqft
                                                                </li>
                                                                <li><img style="height: 28px;" src="{{ Theme::asset()->url('images/bed.png') }}" >
                                                                    {{$property->number_bedroom}} Beds</li>

                                                                    <li>
                                                                        <img src="{{ Theme::asset()->url('images/hut.png') }}" >
                                                                        {!! Theme::partial('completion-status', ['status' => $property->completion_status, 'purpose' => $property->purpose]) !!}
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                @endforeach

                                            </div>
                                        </div>
                                        <!-- End Offplan Tab -->
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <a href="{{route('public.properties')}}/?type=properties&purpose=sale&property_type=&rent_cycle=&min_price=&max_price=&min_bed=&max_bed=&min_bathroom=&max_bathroom=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=" class="green-btn m-b">View All Listings</a>
                            </div>
                        </div>

                    </section>
                    @endif



                    <!-- Latest Launches Section -->
                    <style type="text/css">
                        .latest-launches-left {
                            margin-top: 100px;
                        }
                        .prop-block {
                            margin-bottom: 20px;
                        }
                        .prop-block img {
                            width: 100%;
                        }
                        .prop-block section:after {
                            display: block;
                            content: "";
                            height: 1px;
                            width: 80px;
                            background-color: #9d9d9c;
                            right: 0;
                            position: absolute;
                            top: 17px;
                        }
                        .prop-block section {
                            text-transform: uppercase;
                            font-size: 12px;
                            font-weight: 400;
                            line-height: 16px;
                            letter-spacing: 2px;
                            padding: 13px 0 5px 0;
                            display: flex;
                            position: relative;
                        }
                        .prop-block section span.comm-name {
                            padding-left: 10px;
                            margin-left: 8px;
                            position: relative;
                            padding-right: 90px;
                        }
                        .prop-block section span.comm-name:before {
                            border-left: 1px solid #232323;
                            display: inline-block;
                            content: "";
                            width: 1px;
                            height: 85%;
                            position: absolute;
                            left: 0;
                            top: 2px;
                        }
                    </style>
                    @if(isset($latest_launches) && count($latest_launches) > 0)
                    <section class="latest-launches mt-5">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 col-md-4 latest-launches-left mb-3 mb-md-0">
                                    <h1 class="llc-head">Latest Launches</h1>
                                    <p>
                                        Our properties each have their own unique design aesthetic, providing an aspirational lifestyle within a thriving community.
                                    </p>
                                    <div class="d-none d-md-block">
                                        <a href="{{route('public.properties')}}/?type=properties&purpose=sale" class="green-btn m-b ab">View All Properties</a>
                                    </div>  
                                </div>
                                <div class="col-12 col-md-8">
                                    @if(isset($latest_launches) && count($latest_launches) > 0)
                                    <div class="row">
                                        <div class="col-12 col-md-6">                                            
                                            <div class="prop-block scroll-animate come-up">
                                                <a href="{{$latest_launches[0]->url}}">
                                                    @if(file_exists(public_path('storage/'.get_object_image_thumb($latest_launches[0]->default_image,440) ) ) )
                                                    <img class="oho2" src="{{ get_object_image(get_object_image_thumb($latest_launches[0]->default_image,440)) }}" width="440" height="570">
                                                    @endif
                                                    <section>
                                                        <a href="{{$latest_launches[0]->url}}" class="prop-name">{{$latest_launches[0]->name}}</a>
                                                        <span class="comm-name">{{ $latest_launches[0]->location }}</span>
                                                    </section>
                                                </a> 
                                            </div>
                                            @if(isset($latest_launches[1]))
                                            <div class="prop-block scroll-animate come-up">
                                               <a href="{{$latest_launches[1]->url}}">
                                                 <!-- 706x385 -->
                                                 @if(file_exists(public_path('storage/'.get_object_image_thumb($latest_launches[1]->default_image,437) ) ) )
                                                 <img class="oho2" src="{{ get_object_image(get_object_image_thumb($latest_launches[1]->default_image,437)) }}" width="" height="238">
                                                 @endif
                                                 <section>
                                                    <a href="{{$latest_launches[1]->url}}" class="prop-name">{{$latest_launches[1]->name}}</a>
                                                    <span class="comm-name">{{ $latest_launches[1]->location }}</span>
                                                </section>
                                            </a> 
                                        </div>
                                        @endif

                                    </div>
                                    <div class="col-12 col-md-6">
                                     @if(isset($latest_launches[2]))
                                     <div class="prop-block scroll-animate come-up">
                                       <a href="{{$latest_launches[2]->url}}">
                                         @if(file_exists(public_path('storage/'.get_object_image_thumb($latest_launches[2]->default_image,437) ) ) )
                                         <img class="oho2" src="{{ get_object_image(get_object_image_thumb($latest_launches[2]->default_image,437)) }}" width="" height="238">
                                         @endif
                                         <section>
                                            <a href="{{$latest_launches[2]->url}}" class="prop-name">{{$latest_launches[2]->name}}</a>
                                            <span class="comm-name">{{ $latest_launches[2]->location }}</span>
                                        </section>
                                    </a> 
                                </div>
                                @endif
                                @if(isset($latest_launches[3]))
                                <div class="prop-block scroll-animate come-up">

                                  <a href="{{$latest_launches[3]->url}}">
                                     @if(file_exists(public_path('storage/'.get_object_image_thumb($latest_launches[3]->default_image,437) ) ) )
                                     <img class="oho2" src="{{ get_object_image(get_object_image_thumb($latest_launches[3]->default_image,437)) }}" width="" height="238">
                                     @endif
                                     <section>
                                        <a href="{{$latest_launches[3]->url}}" class="prop-name">{{$latest_launches[3]->name}}</a>
                                        <span class="comm-name">{{ $latest_launches[3]->location }}</span>
                                    </section>
                                </a> 

                            </div>
                            @endif
                            @if(isset($latest_launches[4]))
                            <div class="prop-block scroll-animate come-up">
                                <a href="{{$latest_launches[4]->url}}">
                                 @if(file_exists(public_path('storage/'.get_object_image_thumb($latest_launches[4]->default_image,437) ) ) )
                                 <img class="oho2" src="{{ get_object_image(get_object_image_thumb($latest_launches[4]->default_image,437)) }}" width="" height="238">
                                 @endif
                                 <section>
                                    <a href="{{$latest_launches[4]->url}}" class="prop-name">{{$latest_launches[4]->name}}</a>
                                    <span class="comm-name">{{ $latest_launches[4]->location }}</span>
                                </section>
                            </a> 
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
<!-- Latest Launches Section -->

@if($projects->count())
<section class="featured-products">
    <div class="container-fluid paddz  pad">
        <div class="container-fluid">
            <div class="col-md-12" align="center">
                <h3 class="llc-head">Featured Communities</h3>     
            </div>
            <div class="owl-carousel owl-theme" id="featured-comms">
                @foreach($projects as $project) 
                <div class="item oho" align="center">
                    <a href="{{URL::to('/')}}/properties?purpose=sale&location={{$project->name}}&k={{$project->name}}">
                        <img data-src="{{ get_object_image($project->image) }}" class="img-reponsive lazy">
                        <h5 class="ctitle mt-4">{{ $project->name }}</h5>
                    </a>
                </div>
                @endforeach
            </div>
            <style type="text/css">
                .oho {
                    transition: all 0.9s ease-in-out;
                }
                .oho:hover {
                    transform: scale(1.1);
                }
                .oho2 {
                    transition: all 1.1s ease-in-out;
                }
                .oho2:hover {
                    transform: scale(1.05);
                }
            </style>
        </div>
    </div>
</section>
@endif
<section class="true-value">
    <div class="">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-8"><div class="lap-desc">
                <img data-src="{{ Theme::asset()->url('images/laptop.webp') }}" class="lap d-nz lazy">
                <!-- https://youtu.be/OD7PQ1V5Vsg -->
                <style type="text/css">
                    iframe {
                        position: absolute;
                        z-index: 1;
                        left: -273px;
                        top: 57px !important;
                            /*width: 437px;
                            height: 270px;*/
                        }

                        @media (min-width: 1024px) and (max-width: 1200px) {
                            iframe {
                                top: 128px !important;
                            }
                        }

                        @media (min-width: 768px) and (max-width: 1023px) {
                            iframe {
                                top: 130px !important;
                            }
                        }

                        @media (min-width: 376px) and (max-width: 425px) {
                            iframe {
                                top: 239px !important;
                            }
                        }

                        @media (min-width: 361px) and (max-width: 375px) {
                            iframe {
                                top: 238px !important;
                            }
                        }
                        @media (min-width: 321px) and (max-width: 360px) {
                            iframe {
                                top: 288px !important;
                                left: 75px !important;
                            }
                        }

                        @media (max-width: 320px) {
                            iframe {
                                top: 257px !important;
                            }
                        }


                    </style>
                    <div id="ytplayer"></div>

                    <div class="city-bg"></div>
                    <div class="sec">

                        <h2>Do you want to sell your property?</h2>
                        <p>Are you thinking of selling your property or getting a free non-binding appraisal on the current market value of your property?</p>
                        <img data-src="{{ Theme::asset()->url('images/laptop.webp') }}" class="lap visible-xs lazy">
                        <a href="{{route('public.contact')}}" class="green-btn m-b ab">Contact Us</a>
                    </div>

                </div></div>
            </div>
        </div>

    </section>

    <section class="best-way">
        <div class="container-fluid paddz pad">
            <div class="row">
                <div class="col-md-4">
                    <div class="head-sec">
                        <h1>
                            <span>THE BEST</span>
                            Sell your property <br>with us</h1>
                            <p>Three reasons why we are the best
                            partner for you</p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-4 mbr33"><div class="serv text-center">
                                <img src="{{ Theme::asset()->url('images/glob.png') }}" >
                                <h2>Our Network</h2>
                                <p class="d-none d-sm-block">Fast growing team of 50+ agents, Springfield has a unique global partner network and thereby has access to a great number of solvent potential buyers.</p>
                            </div></div>
                            <div class="col-md-4 mbr33 padd-both"><div class="serv text-center">
                                <img src="{{ Theme::asset()->url('images/head.png') }}" >
                                <h2>Our Services</h2>
                                <p class="d-none d-sm-block">Competence, exclusivity and passion, as well as our personal, all-round service, distinguish the Springfield brand - from the individual initial advice to the successful conclusion of a contract.</p>
                            </div></div>
                            <div class="col-md-4 mbr33"><div class="serv text-center">
                                <img src="{{ Theme::asset()->url('images/levelz.png') }}" >
                                <h2>Our Expertise</h2>
                                <p class="d-none d-sm-block">Our real estate agents have comprehensive expertise and market knowledge, which you will benefit from when it comes to the reliable service concept.</p>
                            </div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="mob-serv">
            <div class="container-free padds">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mob-area d-nz">
                            <img src="{{ Theme::asset()->url('images/mob.webp') }}" >

                        </div>

                    </div> <div class="col-md-2"></div>
                    <div class="col-md-6">
                        <div class="ser-text">
                            <h1>The services we provide to
                            support your sale</h1>
                            <p>Your sales process at a glance. Clearly presented on the dashboard are all the facts and figures relating to the sales process of your property. (Not yet available in all countries.)</p>
                            <!-- <a href="#" class="green-btn m-b shadow d-n-xs">Discover Now</a> -->
                        </div>
                        <div class="mob-area visible-xs">
                            <img src="{{ Theme::asset()->url('images/mob.webp') }}" >

                        </div>
                        <!-- <a href="#" class="green-btn m-b shadow  visible-xs">Discover Now</a> -->

                    </div>
                </div>
            </div>
        </section>
        @if($posts->count())
        <section class="featured-property d-n-xs">
            <div class="container-fluid paddz p-t">
                <h2>Springfield Spotlight</h2>
                <div id="sf-blog" class="owl-carousel owl-theme">
                    @foreach($posts as $post)
                    <div class="item">
                        <a href="{{$post->url}}"><div class="spring-box">
                            <img src="{{ get_object_image($post->image) }}" width="231px" height="180px" class="img-responsive">
                            <div class="spring-desc" title="{{$post->name}}">
                                <h6>@if(strlen($post->name) > 40 )
                                    {{substr($post->name,0,40).'...'}}
                                    @else
                                    {{$post->name}}
                                @endif</h6>
                                <div class="line"></div>
                                <a href="{{$post->url}}" class="read-more">Read Article</a>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach

            </div>
            <div class="text-center">
                <a href="{{URL::to('/')}}/our-blog" class="green-btn shadow">View More</a>
            </div>
        </div>
    </section>
    @endif
    @if($posts->count())
    <section class="featured-property visible-xs">
        <div class="container-free pp">
            <h2>Springfield Spotlight</h2>
            <div id="staged" class="owl-carousel owl-theme">
                @foreach($posts as $post)
                <div class="item">
                    <a href="{{$post->url}}">
                        <div class="spring-box">
                            <img data-src="{{ get_object_image($post->image) }}" class="img-responsive">
                            <div class="spring-desc">
                                <h6>{{$post->name}}</h6>
                                <div class="line"></div>
                                <div class="row">
                                <!-- <div class="col-md-8 col-8">
                                  <div class="author">
                                    <img src="{{ Theme::asset()->url('images/u1.png') }}"><h6>John Doe</h6>
                                    <p>Marketing Manager</p>
                                  </div>
                              </div> -->
                              <div class="col-md-4 col-4 p-l"><span>{{ $post->created_at->format('M d, Y') }}</span></div>
                          </div>
                          <!-- <a href="{{$post->url}}" class="read-more">Read Article</a> -->
                      </div>
                  </div>
              </a>
          </div>
          @endforeach

      </div>

      <div class="text-center">
        <a href="{{URL::to('/')}}/our-blog" class="green-btn m-b shadow p-t">View More</a>
    </div>
</div>
</section>
@endif


<section class="our-partners">
    <div class="container-fluid paddz pad">


        <div class="row">

            <div class="col-md-12">

                <div class="demo-r">
                    <h2>Our Partners</h2>

                </div>


                <div id="owl-demotwo" class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="logo-box"><img src="{{ Theme::asset()->url('images/damac-blue.png') }}" class="mbl-v"></div>
                        <div class="logo-box d-n-xs"><img src="{{ Theme::asset()->url('images/emaar-blue.png') }}" ></div>
                    </div>
                    <div class="item">
                        <div class="logo-box"><img src="{{ Theme::asset()->url('images/meraas-blue.png') }}"  class="mbl-v2"></div>
                        <div class="logo-box d-n-xs"><img src="{{ Theme::asset()->url('images/meydon.png') }}" ></div>
                    </div>
                    <div class="item">
                        <div class="logo-box"><img src="{{ Theme::asset()->url('images/dubai.png') }}" class="log"></div>
                        <div class="logo-box d-n-xs"><img src="{{ Theme::asset()->url('images/danub.png') }}" ></div>
                    </div>
                    <div class="item">
                        <div class="logo-box"><img src="{{ Theme::asset()->url('images/nakheel.png') }}" class="log2"></div>
                        <div class="logo-box d-n-xs"><img src="{{ Theme::asset()->url('images/nsh.png') }}" ></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<br>
<br>
<br>



<section class="testimonials d-n-xs">
    <div class="container-fluid paddzz  pad">
        <h3 style="    text-align: center;    color: white;">Testimonials</h3>
        
        <div id="owl-demothree" class="owl-carousel owl-theme">
            @if($testimonials->count() > 0)
            @foreach($testimonials as $test)
            <div class="item">
                <div class="testimonial-box">
                    <img class="img-rounded" src="{{ get_object_image($test->picture) }}" >
                    <h6>{{$test->name}}</h6>
                    <span>{{ getTimeAgo($test->created_at) }}</span>
                    <p>
                        @for($i=1;$i<=$test->rating;$i++)
                            <i class="fa fa-star" aria-hidden="true"></i>
                            @endfor

          <!-- <i class="fa fa-star" aria-hidden="true"></i>
          <i class="fa fa-star" aria-hidden="true"></i>
          <i class="fa fa-star" aria-hidden="true"></i>
          <i class="fa fa-star" aria-hidden="true"></i>  -->
          {{$test->review}}
      </p>
  </div>
</div>
@endforeach
@endif
</div>
</div>
</section>
<section class="form-bg visible-xs">
    <div class="container-fluidz paddz">
        <h1>Leave a message</h1>
        <p>Our specialist will in get in touch with you.</p>
        <div class="row">
            <div class="col-6 p-r">
                <div class="input-footer">
                    <input type="text" placeholder="Name*">
                </div>
            </div>
            <div class="col-6 p-l">
                <div class="input-footer">
                    <input type="text" placeholder="Phone Number*">
                </div>
            </div>
            <div class="col-12">
                <div class="input-footer">
                    <input type="email" placeholder="Email Address*">
                </div>
            </div>
            <div class="col-12">
                <div class="input-footer">
                    <textarea placeholder="Message*"></textarea>
                </div>
                <div class="text-center">
                    <button class="submit-btn">Submit</button>
                </div>
            </div>
        </div>
    </div>
</section>

{!! Theme::partial('footer', ['categoriess' => $categoriess, 'features' => $features, 'categories' => $categories, 'master_locations' => $master_locations]) !!}
{{exit}}
{!! Theme::footer() !!}

