<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}

  <!--cover section end-->
  <!-- Main Menu -->
  {!! Theme::partial('menu') !!}
</header>

<div class="ab-cover pd-cover">
  <div class="container position-relative d-n-xs">
    <div class="black-box rounded" id="contact-box">
        <h3>Register your interest</h3>
        <p>
            Fill in your details below to recieve more information on this development
        </p>

        {!! Theme::partial('consult-form', ['type' => 'property', 'data' => $property]) !!}

    </div>
</div>
<h1>{{$property->Name}} {{$property->title}}
  <span class="map-ind d-block">
      <i>{{$property->location}}</i>
  </span>
</h1>
</div>

<div class="container position-relative visible-xs">
    <div class="black-box rounded">
        <h3>Registered your interest</h3>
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

<div class="fixed-top main-menu">
  <img src="{{ Theme::asset()->url('images/nav-building.png') }}" class="nav-build">
  <div class="container-fluid">
      <div class="logo"><img src="{{ get_image_url(theme_option('logo')) }}" class="img-responsive"></div>
      <div class="flex-center d-n-xs">
         <div class="row">
            <div class="col-md-4 mb-3">
                <ul class="nav tab-menu nav-pills flex-column" id="myTab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="false">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab" data-toggle="tab" href="#about" role="tab" aria-controls="profile" aria-selected="false">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" id="property-tab" data-toggle="tab" href="#property" role="tab" aria-controls="property" aria-selected="ture">Properties</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="social-tab" data-toggle="tab" href="#social" role="tab" aria-controls="contact" aria-selected="false">Social Wall</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="career-tab" data-toggle="tab" href="#career" role="tab" aria-controls="contact" aria-selected="false">Career</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact Us</a>
                </li>
            </ul>
        </div>
        <!-- /.col-md-4 -->

        <div class="col-md-8">
          <div class="tab-content" id="myTabContent">
              <div class="tab-pane fade" id="home" role="tabpanel" aria-labelledby="home-tab">
                  <h2>Home</h2>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, eveniet earum. Sed accusantium eligendi molestiae quo hic velit nobis et, tempora placeat ratione rem blanditiis voluptates vel ipsam? Facilis, earum!</p>
              </div>
              <div class="tab-pane fade" id="about" role="tabpanel" aria-labelledby="about-tab">
                  <h2>Profile</h2>
                  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, eveniet earum. Sed accusantium eligendi molestiae quo hic velit nobis et, tempora placeat ratione rem blanditiis voluptates vel ipsam? Facilis, earum!</p>
              </div>
              <div class="tab-pane fade show active" id="property" role="tabpanel" aria-labelledby="property-tab">
                  <div class="m-area">
                      <div class="row">
                          <div class="col-md-4">
                              <b>SEARCHING FOR</b>
                              <ul class="v-list">
                                  <li><a href="#">All Properties for Sale</a></li>
                                  <li><a href="#">All Properties for Rent</a></li>
                              </ul>
                          </ul>
                          <b>Developers</b>
                          <ul class="v-list">
                              <li><a href="#"> Emaar Properties</a></li>
                              <li><a href="#">Dubai Properties</a></li>
                              <li><a href="#">MERAAS</a></li>
                              <li><a href="#">Damac Properties</a></li>
                          </ul>
                          <b>FAQ’s</b>



                          <ul class="v-list">
                              <li><a href="#">Seller Guide</a></li>
                              <li><a href="#">Buyer Guide</a></li>
                              <li><a href="#">Buyer Guide</a></li>

                          </ul>
                      </div>
                      <div class="col-md-4">
                          <b>Dubai Areas</b>
                          <ul class="v-list">
                              <li><a href="#"> Akoya (DAMAC Hills)</a></li>
                              <li><a href="#"> Downtown Dubai</a></li>
                              <li><a href="#"> Dubai Creek Harbour</a></li>
                              <li><a href="#"> Dubai Hills Estate</a></li>
                              <li><a href="#"> Dubai Marina</a></li>
                              <li><a href="#"> Dubailand</a></li>
                              <li><a href="#"> EMAAR Beachfront</a></li>



                          </ul>
                      </div>
                      <div class="col-md-4">
                          <b>FOLLOW ALONG</b>
                          <ul class="social-list">
                              <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                              <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                              <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                              <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                              <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                              <li><a href="#"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
                              <li><a href="#"><i class="fa fa-tumblr" aria-hidden="true"></i></a></li>
                              <li><a href="#"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
          <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
              <h2>Socail Wall</h2>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, eveniet earum. Sed accusantium eligendi molestiae quo hic velit nobis et, tempora placeat ratione rem blanditiis voluptates vel ipsam? Facilis, earum!</p>
          </div>
          <div class="tab-pane fade" id="career" role="tabpanel" aria-labelledby="career-tab">
              <h2>Career</h2>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, eveniet earum. Sed accusantium eligendi molestiae quo hic velit nobis et, tempora placeat ratione rem blanditiis voluptates vel ipsam? Facilis, earum!</p>
          </div>
          <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
              <h2>Contact Us</h2>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, eveniet earum. Sed accusantium eligendi molestiae quo hic velit nobis et, tempora placeat ratione rem blanditiis voluptates vel ipsam? Facilis, earum!</p>
          </div>

      </div>
  </div>
  <!-- /.col-md-8 -->
</div>
</div>
<div class="mob-menu visible-xs">
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#" id="a1">Properties <i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
        <div class="item-content" id="i1"><a href="#" class="arrow-left" id="ab1"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
          <h2>Properties</h2>
          <hr>
          <div class="col-md-4">
              <b>SEARCHING FOR</b>
              <ul class="v-list">
                  <li><a href="#">All Properties for Sale
                  </a></li>


                  <li><a href="#">All Properties for Rent</a></li>
              </ul>
              <b>Developers</b>
              <ul class="v-list">
                  <li><a href="#"> Emaar Properties</a></li>
                  <li><a href="#">Dubai Properties</a></li>
                  <li><a href="#">MERAAS</a></li>
                  <li><a href="#">Damac Properties</a></li>
              </ul>
              <b>FAQ’s</b>
              <ul class="v-list">
                  <li><a href="#">Seller Guide</a></li>
                  <li><a href="#">Buyer Guide</a></li>
                  <li><a href="#">Buyer Guide</a></li>

              </ul>
          </div>
          <div class="col-md-4">
              <b>SEARCHING FOR</b>
              <ul class="v-list">

                  <li><a href="#">   Seller Guide</a></li>
                  <li><a href="#">Buyer Guide</a></li>
                  <li><a href="#">Tenants & Landlord Guide</a></li>


              </ul>
          </div>
          <div class="col-md-4">
              <b>Dubai Areas</b>
              <ul class="v-list">
                  <li><a href="#"> Akoya (DAMAC Hills)</a></li>
                  <li><a href="#"> Downtown Dubai</a></li>
                  <li><a href="#"> Dubai Creek Harbour</a></li>
                  <li><a href="#"> Dubai Hills Estate</a></li>
                  <li><a href="#"> Dubai Marina</a></li>
                  <li><a href="#"> Dubailand</a></li>
                  <li><a href="#"> EMAAR Beachfront</a></li>



              </ul>
          </div>
      </div>









      <li><a href="#">Social Wall <i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
      <li><a href="#">Career <i class="fa fa-angle-right" aria-hidden="true"></i></a> </li>
      <li><a href="#">Contact Us</a></li>
  </ul>
  <div class="col-md-12">
      <b class="white-b">FOLLOW ALONG</b>
      <ul class="social-list">
          <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
          <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
          <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
          <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
          <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
          <li><a href="#"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
          <li><a href="#"><i class="fa fa-tumblr" aria-hidden="true"></i></a></li>
          <li><a href="#"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
      </ul>
  </div>
</div>

</div>
</div> <!--main-menu end-->
</header>

<div class="container pd-cont">

    <div class="row">
        <div class="col-md-1">

        </div>
        <div class="col-md-6 mt-4">
            <div class="w-100 mb-4">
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

                    <div  class="clearfix"></div>

                </div>
                <div class="row">
                    <div class="col-4">

                        <span class="para2"> Bedroom
                            <span class="price">{{$property->number_bedroom}}</span>
                        </span>

                    </div>
                    <!-- <div class="col-4">
                        <span class="para2">DLD FEE Waiver
                            <span class="price">50%</span>
                        </span>
                    </div>
                    <div class="col-4">
                        <span class="para2">Service Fee Waiver
                            <span class="price">7%</span>
                        </span>
                    </div> -->
                    <div class="col-md-12 p-0 mt-4 mb-4">
                        <div class="w-100 img-thumbnail ">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="#overview">
                                    <button type="button" class="btn btn-row">Overview</button>
                                </a>
                                <a href="#amenities">
                                    <button type="button" class="btn btn-row">Amenities</button>
                                </a>
                                <!-- <a href="#payment-plan">
                                    <button type="button" class="btn btn-row">Payment Plan</button>
                                </a>

                                <a href="#floor-plan">
                                    <button type="button" class="btn btn-row">Floor Plan</button>
                                </a> -->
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
                        <ul class="details" id="overview">
                            <li>Type</li>
                            <li class="font-weight-bold">{{$property->category->name}}</li>
                            <li>Area</li>
                            <li class="font-weight-bold">{{$property->square}} Sqft</li>
                            <li>Pice</li>
                            <li class="font-weight-bold">{{ format_price($property->price, $property->currency) }}</li>
                            <li>Purpose</li>
                            <li class="font-weight-bold">{{$property->purpose}}</li>
                            <li>Bedroom(s)</li>
                            <li class="font-weight-bold">{{$property->number_bedroom}}</li>
                            <li>Location</li>
                            <li class="font-weight-bold">{{$property->location}}</li>
                            <!-- <li>Bed(s)</li>
                                <li class="font-weight-bold">3</li> -->
                                <li>Property Ref No</li>
                                <li class="font-weight-bold">{{$property->Property_Ref_No}}</li>

                            </ul>

                            <h2 class="overbiw mt-4 mb-4">Description</h2>
                            <p class="para1 career-para1 pd-para">
                              {!! $property->content !!}
                          </p>

                        <!-- <h2 class="overbiw mt-4 mb-4 d-inline-block" id="payment-plan">Payment Plan

                        </h2>
                        <button class="green-btn3 m-b d-inline-block mt-2 float-right  p-t">

                        Download All</button>
                        <div  class="row">
                            <div class="col-6 mt-3 col-md-4 pr-0">
                              <span class="percent">
                                5%
                            </span>
                            <span class="instalments">
                                1<span class="st">st</span> Instalment
                                <span class="purchase-date">Purchase date</span>
                            </span>

                        </div>
                        <div class="col-6 mt-3 col-md-4 pr-0">
                          <span class="percent">
                            5%
                        </span>
                        <span class="instalments">
                            2<span class="st">nd</span> Instalment
                            <span class="purchase-date">2 Months from Purchase</span>
                        </span>

                    </div>
                    <div class="col-6 mt-3 col-md-4 pr-0">
                      <span class="percent">
                        5%
                    </span>
                    <span class="instalments">
                        3<span class="st">Rd</span> Instalment
                        <span class="purchase-date">7 Months from Purchase</span>
                    </span>

                </div>
                <div class="col-6 mt-3 col-md-4 pr-0 mt-4">
                  <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    4<span class="st">th</span> Instalment
                    <span class="purchase-date">12 Months from Purchase</span>
                </span>

            </div>
            <div class="col-6 mt-3 col-md-4 pr-0 mt-4">
              <span class="percent">
                5%
            </span>
            <span class="instalments">
                5<span class="st">th</span> Instalment
                <span class="purchase-date">17 Months from Purchase</span>
            </span>

        </div>
        <div class="col-6 mt-3 col-md-4 pr-0 mt-4">
          <span class="percent">
            5%
        </span>
        <span class="instalments">
            6<span class="st">th</span> Instalment
            <span class="purchase-date">22 Months from Purchase</span>
        </span>

    </div>
    <div class="col-6 mt-3 col-md-4 pr-0 mt-4">
      <span class="percent">
        5%
    </span>
    <span class="instalments">
        7<span class="st">th</span> Instalment
        <span class="purchase-date">25 Months from Purchase</span>
    </span>

</div>
<div class="col-6 mt-3 col-md-4 pr-0 mt-4">
  <span class="percent">
    5%
</span>
<span class="instalments">
    8<span class="st">th</span> Instalment
    <span class="purchase-date">26 Months from Purchase</span>
</span>

</div>
<div class="col-6 mt-3 col-md-4 pr-0 mt-4">
  <span class="percent">
    5%
</span>
<span class="instalments">
    9<span class="st">th</span> Instalment
    <span class="purchase-date">33 Months from Purchase</span>
</span>

</div>
</div> -->

<!-- <h2 class="overbiw mt-4 pt-md-3 mt-md-5 mb-4 pb-md-2" id="floor-plan">Floor Plan</h2>
<button class="btn btn-gray rounded">1BHK</button>
<button class="btn btn-gray rounded">2BHK</button>
<button class="btn btn-gray rounded">3BHK</button>
<button class="btn btn-gray rounded">4BHK</button>
<button class="green-btn3 m-b float-right  p-t">
    <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block" alt="">
Download All</button>



<div class="col-10 col-md-10 m-auto pt-5 text-center">
  <img src="{{ Theme::asset()->url('images/pad-map.png') }}" class="img-fluid" alt="">
</div> -->

<h2 class="overbiw mt-5 pt-md-4 mb-4" id="gallery">Gallery</h2>
<div class="imageGallery1">
  <div class="row row-gal">
    @foreach ($property->images as $image)               
    <div class="col-6 mt-3 col-md-3 p-md-1">
        <a href="{{ get_object_image($image) }}">
            <img src="{{ get_object_image($image) }}" class="img-fluid" alt="property image">
        </a>
    </div>
    @endforeach
</div>
</div>

<!-- <h2 class="overbiw mt-5 pt-md-2 mb-4"> Video / 360o virtual tour</h2>
<div class="col-sm-10 col-10 m-auto">
    <img src="{{ Theme::asset()->url('images/pd-laptop.webp') }}" class="img-fluid" alt="">
</div> -->
<h2 class="overbiw mt-5 pt-md-2 mb-4" id="amenities"> Amenities</h2>   

<div class="row">
    @php $i = 1; @endphp
    @foreach($property->features as $feature)
    @if($i == 6)
    <div class="col-md-2 amenity show-more" id="show-more-amenities">
      <div class="amian grenn">
        {{count($property->features)-4}}+ more
        amenities
    </div>
</div>
@elseif($i <= 5)
<div class="col-md-2 p-0 pr-2">
  <div class="amian">
    <img src="{{ Theme::asset()->url('images/pd-amn2.png') }}" class="img-fluid" alt="">
    {{$feature->name}}
</div>
</div>
@else
<div class="col-md-2 p-0 pr-2 hd-amenity">
  <div class="amian">
    <img src="{{ Theme::asset()->url('images/pd-amn2.png') }}" class="img-fluid" alt="">
    {{$feature->name}}
</div>
</div>
@endif

@php $i++; @endphp
@endforeach




</div>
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

<div class="row" id="contact">
    <div class="col-md-6">
      <h2 class="overbiw mt-5 pt-md-2 mb-4">Location</h2>   
      <iframe id="gmap_canvas" width="100%" src="https://maps.google.com/maps?q={{ urlencode($property->location) }}%20&t=&z=13&ie=UTF8&iwloc=&output=embed"
        frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
    </div>
    <div class="col-md-6 iner-box2">
      <h2 class="overbiw mt-5 pt-md-2 mb-4">Agent Detail</h2>

      <div class="row">
        <div class="col-md-12 col-lg-6 pt-md-1">
            <img src="{{ Theme::asset()->url('images/dummy.jpg') }}" class="img-fluid img-thumbnail" alt="">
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
  </div>

</div>
</div>

</div>

</div>


</div>
<div class="col-md-4">
    <div class="w-100 img-thumbnail p-3 mt-4 text-center">
        <img src="{{ get_image_url(theme_option('logo')) }}" class="img-fluid mt-3 mb-5 mb-md-4" alt="">
<!--         <button class="btn ble-btn btn-block text-left rounded">
           <img src="{{ Theme::asset()->url('images/pd-handshake.png') }}" class="img-fluid d-inline-block" alt=""> 
       Book a Meeting </button> -->
       @if($property->agent->phone)
       @php 
       $text_msg = "Hello,\n I would like to get more information about this property you posted on ".URL::to('/')."\n Reference: ".$property->Property_Ref_No.", \n, Type:".$property->category->name.", \nPrice: ".$property->price." AED, \nLocation: ".$property->location.", \n\nLink: ".$property->url;
       @endphp
       
         <button class="btn grn-btn btn-block text-left rounded">
            <a target="_blank" href="https://api.whatsapp.com/send?phone=971{{$property->agent->phone}}&text={{$text_msg}}">
            <img src="{{ Theme::asset()->url('images/pd-whatsapp.png') }}" class="img-fluid d-inline-block" alt=""> 
        Book a Meeting </a></button>
        
        <button class="btn orng-btn btn-block text-left rounded"><a href="tel:{{$property->agent->phone}}">
            <img src="{{ Theme::asset()->url('images/pd-phone.png') }}" class="img-fluid d-inline-block" alt=""> 
        Book a Meeting </a></button>
    
        @endif
    </div>
</div>


</div>




</div>





<div class="clearfix"></div>
<br><br><br><br><br><br><br><br><br>

<style type="text/css">
      @php
      foreach ($property->images as $image):
      $image = get_object_image($image);
      break;
      endforeach
      @endphp
    .pd-cover{
        background: url('{{$image}}')
    }
</style>
<script type="text/javascript">

</script>