<script>
    // Load the IFrame Player API code asynchronously.
    var tag = document.createElement('script');
    tag.src = "https://www.youtube.com/player_api";
    var firstScriptTag = document.getElementsByTagName('script')[0];
    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

    // Replace the 'ytplayer' element with an <iframe> and
    // YouTube player after the API code downloads.
    var player;
    function onYouTubePlayerAPIReady() {
        player = new YT.Player('ytplayer', {
            height: '270',
            width: '437',
            playerVars: {
                autoplay: 0
            },
            videoId: 'OD7PQ1V5Vsg'
        });
    }

    $(window).scroll(function () {
        $("iframe").each(function () {
            if ($(window).scrollTop() > $(this).offset().top - 200) {
                $(this).css('opacity', 1);
                player.playVideo();
            } else {
                player.playVideo();
                player.mute();
                /*$(this).css('opacity',0);
                 player.stopVideo();*/
            }
        });
    });

</script>

<style>
    /*

@media (min-width: 1920px) {
        .max-index iframe#ytplayer {
    width: 590px !important;
    height: 365px !important;
        }
}

@media (min-width: 1536px) {
        .max-index iframe#ytplayer {
    width: 488px !important;
    height: 300px !important;
        }
}

@media (min-width: 320px) and (max-width: 375px) {
        .max-index iframe#ytplayer {
    width: 205px !important;
    height: 125px !important;
        }
}

@media (min-width: 376px) and (max-width: 425px) {
        .max-index iframe#ytplayer {
    width: 270px !important;
    height: 170px !important;
        }
}

@media (min-width: 426px) and (max-width: 768px) {
        .max-index iframe#ytplayer {
    width: 220px !important;
    height: 130px !important;
        }
}

@media (min-width: 767px) and (max-width: 1024px) {
        .max-index iframe#ytplayer {
    width: 305px !important;
    height: 186px !important;
        }
}

} */
</style>

<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}


    <!--cover section-->

    <div class="ab-cover career-cover">
        <h1>Work with Us</h1>
    </div>

    <!--cover section end-->
    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}
</header>

<div class="container paddz car-cen">
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8 text-center">
            <h1 class="font-weight-bold">Why Springfield</h1>
            <p class="para1 career-para1">
                Springfield Real Estate is a family founded property
                services company based in Dubai. Our mandate is to provide
                quality service in a result-oriented fashion with a severe code
                of business conduct and complete transparency for our clients. Our
                staff and directors have been in the real estate business for decades
                with rich knowledge about Dubai and the surrounding Emirates.
            </p>


        </div>
        {{-- <div class="col-md-4 "></div> --}}
    </div>

</div>

<div class="w-100 carrer-slider1">
    <div id="owl-demoo-career" class="owl-carousel owl-theme">
        <div class="item">
            <div class="box-items">
                <a href="#"> <img data-src="{{ Theme::asset()->url('images/career-slider1.png') }}" class="img-responsive rounded lazy">

                </a>
            </div>
        </div>
        <!-- <div class="item">
        <div class="box-items">
          <a href="#">
            <img src="{{ Theme::asset()->url('images/career-slider2.png') }}" class="img-responsive rounded">

        </a>
    </div>
</div> -->
        <!-- <div class="item">
    <div class="box-items">
      <a href="#">
        <img src="{{ Theme::asset()->url('images/career-slider3.png') }}" class="img-responsive rounded">

    </a>
</div>
</div> -->
        <div class="item">
            <div class="box-items">
                <a href="#">
                    <img data-src="{{ Theme::asset()->url('images/career-slider4.png') }}" class="img-responsive rounded lazy">

                </a>
            </div>
        </div>
        <div class="item">
            <div class="box-items">
                <a href="#">
                    <img data-src="{{ Theme::asset()->url('images/career-slider5.png') }}" class="img-responsive rounded lazy">

                </a>
            </div>
        </div>
        <div class="item">
            <div class="box-items">
                <a href="#">
                    <img data-src="{{ Theme::asset()->url('images/career-slider2.png') }}" class="img-responsive rounded lazy">

                </a>
            </div>
        </div>

    </div>

</div>

<div class="container pt-5 p-b career-training">
    <div class="ab-country text-center rounded">
        <h5 class="bold">Extensive Training</h5>
        <p class="para1 career-para1">
            With extensive training and a wealth of experience,
            our international team of area-specific agents not only
            offers a comprehensive portfolio of residential, commercial
            and off-plan properties, but also provides clients with a seamless
            experience through every step of the process. Our in-house market,
            CRM and property tracking systems also ensure our clients stay on top
            of market trends and make insightful decisions regarding their properties
            in real time.
        </p>

    </div>
</div>


<div class="ab-house career-laptop">
    <div class="inner-color">

    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-6 max-index">
                <div class="ab-house-inner1">


                </div>
                <!-- <img data-src="{{ Theme::asset()->url('images/career-laptop.webp') }}" class="img-fluid lazy" alt="" > -->
                <iframe class="po-st-2" src="https://www.youtube.com/embed/OD7PQ1V5Vsg?autoplay=1" frameborder="0"  allowfullscreen></iframe>

                <!--<iframe width="420" height="315" src="http://www.youtube.com/embed/oHg5SJYRHA0?autoplay=1" frameborder="0" allowfullscreen></iframe>-->
                <!--<div id="ytplayer" class="po-st-2"></div>-->
            </div>

            <div class="col-md-6 pt-md-5 mt-md-1 move-up">
                <h4 class="bold">Our Team</h4>
                <p class="para1 career-para1">
                    Our agents at Springfield represents a wealth of property knowledge
                    and transactional expertise in Terms of their dealings with buyers and
                    sellers in multiple established markets.
                </p>

                <button class="green-btn m-b  p-t d-n-xs">
                    <a href="{{route('public.team')}}">Meet the team</a>
                </button>

            </div>
        </div>

        <div class="col-md-12 bg-white p-md-5 nag-margin mt-1">

            <div id="owl-demoo-member" class="owl-carousel owl-theme">
                @foreach($agents as $agent)

                <div class="item">
                    <div class="box-items border text-center">
                        <a href="{{URL::to('/')}}/team/{{$agent->id}}">
                            @if($agent->profile_image)
                            <img data-src="{{ get_object_image($agent->profile_image) }}" class="img-responsive rounded lazy" alt="">
                            @else
                            <img data-src="{{ Theme::asset()->url('images/tm-profile.png') }}" class="img-responsive rounded lazy" alt="">
                            @endif
                        </a>
                        <div class="names mt-1">
                            <span>
                                @if(empty($agent->title))
                                Agent
                                @else
                                {{$agent->title}}
                                @endif
                            </span>
                            <h2 class="font-weight-bold">{{$agent->name}}</h2>
                            <a href="{{$agent->email}}"><i class="fa fa-envelope" aria-hidden="true"></i></a>
                            <a href="{{$agent->phone}}"><i class="fa fa-phone" aria-hidden="true"></i></a>

                        </div>

                    </div>
                </div>
                @endforeach
            </div>


        </div>
        <div class="col-12 text-center visible-xs">
            <button class="green-btn m-b  p-t">
                <a href="{{route('public.team')}}">Meet the team</a>
            </button>

        </div>


    </div>

</div>
<div class="container-fluid mb-5">
    <div class="row justify-content-center">
        <div class="col-md-12 text-center">
            <h2 class="font-weight-bold">
                Job Openings
            </h2>
        </div>
        @foreach ($careers as $career)

        <div class="col-md-4 mt-2">
            <div class="job-opening border p-2 rounded">
                <h6>{{ $career->name }}</h6>
                <span>@if($career->posts > 0){{$career->posts}} Positions @endif • @if(!empty($career->experience)) {{$career->experience}} @endif</span>
                <p class="para1">
                    {!! strip_tags(substr($career->description,0,120)).'...' !!}
                </p>
                <div class="bt-grp">
                    <!--  <button class="green-btn m-b  p-t apply-now" data-id="{{$career->id}}" >
                    Apply
                </button> -->
                    <button class="green-btn m-b p-t">
                        <a href="{{ route('public.career', $career->slug) }}">Read More</a>
                    </button>
                </div>

            </div>
        </div>

        <div class="modal fade apply-job-modal" id="apply-job-{{$career->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{{ route('public.career.apply') }}" method="post" id="contact-form" class="apply-form generic-form">
                        @csrf
                        <div class="modal-header">
                            <h2 align="center" class="modal-title" id="exampleModalLabel">Join our Award Winning Team </h2>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="career_id" value="{{$career->id}}">
                            <input type="text" name="name" class="cont-input" placeholder="Your Name *" data-validation-engine="validate[required]" data-errormessage-value-missing="{{ __('Please enter name') }}!">
                            <input type="text" name="email" class="cont-input " placeholder="{{ __('Email') }}">
                            <input type="text" name="phone" class="cont-input" placeholder="{{ __('Phone') }} *" data-validation-engine="validate[required]" data-errormessage-value-missing="{{ __('Please enter phone number') }}!">
                            <label>Applying For: {{$career->name}}</label>
                            <input type="hidden" class="form-control" placeholder="{{ __('Subject') }} *" value="">

                            <div class="alert alert-danger text-danger text-left" style="display: none;">
                                <span></span>
                            </div>
                            <div class="alert alert-success text-success text-left" style="display: none;">
                                <span></span>
                            </div>
                            <textarea name="cover" id="message" placeholder="Cover Letter"></textarea>
                            Upload your CV <input type="file" name="cv_file">
                            @if (setting('enable_captcha') && is_plugin_active('captcha'))
                            <div class="form-group">
                                <label for="contact_robot" class="control-label required">{{ trans('plugins/contact::contact.confirm_not_robot') }}</label>
                                {!! Captcha::display([], ['lang' => app()->getLocale()]) !!}
                            </div>
                            @endif

                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="green-btn p-t ">Apply Now</button>
                            <button type="button" class="green-btn m-b other-color  p-t" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
<br>

<script type="text/javascript">
    jQuery(document).on("click", ".apply-now", function () {
        id = jQuery(this).data('id');
        jQuery("#apply-job-" + id).modal("show");
    });
</script>
<style type="text/css">

</style>
<div class="w-100 inner-bg pt-4 pb-4 mt-4">
    <h2 class="font-weight-bold text-center">
        FAQ'S
    </h2>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 ">



                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                    <div class="panel panel-default ">
                        <div class="panel-heading" role="tab" id="headingOne">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How do I apply for a position at Springfield Real Estate?
                                </a>
                            </h4>

                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                            <div class="panel-body">All job vacancies are constantly updated on our website. When sending your CV, also attach your cover letter and if possible, add a professional photo.</div>
                        </div>
                    </div>
                    <div class="panel panel-default ">
                        <div class="panel-heading" role="tab" id="headingTwo">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    What are your requirements for Real Estate Agents?
                                </a>
                            </h4>

                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                            <div class="panel-body">
                                2 to 3 years of experience in sales ideally in real estate or property management/development <br>
                                A MOFA-attested Bachelor’s degree <br>
                                UAE Valid Driver’s License <br>
                                RERA Card (preferred but not required)
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default ">
                        <div class="panel-heading" role="tab" id="headingThree">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    What are the benefits that you offer to your employees?
                                </a>
                            </h4>

                        </div>
                        <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                            <div class="panel-body">
                                <ul>
                                    <li>A generous pay scheme with a high commission structure</li>
                                    <li>An intensive 1-month training and integration program with our best agents</li>
                                    <li>An advanced lead generation system from the company</li>
                                    <li>Access to hundreds of quality leads and listings</li>
                                    <li>Exceptional marketing and administration support</li>
                                    <li>Employment Visa and Health Insurance</li>
                                    <li>RERA Training and Card</li>

                                </ul>
                            </div>
                        </div>
                    </div>


                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingfour">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                    How much will I earn?
                                </a>
                            </h4>

                        </div>
                        <div id="collapsefour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingfour">
                            <div class="panel-body">Your salary will depend on your performance, but on an estimate, you can earn from AED 10,000- AED 100,000 monthly. We offer each of our members the opportunity to earn limitless amounts of tax-free money for individuals who are persisting in an incentive-driven environment. </div>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingfive">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                    Are you recruiting now?
                                </a>
                            </h4>

                        </div>
                        <div id="collapsefive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingfive">
                            <div class="panel-body">Yes. We are always on the lookout for dynamic and passionate salespeople who will contribute to the continuous growth of our company.</div>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingsix">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                    What do you look for in a job applicant?
                                </a>
                            </h4>

                        </div>
                        <div id="collapsesix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingsix">
                            <div class="panel-body">We are looking for individuals who have excellent work ethics, strong interpersonal skills and a team player. It takes a lot of courage to work in the real estate industry, that being said, we need agents who have drive and ambition.</div>
                        </div>
                    </div>
                </div>


            </div>
            <div class="col-md-6">



                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                    <div class="panel panel-default ">
                        <div class="panel-heading" role="tab" id="headingTwo1">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo1" aria-expanded="false" aria-controls="collapseTwo1">
                                    Is there room for growth within the company?
                                </a>
                            </h4>

                        </div>
                        <div id="collapseTwo1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo1">
                            <div class="panel-body">
                                Springfield Real Estate has grown significantly through the years and will continue to thrive to be the market leader in Dubai. Our company provides a lot of opportunity for growth in a variety of areas within the company.

                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default ">
                        <div class="panel-heading" role="tab" id="headingThree1">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree1" aria-expanded="false" aria-controls="collapseThree1">
                                    How else am I rewarded for outstanding results?
                                </a>
                            </h4>

                        </div>
                        <div id="collapseThree1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree1">
                            <div class="panel-body">Aside from our generous commission package, Springfield Real Estate is doing its part to celebrate the success of hardworking sales agents by giving performance-based rewards such as cash incentives, gift cards, etc to motivate them to always do their best. </div>
                        </div>
                    </div>


                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingfour1">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapsefour1" aria-expanded="false" aria-controls="collapsefour1">
                                    What is the typical interview process?
                                </a>
                            </h4>

                        </div>
                        <div id="collapsefour1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingfour1">
                            <div class="panel-body">Your CV will be short-listed by our HR based upon the criteria set out for ideal candidates.
                                Phone Screening - Generally an informal phone call which can last anywhere from 10-20 minutes, which is really a 'get-to know-you' phone call. Afterwards, the HR will be scheduling your Interview.
                                Interview - With the CEO or Directors of the company. The interview will focus on your experience and the skills you have developed in your previous roles/companies. If you pass this interview, our HR will send you a draft offer letter via Email.
                                Formality Meeting – We will schedule a formality meeting with the CEO or Directors to finalize and sign your offer letter and discuss formalities about your work. Afterwards, we will be introducing you to the team prior to your official date of joining.
                            </div>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingfive1">
                            <h4 class="panel-title">
                                <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapsefive1" aria-expanded="false" aria-controls="collapsefive1">
                                    Will training be provided when I first join?
                                </a>
                            </h4>

                        </div>
                        <div id="collapsefive1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingfive1">
                            <div class="panel-body">We will provide an intensive 1-month training and integration program with our best agents. The training process will make certain that your knowledge is aligned with the values and strategy of the company.</div>
                        </div>
                    </div>

                    <!-- <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="headingsix1">
       <h4 class="panel-title">
        <a class="collapsed" data-toggle="collapse" data-parent="#accordion"
        href="#collapsesix1" aria-expanded="false" aria-controls="collapsesix1">
        How much will I earn?
    </a>
</h4>

</div>
<div id="collapsesix1" class="panel-collapse collapse" role="tabpanel"
aria-labelledby="headingsix1">
<div class="panel-body">Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. </div>
</div>
</div> -->
                </div>



            </div>

        </div>
    </div>

</div>



<div class="clearfix"></div>

<div class="d-n-xs"><br><br><br><br>
</div>

























<!-- Old Code -->
<!--<div class="bgheadproject hidden-xs">
    <div class="description">
        <div class="container-fluid w90">
            <h1 class="text-center">{{ __('Careers') }}</h1>
            {!! Theme::partial('breadcrumb') !!}
        </div>
    </div>
</div>
<div class="container padtop50">
    <div class="row">
        <div class="col-sm-9">
            <div class="job-list">
                @foreach ($careers as $career)
                <div class="job-item">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="job-title">
                                <a href="{{ route('public.career', $career->slug) }}">{{ $career->name }}</a></div>
                                <div class="job-body"><p>{{ $career->location }}</p>
                                    <p>{{ __('Salary') }}: {{ $career->salary }}</p>
                                    <p>{{ __('Posted at') }}: {{ $career->created_at->format('Y-m-d') }}</p></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-sm-3">
                    {!! dynamic_sidebar('primary_sidebar') !!}
                </div>
            </div>
        </div>
        <br>
        <br>
-->