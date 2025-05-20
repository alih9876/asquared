{!! Theme::partial('header') !!}

<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}

    <!--cover section end-->
    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}

</header>
  <div class="td-main mt-2">
        {!! Theme::partial('home-search', ['categoriess' => $categoriess, 'features' => $features, 'categories' =>
        $categories, 'master_locations' => $master_locations]) !!}
    </div>
<style>
    iframe#gmap_canvas {
        position: relative;
        top: 0;
        right: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    .propertydetails{

    }
</style>

<div class="ab-cover pd-cover container-fluid" style="position: relative; @if($property->image) background: linear-gradient(to bottom, transparent, black), url({{get_object_image($property->image)}}) 0% 0% / 100% 600px no-repeat; @endif">
  <div class="container position-relative d-n-xs">
    <div class="black-box rounded" id="contact-box">
        <h3>Register your interest</h3>
        <p>
            Fill in your details below to recieve more information on this development
        </p>

        {!! Theme::partial('consult-form', ['type' => 'property', 'data' => $property]) !!}

    </div>
</div>
<div style="position: absolute;bottom: 15px;">
    <h1>{{$property->Name}} {{$property->title}}</h1>

    <span class="map-ind d-block h1-normal text-light">
        &nbsp;&nbsp;{{$property->location}}
    </span>
</div>

</div>

<div class="container position-relative visible-xs laptopview">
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
</div>
<!--cover section end-->
</header>
<div class="container pd-cont">
    <div class="row">
        {{-- <div class="col-md-1">
        </div> --}}
        <div class="col-md-8 mt-4">
            <div class="row mb-4 laptopview">
            <div class="col-lg-4 col-md-4 w-100">
                <span class="para2">Starting price

                    <span class="price">{{ format_price($property->price, $property->currency) }}</span>
                    }
                </span>


                <!-- <span class="plan">
                    <img src="{{ Theme::asset()->url('images/pd-pdf.png') }}" class="img-fluid d-inline-block" alt="">
                Brochure Plan</span> -->
                <!-- <span class="plan">
                    <a href="#floor-plan">
                        <img src="{{ Theme::asset()->url('images/pd-red.png') }}" class="img-fluid d-inline-block" alt="">

                        Floor Plan
                    </a></span> -->
                    <!-- <span class="plan">
                        <a href="#payment-plan">
                            <img src="{{ Theme::asset()->url('images/pd-crumcy.png') }}" class="img-fluid d-inline-block" alt="">
                            Payment Plan
                        </a>
                    </span> -->



            </div>
                <div class="col-lg-8 col-md-8 w-100 p-0">
                   <div>
                    <a class="propertydetails" href="">
                    <img src="{{asset('storage/paymentplan.png')}}">
                        Payment Plan
                    </a>
                    <a class="propertydetails"  href="">
                     <img src="{{asset('storage/floorplan.png')}}">
                       Floor Plan
                    </a>
                    <a class="propertydetails"  href="" >
                     <img src="{{asset('storage/pdf.png')}}">
                        PDF Brochure
                    </a>
                   </div>
                </div>

            </div>
            <div class="row mb-4 mobileview">
                <div class="col-sm-12 w-100">

                        <div class="row">
                            <div class="col-6 p-0">
                   <a class="propertydetails" href="">
                     <img src="{{asset('storage/paymentplan.png')}}">
                         Payment Plan
                     </a>
                            </div>
                            <div class="col-6 p-0">
                     <a class="propertydetails"  href="">
                      <img src="{{asset('storage/floorplan.png')}}">
                        Floor Plan
                     </a>
                            </div>
                        </div>
                   <div class="col-12 text-center mt-5 mb-5">

                   <a class="propertydetails"  href="" >
                      <img src="{{asset('storage/pdf.png')}}">
                         PDF Brochure
                     </a>

                   </div>



                 </div>
                <div class="col-lg-4 col-sm-12 w-100">
                    <span class="para2">Starting price
                        <span class="price">{{ format_price($property->price, $property->currency) }}</span>
                    </span>


                    <!-- <span class="plan">
                        <img src="{{ Theme::asset()->url('images/pd-pdf.png') }}" class="img-fluid d-inline-block" alt="">
                    Brochure Plan</span> -->
                    <!-- <span class="plan">
                        <a href="#floor-plan">
                            <img src="{{ Theme::asset()->url('images/pd-red.png') }}" class="img-fluid d-inline-block" alt="">

                            Floor Plan
                        </a></span> -->
                        <!-- <span class="plan">
                            <a href="#payment-plan">
                                <img src="{{ Theme::asset()->url('images/pd-crumcy.png') }}" class="img-fluid d-inline-block" alt="">
                                Payment Plan
                            </a>
                        </span> -->



                </div>


                </div>

                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-12">

                        <span class="para2"> Bedroom
                            <span class="price">{{$property->number_bedroom}}</span>
                        </span>

                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <span class="para2">DLD FEE Waiver
                            <span class="price">50%</span>
                        </span>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12">
                        <span class="para2">Service Fee Waiver
                            <span class="price">7%</span>
                        </span>
                    </div>
                    <div class="col-md-12 p-0 mt-4 mb-4">
                        <div class="w-100 img-thumbnail laptopview">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="#overview">
                                    <button type="button" class="btn btn-row">Overview</button>
                                </a>
                                <a href="#amenities">
                                    <button type="button" class="btn btn-row">Amenities</button>
                                </a>
                               <a href="#payment-plan">
                                    <button type="button" class="btn btn-row">Payment Plan</button>
                                </a>

                                <a href="#floor-plan">
                                    <button type="button" class="btn btn-row">Floor Plan</button>
                                </a>
                                <a href="#gallery">
                                    <button type="button" class="btn btn-row">Gallery</button>
                                </a>
                                <a href="#contact">
                                    <button type="button" class="btn btn-row">Contact & Location</button>
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-12">
                        <h2 class="overbiw">Overview</h2>
                        <ul class="details laptopview" id="overview">
                            <li class="mb-2">Type</li>
                            <li class="font-weight-bold mb-2">{{$property->category->name}}</li>
                            <li class="mb-2">Area</li>
                            <li class="font-weight-bold mb-2">{{$property->square}} Sqft</li>
                            <li class="mb-2">Price</li>
                            <li class="font-weight-bold mb-2">{{ format_price($property->price, $property->currency) }}</li>
                            <li class="mb-2">Purpose</li>
                            <li class="font-weight-bold mb-2">{{$property->purpose}}</li>
                            <li class="mb-2">Bedroom(s)</li>
                            <li class="font-weight-bold mb-2">{{$property->number_bedroom}}</li>
                            <li class="mb-2">Location</li>
                            <li class="font-weight-bold mb-2">{{$property->location}}</li>
                            <!-- <li>Bed(s)</li>
                                <li class="font-weight-bold">3</li> -->
                            <li class="mb-2">Property Ref No</li>
                            <li class="font-weight-bold mb-2">{{$property->Property_Ref_No}}</li>

                        </ul>
<div class="row ulmobileview">
    <div class="col-6">
        <ul>
            <li>Type</li>
            <li class="font-weight-bold mb-4">{{$property->category->name}}</li>
             <li>Bedroom(s)</li>
            <li class="font-weight-bold mb-4">{{$property->number_bedroom}}</li>
            <li>Area</li>
             <li class="font-weight-bold mb-4">{{$property->square}} Sqft</li>
             <li>Location</li>
             <li class="font-weight-bold mb-4">{{$property->location}}</li>
            </ul>
    </div>
    <div class="col-6">
        <ul>
            <li>Price</li>
            <li class="font-weight-bold mb-4">{{ format_price($property->price, $property->currency) }}</li>
            <li>Bath</li>
            <li class="font-weight-bold mb-4">{{$property->number_bedroom}}</li>
            <li>Purpose</li>
            <li class="font-weight-bold mb-4">{{$property->purpose}}</li>
            <li>Property Ref No</li>
            <li class="font-weight-bold mb-4">{{$property->Property_Ref_No}}</li>

            </ul>
    </div>

</div>

                        <h2 class="overbiw mt-4 mb-4">Description</h2>
                        {{-- <div id="less-text">{!! strip_tags(substr($property->content,0,120)).'...' !!}
                            <br><a  class="btn btn-link back-searh read-more-link read-m-link" style="text-align: right;cursor: pointer;">
                            <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                Read More
                            </a>
                        </div>
                        <div id="read-more-div" class="read-more">
                            {!! $property->content !!}
                            <br><a  class="btn btn-link back-searh read-less-link read-m-link" style="text-align: right;cursor: pointer;">
                            <i class="fa fa-chevron-up" aria-hidden="true"></i>
                            Read Less
                        </a>
                        </div> --}}

                        <div id="less-text">
                            <p style="background: -webkit-linear-gradient(#000, #eee);
                            -webkit-background-clip: text;
                            -webkit-text-fill-color: transparent;">{!! strip_tags(substr($property->content,0,120)).'...' !!}</p>
                            <br><a  class="btn btn-link back-searh read-more-link read-m-link" style="text-align: right;cursor: pointer;">
                              <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                  Read More
                              </a>
                          </div>
                          <div id="read-more-div" class="read-more">
                              {!! $property->content !!}
                              <br><a  class="btn btn-link back-searh read-less-link read-m-link" style="text-align: right;cursor: pointer;">
                              <i class="fa fa-chevron-up" aria-hidden="true"></i>
                              Read Less
                            </a>
                          </div>

                       <h2 class="overbiw mt-4 mb-4 d-inline-block" id="payment-plan">Payment Plan

                        </h2>
                        <button class="green-btn3 m-b d-inline-block mt-2 float-right p-t laptopview">

                        Download All</button>
                        <div  class="row">
                            <div class="col-12 mt-3 col-md-4 pr-0">
                              <span class="percent">
                                5%
                            </span>
                            <span class="instalments">
                                1<span class="st">st</span> Instalment
                                <span class="purchase-date">Purchase date</span>
                            </span>

                        </div>
                        <div class="col-12 mt-3 col-md-4 pr-0">
                          <span class="percent">
                            5%
                        </span>
                        <span class="instalments">
                            2<span class="st">nd</span> Instalment
                            <span class="purchase-date">2 Months from Purchase</span>
                        </span>

                    </div>
                    <div class="col-12 mt-3 col-md-4 pr-0">
                      <span class="percent">
                        5%
                    </span>
                    <span class="instalments">
                        3<span class="st">Rd</span> Instalment
                        <span class="purchase-date">7 Months from Purchase</span>
                    </span>

                </div>
                <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
                  <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    4<span class="st">th</span> Instalment
                    <span class="purchase-date">12 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
              <span class="percent">
                5%
            </span>
            <span class="instalments">
                5<span class="st">th</span> Instalment
                <span class="purchase-date">17 Months from Purchase</span>
            </span>

        </div>
        <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
          <span class="percent">
            5%
        </span>
        <span class="instalments">
            6<span class="st">th</span> Instalment
            <span class="purchase-date">22 Months from Purchase</span>
        </span>

    </div>
    <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
      <span class="percent">
        5%
    </span>
    <span class="instalments">
        7<span class="st">th</span> Instalment
        <span class="purchase-date">25 Months from Purchase</span>
    </span>

</div>
<div class="col-12 mt-3 col-md-4 pr-0 mt-4">
  <span class="percent">
    5%
</span>
<span class="instalments">
    8<span class="st">th</span> Instalment
    <span class="purchase-date">26 Months from Purchase</span>
</span>

</div>
<div class="col-12 mt-3 col-md-4 pr-0 mt-4">
  <span class="percent">
    5%
</span>
<span class="instalments">
    9<span class="st">th</span> Instalment
    <span class="purchase-date">33 Months from Purchase</span>
</span>

</div>
<div class="offset-3 col-6 text-center">
   <button class="green-btn3 m-b d-inline-block mt-4 p-t mobileview">

    Download All</button>
</div>

</div>

<h2 class="overbiw mt-4 pt-md-3 mt-md-5 mb-4 pb-md-2" id="floor-plan">Floor Plan</h2>
<button class="btn btn-gray rounded">1BHK</button>
<button class="btn btn-gray rounded">2BHK</button>
<button class="btn btn-gray rounded">3BHK</button>
<button class="btn btn-gray rounded">4BHK</button>


<button class="green-btn3 m-b float-right p-t laptopview">
    <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block" alt="">
Download All</button>



<div class="col-10 col-md-10 m-auto pt-5 text-center">
  <img src="{{ Theme::asset()->url('images/pad-map.png') }}" class="img-fluid" alt="">
</div>

<div class="offset-3 col-6 text-center mt-4">
    <button class="green-btn3 m-b p-t mobileview">
    <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block" alt="">
Download All</button>
</div>


<h2 class="overbiw mt-5 pt-md-4 mb-4" id="gallery">Gallery</h2>
<div class="imageGallery1">
  <div class="row row-gal">
    @php $i = 1; @endphp
    @foreach ($property->images as $image)
    <div class="col-6 mt-3 col-md-3 p-md-1 p-1">
        <a href="{{ get_object_image($image) }}">
            <img src="{{ get_object_image($image) }}" class="img-fluid" alt="property image" style="border-radius: 8px">
        </a>
    </div>
    @php $i++;
    if($i >= 4)
        break;
    @endphp
    @endforeach
    <div class="col-6 mt-3 col-md-3 p-md-1 p-1">
        <a href="{{ get_object_image($image) }}"><img src="{{ get_object_image($image) }}" class="img-fluid" alt="{{ $property->name }}" style="border-radius: 8px">
            <span class="galleryimg" style=""><span style="position: absolute;
            top: 45%;
            left: 30%;">5+ Photos</span></span>
        </a>
    </div>
    {{-- <div class="col-6 mt-3 col-md-3 p-md-1">
        <a href="{{ get_object_image($image) }}"><img src="{{ get_object_image($image) }}" class="second-col mt-2" alt="{{ $property->name }}">
            <span style="position: absolute; left: 0%; bottom: 0%; color: white; font-weight: boldposition: absolute;left: 0%;left: 2%;bottom: 2%;color: white;font-weight: bold;background-color: rgba(0, 0, 0, 0.8);width: 96%;height: 49%;"><span style="position: absolute;
            top: 45%;
            left: 40%;">5+ Photos</span></span>
        </a>
    </div> --}}
</div>
</div>

<h2 class="overbiw mt-5 pt-md-2 mb-4"> Video / 360o virtual tour</h2>
<div class="col-sm-10 col-10 m-auto">
    <img src="{{ Theme::asset()->url('images/pd-laptop.webp') }}" class="img-fluid" alt="">
</div>
<h2 class="overbiw mt-5 pt-md-2 mb-4" id="amenities"> Amenities</h2>

<div class="row amnt">
    @php $i = 1; @endphp
    @foreach($property->features as $feature)
    @if($i == 6)
    <div class="col-sm-2 p-2 amenity show-more" id="show-more-amenities">
      <div class="amian grenn">
        {{count($property->features)-4}}+ more
        amenities
    </div>
</div>
@elseif($i <= 5)
<div class="col-lg-2 col-6 p-2">
  <div class="amian">
    <img src="{{ Theme::asset()->url('images/pd-amn2.png') }}" class="img-fluid" alt="">
    {{$feature->name}}
</div>
</div>
@else
<div class="col-sm-2 p-2 hd-amenity">
  <div class="amian">
    <img src="{{ Theme::asset()->url('images/pd-amn2.png') }}" class="img-fluid" alt="">
    {{$feature->name}}
</div>
</div>
@endif

@php $i++; @endphp
@endforeach




</div>
<h2 class="overbiw mt-5 pt-md-2 mb-4">Neighborhood</h2>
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
</span>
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
    }
</style>
<div class="row mb-5" id="contact">
    <div class="col-md-6">
      <h2 class="overbiw mt-5 pt-md-2 mb-4">Location</h2>
      <iframe height="150px;" id="gmap_canvas" class="po-st1" width="100%" src="https://maps.google.com/maps?q={{ urlencode($property->location) }}%20&t=&z=13&ie=UTF8&iwloc=&output=embed"
        frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
    </div>
    <div class="col-md-6 iner-box2">
      <h2 class="overbiw mt-5 pt-md-2 mb-4">Agent Detail</h2>

      <div class="row">
        <div class="col-md-12 col-lg-6 pt-md-1 text-center">
         @if($property->agent->profile_image)
         <img src="{{ get_object_image($property->agent->profile_image) }}"  class="img-fluid img-thumbnail" alt="">
         @else
         <img src="{{ Theme::asset()->url('images/tm-profile.png') }}"  class="img-fluid img-thumbnail" alt="">
         @endif
     </div>
     <div class="col-md-12 col-lg-6 pl-md-0  text-left">
        <h4>{{$property->agent->name}}</h4>
        <span class="position">{{$property->agent->title}}</span>
        <ul class="address-lists1">
          <li class="phone"> <a href="tel:{{$property->agent->phone}}" >{{$property->agent->phone}}</a></li>
          <li class="message"> <a href="mailto:{{$property->agent->email}}" >{{$property->agent->email}}</a></li>
      </ul>

  </div>

      <!-- <div class="col-md-12">
          <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
          <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
          <img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
          <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">

      </div> -->


      <div class="col-md-12 pold-cen mt-2">
        <a class="m-2" href="{{$property->agent->facebook}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>
        <a class="m-2" href="{{$property->agent->instagram}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>
        <a class="m-2" href="{{$property->agent->linkedin}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>
        <a class="m-2" href="{{$property->agent->twitter}}" target="_blank"><img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt=""></a>

      </div>

  </div>

</div>
</div>
<hr>
<div class="row mb-5">
    <div class="col-lg-7">
  <h4 class="overbiw mb-1">Need a offline details of this property?</h4>
    <h6 class="position">Download a brochure now.</h6>
</div>
<div class="col-lg-5 text-center">
    <button class="green-btn3 m-b d-inline-block p-t">
        <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block" alt="">
        Download brochure</button>


</div>
</div>
</div>


</div>


</div>

<div class="col-md-4 laptopview">
    <div class=" img-thumbnail p-3 mt-4 text-center sidebar">
        <img src="{{ get_image_url(theme_option('logo')) }}" class="img-fluid mt-3 mb-5 mb-md-4 side-img" alt="">
    <button class="btn ble-btn btn-block text-left rounded">
        <a href="#" class="callbtn">
           <img src="{{ Theme::asset()->url('images/pd-handshake.png') }}" class="img-fluid d-inline-block" alt="">
       Book a Meeting  </a></button>
       @if($property->agent->phone)
       @php
       $text_msg = "Hello,\n I would like to get more information about this property you posted on ".URL::to('/')."\n Reference: ".$property->Property_Ref_No.", \n, Type:".$property->category->name.", \nPrice: ".$property->price." AED, \nLocation: ".$property->location.", \n\nLink: ".$property->url;
       @endphp

       <button class="btn grn-btn btn-block text-left rounded">
        <a  class="callbtn" target="_blank" href="https://api.whatsapp.com/send?phone=971{{$property->agent->phone}}&text={{$text_msg}}">
            <img src="{{ Theme::asset()->url('images/pd-whatsapp.png') }}" class="img-fluid d-inline-block" alt="">
        Send a whatsApp </a></button>

        <button class="btn orng-btn btn-block text-left rounded"><a  class="callbtn" href="tel:{{$property->agent->phone}}">

            <img src="{{ Theme::asset()->url('images/pd-phone.png') }}" class="img-fluid d-inline-block" alt="">
        Request a call back </a></button>

        @endif
    </div>
</div>


</div>




</div>

<div class="laptopview w-100 inner-bg">
    <div class="td-main">
      <div class="iner-box pad-top2">

        <div class="row">



          @if($related_properties->count() > 0)
            <div class="col-md-12">
              <h3 class="font-weight-bold text-center pb-4 pl-5">Similar Properties</h3>
              <div class="row sim-prop d-n-xs">
                @foreach($related_properties as $aprop)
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
                                  <h5 class="green">{{ format_price($aprop->price, $aprop->currency) }}</h5>
                                </div>
                                <div class="col-md-3">
                                  <div class="img-area">
                                    <img src="{{ get_image_url(theme_option('logo')) }}" class="flight">
                                  </div>
                                </div>
                              </div>

                            </div>
                            <ul class="specs clearfix">
                              <li>

                                <img src="{{ Theme::asset()->url('images/square.png') }}">
                                {{$aprop->square}} Sqft
                              </li>
                              <li><img src="{{ Theme::asset()->url('images/bed.webp') }}">
                                {{$aprop->number_bedroom}} Beds</li>
                                <li><img src="{{ Theme::asset()->url('images/hut.png') }}">
                                  {!! Theme::partial('completion-status', ['status'=>$aprop->completion_status,'purpose'=>$aprop->purpose]) !!}
                                </li>
                              </ul>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
              <div id="mob-similar" class="visible-xs owl-carousel owl-theme">
                @foreach($related_properties as $aprop)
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
                                <h5 class="green">{{ format_price($aprop->price, $aprop->currency) }}</h5>
                              </div>
                              <div class="col-md-3">
                                <div class="img-area">
                                  <img src="{{ get_image_url(theme_option('logo')) }}" class="flight">
                                </div>
                              </div>
                            </div>

                          </div>
                          <ul class="specs clearfix">
                            <li>

                              <img src="{{ Theme::asset()->url('images/square.png') }}">
                              {{$aprop->square}} Sqft
                            </li>
                            <li><img src="{{ Theme::asset()->url('images/bed.webp') }}">
                              {{$aprop->number_bedroom}} Beds</li>
                              <li><img src="{{ Theme::asset()->url('images/hut.png') }}">
                                {!! Theme::partial('completion-status', ['status'=>$aprop->completion_status,'purpose'=>$aprop->purpose]) !!}
                            </li>
                          </ul>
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
</div>


<script>

  $(document).ready(function(){

    $(window).scroll(function(){
      var scroll = $(window).scrollTop();
      if (scroll > 530) {
          $(".side-img").css("margin-top","30px");
      }

      else{
          $(".side-img").css("margin-top","0px");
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
    });
</script>

<script type="text/javascript">

    ;(function ($,win){
      'use strict';

      const requestFrame = (function (){
        const raf = win.requestAnimationFrame
        || win.mozRequestAnimationFrame
        || win.webkitRequestAnimationFrame
        || function (fn){ return win.setTimeout(fn,20); };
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
       function Sticky(elm,par,options){
        this.element = elm;
        this.parent = par;
        this._frozen = false;
        this._stopped = true;
        this.options = $.extend({
          useTransition:true,
          animate:true,
          animTime:200,
          animDelay:300
      },options);

        const offset = parseInt(options.offset, 10);
        this.options.offset = isNaN(offset) ? 0 : offset;

        this.init();
    }

    Sticky.prototype.init = function (){
        let transition = '';
        if(this.options.useTransition && supportsTransition){
          transition = `top ${this.options.animTime}ms ease-in-out`;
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

        if(this._parentHeight - this._offset > height && !this._frozen){
          if(scrollTop >= this._start && scrollTop <= realStop){
            // Element is between top and bottom
            this.updateOffset(scrollTop - this._start);
            this._stopped = false;
        } else {
            if(scrollTop < this._start){
              // Element is at top
              this.updateOffset(0);

              if(!this._stopped){
                this.element.trigger(events.top);
            }
            this._stopped = true;
        } else if(scrollTop > realStop){
              // Element is at bottom
              this.updateOffset(this._parentHeight - height - this._offset);
              if(!this._stopped){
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
        if(!isNaN(newOffset)){
          this.options.offset = newOffset;
          this.moveIt();
      }
  };

      /**
       * Update Stickied Element's offset thereby moving it up/down the page
       * @param {Number} yOffset
       */
       Sticky.prototype.updateOffset = function (yOffset){
        if(this._lastPosition !== yOffset){
          if(this.options.animate){
            this.element.stop(true,false).delay(this.options.animDelay).animate({
              top:yOffset
          },this.animTime);
        } else {
            this.element.css('top',yOffset);
        }

        this._lastPosition = yOffset;
    }
};

      /**
       * This will freeze/unfreeze the stickied item
       */
       Sticky.prototype.toggleFreeze = function (){
        this._frozen = !this._frozen;
        this.element.stop(true,false);
        if(!this._frozen){
          this.element.trigger(events.unfrozen);
          this.moveIt();
      } else {
          this.element.trigger(events.frozen);
      }
  };

  $.fn.sticky = function (parentName,options){
    const method = parentName;
    let ret = false;

    this.each(function (){
          // eslint-disable-next-line no-invalid-this
          const self = $(this);
          let instance = self.data('stickyInstance');

          if(instance && (options || method)){
            if(typeof options === 'object'){
              ret = $.extend(instance.options,options);
          } else if(options === 'options'){
              ret = instance.options;
          } else if(typeof instance[method] === 'function'){
              ret = instance[method](options);
          } else {
              console.error(`Sticky Element has no option/method named ${method}`);
          }
      } else {
        let parent = null;
        if(parent){
          parent = self.parent().closest(parent);
      } else {
          parent = self.parent();
      }

      instance = new Sticky(self,parent,options || {});
      self.data('stickyInstance',instance);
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
        for(let i = 0; i < len; i++){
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
          for(let i = 0; i < len; i++){
            const element = $.fn.sticky._instances[i];
            if(!element._frozen){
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
              for(let i = 0; i < len; i++){
                const element = $.fn.sticky._instances[i];
                if(element._parentHeight !== element.parent[0].offsetHeight){
                  element.update();
              }
          }
      });
        },1000);
      }
  });
}(jQuery,window));


</script>
