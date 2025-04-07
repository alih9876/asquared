<header class="head-main2 hight-auto">

  {!! Theme::partial('side-bar') !!}
  <!-- Top Bar -->
  {!! Theme::partial('header-bar') !!}

  <!--cover section-->
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css">
            <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/intlTelInput.min.js"></script>
  <div class="w-100  position-relative pb-md-0 mb-md-0">
    <div class="inner-bg2 pb-md-5 mb-md-5">
      <img src="{{ Theme::asset()->url('images/td-cover.png') }}" class="img-fluid back" class="back" alt="">

      <div class="td-main">

        <div class="iner-box">

          <div class="row">
            <div class="col-md-8">

              <div class="col-md-12 bg-transparent  mt-2 pl-0 pr-0">
                <div class="img-thumbnail rounded bg-white">
                  <div class="row">
                    <div class="col-md-4 col-lg-4 pt-md-1">
                       @if($agent->profile_image)
                <img src="{{ get_object_image($agent->profile_image) }}"  class="img-fluid img-thumbnail" alt="">
                @else
                <img src="{{ Theme::asset()->url('images/tm-profile.png') }}"  class="img-fluid img-thumbnail" alt="">
                @endif
                    </div>
                    <div class="col-8 col-md-6 col-lg-5 pl-md-0  text-left">
                      <h4>{{$agent->name}}</h4>
                      <span class="position">{{$agent->title}}</span>
                      <ul class="address-lists1">
                        <li class="phone"> <a href="tel:{{$agent->phone}}" >{{$agent->phone}}</a></li>
                        <li class="message"> <a href="mailto:{{$agent->email}}" >{{$agent->email}}</a></li>
                      </ul>
                      @if($agent->facebook)
                      <a href="{{$agent->facebook}}">
                        <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                      </a>
                      @endif
                      @if($agent->facebook)
                      <a href="{{$agent->instagram}}">
                        <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                      </a>
                      @endif
                      @if($agent->facebook)
                      <a href="{{$agent->linkedin}}">
                        <img src="{{ Theme::asset()->url('images/tm-in.png') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                      </a>
                      @endif
                      @if($agent->facebook)
                      <a href="{{$agent->twitter}}">
                        <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"  class="rounded-circle img-thumbnail" width="30px" alt="">
                      </a>
                      @endif

                    </div>

                    @if($properties->total() > 0)
                    <div class=" col-4 col-md-2  col-lg-3 pt-5 td-sideimg listing-summary" align="center">
                     <img src="{{ Theme::asset()->url('images/td-house.png') }}" class="mt-1" alt="">
                     <span class="list-num">{{$properties->total()}}</span>
                     <br><span class="list-text">Listings</span>
                   </div>
                   @endif
                 </div>
               </div>

             </div>
             <div class="col-md-12 mt-2  rounded pr-0 pl-0">

              <ul class="mem-link">
                <li class="toggle  bg-white">
                  <a href="#about-me"> About Me </a></li>
                  <li class="toggle1  bg-white">    <a href="#contact-details">Contact Detail</a></li>
                  <li class="toggle2  bg-white">    <a href="#contact-me">Contact me</a></li>
                  @if($properties->total() > 0)
                  <li class="toggle3  bg-white">   <a href="#my-listings"> My listings</a></li>
                  @endif
                </ul>

                <!--
                <div id="agent-properties" class="owl-carousel owl-theme text-card1 visible-xs owl-loaded owl-drag">
                  <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(0px, 0px, 0px); transition: all 0s ease 0s; width: 486px;"><div class="owl-item active" style="width: 67.984px; margin-right: 13px;"><div class="item">
                    <div class="box-items">
                      <a href="#about-me" class="border btn ">
                       <span> About me</span>

                     </a>
                   </div>
                 </div></div><div class="owl-item active" style="width: 67.984px; margin-right: 13px;"><div class="item">
                  <div class="box-items">
                    <a href="#contact-details" class="border btn ">
                      <span> Contact Detail</span>

                    </a>
                  </div>
                </div></div><div class="owl-item active" style="width: 67.984px; margin-right: 13px;"><div class="item">
                  <div class="box-items">
                    <a href="#contact-me" class="border btn ">
                      <span> Contact Me </span>

                    </a>
                  </div>
                </div></div>
                @if($properties->total() > 0)
                <div class="owl-item active" style="width: 67.984px; margin-right: 13px;"><div class="item">
                  <div class="box-items">
                    <a href="#my-listings" class="border btn ">
                      <span>My listings</span>

                    </a>
                  </div>
                </div></div>
                @endif
              </div>
            </div>
            <div class="owl-nav">
              <button type="button" role="presentation" class="owl-prev disabled">
                <span aria-label="Previous">‹</span>
              </button>
              <button type="button" role="presentation" class="owl-next">
                <span aria-label="Next">›</span>
              </button>
            </div>
            <div class="owl-dots disabled"></div>
          </div>
        -->


          <div id="target">



            <div class="target-bg img-thumbnail rounded w-100" id="about-me">
              <h3>About Me</h3>
              <p class="para1">
               {!! $agent->about_me !!}
             </p>
           </div>

           <div class="target-bg img-thumbnail rounded w-100" id="contact-details">
            <h3>Contact Details</h3>
            <p class="para1">
              <B class="pr-md-4 pr-1">
                Phone
              </B>:
              <b class="pl-md-4">
                {{$agent->phone}}
              </b>
            </p>
            <p class="para1">
              <B class="pr-md-4 pr-0">
                Email
              </B>:
              <b class="pl-md-4">
                {{$agent->email}}
              </b>
            </p>

          </div>

          <div class="target-bg img-thumbnail rounded w-100" id="contact-me">
            <h3>Contact Me</h3>
             <form action="{{ route('public.send.contact') }}" method="post">
                @csrf<div class="row">

              <div class="col-md-6">
                <input type="text" class="cont-input border" name="name" placeholder="Your Name*">
                <input type="email" class="cont-input border" name="email" placeholder="Email Address*">
                <!-- <input type="text" class="cont-input border" name="phone-number" id="phone" placeholder="Phone Number*"> -->
                <input autocomplete="0" type="text" class="cont-input border" placeholder="Phone Number*" name="phone" id="phone" required="">
              <div id="error-msg"></div>
              <div id="valid-msg"></div>
              </div>
              <div class="col-md-6">
                <textarea placeholder="Message" name="content" class="cont-input border" id="" cols="30" rows="8"></textarea>
                <div class="alert alert-success text-success text-left" style="display: none;">
            <span></span>
        </div>
        <div class="alert alert-danger text-danger text-left" style="display: none;">
            <span></span>
        </div>
                <a href="#" class="green-btn float-right"><button type="submit" id="csubmit" style="background: none;border: none;color: white">Submit</button></a>
              </div>

            </div>
</form>
          </div>


        </div>
                <!--  <div id="target1"></div>
                  <div id="target2">3</div>
                  <div id="target3">4</div>
                -->
              </div>

            </div>
            <div class="col-md-4 mt-2  d-n-xs">
              <div class="row">
                <div class="col-md-12 rounded bg-white pb-3 ft-youtube">
                  <img src="{{ Theme::asset()->url('images//td-youtube.png') }}" class="img-fluid d-block mt-3" alt="">
                  <iframe class="img-fluid rounded mt-3 po-st" src="{{$agent->featured_video1}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                  <iframe class="img-fluid rounded mt-3 po-st" src="{{$agent->featured_video2}}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                  <!-- <button class="btn btn-light btn-block mt-3">Watch More</button> -->
                </div>

                <div class="col-md-12 rounded bg-white mt-2 pb-3">
                  <img src="{{ Theme::asset()->url('images/td-instagram.png') }}" class="img-fluid d-block mt-3" alt="">
                  <div class="row">
                    <div class="col-md-6 pr-md-1">
                      <img src="{{ Theme::asset()->url('images/td-post1.png') }}" class="img-fluid rounded mt-2" alt="">
                    </div>
                    <div class="col-md-6 pl-md-1">
                      <img src="{{ Theme::asset()->url('images/td-post2.png') }}" class="img-fluid rounded mt-2" alt="">
                    </div>
                    <div class="col-md-6 pr-md-1">
                      <img src="{{ Theme::asset()->url('images/td-post3.png') }}" class="img-fluid rounded mt-2" alt="">
                    </div>
                    <div class="col-md-6 pl-md-1">
                      <img src="{{ Theme::asset()->url('images/td-post4.png') }}" class="img-fluid rounded mt-2" alt="">
                    </div>
                  </div>

                  <button class="btn btn-light btn-block mt-3">Fallow us on instagram</button>
                </div>
              </div>






            </div>

            @if($properties->total() > 0)
            <div class="col-md-12" id="my-listings">
              <h2 class="font-weight-bold text-center mt-5 pl-5">My Listings</h2>

              <div class="row">
                @foreach($properties as $property)
                <div class="col-md-4 col-lg-3  pr-md-0">
                  <div class="owl-item">
                    <div class="item">
                      <div class="box-items">
                       <a href="{{$property->url}}" title="{{$property->name}}">
                        <img src="{{ get_object_image($property->image) }}" class="img-responsive prop-img">
                        <div class="box-desc">
                         <div class="p-area">
                           <div class="row">
                             <div class="col-md-9 col-sm-6">
                               <h6 >
                                @if(strlen($property->name) > 25 )
                                {{substr($property->name,0,25).'...'}}
                                @else
                                {{$property->name}}
                                @endif
                              </h6>
                              <p><i class="fa fa-map-marker" aria-hidden="true"></i>
                                @if(strlen($property->location) > 22 )
                                {{substr($property->location,0,22).'...'}}
                                @else
                                {{$property->location}}
                                @endif
                              </p>
                              <h5 class="green"> {{ format_price($property->price, $property->currency) }} </h5>
                            </div>
                            <div class="col-md-3 col-sm-6">
                              <div class="img-area">
                               <img src="{{ get_image_url(theme_option('logo')) }}" class="flight">
                             </div>
                           </div>
                         </div>

                       </div>
                       <ul class="specs clearfix">
                        <li>

                          <img src="{{ Theme::asset()->url('images/square.png') }}">
                          {{$property->square}} Sqft
                        </li>
                        <li><img src="{{ Theme::asset()->url('images/bed.webp') }}">
                          {{$property->number_bedroom}} Beds</li>
                          <li>
                            <img src="{{ Theme::asset()->url('images/hut.png') }}">
                            {!! Theme::partial('completion-status', ['status' => $property->completion_status, 'purpose' => $property->purpose]) !!}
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
        </div>
        @endif
        <div class="col-12 mt-4">
          <nav aria-label="Page navigation example " class="text-center d-n-xs">
            {!! $properties->links() !!}
          </nav>
          <nav aria-label="Page navigation example" class="text-center visible-xs">
            {!! $properties->links() !!}
          </nav>
              <!-- <nav aria-label="Page navigation example" class="text-center">
                <ul class="pagination">

                  <li class="page-item"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">4</a></li>
                  <li class="page-item"><a class="page-link" href="#">5</a></li>


                  <li class="page-item">
                    <a class="page-link" href="#">Next <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                  </li>
                </ul>
              </nav> -->
            </div>
          </div>



        </div>

      </div>

    </div>
  </div>



  <!--cover section end-->

  <!-- Main Menu -->
  {!! Theme::partial('menu') !!}
</header>
 <script type="text/javascript">
      jQuery(document).ready(function(){
        var input = document.querySelector("#phone"),
        errorMsg = document.querySelector("#error-msg"),
        validMsg = document.querySelector("#valid-msg");

  // here, the index maps to the error code returned from getValidationError - see readme
  var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

// initialise plugin
var iti = window.intlTelInput(input, {
  utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/utils.js",
  initialCountry: "ae",
  /*allowDropdown: false,*/
  customPlaceholder:null,
  formatOnDisplay:true,
  /*hiddenInput:"phone",*/
  separateDialCode:true,


});

var reset = function() {
  input.classList.remove("error");
  errorMsg.innerHTML = "";
  errorMsg.classList.add("hide");
  validMsg.classList.add("hide");
};

// on blur: validate
input.addEventListener('blur', function() {
  reset();
  if (input.value.trim()) {
    if (iti.isValidNumber()) {
      validMsg.classList.remove("hide");
    } else {
      input.classList.add("error");
      var errorCode = iti.getValidationError();
      errorMsg.innerHTML = errorMap[errorCode];
      errorMsg.classList.remove("hide");
    }
  }
});

// on keyup / change flag: reset
input.addEventListener('change', reset);
input.addEventListener('keyup', reset);


  jQuery("#csubmit").on('click', function(){
          if(iti.isValidNumber())
            return true;
          else 
            return false;
        });


        jQuery(".iti").css("width", '100%');
});
</script>
<style type="text/css">
  .iti{
    width: 100% !important;
  }
</style>