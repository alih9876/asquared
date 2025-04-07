<footer class="footer pd-cont">
  <div class="container-fluid">
  <section class="get-in-touch mt-0">
    <div class="container">
      <div class="row">
        <div class="col-md-3">
          <h3>Get in touch</h3>
        </div>
        <div class="col-md-6">
          <p>We are focused on representing real estate buyers & sellers while providing high quality strategic advice, independent research and unbiased assistance. We strive to provide best-in-class service and execution enabling our clients to achieve their real estate needs.</p>
        </div>
        <div class="col-md-3">
          <button class="white-btn">
            <a href="{{URL::to('/')}}/contact">Leave a Message</a>
          </button>
        </div>
      </div>

    </div>
  </section>

  <img src="{{ Theme::asset()->url('images/footer-buidling.webp') }}" class="f-img">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-4" style="text-align: justify;">
        <div class="logo-footer"><img src="{{ Theme::asset()->url('images/logo-blue.svg') }}" style="width: 140px;"></div>
        {{-- <div class="logo-footer"><img src="{{ get_image_url(theme_option('logo')) }}" style="width: 140px;">
        </div> --}}
        <!-- <ul class="address-lists">
          <li><i class="fa fa-map-marker" aria-hidden="true"></i> 401 & 406, Bay Square Building 6, Business Bay, Dubai, UAE.</li>
          <li><i class="fa fa-mobile" aria-hidden="true"></i> <a href="tel:+97144542588">+971 4 4542588</a></li>
          <li><i class="fa fa-print" aria-hidden="true"></i> <a href="tel:+97144542599">+971 4 4542599</a></li>
          <li><i class="fa fa-envelope" aria-hidden="true"></i> <a href="mailto:info@springfield-re.com">info@springfield-re.com</a></li>
        </ul> -->
        <?php echo strip_tags(theme_option('about-us')); ?>
      </div>
      <div class="col-md-4 d-n-xs">
        <h6>Company</h6>
        <ul class="address-list">
          <li><a href="{{URL::to('/')}}/about">About us</a></li>
          <li><a href="{{URL::to('/')}}/careers">Careers</a></li>
          <!-- <li><a href="{{URL::to('/')}}/Company">Company news</a></li> -->
          <li><a href="{{URL::to('/')}}/team">Meet our team</a></li>
          <li><a href="{{URL::to('/')}}/contact">Contact us</a></li>
        </ul>
      </div>

      <div class="col-md-4 d-n-xs p-lft">
        <h6>Featured Areas</h6>
        <ul class="address-list">
          <li><a href="{{URL::to('')}}/properties?location%5B%5D=Damac+Maison+The+Distinction&type=properties&purpose=sale&property_type=&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Downtown Dubai</a></li>
          <!-- <li><a href="{{URL::to('')}}/properties?location=Akoya (Damac Hills)&k=Akoya (Damac Hills)">Akoya (Damac Hills)</a></li> -->
          <li><a href="{{URL::to('')}}/properties?type=properties&purpose=sale&property_type=&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=&location%5B%5D=Damac+Maison+The+Distinction">Damac Hills</a></li>
          <li><a href="{{URL::to('')}}/properties?type=properties&purpose=sale&property_type=&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=&location%5B%5D=Dubai+Creek+Harbour+%28The+Lagoons%29%2C+Dubai">Dubai Creek Harbour</a></li>
          <li><a href="{{URL::to('')}}/properties?location%5B%5D=Dubai&type=properties&purpose=sale&property_type=&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=dubai+marina&location%5B%5D=Dubai+Hills+Estate%2C+Dubai">Dubai Hills Estate</a></li>
          <li><a href="{{URL::to('')}}/properties?type=properties&purpose=sale&property_type=&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=dubai+marina&location%5B%5D=Dubai+Marina%2C+Dubai">Dubai Marina</a></li>

        </ul>
      </div>

      <!--<div class="col-md-4 p-left">
         <h6>LET’S KEEP IN TOUCH.</h6> -->
      <!--  <p class="subcribe-para">To subscribe to our free newsletter, pleas
  type your email address.</p>
  <div class="row">
    <div class="col-md-9 col-9 p-r">
      <div class="input-space">
       <input type="email" placeholder="Email Address">
     </div>
   </div>
   <div class="col-md-3 col-3 p-l"><button class="blue-btn"><i class="fa fa-paper-plane-o" aria-hidden="true"></i></button></div>
 </div>
 <ul class="socail-links">
  <li><a target="_blank" href="{{ theme_option('instagram') }}"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
  <li><a target="_blank" href="{{ theme_option('facebook') }}"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
  <li><a target="_blank" href="{{ theme_option('youtube') }}"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
  <li><a target="_blank" href="{{ theme_option('linkedin') }}"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
  <li><a target="_blank" href="{{ theme_option('twitter') }}"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
  <li><a target="_blank" href="https://api.whatsapp.com/send?phone=971547306358&text=Hi, I Came across Springfield properties website"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>


</ul>

</div> -->
</div>
<hr>
<div class="row">
  <div class="col-md-3">
   <fieldset class="fst" style="padding: 5px 10px;">
    <legend>Location</legend>
    <div class="row">
      <div class="col-md-2">
        <i class="fa fa-map-marker" style="margin-top: 5px; font-size: 35px;"></i>
      </div>
      <div class="col-md-10 pttext" style="font-size: 12px;">
         <a target="_blank" href="https://goo.gl/maps/BjRjQi38tchVLRxu9">{!! theme_option('address') !!}</a>
      </div>
    </div>
  </fieldset>
</div>
<div class="col-md-3">
   <fieldset class="fst">
    <legend>Phone Number</legend>
    <div class="row">
      <div class="col-md-2">
        <i class="fa fa-phone"></i>
      </div>
      <div class="col-md-10 pttext">
       <a target="_blank" href="tel:{{theme_option('hotline')}}">{{theme_option('hotline')}}</a>
      </div>
    </div>
  </fieldset>
</div>
<div class="col-md-3">
   <fieldset class="fst">
    <legend>WhatsApp</legend>
    <div class="row">
      <div class="col-md-2">
        <i class="fa fa-whatsapp"></i>
      </div>
      <div class="col-md-10 pttext">
        <a target="_blank" href="https://api.whatsapp.com/send?phone=971547306358&text=Hello,">+971 547 306358</a>
      </div>
    </div>
  </fieldset>
</div>
<div class="col-md-3">
   <fieldset class="fst">
    <legend>Email</legend>
    <div class="row">
      <div class="col-md-2">
        <i class="fa fa-envelope"></i>
      </div>
      <div class="col-md-10 pttext">
        <a target="_blank" href="mailto:{{ theme_option('email') }}">{{ theme_option('email') }}</a>
      </div>
    </div>
  </fieldset>
</div>
</div>
<hr>
<div class="t-center">
  <div class="text-center visible-xs">
    <ul class="inline">
      <li><a href="{{URL::to('/')}}/privacypolicy">Privacy Policy</a></li>
      <li><a href="{{URL::to('/')}}/terms">Terms of Use</a></li>
    </ul>
  </div>
  <div class="data-left">
    {{theme_option('copyright')}}
  </div>
  <div class="data-right">
    <ul class="inline">
      <li><a href="{{URL::to('/')}}/privacypolicy">Privacy Policy</a></li>
      <li><a href="{{route('agent.login')}}">Agent Login</a></li>
      <li><a href="{{URL::to('/')}}/terms">Terms of Use</a></li>
    </ul>
  </div>

</div>
</div>
</footer>

@if (Route::getCurrentRoute()->uri() == '/')
{!! Theme::partial('mobile-search', ['features' => $features, 'categoriess' => $categoriess, 'categories' => $categories, 'master_locations' => $master_locations]) !!}
@endif
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script type="text/javascript">
  
</script>
<script>
  function doLogin() {
    $("#spinner-login").show();
    $("#tick-login").hide();
    $.ajax({
      type: 'POST',
      url: "{{route('do-login')}}",
      data: $('#loginForm').serialize(),
      dataType: 'json',
      success: function(data) {
        if (data.success) {
          $("#resend-link").hide();
          $("#spinner-login").hide();
          $("#tick-login").show();
          $("#alert-success").show();
          $("#alert-danger").hide();
          setTimeout(function() {
            location.reload(true);
          }, 2000);
        } else {
          $("#resent-link").hide();
          $("#spinner-login").hide();
          $("#tick-login").hide();
          $("#alert-danger").show();
          $("#alert-success").hide();
          $("#alert-danger").html(data.message);
          if (data.activate) {
            $("#resend-link").show();
          }
          console.log('nok');

        }
      }
    });



  }
  $(document).ready(function() {
    $("#spinner-login, #tick-login, #resend-link").hide();

    $(document).on('click', '#resend-link', function() {
      $("#spinner-login").show();
      $("#tick-login").hide();
      $.ajax({
        type: 'POST',
        url: "{{route('resend_link')}}",
        data: $('#loginForm').serialize(),
        dataType: 'json',
        success: function(data) {
          if (data.success) {
            $("#resend-link").hide();
            $("#spinner-login").hide();
            $("#tick-login").show();
            $("#alert-success").show();
            $("#alert-success").html("An activation email has been sent to your email address");
            $("#alert-danger").hide();
            setTimeout(function() {
              location.reload(true);
            }, 2000);
          } else {
            $("#resent-link").hide();
            $("#spinner-login").hide();
            $("#tick-login").hide();
            $("#alert-danger").show();
            $("#alert-success").hide();
            $("#alert-danger").html(data.message);
          }
        }
      });
    });

    $("#registerModal").on("show.bs.modal", function(e) {
      $("#loginModal").modal('hide');
    });


    new SimpleLightbox({
      elements: '.imageGallery1 a'
    });
    $('ul.tabs li').click(function() {
      var tab_id = $(this).attr('data-tab');

      $('ul.tabs li').removeClass('current');
      $('.tab-content').removeClass('current');

      $(this).addClass('current');
      $("#" + tab_id).addClass('current');
    })

  })
</script>
{!! Theme::footer() !!}
<script>
  $('#english a').on('click', function() {
    $('#lang-s').html($(this).html());
  })
  $('#english-res a').on('click', function() {
    $('#lang-sres').html($(this).html());
  })
  $('#search-list a').on('click', function() {
    $('#selection').html($(this).html());
  })
</script>
<script>

  $(document).ready(function() {   
    $('#txtkey').blur();  
    $('.nav-button').click(function() {
      $('body').toggleClass('nav-open');
    });
    $('#txtkey').click(  function(){
        // $("").slideDown();
        $("#reset-search").fadeIn();
        $("#ad-search").slideDown({
          start: function () {
            $(this).css({
              display: "flex"
            })
          }
        });
        $("#ad-search").css("display", 'flex');

      });
    $('#txtkey').keydown(  function(){
        // $("").slideDown();
        $("#reset-search").fadeIn();
        $("#ad-search").slideDown({
          start: function () {
            $(this).css({
              display: "flex"
            })
          }
        });
        $("#ad-search").css("display", 'flex');

      });
  });
  // BS tabs hover (instead - hover write - click)
  $('.tab-menu a').hover(function(e) {
    e.preventDefault();
    jQuery('.tab-pane').removeClass('active');
    tabContentSelector = jQuery(this).attr('href');
    jQuery(this).tab('show');
    jQuery(tabContentSelector).addClass('active');
  })


  $("#registerModalBtn").on("click", function(e) {

    e.preventDefault();

    var modal = $("#registerModal").find('.modal-body');
    var form = modal.find("#registerForm");

    var button = $(this);
    var data = form.serialize();
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },

      type: 'POST',
      url: "{{route('register-validation')}}",
      dataType: 'json',
      data: data,
      beforeSend: function() {
        $(button).prop("disabled", true);

      },
      success: function(data) {
        $(button).prop("disabled", false);
        $("#alert-success2").html(data.message);
      },
      complete: function() {
        $(button).prop("disabled", false);
      },

      statusCode: {

        422: function(xhr) {

          $(button).prop("disabled", false);


          modal.find('#registerFormErrors').fadeIn();
          let response = xhr.responseJSON;

          console.log(response);
          $("#registerFormErrors").html('');

          var html = `<ul>`;

          $.each(response.errors, function(k, v) {

            html += `<li>` + v[0] + `</li>`;

            //$("#form_error").append('<li>'+v[0]+'</li>');
            //$('#'+k).css('border-color','red');
          });

          html += `</ul>`;

          $("#registerFormErrors").html(html);





        }
      }

    });


    // var last_name=modal.find('input[name="last_name"]').val();



  });
  $(document).ready(function() {
    $("#owl-demoo").owlCarousel({

      margin: 13,
      nav: true,
      loop: true,
      dots: true,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 3
        },
        1000: {
          items: 4
        }
      }
    });

    $("#featured-comms").owlCarousel({
      nav: true,
      stagePadding: 40,
      margin: 20,
      loop: false,
      dots: false,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 3
        },
        1000: {
          items: 4
        }
      }
    });

    $("#staged").owlCarousel({

      stagePadding: 40,
      loop: true,
      margin: 8,
      loop: true,
      dots: false,
      nav: false,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        1000: {
          items: 1
        }
      }
    });
    $("#ready-carousel").owlCarousel({

      stagePadding: 40,
      loop: true,
      margin: 8,
      loop: true,
      dots: false,
      nav: false,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        1000: {
          items: 1
        }
      }
    });
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
      $("#mob-similar").owlCarousel({

        stagePadding: 40,
        loop: true,
        margin: 8,
        loop: true,
        dots: false,
        nav: false,
        responsive: {
          0: {
            items: 1
          },
          600: {
            items: 1
          },
          1000: {
            items: 1
          }
        }
      });
    }
    $("#agent-properties").owlCarousel({

      margin: 3,
      nav: false,
      loop: true,
      dots: false,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 3
        },
        1000: {
          items: 4
        }
      }
    });


    $("#owl-demo4").owlCarousel({

      /*margin: 13,
      nav: true,
      loop: true,
      dots:true,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 2
        },
        1000: {
          items: 3
        }
      }*/

      stagePadding: 40,
      loop: true,
      margin: 8,
      loop: true,
      dots: false,
      nav: false,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        1000: {
          items: 1
        }
      }

    });
    $("#owl-demotwo").owlCarousel({

      margin: 0,
      nav: true,
      navText: ["<div class='nav-btn prev-btn'>Pre</div>", "<div class='nav-btn next-btn'>Next</div>"],
      loop: true,
      dots: true,
      responsive: {
        0: {
          items: 2
        },
        600: {
          items: 3
        },
        1000: {
          items: 4
        }
      }
    });

    $("#owl-demothree").owlCarousel({

      margin: 13,
      nav: true,
      navText: ["<div class='nav-btn prev-slide'>Pre</div>", "<div class='nav-btn next-slide'>Next</div>"],
      loop: true,
      dots: true,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 3
        },
        1000: {
          items: 4
        }
      }
    });
  });

  (function($) {
    $('.close').click(function() {
      $('.item-content-two').hide(500);
      if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        $(window).off("scroll");
      }

    });
    $('.close-main').click(function() {
      $('.main-menu').hide(500);
    });
  })(jQuery);

  $('.dropdown-menu li').on('click', function() {
    $($(this).parent()).find("li").removeClass('active');
    var getValue = $(this).text();
    $($(this).parent().siblings('.dropdown-select').find('.dropdown-text')).text(getValue);
    $(this).addClass('active');
  });
  /*$('.picZoomer').picZoomer();*/

  $(document).on("click", ".search-box-btn", function(){
    $(".search-box-btn").removeClass("search-box-active");
    $("#frmhomesearch").attr('action', $("#propsrch").val());
    $("#frmhomesearch").attr('method', 'get');
    $(this).addClass("search-box-active");
    if($(this).html() == 'Buy'){
      $("#select-purpose-web").val('sale');
    }
    if($(this).html() == 'Rent'){
      $("#select-purpose-web").val('rent');
    }
    if($(this).html() == 'Off-Plan'){
      $("#frmhomesearch").attr('action', $("#projectsrch").val());
      $("#select-purpose-web").val('off_plan');
      $("#frmhomesearch").attr('method', 'post');
    }
    

  });
</script>
<?php $cookieConsentConfig = config('plugins.cookie-consent.general');
?>
<script type="text/javascript">
   window.botbleCookieConsent = (function () {

            const COOKIE_VALUE = 1;
            const COOKIE_DOMAIN = '{{ config('session.domain') ?? request()->getHost() }}';

            function consentWithCookies() {
                setCookie('{{ $cookieConsentConfig['cookie_name'] }}', COOKIE_VALUE, {{ $cookieConsentConfig['cookie_lifetime'] }});
                hideCookieDialog();
            }

            function cookieExists(name) {
                return document.cookie.split('; ').indexOf(name + '=' + COOKIE_VALUE) !== -1;
            }

            function hideCookieDialog() {
                const dialogs = document.getElementsByClassName('js-cookie-consent');

                for (let i = 0; i < dialogs.length; ++i) {
                    dialogs[i].style.display = 'none';
                }
            }

            function setCookie(name, value, expirationInDays) {
                const date = new Date();
                date.setTime(date.getTime() + (expirationInDays * 24 * 60 * 60 * 1000));
                document.cookie = name + '=' + value
                    + ';expires=' + date.toUTCString()
                    + ';domain=' + COOKIE_DOMAIN
                    + ';path=/{{ config('session.secure') ? ';secure' : null }}';
            }

            if (cookieExists('{{ $cookieConsentConfig['cookie_name'] }}')) {
                hideCookieDialog();
            }

            const buttons = document.getElementsByClassName('js-cookie-consent-agree');

            for (let i = 0; i < buttons.length; ++i) {
                buttons[i].addEventListener('click', consentWithCookies);
            }

            return {
                consentWithCookies: consentWithCookies,
                hideCookieDialog: hideCookieDialog
            };
        })();
</script>
</body>

</html>