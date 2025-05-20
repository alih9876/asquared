<style type="text/css">
    .fix {
        position: fixed;
        background: transparent;
    }

</style>
<header class="head-main2 hight-auto">
    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}
    <!--cover section end-->
    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}
</header>


<div class="acontainer pd-conts">
    <div class="pbanner d-n-xs" style="background-image: url({{get_object_image($project->banner)}});">
        <div class="page-title-wrap">
            <div class="container">
                <div class="d-flex align-items-center">
                    <div class="breadcrumb-wrap">
                        <!-- <nav>
                            <ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.html"><span>Home</span></a></li><li class="breadcrumb-item"><a href="status/for-sale.html"> <span>For Sale</span></a></li><li class="breadcrumb-item"><a href="property-type/villa.html"> <span>Villa</span></a></li><li class="breadcrumb-item active">6 Bed Water Canal Villas</li></ol>    </nav> -->
                        </div><!-- breadcrumb-wrap -->

                    </div><!-- d-flex -->
                    <div class="d-flex align-items-center property-title-price-wrap d-none">
                        <div class="page-title">
                            <h1>{{ $project->name }} @if(!empty($project->investor->name))<small>by {{ $project->investor->name }}</small>@endif</h1>
                        </div><!-- page-title -->            
                        <ul class="item-price-wrap hide-on-list">
                            <li class="item-price">
                                <span class="price-prefix">Starting from </span>{{ format_price($project->price_from) }}
                            </li>
                            <li>
                              <a href="@if(isset($project->singlebrochure) && !empty($project->singlebrochure) ) #pdf-brochure @else # @endif" class="p-icons" title="Download Brochure">
                               <img src="{{asset('storage/pdf-bk.png')}}" width="15px">
                               Brochure
                           </a>
                           <a href="@if(isset($project->floor_plan) && count($project->floor_plan) > 0) #floorplan @else # @endif" class="p-icons" title="Download Floorplan">
                              <img src="{{asset('storage/floorplan-bk.png')}}" width="15px">
                              Floorplan
                          </a>
                          <a href="@if(isset($project->payment_plan) && !empty($project->payment_plans) )  #paymentplan @else # @endif" class="p-icons" title="Download Payment Plan">
                              <img src="{{asset('storage/paymentplan-bk.png')}}" width="15px">
                              Payment Plan
                          </a>
                          <a href="@if(!empty($project->images)) #gallery @else # @endif" class="p-icons" title="View Project Images">
                              <img src="{{asset('storage/gallery-bk.png')}}" width="15px">
                              Gallery
                          </a>
                          <a href="#map" class="p-icons" title="View Location on Map">
                              <img src="{{asset('storage/map-bk.png')}}" width="15px">
                              Location
                          </a>  
                      </li>
                  </ul>        
              </div><!-- d-flex -->
              <div class="property-labels-wrap">
              </div>
              <address class="item-address"><i class="fa fa-map-marker mr-1"></i>&nbsp; {{ $project->location }}</address>    </div><!-- container -->
          </div>
      </div>

      <style type="text/css">
        @media (max-width:  767px){
            .float{
                width: 50px;
                height: 50px;
                top: 6px;
                right: 82px;
                opacity: 0.8;
                border-radius: 0;
            }
            .my-float {
                margin-top: 10px;
            }
            .log-btn{
                display: none;
            }
            .pl-mobi{
                padding: 15px 10px 15px 10px;
            }
        }
        .slidetop .owl-carousel .owl-item {
            min-height: 700px !important;
            max-height: 700px !important;
            margin-bottom: 20px !important;
        }
        .slidebot{
            margin-top: 20px;
        }
        
    </style>
    <div class="container p-0">
        <div class="mt-2 body-content">
            <div class="col-md-12 laptopview">

                <div class="row visible-xs" style="margin-top: 40px;">
                    <img src="{{get_object_image($project->banner)}}" class="img-responsive" style="    width: 108.5%;max-height: 450px;">
                </div>
                <div class="visible-xs pt-2">
                    <span class="maddress" style="display: inline-block;
                    margin-bottom: 5px;     text-transform: uppercase;     font-size: 12px;     line-height: 24px;     letter-spacing: 2px;     color: #9D9D9C;     font-weight: 700;"><i class="fa fa-map-marker mr-1"></i>&nbsp; {{str_replace(" - Dubai - United Arab Emirates","", $project->location)}}</span>
                    <h2 class="m-0 p-0">{{$project->name}}</h2>
                    @if(!empty($project->investor->name))<span style="color: #9D9D9C; letter-spacing: 2px;">by {{ $project->investor->name }}</span>@endif

                </div>

                <!-- Quick Links -->
                

                <!-- Location -->
                <div class="sps-one d-n-xs d-n">
                    <!-- <div class="col-lg-8 col-sm-12 col-md-8 aph_container">
                        <h1>WELCOME TO..</h1>
                        
                        <span> <h2>{{$project->name}}</h2> </span>
                    </div> -->
                    <div class="row">
                        <div class="top-tag rounded bg-gray">
                            <a class="propertydetails" href="@if(isset($project->singlebrochure) && !empty($project->singlebrochure) ) #pdf-brochure @else # @endif">
                                <img src="{{asset('storage/pdf-bk.png')}}" width="15px">
                                PDF Brochure
                            </a>
                        </div>
                        <div class="top-tag rounded bg-gray">
                            <a class="propertydetails" href="@if(isset($project->floor_plan) && count($project->floor_plan) > 0) #floorplan @else # @endif">
                                <img src="{{asset('storage/floorplan-bk.png')}}" width="15px">
                                Floor Plan
                            </a>
                        </div>
                        <div class="top-tag rounded bg-gray">
                            <a class="propertydetails" href="@if(isset($project->payment_plan) && !empty($project->payment_plans) )  #paymentplan @else # @endif">
                                <img src="{{asset('storage/paymentplan-bk.png')}}" width="15px">
                                Payment Plan
                            </a>
                        </div>
                        <div class="top-tag rounded bg-gray">
                            <a class="propertydetails" href="@if(!empty($project->images)) #gallery @else # @endif">
                                <img src="{{asset('storage/gallery-bk.png')}}" width="15px">
                                Gallery
                            </a>
                        </div>
                        <div class="top-tag rounded bg-gray">
                            <a class="propertydetails" href="#map">
                                <img src="{{asset('storage/map-bk.png')}}" width="15px">
                                Location Map
                            </a>
                        </div>
                    </div>
                </div>

                <div class="visible-xs">
                    <a class="bot-btn w-100 btn" href="@if(!empty($project->images)) #gallery @else # @endif">
                        Gallery <span><i style="margin-top: 5px;" class="fa fa-square pull-right"></i> </span>
                    </a>

                </div>

                <!-- Description -->
                <div class="bbt">
                    <!-- <h2 class="overbiw mt-4 mb-4 d-inline-block" id="description">Description</h2> -->
                    <div class="col-12">
                        @if(strlen(strip_tags($project->content)) > 200)
                        <div id="less-text" style="">
                            <p style="line-height: 32px;background: -webkit-linear-gradient(#000, #eee);
                            -webkit-background-clip: text;margin-bottom: 0px;">{!! strip_tags(substr($project->content,0,500)).'...' !!}</p>
                            <br><a  class="btn btn-link back-searh read-more-link read-m-link readmore-btn-offplan" style="text-align: right;cursor: pointer;">
                                <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                Read More
                            </a>
                        </div>
                        <div id="read-more-div" class="read-more">
                            {!! $project->content !!}
                            <br><a  class="btn btn-link back-searh read-less-link read-m-link  readmore-btn-offplan" style="text-align: right;cursor: pointer;">
                                <i class="fa fa-chevron-up" aria-hidden="true"></i>
                                Read Less
                            </a>
                        </div>
                        @else
                        {!! $project->content !!}
                        @endif
                    </div>
                </div>



                <!-- Overview -->
                <div class="row ml-0  mr-0 mt-3 bbt pl-mobi pt-1 pb-4">
                    <div class="col-12 overview-pj">
                        <h2 class="overbiw mt-4 mb-4 d-inline-block" id="description">Overview</h2>
                    </div>
                    <div class="col-lg-4">
                        <p class="bold"><i class="fa fa-building"></i>&nbsp;{{$project->category->name}}</p>
                        <p>Property Type</p>
                    </div>
                    <div class="col-lg-4">
                        <p class="bold"><i class="fa fa-bed "></i>&nbsp; {{$project->number_bedroom}}</p>
                        <p>Bedrooms</p>
                    </div>
                    @if(!empty($project->investor->name))<div class="col-lg-4">

                        <p class="bold"><i class="fas fa-user"></i>&nbsp; {{$project->investor->name}}</p>
                        <p>Developer</p>

                    </div>
                    @endif
                    @if(!empty($project->date_finish))
                    <div class="col-4 " align="center">
                        <p class="bold"><i class="fa fa-building"></i>&nbsp; {{$project->date_finish}}</p>
                        <p>Completion</p>

                    </div>
                    @endif
                    <!-- <div class="col-6 overview-bg overview-left overview-odd">
                        <span class="pull-left"><i class="fa fa-money"></i>&nbsp;&nbsp; Starting Price</span>
                        <span class="pull-right bold">{{format_price($project->price_from)}}</span>
                    </div> -->
                    <!-- <div class="col-6 overview-bg overview-left overview-even">
                        <span class="pull-left"><i class="fa fa-building"></i>&nbsp;&nbsp; Type</span>
                        <span class="pull-right bold">{{$project->category->name}}</span>
                    </div>
                    <div class="col-6 overview-left overview-odd">
                        <span class="pull-left"><i class="fa fa-bed "></i>&nbsp;&nbsp; Bedrooms</span>
                        <span class="pull-right bold">{{$project->number_bedroom}}</span>
                    </div> -->
                    <!-- <div class="col-6 overview-left overview-even">
                        <span class="pull-left"><i class="fa fa-area-chart"></i>&nbsp;&nbsp; Completion</span>
                        <span class="pull-right bold">{{$project->date_finish}}</span>
                    </div> -->
                    <!-- <div class="col-6"> </div>
                    <div class="col-6 overview-left overview-odd">
                        <span class="pull-left"><i class="fa fa-bed"></i>&nbsp;&nbsp; Location</span>
                        <span class="pull-right bold">{{str_replace(" - Dubai - United Arab Emirates","", $project->location)}}</span>
                    </div> -->
                    
                </div>




                <!-- Brochure -->
                @if(isset($project->singlebrochure) && !empty($project->singlebrochure))
                <div class="row ml-0 mr-0 bbt pl-mobi mt-4 mb-4 pr-3" id="pdf-brochure"> 
                    <div class="col-lg-7 p-0">
                        <h4 class="overbiw mb-1">Need more details about the property?</h4> 
                        <h6 class="position">Download the brochure now.</h6>
                    </div>
                    <div class="col-lg-5 text-center" style="padding: 0;">
                        <a target="_blank" href="{{get_object_image($project->singlebrochure)}}" class="float-right">
                            <button class="green-btn3 m-b d-inline-block p-t">
                                <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block" alt="">Download Brochure
                            </button></a>
                        </div>
                    </div>
                    @endif

                    <!-- Payment Plan -->
                    @if(!empty($project->payment_plans))
                    @if(!empty($project->payment_plans->installment) && count($project->payment_plans->installment) > 0 )
                    @if(!empty(($project->payment_plans->installment[0])))
                    <div class="bbt ml-0 mr-0 bbt pl-mobi mt-4 mb-4 pr-3" id="paymentplan">
                        <div class="row fbtw ml-0 mr-0"><h2 class="overbiw mt-2 mb-4 d-inline-block float-left" id="payment-plan">Payment Plan </h2>

                            <a target="_blank" href="{{get_object_image(get_pdf_from_array($project->payment_plan))}}" class="float-right">
                                <button class="green-btn3 m-b d-inline-block p-t">
                                    <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block" alt="">Download All
                                </button></a>
                            </div>
                            <div  class="row" id="paymentPlansContent">
                                @if(!empty($project->payment_plans))
                                @if(!empty($project->payment_plans->installment) && count($project->payment_plans->installment) > 0)
                                @foreach($project->payment_plans->installment as $ind=>$pp)
                                @php 
                                if($pp == null)
                                continue;
                                @endphp

                                <div class="col-12 mt-3 col-md-4 pr-0" title="{{format_price($project->payment_plans->payment[$ind])}}">
                                    <span class="percent">
                                        <?php
                                        $str_pp = $project->payment_plans->milestone[$ind];
                                        $pstring = $str_pp;

                                        echo $pstring;
                                        ?>
                                    </span>
                                    <span class="instalments">
                                        <?php
                                        $str_pp = $pp;
                                        $pstring = $str_pp;
                                        if (strpos($str_pp, '1st') !== false) {
                                            $pstring = str_replace("1st", '1<span class="st">st</span>', $pstring);
                                // $pstring = ' ' . $str;
                                        } if (strpos($pstring, '2nd') !== false) {
                                            $pstring = str_replace("2nd", '2<span class="st">nd</span>', $pstring);
                                        } if (strpos($pstring, '3rd') !== false) {
                                            $pstring = str_replace("3rd", '3<span class="st">rd</span>', $pstring);
                                        }

                                        for ($i = 4; $i < 101; $i++) {
                                            if (strpos($pstring, $i . 'th') !== false) {
                                                $pstring = str_replace($i . "th", $i . '<span class="st">th</span> ', $pstring);
                                            }
                                        }
                                        if (empty($pstring))
                                            $pstring = $str_pp;
                                        ?>
                                        {!! $pstring !!}
                                        <!-- 1<span class="st">st</span> Instalment -->
                                        <!-- {{$project->payment_plans->milestone[$ind]}} -->
                                        <span class="purchase-date">{{substr($project->payment_plans->milestone_due[$ind],0,30)}}</span>
                                    </span>

                                </div>
                                @endforeach
                                @endif    
                                @endif   



                            </div>
                            @if(!empty($project->payment_plans->installment) && count($project->payment_plans->installment) > 5)

                            <br><a  class="btn btn-link readmore-btn-offplan" id="payment-plan-read-more" style="text-align: right;cursor: pointer;">
                                <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                Read More
                            </a>
                            @endif  

                        </div>
                        @endif
                        @endif
                        @endif

                        <!-- Floor Plans -->
                        @if(isset($project->floor_plan) && count($project->floor_plan) > 0)
                        <div class="bbt pl-mobi mt-4 pr-3 mb-4" id="floorplan">
                            <div class="row fbtw ml-0 mr-0">
                                <h2 class="overbiw mt-2 mb-4 d-inline-block float-left" id="floor-plan">Floor Plan </h2>

                                <a target="_blank" href="{{get_object_image(get_pdf_from_array($project->floor_plan))}}" class="float-right">
                                    <button class="green-btn3 m-b d-inline-block p-t">
                                        <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block" alt="">Download All
                                    </button>
                                </a>
                                <!-- <div class="col-12"> -->

                                    <!-- </div> -->
                                </div>
                                @foreach(omit_pdfs($project->floor_plan) as $fp)
                                <img id="big-fp" class="img-fp picZoomer" src="{{get_object_image($fp)}}" />
                                <?php break; ?>
                                @endforeach
                            </div>

                            <ul class="arow" id="scroll" style="overflow-y:hidden;">
                                @foreach(omit_pdfs($project->floor_plan) as $fp)
                                <li class="div_to_hold_images">
                                    <img class="img-fp" src="{{get_object_image($fp)}}" />
                                </li>
                                @endforeach
                            </ul>
                            @endif

                            <!-- Gallery -->
                            @if(isset($project->images) && count($project->images) > 0)
                            <div class="boxsliderdetail pl-mobi">
                                <div class="slidetop">
                                    <div class="owl-carousel" id="listcarousel">
                                        @foreach ($project->images as $image)
                                        <div class="item">
                                            <img src="{{ RvMedia::getImageUrl($image, null, false, RvMedia::getDefaultImage()) }}"
                                            class="showfullimg"
                                            rel="{{ $loop->index }}"
                                            alt="{{ $project->name }}"
                                            data-mfp-src="{{ RvMedia::getImageUrl($image, null, false, RvMedia::getDefaultImage()) }}"
                                            title="{{ $project->name }}">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="slidebot">
                                    <div style="max-width: 800px; margin: 0 auto;">
                                        <div class="owl-carousel" id="listcarouselthumb">
                                            @foreach ($project->images as $image)
                                            <div class="item cthumb" rel="{{ $loop->index }}"><img src="{{ RvMedia::getImageUrl($image, null, false, RvMedia::getDefaultImage()) }}"
                                                class="showfullimg"
                                                rel="{{ $loop->index }}"
                                                alt="{{ $project->name }}"
                                                data-mfp-src="{{ RvMedia::getImageUrl($image, null, false, RvMedia::getDefaultImage()) }}"
                                                title="{{ $project->name }}"></div>
                                                @endforeach
                                            </div>
                                            <i class="fas fa-chevron-right ar-next"></i>
                                            <i class="fas fa-chevron-left ar-prev"></i>
                                        </div>
                                    </div>
                                </div>
                                <div id="gallery" data-images="{{ json_encode($images) }}"></div>
                                @endif


                                @if(isset($project->images) && count($project->images) > 0)
                                <div style="display:none" class="bbt pt-0" id="agallery">
                                    <div class="row fbtw">
                                        <h2 class="overbiw mt-4 mb-4 d-inline-block float-left" id="floor-plan">Gallery </h2>
                                    </div>
                                    <div class="imageGallery1">

                                        @foreach ($project->images as $ind=>$image)
                                        @if($ind % 3 == 0)
                                        <div class="row-gal">
                                            @endif
                                            <div class="img-div">
                                                <a href="{{ get_object_image($image) }}">
                                                    <img src="{{ get_object_image($image) }}" class="img-fluid" alt="property image">
                                                </a>
                                            </div>
                                            @if($ind % 3 == 2 || $ind == count($project->images)-1 )
                                        </div>
                                        @endif
                                        @endforeach

                                    </div>
                                    @if(!empty($project->images) && count($project->images) > 4)

                                    <br><a  class="btn btn-link readmore-btn-offplan" id="gallery-images-read-more" style="text-align: right;cursor: pointer;">
                                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                        See More
                                    </a>
                                    @endif  
                                </div>
                                <br>

                                @endif

                                <!-- Video  -->
                                @if(!empty($project->video))
                                <div class="bbt pt-0" id="video">
                                    <h2 class="overbiw mt-5 pt-md-2 mb-4"> Video / 360o virtual tour</h2>
                                    <div class="col-sm-12 col-12 m-auto p-0">
                                        <!-- <img src="{{ Theme::asset()->url('images/pd-laptop.png') }}" class="img-fluid" alt=""> -->
                                        <iframe id="p-video" src="{{str_replace('watch?v=', 'embed/', $project->video)}}"></iframe>
                                    </div> 
                                </div>
                                @endif

                                <!-- Amenities -->
                                @if(isset($project->amenities) && !empty($project->amenities) > 0)
                                <?php 
                                $features = explode(",",$project->amenities);
                                $features = $project->features;
                                ?>
                                <div class="bbt pl-mobi mt-4 mb-4">
                                    <div class="row ml-0 mr-0">
                                        <h2 class="overbiw mt-4 mb-4 d-inline-block float-left" >Amenities</h2>
                                    </div>
                                    <div class="row amnt ml-0 mr-0">
                                        <ul class="amen-ul d-flex" id="amenitiesContent">
                                            @foreach($features as $feature)
                                            <li style="display:grid; text-align: center; justify-items: center;margin-right: 10px;margin-bottom: 5px;">
                                                @if(!empty($feature->icon))
                                                <img width="40" class="am-icon" src="{{ get_object_image(json_decode($feature->icon)) }}">
                                                @endif
                                                <p>{{$feature->name}}</p>
                                            </li>
                                            @endforeach
                                        </ul>


                                    </div>
                                    @if(isset($project->features) && count($project->features) > 5)
                                    <br>
                                    <a  class="btn btn-link readmore-btn-offplan" id="amenities-read-more" style="text-align: right;cursor: pointer;">
                                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                        Read More
                                    </a>
                <!--                <br><a  class="btn btn-link read-less-link readmore-btn-offplan" id="amenities-read-less" style=" text-align: right;cursor: pointer;">
                                    <i class="fa fa-chevron-up" aria-hidden="true"></i>
                                    Read Less
                                </a>-->
                                @endif
                            </div>
                            @endif

                            <!-- Location & Agent -->
                            <div class="row mb-5 bbt ml-0 mr-0" id="map">
                                <div class="col-md-6">
                                    <h2 class="overbiw mt-2 pt-md-2 mb-2">Location</h2>
                                    <iframe height="150px;" id="gmap_canvas" class="po-st1" width="100%" src="https://maps.google.com/maps?q={{ urlencode($project->location) }}%20&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                        frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                                    </div>
                                    <div class="col-md-6 iner-box2">
                                      <h2 class="overbiw mt-2 pt-md-2 mb-2">Agent Detail</h2>

                                      <div class="row">
                                        <div class="col-md-12 col-lg-6 pt-md-1 text-center">
                                            @if($project->agent->profile_image)
                                            <img src="{{ get_object_image($project->agent->profile_image) }}"  class="img-fluid img-thumbnail" alt="">
                                            @else
                                            <img src="{{ Theme::asset()->url('images/tm-profile.png') }}"  class="img-fluid img-thumbnail" alt="">
                                            @endif
                                        </div>
                                        <div class="col-md-12 col-lg-6 pl-md-0  text-left">
                                            <h4>{{$project->agent->name}}</h4>
                                            <span class="position">{{$project->agent->title}}</span>
                                            <ul class="address-lists1">
                                                <li class="phone"> <a href="tel:{{$project->agent->phone}}" >{{$project->agent->phone}}</a></li>
                                                <li class="message"> <a href="mailto:{{$project->agent->email}}" >{{$project->agent->email}}</a></li>
                                                <li class="mt-2"> 
                                                    <a class="m-2" href="{{$project->agent->facebook}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>
                                                    <a class="m-2" href="{{$project->agent->instagram}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>
                                                    <a class="m-2" href="{{$project->agent->linkedin}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>
                                                    <a class="m-2" href="{{$project->agent->twitter}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>
                                                </li>
                                            </ul>

                                        </div>



                                        <div class="col-md-12 pold-cen mt-2">


                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                            <!-- <div class="container position-relative visible-xs laptopview">

                                <div class="black-box rounded">
                                    <h3>Register your interest</h3>
                                    <p>
                                        Fill in your details below to recieve more information on this development
                                    </p>


                                    <div class="form-div">

                                        <input type="text" class="cont-input" placeholder="Your Name*">
                                        <input type="text" class="cont-input" placeholder="Email Address*">
                                        <input type="text" class="cont-input" placeholder="Phone Number*">

                                        <button class="green-btn m-b btn-block  p-t">
                                        Submit</button>

                                    </div>
                                </div>
                            </div> -->




                            <div class="col-md-12 laptopview" style="display: none; position: absolute; bottom: 0; width: 100%;">
                                <div class=" img-thumbnail p-3 text-center sidebar">
                                    <img src="{{!empty($project->investor->developer_logo) ? get_object_image($project->investor->developer_logo) : get_image_url(theme_option('logo')) }}" class="img-fluid mt-3 mb-5 mb-md-4 side-img" alt="">
                                    @if($project->agent->phone)
                                    @php
                                    $text_msg = "Hello,\n I would like to get more information about this property you posted on ".URL::to('/')."\n Reference: ".$project->Property_Ref_No.", \n, Type:".$project->category->name.", \nPrice: ".$project->price." AED, \nLocation: ".$project->location.", \n\nLink: ".$project->url;
                                    @endphp

                                    <button class="btn grn-btn btn-block text-left rounded">
                                        <a  class="callbtn" target="_blank" href="https://api.whatsapp.com/send?phone=971{{$project->agent->phone}}&text={{$text_msg}}">
                                            <img src="{{ Theme::asset()->url('images/pd-whatsapp.png') }}" class="img-fluid d-inline-block" alt="">   
                                        Send a WhatsApp </a></button>

                                        <button class="btn orng-btn btn-block text-left rounded"><a  class="callbtn" href="tel:{{$project->agent->phone}}">

                                            <img src="{{ Theme::asset()->url('images/pd-phone.png') }}" class="img-fluid d-inline-block" alt="">   
                                        Call Now </a></button>

                                        @endif
                                        <h3>Register your interest</h3>
                                        <p>
                                            Fill in your details below to recieve more information on this development
                                        </p>

                                        {!! Theme::partial('consult-form', ['type' => 'property', 'data' => $project]) !!}
                                    </div>
                                </div>

                            </div>
                            <!-- End Row -->
                        </div>
                        <!-- End Container -->

    <!-- <h2 class="overbiw mt-5 pt-md-2 mb-4">Neighborhood</h2>
     <span class="neighour">
         <img src="{{ Theme::asset()->url('images/pd-map.png') }}" class="img-fluid d-inline-block" alt="">
         AL MAWAKEB SCHOOL - AL GARHOUD
     </span>

     <span class="neighour">
         <img src="{{ Theme::asset()->url('images/pd-map.png') }}" class="img-fluid d-inline-block" alt="">
         Al Hesn Private School
     </span>

     <span class="neighour">
         <img src="{{ Theme::asset()->url('images/pd-map.png') }}" class="img-fluid d-inline-block" alt="">
         DEWA Academy
     </span>
     <span class="neighour">
         <img src="{{ Theme::asset()->url('images/pd-map.png') }}" class="img-fluid d-inline-block" alt="">
         Downtown dubai
     </span>
     <span class="neighour">
         <img src="{{ Theme::asset()->url('images/pd-map.png') }}" class="img-fluid d-inline-block" alt="">
         Al Hesn Private School
     </span>
     <span class="neighour">
         <img src="{{ Theme::asset()->url('images/pd-map.png') }}" class="img-fluid d-inline-block" alt="">
         DEWA Academy
     </span> -->
     {{-- <style>
        iframe.po-st1 {
            width: 100% !important;
            height: 100% !important;
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
        }
    </style> --}}
    <style>
        @media (max-width: 1399px) and (min-width: 1200px) {
            iframe.po-st1 {
                top: 108px !important;
            }
            #amenitiesContent li:nth-child(n+6) {
                display:none;
            }
            #paymentPlansContent div:nth-child(n+6) {
                display:none;
            }
            #galleryImages div:nth-child(n+5) {
                display:none;
            }
        }

    </style>

    <hr>

</div>


</div>


</div>



</div>




</div>

<div class="laptopview w-100 inner-bg" id="relatedProjects">
    <div class=" td-main2 container">
        <div class="" style="padding-bottom: 50px;">

            <div class="row">



                @if(isset($relatedProjects) && $relatedProjects->count() > 0)
                <div class="col-md-12" style="padding-top: 20px;">
                    <h3 class="font-weight-bold text-center pb-4 pl-5">Similar Projects</h3>
                    <div class="row sim-proj d-n-xs">
                        @foreach($relatedProjects as $aprop)
                        <div class="col-md-3 col-lg-3  pr-md-0"> 
                            <div class="owl-item active"><div class="item">
                                <div class="box-items">
                                    <a href="{{$aprop->url}}"> <img src="{{ get_object_image($aprop->image) }}" class="img-fluid sprop-img">
                                        <div class="box-desc">
                                            <div class="p-area">
                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <h6>{{substr($aprop->name,0,25).'...'}}</h6>
                                                        <p><i class="fa fa-map-marker" aria-hidden="true"></i>@if(strlen($aprop->location) > 15 )
                                                            {{substr($aprop->location,0,15).'...'}}
                                                            @else
                                                            {{$aprop->location}}
                                                        @endif</p>
                                                        <h5 class="green">{{ format_price($aprop->price_from, $aprop->currency) }}</h5>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="img-area">
                                                            <img src="{{ get_image_url(theme_option('logo')) }}" class="flight">
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div id="mob-similar" class="visible-xs owl-carousel owl-theme">
                    @foreach($relatedProjects as $aprop)
                    <div class="item">
                        <div class="box-items">
                            <a href="{{$aprop->url}}"> <img src="{{ get_object_image($aprop->image) }}" class="img-fluid sprop-img">
                                <div class="box-desc">
                                    <div class="p-area">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <h6>{{substr($aprop->name,0,25).'...'}}</h6>
                                                <p><i class="fa fa-map-marker" aria-hidden="true"></i>@if(strlen($aprop->location) > 15 )
                                                    {{substr($aprop->location,0,15).'...'}}
                                                    @else
                                                    {{$aprop->location}}
                                                @endif</p>
                                                <h5 class="green">{{ format_price($aprop->price_from, $aprop->currency) }}</h5>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="img-area">
                                                    <img src="{{ get_image_url(theme_option('logo')) }}" class="flight">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>



    </div>

</div>




</div> 




<div class="clearfix"></div>
<div class="container position-relative visible-xs mobileview">
    <!--    <div class="black-box rounded">
            <h3>Register your interest</h3>
            <p>
                Fill in your details below to recieve more information on this development
            </p>
    
    
            <div class="form-div">
    
                <input type="text" class="cont-input" placeholder="Your Name*">
                <input type="text" class="cont-input" placeholder="Email Address*">
                <input type="text" class="cont-input" placeholder="Phone Number*">
    
                <button class="green-btn m-b btn-block  p-t">
                Submit</button>
    
            </div>
        </div>-->
    </div>
    <style type="text/css">
        .sticky-bottom span.prop-dtl{
            font-size: 22px;
            line-height: 24px;
            color: #000000;
        }
        .sticky-bottom h4{
            /*font-family: Lato, sans-serif;*/
            color: #232323;
            font-size: 12px;
            line-height: 24px;
            margin: 0;
            letter-spacing: 2px;
            margin: 0;
            color: #232323;
            line-height: 18px;
            padding: 0;
            text-transform: uppercase;
            font-weight: 400;

        }
        .sticky-bottom a.link-units-available span{
            font-size: 24px;
            color: #B18500;
            font-weight: bold;
        }
        .sticky-bottom{
            height: auto;
            position: fixed;
            bottom: 0;
            width: 100%;
            height: 100px;
            padding-top: 20px;
            padding-bottom: 20px;
            text-transform: uppercase;
            /*font-family: Lato, sans-serif;*/
            font-size: 12px;
            line-height: 24px;
            font-weight: 400;
            color: #000;
            z-index: 114;
            background-color: #eaecee;
            padding-top: 25px;
            padding-bottom: 25px;

        }
        .modal-dialog.register-modal{
            max-width: 440px;
        }
        .modal-content {
            border-radius: 0;
        }
        button.modal-close {
            width: auto;
            position: absolute;
            top: 0;
            right: 0;
            background: 0 0;
            color: #071c35;
            border: 0;
            font-size: 22px;
            z-index: 1;
        }
        .modal-body {
            position: relative;
            -ms-flex: 1 1 auto;
            flex: 1 1 auto;
            padding: 1rem;
        }
        #contact-form input{
            /*font-family: Lato, sans-serif;*/
            font-weight: 300;
            font-size: 15px;
            line-height: 24px;
            padding: 10px 15px;
            border: 1px solid #232323;
            border-radius: 2px;
            width: 100%;
            margin-top: 0;
        }
        #contact-form  button[type=submit] {
            width: 100%;
            border: 1px solid #071c35;
            border-radius: 2px;
            background-color: #071c35;
            color: #fff;
            /*font-family: Lato, sans-serif;*/
            font-size: 12px !important;
            font-weight: 700;
            letter-spacing: 2px;
            line-height: 24px;
            text-align: center;
            text-transform: uppercase;
            margin-right: 0;
        }
        .sticky-bottom h4 {
            margin: 0;
            color: #232323;
            line-height: 18px;
        }
        .sticky-bottom h4 {
            /*font-family: 'Lato', sans-serif;*/
            color: #232323;
            font-size: 12px;
            line-height: 24px;
            margin: 0;
            letter-spacing: 2px;
        }
    </style>
    <div class="sticky-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-3 d-none d-md-block">
                    <h4><a href="">{{ str_replace(" - Dubai - United Arab Emirates", "", $project->location) }}</a></h4>                    
                    <span class="prop-dtl">{{$project->name}}</span>
                    <input type="hidden" name="prop_id" value="121844">
                </div>
                <div class="col-lg-3 col-md-3 d-none d-md-block p-0">
                    <h4>Prices From </h4>
                    <span class="prop-dtl footer-price-from">{{format_price($project->price_from)}}</span>
                </div>
                <div class="col-lg-1 col-md-3 d-none d-md-block p-0">
                    @if(!empty($project->number_block))
                    <h4>Area from (Sqft) </h4>
                    <span class="prop-dtl footer-area-from">{{$project->area_from}}</span>
                    @endif
                </div>
                <div class="col-lg-1 col-md-3 p-0">
                   @if(!empty($project->number_block))
                   <h4 class="d-none d-md-block">Available Units</h4>
                   <a href="/en/property-search/?prop[]=June" class="link-units-available unit-listing-redirect">
                    <span class="prop-dtl footer-avl-unit-count d-none d-md-block">{{$project->number_block}}</span>
                    <!-- <span class="scarcity-alert d-none">Only 1 left</span> -->
                </a>
                @endif
            </div>

            <div class="col-12 col-lg-4 d-flex justify-content-end align-items-center">
                <a href="javascript:void(0);" class="button bg-white black btn-ghost" data-toggle="modal" data-target="#interest" data-formname="Schedule A Call">Sales Video Call</a>
                <a href="#" class="button dropbtn" data-toggle="modal" data-target="#interest" data-formname="Register your Interest">Register Interest</a>
            </div>
        </div>
    </div>
</div>
<div class="modal fade " id="interest" tabindex="-1" role="dialog" aria-labelledby="interestModal" aria-hidden="true">
    <div class="modal-dialog register-modal" role="document">
        <div class="modal-content">
            <button type="button" class="btn btn-secondary modal-close" data-dismiss="modal"><i class="fal fa-times" aria-hidden="true"></i></button>

            <div class="modal-body">
                <h3>Register your interest</h3>
                {!! Theme::partial('consult-form', ['type' => 'property', 'data' => $project]) !!}
            </div>

        </div>
    </div>
</div>
<script type="text/javascript">

</script>
<script>

    $(document).ready(function(){

        $('#amenities-read-more').click(function () {
            $('#amenitiesContent li:hidden').show();
            if ($('#amenitiesContent li').length == $('#amenitiesContent li:visible').length) {
                $('#amenities-read-more').hide();
            }
        });
        $('#payment-plan-read-more').click(function () {
            $('#paymentPlansContent div:hidden').show();
            if ($('#paymentPlansContent div').length == $('#paymentPlansContent div:visible').length) {
                $('#payment-plan-read-more').hide();
            }
        });
        $('#gallery-images-read-more').click(function () {
            $('#galleryImages div:hidden').show();
            if ($('#galleryImages div').length == $('#galleryImages div:visible').length) {
                $('#gallery-images-read-more').hide();
            }
        });
        $(window).scroll(function(){
            var scroll = $(window).scrollTop();
            if (scroll > 530) {
                $(".side-img").css("margin-top", "30px");
            }
            else{
                $(".side-img").css("margin-top", "0px");
            }
        })
    })
</script>

<script type="text/javascript">
    $(function(){
            // Initialize the sticky scrolling on an item
            $('.sidebar').sticky('.container');
            // Using an event
            $('.sidebar').on('sticky-hit-bottom', function (){
                console.log('Hit bottom');
            })
        });</script>

        <script type="text/javascript">
            (function ($, win){
                'use strict';
                const requestFrame = (function (){
                    const raf = win.requestAnimationFrame
                    || win.mozRequestAnimationFrame
                    || win.webkitRequestAnimationFrame
                    || function (fn){ return win.setTimeout(fn, 20); };
                    return function (fn){ return raf(fn); };
                }());
    // Check if the browser supports the transition CSS property
    const style = (win.document.body || win.document.documentElement).style;
    const prop = 'transition';
    const supportsTransition = typeof style[prop] == 'string';
    const events = {
        created:'sticky-created',
        update:'sticky-update',
        top:'sticky-hit-top',
        bottom:'sticky-hit-bottom',
        frozen:'sticky-frozen',
        unfrozen:'sticky-unfrozen'
    };
    /**
     * Sticky Element constructor
     * @param {String} elm
     * @param {String} par
     * @param {Object} [options]
     * @constructor
     */
     function Sticky(elm, par, options){
        this.element = elm;
        this.parent = par;
        this._frozen = false;
        this._stopped = true;
        this.options = $.extend({
            useTransition:true,
            animate:true,
            animTime:200,
            animDelay:300
        }, options);
        const offset = parseInt(options.offset, 10);
        this.options.offset = isNaN(offset) ? 0 : offset;
        this.init();
    }

    Sticky.prototype.init = function (){
        let transition = '';
        if (this.options.useTransition && supportsTransition){
            transition = `top ${this.options.animTime}ms ease - in - out`;
            this.options.animate = false;
        }

        this.parent.css({position:'relative'});
        this.element
        .addClass('sticky-scroll')
        .css({
            transition,
            position:'relative'
        });
        this.element.trigger(events.created);
        this.update();
    };
    /**
     * This will handle any resizing of the container the sticky scroll is in and update the boundaries if necessary
     */
     Sticky.prototype.update = function (){
        this.setBoundaries(0);
        this.moveIt();
        this.element.trigger(events.update);
    };
    /**
     * This will decide whether to move the stickied item
     */
     Sticky.prototype.moveIt = function (){
        const scrollTop = (win.document.documentElement.scrollTop || win.document.body.scrollTop) + this.options.offset;
        const height = this.element.outerHeight(true);
        const realStop = this._stop - height;
        if (this._parentHeight - this._offset > height && !this._frozen){
            if (scrollTop >= this._start && scrollTop <= realStop){
    // Element is between top and bottom
    this.updateOffset(scrollTop - this._start);
    this._stopped = false;
} else {
    if (scrollTop < this._start){
    // Element is at top
    this.updateOffset(0);
    if (!this._stopped){
        this.element.trigger(events.top);
    }
    this._stopped = true;
} else if (scrollTop > realStop){
    // Element is at bottom
    this.updateOffset(this._parentHeight - height - this._offset);
    if (!this._stopped){
        this.element.trigger(events.bottom);
    }
    this._stopped = true;
}
}
}
};
    /**
     * This will set the boundaries the stickied item can move between and it's left position
     * @param {Number} [offset] Manually set the element offset
     */
     Sticky.prototype.setBoundaries = function (offset){
        this._offset = typeof offset === 'undefined' ? this.element.position().top : offset;
        this._start = this.parent.offset().top + this._offset;
        this._parentHeight = this.parent[0].offsetHeight;
        this._stop = this._start + this._parentHeight - this._offset;
    };
    /**
     * Update the Y offset to calculate against
     * @param {Number} newOffset
     */
     Sticky.prototype.setOffset = function (newOffset){
        newOffset = parseInt(newOffset, 10);
        if (!isNaN(newOffset)){
            this.options.offset = newOffset;
            this.moveIt();
        }
    };
    /**
     * Update Stickied Element's offset thereby moving it up/down the page
     * @param {Number} yOffset
     */
     Sticky.prototype.updateOffset = function (yOffset){
        if (this._lastPosition !== yOffset){
            if (this.options.animate){
                this.element.stop(true, false).delay(this.options.animDelay).animate({
                    top:yOffset
                }, this.animTime);
            } else {
                this.element.css('top', yOffset);
            }

            this._lastPosition = yOffset;
        }
    };
    /**
     * This will freeze/unfreeze the stickied item
     */
     Sticky.prototype.toggleFreeze = function (){
        this._frozen = !this._frozen;
        this.element.stop(true, false);
        if (!this._frozen){
            this.element.trigger(events.unfrozen);
            this.moveIt();
        } else {
            this.element.trigger(events.frozen);
        }
    };
    $.fn.sticky = function (parentName, options){
        const method = parentName;
        let ret = false;
        this.each(function (){
    // eslint-disable-next-line no-invalid-this
    const self = $(this);
    let instance = self.data('stickyInstance');
    if (instance && (options || method)){
        if (typeof options === 'object'){
            ret = $.extend(instance.options, options);
        } else if (options === 'options'){
            ret = instance.options;
        } else if (typeof instance[method] === 'function'){
            ret = instance[method](options);
        } else {
            console.error(`Sticky Element has no option / method named ${method}`);
        }
    } else {
        let parent = null;
        if (parent){
            parent = self.parent().closest(parent);
        } else {
            parent = self.parent();
        }

        instance = new Sticky(self, parent, options || {});
        self.data('stickyInstance', instance);
        $.fn.sticky._instances.push(instance);
    }
});
        return ret || this;
    };
    /**
     * Update the position/offset changed on resize and move, applies to all instances
     */
     function updateAll(){
        const len = $.fn.sticky._instances.length;
        for (let i = 0; i < len; i++){
            $.fn.sticky._instances[i].update();
        }
    }

    $.fn.sticky._instances = [];
    $.fn.sticky.updateAll = updateAll;
    $(win).on({
        resize(){
    // Update the boundaries is the browser window is resized
    updateAll();
},
scroll(){
    // Move each unfrozen instance on scroll
    const len = $.fn.sticky._instances.length;
    for (let i = 0; i < len; i++){
        const element = $.fn.sticky._instances[i];
        if (!element._frozen){
            element.moveIt();
        }
    }
}
});
    $(win.document).on({
        ready(){
    // Start an interval to check the heights of sticky elements and update boundaries if necessary
    win.setInterval(function (){
        requestFrame(function (){
            const len = $.fn.sticky._instances.length;
            for (let i = 0; i < len; i++){
                const element = $.fn.sticky._instances[i];
                if (element._parentHeight !== element.parent[0].offsetHeight){
                    element.update();
                }
            }
        });
    }, 1000);
}
});
}(jQuery, window));
jQuery(document).on("click", ".img-fp", function(){
    $("#big-fp").attr("src", $(this).attr("src"));
});
$(".fix").css("background", "transparent");
$(".fix").css("position", "fixed");

</script>
