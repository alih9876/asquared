<header class="head-main2 hight-auto">

  {!! Theme::partial('side-bar') !!}
  <!-- Top Bar -->
  {!! Theme::partial('header-bar') !!}


  <!--cover section-->

  <div class="ab-cover2 dv-cover2">
    <div class="overlay"></div>
    <h1>Popular Areas in Dubai</h1>
  </div>

  <!--cover section end-->
  <!-- Main Menu -->
  {!! Theme::partial('menu') !!}
</header>

<div class="inner-bg pb-5">

  <div class="dtblog-cover p-b mt-0">
    <div class="row">

      <div class="col-md-12 p-md-2">
        <div class="devlp-div2 rounded">
          <div class="row areas">
            @foreach($developers as $ind=>$dev)

            <div class="col-md-4 col-sm-12 col-lg-4 card-area">
              <div class="col-md-12 jpg">
                <a href="{{route('public.developers_list')}}?area={{$dev->area}}">
                  <img src="{{asset('themes/flex-home/images/areas.png')}}" class="img-a">
                  <button class="areas-count">{{$dev->projects}} <small>Projects</small></button>
                  @if(strlen($dev->area) > 19)
                  <h3>{{substr($dev->area,0,19).'...'}}</h3>
                  @else
                  <h3>{{$dev->area}}</h3>
                  @endif
                  <p>A man made iland developed by Meraas, Bluewaters Island is conisders one of the citys's.... </p>
                  <h4>Price starting from <span class="price"> {{format_price($dev->minprice)}}</span></h4>
                </a>
              </div>
            </div>
            @if(($ind+1) % 3 == 0) 
          </div>
          <div class="row areas">
            @endif

            @endforeach
          </div>

        </div>







      </div>



    </div>

  </div>





  <div class="clearfix"></div>
