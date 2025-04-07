<header class="head-main2 hight-auto">

  {!! Theme::partial('side-bar') !!}
  <!-- Top Bar -->
  {!! Theme::partial('header-bar') !!}


  <!--cover section-->

  <div class="ab-cover2 dv-cover2">
    <div class="overlay"></div>
    <h1>List of Property Developers in {{$area}}</h1>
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
          <table class="table table-striped">
            <thead>
              <tr>
              <th>Developer Name</th>
              <th>Project Count</th>
              <th>Min Price</th>
              <th>Max Price</th>
              <th>Avg Price</th>
            </tr>
          </thead>
          <tbody>
            @foreach($developers as $dev)
            <tr>
              <td>{{$dev->developer}}</td>
              <td>{{$dev->projects}}</td>
              <td>{{format_price($dev->minprice)}}</td>
              <td>{{format_price($dev->maxprice)}}</td>
              <td>{{format_price($dev->maxprice)}}</td>
            </tr>
            @endforeach
          </tbody>
          </table>
        </div>

      </div>


     
      
   


    </div>



  </div>

</div>





<div class="clearfix"></div>
