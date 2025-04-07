<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="icon shortcut" href="{{ setting('theme-flex-home-vi-favicon') ? get_image_url(setting('theme-flex-home-vi-favicon'), 'thumb') : url(config('core.base.general.favicon')) }}">


  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <link rel="canonical" href="{{ url('/') }}">
  <meta http-equiv="content-language" content="en">
  <!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script> -->
  {!! Theme::header() !!}
  <style>
    :root {
      --primary-color: {{ theme_option('primary_color', '#1d5f6f') }};
      --primary-color-hover: {{ theme_option('primary_color_hover', '#063a5d') }};
    }

  </style>
  <script type="text/javascript">
    $("#ad-search").slideUp();
  </script>
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9793134029049750"
     crossorigin="anonymous"></script>
<!-- Facebook Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1257448641385217');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1257448641385217&ev=PageView&noscript=1"
/></noscript>
<!-- End Facebook Pixel Code -->
</head>
<body class="@if (Route::getCurrentRoute()->uri() == '/') pt-0 @endif">
 <a href="https://api.whatsapp.com/send?phone=971547306358&text=Hello, " class="float" target="_blank">
<i class="fa fa-whatsapp my-float"></i>
</a>