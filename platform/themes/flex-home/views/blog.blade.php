<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}

  <!-- Main Menu -->
  {!! Theme::partial('menu') !!}
</header>

  <div class="main-cont">
    <div class="container">
        <h1 class="mb-5 pad-top">
          Springfield Spotlight
        </h1> 

        <div class="row">
          <div class="col-md-9 col-lg-8">



            @if($posts->count())
            @foreach($posts as $post)
            <div class="blog-div1 mt-2">
              <a href="{{$post->url}}">
              <div class="blog-main">
                <div class="blog-img">
                  <img src="{{ get_object_image($post->image) }}" class="img-fluid">
                </div>  

                  <div class="blog-subdiv">
                    
                    <h6>{{$post->name}}</h6>
                    @foreach($post->tags as $tag)
                  <span class="blog-green">{{$tag->name}}</span>
                      @endforeach
                    <p>
                      @if(strlen($post->description) > 300 )
                {{substr($post->description,0,300).'...'}}
                @else
                {{$post->description}}
              @endif
                    </p>
                    <div class="row">
                     
                      <div class="col-11 pl-md-3 "><span>{{ $post->created_at->format('M d, Y') }}</span></div>
                      </div>
                  </div>
                    
                  
                
              </div>
            </a>
              <div class="clearfix"></div>
              
              
          </div>
          @endforeach
          @endif

          </div>



          <div class="col-md-3 col-lg-4 d-n-xs">
            @if($posts_right->count())
            @foreach($posts_right as $post)
            <div class="blog-div2">
              <a href="{{$post->url}}">
              <div class="spring-box">
                  <img src="{{ get_object_image($post->image) }}" class="img-fluid">
                  <div class="spring-desc">
                      <h6>{{$post->name}}</h6>
                  @foreach($post->tags as $tag)
                  <div class="tag">
                      <span class="green">{{$tag->name}}</span>
                      </div>
                      @endforeach
                      <div class="line"></div>
                      <div class="row">
                      <div class="col-8">
                      <!-- <div class="author">
                      <img src="{{ Theme::asset()->url('images/u1.png') }}"><h6>John Doe</h6>
                      <p class="maket-man">Marketing Manager</p>
                      </div> -->
                      </div>

                      <div class="col-4 p-l"><span>{{ $post->created_at->format('M d, Y') }}</span></div>
                      </div>
                  <!-- <a href="#" class="read-more">Read Article</a> -->
                  </div>
              </div>
            </a>
          </div>
          @endforeach
          @endif

          </div>
         <!--  <div class="col-12 mt-4">

            <nav aria-label="Page navigation example">
              <ul class="pagination">
         
                <li class="page-item"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">4</a></li>
                <li class="page-item"><a class="page-link" href="#">5</a></li>
                <li class="page-item"><a class="page-link" href="#">6</a></li>
                <li class="page-item"><a class="page-link" href="#">7</a></li>
                <li class="page-item"><a class="page-link" href="#">8</a></li>
                <li class="page-item"><a class="page-link" href="#">9</a></li>
                <li class="page-item"><a class="page-link" href="#">10</a></li>
                <li class="page-item">
                  <a class="page-link" href="#">Next <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                </li>
              </ul>
            </nav>
          </div> -->

        </div>

        </div>
  </div>
  <br><br><br><br><br><br>