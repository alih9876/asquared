<?php exit; ?>
{!! Theme::partial('header') !!}
<style type="text/css">
    .container {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    .col-md-6.pr-md-5 {
        padding-right: 15px !important;
    }

    .col-md-6.pl-md-5 {
        padding-left: 15px !important;
    }

    .w-100.mt-n5.mb-md-5 {
        width: 100% !important;
        padding-left: 15px;
        padding-right: 15px;
    }
</style>

<header class="head-main2 hight-auto">

    <style>
        iframe .gallery_video {
            position: relative !important;
            top: 0 !important;
            right: 0 !important;
            left: 0 !important;
            /* width: 100% !important; */
            /* height: 204px;
            width: 360px; */
        }
    </style>

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}

    <!--cover section end-->
    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}
</header>
<div class="container ab-paddzz p-b">
    {!! Theme::content() !!}
</div>
{!! Theme::partial('footer') !!}

