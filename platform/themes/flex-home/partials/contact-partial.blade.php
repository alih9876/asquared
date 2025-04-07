<form action="{{ route('public.send.contact') }}" method="post" id="contact-form" style=" padding-top: 10px;padding-left: 20px;padding-right: 20px;">
  @csrf
  <style>
    input:focus, textarea:focus, select:focus{
      outline: none;
    }
    .spinner, .mesg{
      display: none;
    }
    .mesg{
      /*background: #2e4585;*/
      /*color: white;*/
      padding: 10px;
    }
  </style>
  <div class="row">

    <div class="col-md-12 form-div">
      <div align="center">
        <h2>GET IN TOUCH</h2>
      </div>
      <input type="hidden" name="ajax" value="1">
      <input type="text" value="" class="cont-input" placeholder="Your Name*" name="name" required="">
      <input type="email" value="" class="cont-input" placeholder="Email Address*" name="email" required="">



      <input autocomplete="0" value="" type="text" class="cont-input" placeholder="Phone Number*" name="phone" id="phone" required="">
      <div class="form-div" style="position: relative;">
        <select name="purpose" required class="cont-input">
          <option>I would like to </option>
          <option value="buy a property">Buy a property</option>
          <option value="discuss advertising">Discuss advertising</option>
          <option value="business idea">Share a business idea</option>
          <option value="list property">List a proeprty with you</option>
          <option value="rent a property">Rent a property</option>
          <option value="join team">Join your team</option>
          <option value="general comment">Other</option>
        </select>
        <i class="fa fa-angle-down" style="position: absolute;top: 10px;right: 20px;"></i>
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
        <button style="background:#25408f" type="submit" id="csubmit" class="green-btnn m-b  p-t btn-block">
          Submit <div class="spinner spinner-border text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
        </button>
        <div id="error-msg" class="mesg"></div>
        <div id="valid-msg" class="mesg"></div>
      </div>
      


    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/js/intlTelInput.min.js"></script>
  </form>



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
      $(this).attr('disabled', 'disabled');
      $('.spinner').show();
      $('.spinner').css('display', 'inherit');
      if (iti.isValidNumber()){
        $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
    }
});
        $.ajax({
          url: $('#contact-form').attr('action'),
          dataType: 'json',
          type: 'POST',
          data: $("#contact-form").serialize(),
          success: function(content) {
            $(this).removeAttr('disabled');
            $('.spinner').hide();
            $("#valid-msg").show();

            $("#valid-msg").html(content.message+" We will contact you back shortly");
            $("#contact-form")[0].trigger("reset");
            setTimeout(function(){ 
              $("#valid-msg").fadeOut();
            },3000);
          },
          error: function() {
            $(this).removeAttr('disabled');
            $('.spinner').hide();
            $("#erro-msg").show();
            $("#erro-msg").html(content.message);
            setTimeout(function(){ 
              $("#valid-msg").fadeOut();
            },3000);
          }
        });
      }
      else{
        $(this).removeAttr('disabled');
        $('.spinner').hide();
        alert("Please fill the form correctly with valid phone number.")
        return false;
      }
    });
    jQuery(".iti").css("width", '100%');
    jQuery(".iti").css("margin-bottom", '9px');

  });
</script>
<style type="text/css">
  .iti {
    width: 100%;
  }

  .intl-tel-input {
    width: 100%;
  }
</style>
<script type="text/javascript">

</script>