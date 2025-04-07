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


    <!--cover section-->

    <div class="ab-cover">
        <!-- <h1>About Springfield</h1> -->
    </div>

    <!--cover section end-->
    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}
</header>
<div class="container ab-paddzz p-b">
    <div class="col-md-12" align="center">
                <h3 class="llc-head fw7" style="font-weight: 700;">ABOUT SPRINGFIELD</h3>     
            </div>
    <div class="ab-country text-center rounded bg-white pt-md-5 mb-4">
        <h4 class=" mb-0 fw7" >Who We Are</h4>
        <p class="dt-para">
            Springfield Real Estate is a family founded property services company based in Dubai. Our mandate is to provide quality service in a result-oriented fashion with a severe code of business conduct and complete transparency for our clients. Our staff and directors have been in the real estate business for decades with rich knowledge about Dubai and the surrounding Emirates.
        </p>

    </div>
</div>
<div class="container mt-n5 mb-md-5">
    <div id="owl-demoo-about" class="owl-carousel owl-theme">
        <div class="item">
            <div class="box-items">
                <a href="#"> <img data-src="{{ Theme::asset()->url('images/ab-slide1.png') }}" class="img-responsive rounded lazy">

                </a>
            </div>
        </div>
        <div class="item">
            <div class="box-items">
                <a href="#">
                    <img data-src="{{ Theme::asset()->url('images/ab-slide2.png') }}" class="img-responsive rounded lazy">

                </a>
            </div>
        </div>
        <div class="item">
            <div class="box-items">
                <a href="#">

                    <img data-src="{{ Theme::asset()->url('images/ab-slide3.png') }}" class="img-responsive rounded lazy">
                </a>
            </div>
        </div>
        <div class="item">
            <div class="box-items">
                <a href="#">
                    <img data-src="{{ Theme::asset()->url('images/ab-slide4.png') }}" class="img-responsive rounded lazy">

                </a>
            </div>
        </div>
    </div>

</div>


<div class="ab-content">
    <img data-src="{{ Theme::asset()->url('images/ab-back.png') }}" class="ab-content-back lazy" alt="">

    <div class="container">

        <div class="row">
            <div class="col-md-6 pr-md-5">
                <h4 class="msg">
                    <img data-src="{{ Theme::asset()->url('images/ab-quotes.png') }}" alt="" class="lazy">
                    Message from
                    <span> Managing Director</span>

                    <p class="para3">
                        The management of the company prides itself on the investment made in human resources and making sure our property consultants are equipped with the right tools and knowledge required to guide our clients through their real estate journeys.
                    </p>
                    <br>
                    <br>
                    <h3>Masroor Syed</h3>

                </h4>
            </div>

            <div class="col-md-6 pl-md-5">

                <img data-src="{{ Theme::asset()->url('images/syed-family.png') }}" class="rounded ab-side lazy" alt="">

            </div>
            <style type="text/css">
            </style>
            <div class="col-md-4 mt-5 p-md-2 video-gallery aiframe d-none d-sm-block text-center">
                <!-- <a href="https://www.youtube.com/embed/OD7PQ1V5Vsg?autoplay=1">
                  <img src="{{ Theme::asset()->url('images/ab-video2.png') }}" class="img-fluid mt-md-5 img-shadow" alt="">
                </a> -->
                <iframe id="video1" class="gallery_video" style="position: static !important;" height="204" width="360" src="https://www.youtube.com/embed/FQWxxZGwTAk" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="col-md-4 mt-5 p-md-2 video-gallery aiframe d-none d-sm-block text-center">
                <!-- <a href="https://www.youtube.com/embed/OD7PQ1V5Vsg?autoplay=1">
                  <img src="{{ Theme::asset()->url('images/ab-video2.png') }}" class="img-fluid mt-md-5 img-shadow" alt="">
                </a> -->
                <iframe id="video2" class="gallery_video" style="position: static !important;" height="204" width="360" src="https://www.youtube.com/embed/nPoeK2_jxXw" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>

            <div class="col-md-4 mt-5 p-md-2 aiframe text-center">
                <iframe id="video3" class="gallery_video" style="position: static !important;" height="204" width="360" src="https://www.youtube.com/embed/B2gW9y38bLE" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>


        </div>

    </div>

    <div class="inner-bg">
        <br><br><br>
        <div class="ab-back2">
            <H4 class="journy">
                Springfield Journey
                <span>
                    A decade of experience
                </span>
            </H4>

            <div class="container">
                <div id="about-awards" class="owl-carousel owl-theme">
                    <div class="item">
                        <div align="center" class="text-center">
                            <img data-src="{{ Theme::asset()->url('images/ab-achive2k8.png') }}" class="img-fluid lazy" alt="">
                            <p class="white">2008</p>
                        </div>
                    </div>
                    <div class="item">
                        <div align="center" class="text-center">
                            <img data-src="{{ Theme::asset()->url('images/ab-achive2k9.png') }}" class="img-fluid lazy" alt="">
                            <p class="white">2009</p>
                        </div>
                    </div>
                    <div class="item">
                        <div align="center" class="text-center">
                            <img data-src="{{ Theme::asset()->url('images/ab-achive2k10.png') }}" class="img-fluid lazy" alt="">
                            <p class="white">2010</p>
                        </div>
                    </div>
                    <div class="item">
                        <div align="center" class="text-center">
                            <img data-src="{{ Theme::asset()->url('images/ab-achive2k12.png') }}" class="img-fluid lazy" alt="">
                            <p class="white">2012</p>
                        </div>
                    </div>
                    <div class="item">
                        <div align="center" class="text-center">
                            <img data-src="{{ Theme::asset()->url('images/ab-achive2k14.png') }}" class="img-fluid lazy" alt="">
                            <p class="white">2014</p>
                        </div>
                    </div>

                </div>
                <!-- <div class="achievemnt-div">
                  <img src="{{ Theme::asset()->url('images/ab-achive.png') }}" class="img-fluid" alt="">
                </div>
                <div class="achievemnt-div">
                  <img src="{{ Theme::asset()->url('images/ab-achive.png') }}" class="img-fluid" alt="">
                </div>
                <div class="achievemnt-div">
                  <img src="{{ Theme::asset()->url('images/ab-achive.png') }}" class="img-fluid" alt="">
                </div>
                <div class="achievemnt-div">
                  <img src="{{ Theme::asset()->url('images/ab-achive.png') }}" class="img-fluid" alt="">
                </div>
                <div class="achievemnt-div">
                  <img src="{{ Theme::asset()->url('images/ab-achive.png') }}" class="img-fluid" alt="">
                </div> -->


            </div>
            <div class="clearfix"></div>
        </div>
    </div>

</div>


<!--   <div class="inner-bg">
    <div class="container ab-paddzz p-b">
      <div class="ab-country text-center rounded">
        <H5>Our Team speaks</H5>
        <ul class="flag-list">
          <li><img src="{{ Theme::asset()->url('images/ab-england.png') }}" alt="flag" class="rounded-circle img-fluid"></li>

          <li> <img src="{{ Theme::asset()->url('images/ab-uae.png') }}" alt="flag" class="rounded-circle img-fluid"></li>

          <li> <img src="{{ Theme::asset()->url('images/ab-pak.png') }}" alt="flag" class="rounded-circle img-fluid"></li>

          <li> <img src="{{ Theme::asset()->url('images/ab-india.png') }}" alt="flag" class="rounded-circle img-fluid"></li>

          <li> <img src="{{ Theme::asset()->url('images/ab-dubia.png') }}" alt="flag" class="rounded-circle img-fluid"></li>

          <li> <img src="{{ Theme::asset()->url('images/ab-doble.png') }}" alt="flag" class="rounded-circle img-fluid"></li>
          <li> <img src="{{ Theme::asset()->url('images/ab-triple.png') }}" alt="flag" class="rounded-circle img-fluid"></li>
          <li><img src="{{ Theme::asset()->url('images/ab-tag.png') }}" alt="flag" class="rounded-circle img-fluid"></li>
          <li> <img src="{{ Theme::asset()->url('images/ab-centag.png') }}" alt="flag" class="rounded-circle img-fluid"></li>
          <li> <img src="{{ Theme::asset()->url('images/ab-last.png') }}" alt="flag" class="rounded-circle img-fluid"></li>
        </ul>
      </div>
    </div>

  </div> -->
<div class="clearfix"></div>
<style type="text/css">
    /*.owl-prev, .owl-next{
        display: none !important;
      }*/
    section.get-in-touch,
    footer {
        margin-top: 65px !important;
    }
</style>