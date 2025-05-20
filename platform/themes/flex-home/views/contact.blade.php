<header class="head-main2 hight-auto">

  {!! Theme::partial('side-bar') !!}
  <!-- Top Bar -->
  {!! Theme::partial('header-bar') !!}


  <!--cover section-->

  <div class="ab-cover ct-cover">
      <!--<p>Search our vast information database for comprehensive data on 200+ projects in Dubai.</p>-->
    <!-- <h1>Contact Us
      <span>
        Tell us how we can help you
      </span>
    </h1> -->
  </div>

  
  
  
  <!--cover section end-->
  <!-- Main Menu -->
  {!! Theme::partial('menu') !!}
</header>

<style>

</style>

<div class="inner-bg">

  <div class="dtblog-cover ab-paddzz p-b mt-0" align="center">
    <div class="row">

      <div class="col-md-6 p-md-2">
        <div class="contact-div rounded" align="left">

          <h3> Our Office</h3>
          <ul>
            <li class="msp-in">
              <a href="#">
                {!! theme_option('address') !!}</a>
            </li>
            <li class="ph-ic">
              <a href="tel:{{ theme_option('hotline') }}">
                {{ theme_option('hotline') }} </a>
            </li>
            <li class="mail-ic">
              <a href="mailto:{{ theme_option('email') }}">
                {{ theme_option('email') }}</a>
            </li>
            <li>
              Location map: <a href="https://goo.gl/maps/CAAYdAFCujXbQALC9" target="_blank">Springfield Real Estate</a>
            </li>
          </ul>
          <h3>Parking at Bay square</h3>
          <ul class="mb-0 ">
            <li class="parking">
              <img src="{{ Theme::asset()->url('images/ct-parking.png') }}" class="d-inline-block" alt="">

              <a href="#"> Green Parking is available in Building 3. Parking is free for the first
                hour and payable thereafter.</a>
            </li>
          </ul>


        </div>

      </div>


      <div class="col-md-6 p-md-2">
        <div class="contact-div p-0">
          <!--{{ urlencode(theme_option('address')) }}-->
          <iframe id="gmap_canvas" class="po-st" width="100%" height="290px" src="https://maps.google.com/maps?q={{ urlencode(theme_option('address')) }}%20&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
<!--<iframe width="600" height="450" frameborder="0" style="border:0" src="https://www.google.com/maps/embed/v1/place?q={{ urlencode(theme_option('address')) }}&key=" allowfullscreen></iframe>-->
          <!--<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap&libraries=&v=weekly" async></script>-->
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-4 p-2">
        <img src="{{ Theme::asset()->url('images/ct-img1.png') }}" class="img-fluid w-100" alt="">
      </div>

      <div class="col-md-4 p-2 d-n-xs">
        <img src="{{ Theme::asset()->url('images/ct-img2.png') }}" class="img-fluid w-100" alt="">
      </div>

      <div class="col-md-4 p-2  d-n-xs ">
        <img src="{{ Theme::asset()->url('images/ct-img3.png') }}" class="img-fluid w-100" alt="">
      </div>
    </div>

        <div class="form-contact" >


      <div class="text-center rounded pb-2 pt-2">

        <h4 class="">
          Call us below and our staff will contact you in the next 24 hours
        </h4>

      </div>

      <form action="{{ route('public.send.contact') }}" method="post" id="contact-form">
        @csrf
        <div class="row">

          <div class="col-md-12 form-div">

            <input type="text" class="cont-input" placeholder="Your Name*" name="name" required="">
            <input type="email" class="cont-input" placeholder="Email Address*" name="email" required="">



            <input autocomplete="0" type="text" class="cont-input" placeholder="Phone Number*" name="phone" id="phone" required="">
            <div id="error-msg"></div>
            <div id="valid-msg"></div>

          <!-- </div> -->

          <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/intlTelInput.min.js"></script>
          <!-- <div class="col-md-6"> -->
            <div class="form-div">
              <select name="purpose" required class="cont-input">
                <option>Please select</option>
                <option value="buy a property">I'd like to buy a property</option>
                <option value="discuss advertising">I'd like to discuss advertising</option>
                <option value="business idea">I'd like to share a business idea</option>
                <option value="list property">I'd like to list a proeprty with you</option>
                <option value="general comment">I have a general comment </option>
                <option value="rent a property">I'd like to rent a property</option>
                <option value="join team">I'd like to join your team</option>
              </select>
              <i class="fa fa-angle-down" style="position: absolute;top: 10px;right: 30px;"></i>
            </div>
            <div class="form-div">
              <textarea class="cont-txtarea" name="content" rows="6" minlength="10" placeholder="{{ __('Message') }} *" required=""></textarea>
              @if (setting('enable_captcha') && is_plugin_active('captcha'))
              <div class="form-group">
                <label for="contact_robot" class="control-label required">{{ trans('plugins/contact::contact.confirm_not_robot') }}</label>
                {!! Captcha::display([], ['lang' => app()->getLocale()]) !!}
              </div>
              @endif
              <div class="alert alert-success text-success text-left" style="display: none;">
                <span></span>
              </div>
              <div class="alert alert-danger text-danger text-left" style="display: none;">
                <span></span>
              </div>
              <button type="submit" id="csubmit" class="green-btnn m-b  p-t btn-block">
                Submit
              </button>
            </div>
          </div>

        </div>
      </form>
    </div>


  </div>

</div>

<script type="text/javascript">
  jQuery(document).ready(function() {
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
      customPlaceholder: null,
      formatOnDisplay: true,
      /*hiddenInput:"phone",*/
      separateDialCode: true,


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


    jQuery("#csubmit").on('click', function() {
      if (iti.isValidNumber())
        return true;
      else
        return false;
    });
    jQuery(".iti").css("width", '100%');
    jQuery(".iti").css("margin-bottom", '9px');

  });
</script>











<!-- Old COde -->
<!--
<div class="bgheadproject hidden-xs">
    <div class="description">
        <div class="container-fluid w90">
            <h1 class="text-center">{{ __('Contact') }}</h1>
            {!! Theme::partial('breadcrumb') !!}
        </div>
    </div>
</div>
<div class="container padtop50">
    <div class="row">
        <div class="col-sm-12">
            <div class="scontent" id="contact">

                <div class="row">
                        <div class="col-md-6">
                            <div class="wrapper"><h2 class="h2">{{ __('Contact information') }}</h2>
                                <div class="contact-main">
                                    <p>{{ theme_option('about-us') }}</p>
                                    <div class="contact-name" style="text-transform: uppercase">{{ theme_option('company_name') }}</div>
                                    <div class="contact-address">{{ __('Address') }}: {{ theme_option('address') }}
                                    </div>
                                    <div class="contact-phone">{{ __('Hotline') }}: {{ theme_option('hotline') }}</div>
                                    <div class="contact-email">{{ __('Email') }}: {{ theme_option('email') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('public.send.contact') }}" method="post" class="generic-form">
                                <div class="wrapper">
                                    <h2 class="h2">{{ __('HOW WE CAN HELP YOU?') }}</h2>
                                    @csrf
                                    <div class="form-group">
                                        <input class="form-control" type="text" name="name" placeholder="{{ __('Name') }} *"
                                               required="">
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" type="text" name="email"
                                               placeholder="{{ __('Email') }} *" required="">
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" type="text" name="phone"
                                               placeholder="{{ __('Phone') }}">
                                    </div>
                                    <div class="form-group">
                                    <textarea class="form-control" name="content" rows="6" minlength="10"
                                      placeholder="{{ __('Message') }} *" required=""></textarea>
                                    </div>
                                    @if (setting('enable_captcha') && is_plugin_active('captcha'))
                                        <div class="form-group">
                                            <label for="contact_robot" class="control-label required">{{ trans('plugins/contact::contact.confirm_not_robot') }}</label>
                                            {!! Captcha::display([], ['lang' => app()->getLocale()]) !!}
                                        </div>
                                    @endif
                                    <div class="alert alert-success text-success text-left" style="display: none;">
                                        <span></span>
                                    </div>
                                    <div class="alert alert-danger text-danger text-left" style="display: none;">
                                        <span></span>
                                    </div>
                                    <br>
                                    <div class="form-actions">
                                        <button class="btn-special" type="submit">{{ __('Send message') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <br><br>
                    <h3>{{ __('Directions') }}</h3>
                    <div class="mapouter">
                        <div class="gmap_canvas">
                            <iframe id="gmap_canvas" width="100%" height="500"
                                    src="https://maps.google.com/maps?q={{ urlencode(theme_option('address')) }}%20&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                    frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                        </div>
                    </div>
                <br>
            </div>
        </div>
    </div>
</div>
<br>
<br>
-->
<style type="text/css">
  .iti {
    width: 100%;
  }

  .intl-tel-input {
    width: 100%;
  }
</style>