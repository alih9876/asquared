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
              <img src="{{ get_object_image($post->image) }}" class="img-fluid" alt="" style="width: 100%;">
          </div>

              <div class="rowx">
                  <div class="col-12">
                      <div class="dt-main">
                        <!-- <span class="blog-green">PROPERTY</span>  -->
                        <h6>
                            {{$post->name}}
                        </h6>
                        <!-- <span class="date">April 05, 2020</span> -->

                            {!! $post->content !!}
                        
                        <div class="dt-box">
                            <div class="row">
                                <div class="col-lg-8 col-md-5">
                                    <!-- <div class="author">
                                        <img src="{{ Theme::asset()->url('images/u1.png') }}"><h6>Muhammad Ali Naeem</h6>
                                        <p class="maket-man">Admin</p>
                                    </div> -->
                                </div>
                                <div class="col-lg-4 col-md-7  pt-2 text-right">
                                    {!! Theme::partial('share', ['title' => __('Share on'), 'description' => $post->name]) !!}
                                </div>


                            </div>
                        </div>
                        <div class="w-50 d-inline-block float-left">
                            @php
                            $prev = '';
                            $next = '';
                            $related_posts = get_related_posts($post->id, 2);
                            if($related_posts->count()){
                            $prev = $related_posts[0]->url;
                            if(isset($related_posts[1]))
                                $next = $related_posts[1]->url;
                        }
                        @endphp
                            <a href="{{$prev}}" class="">
                                <i class="fa fa-chevron-left" aria-hidden="true"></i>
                                Prev
                            </a>
                        </div>
                        <div class="w-50 d-inline-block float-left text-right">
                            <a href="{{$next}}" class="">
                                Next
                                <i class="fa fa-chevron-right" aria-hidden="true"></i>
                            </a>
                        </div>


                    </div>



                </div>
            </div>

        </div>




    </div>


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


<!--cover section end-->

<!-- Main Menu -->
{!! Theme::partial('menu') !!}
</header>



<br><br><br><br>