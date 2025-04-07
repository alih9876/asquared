<!-- Theme Header -->
<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}

    <!--cover section-->
    <div class="inner-bg dt-margn">
        <div class="container-fluid inner-bg pad-top">
            <div class="dtblog-cover bg-white">
                <div align="center">
                </div>

                <div class="rowx">
                    <div class="col-12">
                        <div class="dt-main">
                          <!-- <span class="blog-green">PROPERTY</span>  -->
                            <h6>
                                {{$career->name}}
                            </h6>
                            <!-- <span class="date">April 05, 2020</span> -->

                            {!! $career->description !!}

                            <div class="dt-box">
                                <div class="row">
                                    <div class="col-lg-8 col-md-5">
                                        <!-- <div class="author">
                                            <img src="{{ Theme::asset()->url('images/u1.png') }}"><h6>Muhammad Ali Naeem</h6>
                                            <p class="maket-man">Admin</p>
                                        </div> -->
                                    </div>
                                    <div class="col-lg-4 col-md-7  pt-2 text-right">
                                        {!! Theme::partial('share', ['title' => __('Share on'), 'description' => $career->name]) !!}
                                    </div>
                                    <div align="right">
                                        <button class="green-btn m-b  p-t apply-now" data-id="{{$career->id}}" >
                                            Apply Now
                                        </button>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <div class="modal fade apply-job-modal" id="apply-job-{{$career->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{ route('public.career.apply') }}" method="post" id="contact-form" class="generic-form apply-form">
                            @csrf
                            <div class="modal-header">
                                <h3 class="modal-title" id="exampleModalLabel">Join our Award Winning Team </h3>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="col-12">
                                    <input type="hidden" name="career_id" value="{{$career->id}}">
                                    <input type="text" name="name" class="cont-input" placeholder="Your Name *"
                                           data-validation-engine="validate[required]"
                                           data-errormessage-value-missing="{{ __('Please enter name') }}!">

                                    <input type="text" name="email" class="cont-input " placeholder="{{ __('Email') }}">
                                    <br><br><label>Do you have atleast 2 years of sales experience, ideally in Dubai's real estate market?</label>
                                    <br><input required type="radio" name="sales_exp" value="yes"> Yes
                                    <input required type="radio" name="sales_exp" value="no"> No
                                    <br><br><label>Do you have a Bachelor's Degree attested at the UAE Ministry of Foreign Affairs?</label>
                                    <br><input required type="radio" name="degree" value="yes"> Yes
                                    <input required type="radio" name="degree" value="no"> No
                                    <br><br><label>Do you have a valid UAE Driver's License?</label>
                                    <br><input required type="radio" name="valid_license" value="yes"> Yes
                                    <input required type="radio" name="valid_license" value="no"> No
                                    <br><br><input type="text" name="phone" class="cont-input" placeholder="{{ __('Phone') }} *"
                                                   data-validation-engine="validate[required]"
                                                   data-errormessage-value-missing="{{ __('Please enter phone number') }}!">
                                    <br><br><label>Applying For: {{$career->name}}</label>
                                    <input type="hidden" class="form-control" placeholder="{{ __('Subject') }} *" value="" >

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
                            </div>
                            <div class="modal-footer" align="center">
                                <button type="submit" class="green-btn p-t ">Apply Now</button>
                                <button type="button" class="green-btn m-b other-color  p-t" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>

                    <div class="modal fade" id="jobSuccessModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h3 class="modal-title" id="exampleModalLabel">Great!Applied </h3>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <h3> Thank You For Applying.</h3>

                                </div>
                                <div class="modal-footer" align="center">

                                    <button type="button" class="green-btn m-b other-color  p-t" data-dismiss="modal">Close</button>
                                </div>

                            </div>
                        </div>
                    </div>

                    <script type="text/javascript">
                        jQuery(document).on("click", ".apply-now", function () {
                            id = jQuery(this).data('id');
                            jQuery("#apply-job-" + id).modal("show");
                        });


                    </script>


                    <!--     <div class="container widxs-100">
                            <div  class="dt-comnt">
                                <div class="row">
                                  <div class="col-md-6 visible-xs mb-5">
                                    <h6 class="mt-2">Post your comment</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="cont-input" placeholder="Your Name">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="cont-input" placeholder="Your Email">
                                        </div>
                                        <div class="col-md-12">
                                            <textarea name="" class="cont-input" placeholder="Comment" id="" cols="30" rows="10"></textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <a href="#" class="green-btn m-b">Post Comment</a>
                    
                                            <P class="comment">
                                                This site uses Akismet to reduce spam. Learn how your comment data is processed.
                                            </P>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6>02 Comments</h6>
                                    <div class="row">
                                        <div class="col-md-2 col-3">
                                            <img src="{{ Theme::asset()->url('images/dt-comnt.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="col-md-10 col-9">
                                            <h5>Ingredia Nutrisha</h5>
                                            <span class="date-cmt">21 Sep 2018 at 11:30AM</span>
                                            <p class="comment">
                                                This will just slow down the design process. Design first, with real content in mind (of course but don’t drop in the real content until the design.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row mt-5 mb-3">
                                        <div class="col-md-2 col-3">
                                            <img src="{{ Theme::asset()->url('images/dt-comnt.png') }}" class="img-fluid" alt="">
                                        </div>
                                        <div class="col-md-10 col-9">
                                            <h5>Ingredia Nutrisha</h5>
                                            <span class="date-cmt">21 Sep 2018 at 11:30AM</span>
                                            <p class="comment">
                                                This will just slow down the design process. Design first, with real content in mind (of course but don’t drop in the real content until the design.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-n-xs">
                                    <h6 class="mt-2">Post your comment</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="cont-input" placeholder="Your Name">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="cont-input" placeholder="Your Email">
                                        </div>
                                        <div class="col-md-12">
                                            <textarea name="" class="cont-input" placeholder="Comment" id="" cols="30" rows="10"></textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <a href="#" class="green-btn m-b">Post Comment</a>
                    
                                            <P class="comment">
                                                This site uses Akismet to reduce spam. Learn how your comment data is processed.
                                            </P>
                                        </div>
                                    </div>
                                </div>
                    
                            </div>
                    
                        </div>
                    </div> -->


                </div>
            </div>
            <style type="text/css">
                iframe{
                    position: initial !important;
                    width: auto !important;
                }
            </style>

            <!--cover section end-->
            <!-- Main Menu -->
            {!! Theme::partial('menu') !!}
            </header>