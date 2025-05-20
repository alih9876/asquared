@extends('core/base::layouts.admin.master')
@section('content')
<!-- Navigation Bar-->

<!-- End Navigation Bar-->

<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->

<style type="text/css">

    .circle-tile {
        margin-bottom: 15px;
        text-align: center;
    }
    .circle-tile-heading {
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 100%;
        color: #FFFFFF;
        height: 80px;
        margin: 0 auto -40px;
        position: relative;
        transition: all 0.3s ease-in-out 0s;
        width: 80px;
    }
    .circle-tile-heading .fa {
        line-height: 80px;
    }
    .circle-tile-content {
        padding-top: 50px;
    }
    .circle-tile-number {
        font-size: 26px;
        font-weight: 700;
        line-height: 1;
        padding: 5px 0 15px;
    }
    .circle-tile-description {
        text-transform: uppercase;
    }
    .circle-tile-footer {
        background-color: rgba(0, 0, 0, 0.1);
        color: rgba(255, 255, 255, 0.5);
        display: block;
        padding: 5px;
        transition: all 0.3s ease-in-out 0s;
    }
    .circle-tile-footer:hover {
        background-color: rgba(0, 0, 0, 0.2);
        color: rgba(255, 255, 255, 0.5);
        text-decoration: none;
    }
    .circle-tile-heading.dark-blue:hover {
        background-color: #2E4154;
    }
    .circle-tile-heading.green:hover {
        background-color: #138F77;
    }
    .circle-tile-heading.orange:hover {
        background-color: #DA8C10;
    }
    .circle-tile-heading.blue:hover {
        background-color: #2473A6;
    }
    .circle-tile-heading.red:hover {
        background-color: #CF4435;
    }
    .circle-tile-heading.purple:hover {
        background-color: #7F3D9B;
    }
    .tile-img {
        text-shadow: 2px 2px 3px rgba(0, 0, 0, 0.9);
    }

    .dark-blue {
        background-color: #34495E;
    }
    .pf-bg{
        background-color: #ef5e4e;
    }
    .green {
        background-color: #16A085;
    }
    .blue {
        background-color: #2980B9;
    }
    .orange {
        background-color: #F39C12;
    }
    .red {
        background-color: #E74C3C;
    }
    .purple {
        background-color: #8E44AD;
    }
    .dark-gray {
        background-color: #7F8C8D;
    }
    .gray {
        background-color: #95A5A6;
    }
    .light-gray {
        background-color: #BDC3C7;
    }
    .yellow {
        background-color: #F1C40F;
    }
    .text-dark-blue {
        color: #34495E;
    }
    .text-green {
        color: #16A085;
    }
    .text-blue {
        color: #2980B9;
    }
    .text-orange {
        color: #F39C12;
    }
    .text-red {
        color: #E74C3C;
    }
    .text-purple {
        color: #8E44AD;
    }
    .text-faded {
        color: rgba(255, 255, 255, 0.7);
    }
    .bayut-bg{
        background-color: #28b16d;
    }
    .sfre-bg{
        background-color: #25408f; 
    }
    .dubizzle-bg{
        background-color: #ba2429;
    }


</style>

<div class="content-page">
    <div class="content">


        @include('core/base::layouts.admin.alert')


                <style type="text/css">
                    .c1{
                        background:  #07b2d8;
                    }
                    .c2{
                        background: #008c44
                    }
                    .c3{
                        background: #126b6b;
                    }
                    .card-box .text-center .h2, .card .text-center p{
                        color: white !important;
                    }
                    .card-box i.text-primary{
                        color: white !important;
                        margin: 0 !important;
                    }
                    .mt-2 b{
                        color: white !important;
                    }
                    #example td img{
                        width: 50px;
                        border-radius: 50%;
                        height: 50px;
                    }
                </style>
                <!-- Start container-fluid -->
                <div class="container-fluid">

                    <div class="container-fluid">

                        <div class="row">
                            <div class="col-12">
                                <div>
                                    <h4 class="header-title mb-3">Welcome {{$auser->first_name}}!</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
<div class="container bootstrap snippets bootdey">
    <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="panel panel-dark panel-colorful">
                <div class="panel-body text-center">
                    <p class="text-uppercase mar-btm text-sm">{{$total_listing}} Properties</p>
                    <i class="fa fa-home fa-5x"></i>
                    <hr>
                    <p>Added Today: {{$new_props}}</p>
                    <p>Online: {{$published}}</p>                    
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="panel panel-danger panel-colorful">
                <div class="panel-body text-center">
                    <p class="text-uppercase mar-btm text-sm">{{$total_listing}} Properties</p>
                    <i class="fa fa-user fa-5x"></i>
                    <hr>
                    <p>Offline: {{$pending}}</p>
                    <p>Rejected: {{$rejected}}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="panel panel-primary panel-colorful">
                <div class="panel-body text-center">
                    <p class="text-uppercase mar-btm text-sm">Quality</p>
                    <i class="fa fa-shopping-cart fa-5x"></i>
                    <hr>
                    <p>Good: {{$featured}}</p>
                    <p>Bad: {{$pending}}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="panel panel-info panel-colorful">
                <div class="panel-body text-center">
                    <p class="text-uppercase mar-btm text-sm">Agents</p>
                    <i class="fa fa-user fa-5x"></i>
                    <hr>
                    <p >{{$agents_count}}</p>
                    <p >{{$agents_count}}</p>
                </div>
            </div>
        </div>        
    </div>
</div>

                        <!-- <div class="row">
                            <div class="col-12">
                                <div>
                                    <div class="card-box widget-inline">
                                        <div class="row"> -->
                                            <!-- <h3>Properties Summary</h3> -->
                                            <!-- <div class="col-xl-4 col-sm-6 widget-inline-box">
                                                <div class="c1 text-center p-3">
                                                    <h2 class="mt-2"><i class="text-primary mdi mdi-access-point-network mr-2"></i> <b>{{$total_listing}}</b></h2>
                                                    <p class="text-white mb-0">TOTAL LISTINGS</p>
                                                </div>
                                            </div>

                                            <div class="col-xl-4 col-sm-6 widget-inline-box">
                                                <div class="c3 text-center p-3">
                                                    <h2 class="mt-2"><i class="text-teal mdi mdi-airplay mr-2"></i> <b>{{$published}}</b></h2>
                                                    <p class="text-white mb-0">TOTAL LIVE</p>
                                                </div>
                                            </div>

                                            <div class="col-xl-4 col-sm-6 widget-inline-box">
                                                <div class="c2 text-center p-3">
                                                    <h2 class="mt-2"><i class="text-info mdi mdi-black-mesa mr-2"></i> <b>{{$pending}}</b></h2>
                                                    <p class="text-white mb-0">TOTAL PENDING </p>
                                                </div>
                                            </div>                           

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->


                        <!-- <div class="row">
                            <div class="col-12">
                                <div>
                                    <div class="card-box widget-inline">
                                        <div class="row">
                                           <div class="col-xl-4 col-sm-6">
                                            <div class="c3 text-center p-3">
                                                <h2 class="mt-2"><i class="text-danger mdi mdi-cellphone-link mr-2"></i> <b>{{$featured}}</b></h2>
                                                <p class="text-white mb-0">TOTAL WITH GOOD QUALITY SCORE</p>
                                            </div>
                                        </div>

                                        <div class="col-xl-4 col-sm-6">
                                            <div class="c1 text-center p-3">
                                                <h2 class="mt-2"><i class="text-danger mdi mdi-cellphone-link mr-2"></i> <b>{{$featured}}</b></h2>
                                                <p class="text-white mb-0">TOTAL WITH AVG QUALITY SCORE</p>
                                            </div>
                                        </div> 

                                        <div class="col-xl-4 col-sm-6">
                                            <div class="c2 text-center p-3">
                                                <h2 class="mt-2"><i class="text-danger mdi mdi-cellphone-link mr-2"></i> <b>{{$featured}}</b></h2>
                                                <p class="text-white mb-0">TOTAL WITH BAD QUALITY SCORE</p>
                                            </div>
                                        </div>                 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!--end row -->

                    <div class="row">                        
                        <div class="col-lg-3 col-sm-6">
                          <div class="circle-tile ">
                            <a href="#">
                                <div class="circle-tile-heading pf-bg">
                                    <!-- <i class="fa fa-users fa-fw fa-3x"></i> -->
                                    <img src="{{get_object_image('images/pf-icon.png')}}" style="z-index: auto; width: 32px; margin-top: 13px; margin-left: 5px;">
                                </div>
                            </a>
                            <div class="circle-tile-content pf-bg">
                              <div class="circle-tile-description text-faded">
                                  <img src="{{get_object_image('images/pf-text.png')}}" style="width: 100px">
                              </div>
                              <div class="circle-tile-number text-faded ">{{$pf_feed}}</div>
                              <!-- <a class="circle-tile-footer" href="#">More Info<i class="fa fa-chevron-circle-right"></i></a> -->
                          </div>
                      </div>
                  </div>
                  <div class="col-lg-3 col-sm-6">
                      <div class="circle-tile ">
                        <a href="#">
                            <div class="circle-tile-heading bayut-bg">
                                <!-- <i class="fa fa-users fa-fw fa-3x"></i> -->
                                <img src="{{get_object_image('images/bayut-icon.png')}}" style="width: 48px;
                                margin-top: 15px;
                                margin-left: -5px;">
                            </div>
                        </a>
                        <div class="circle-tile-content bayut-bg">
                          <div class="circle-tile-description text-faded">
                              <img src="{{get_object_image('images/bayut-text.png')}}" style="width: 100px">
                          </div>
                          <br>
                          <div class="circle-tile-number text-faded ">{{$bayut_feed}}</div>
                          <!-- <a class="circle-tile-footer" href="#">More Info<i class="fa fa-chevron-circle-right"></i></a> -->
                      </div>
                  </div>
              </div>

              <div class="col-lg-3 col-sm-6">
                  <div class="circle-tile ">
                    <a href="#">
                        <div class="circle-tile-heading sfre-bg">
                            <!-- <i class="fa fa-users fa-fw fa-3x"></i> -->
                            <img src="{{get_object_image('images/sfre-icon.png')}}" style="    width: 58px;
    margin-top: 16px;">
                        </div>
                    </a>
                    <div class="circle-tile-content sfre-bg">
                      <div class="circle-tile-description text-faded">
                          <img src="{{get_object_image('images/sfre-text.png')}}" style="width: 100px">
                      </div>
                      <br>
                      <div class="circle-tile-number text-faded ">{{$generic_feed}}</div>
                      <!-- <a class="circle-tile-footer" href="#">More Info<i class="fa fa-chevron-circle-right"></i></a> -->
                  </div>
              </div>
          </div>
                            <div class="col-lg-3 col-sm-6">
                          <div class="circle-tile ">
                            <a href="#">
                                <div class="circle-tile-heading dubizzle-bg">
                                    <!-- <i class="fa fa-users fa-fw fa-3x"></i> -->
                                    <img src="{{get_object_image('images/dubizzle-icon.png')}}" style="    width: 17px;
    margin-top: 6px;
    margin-left: -3px;">
                                </div>
                            </a>
                            <div class="circle-tile-content dubizzle-bg">
                              <div class="circle-tile-description text-faded">
                                  <img src="{{get_object_image('images/dubizzle-text.png')}}" style="width: 100px">
                              </div>
                              <br>
                              <div class="circle-tile-number text-faded ">{{$dubizzle_feed}}</div>
                              <!-- <a class="circle-tile-footer" href="#">More Info<i class="fa fa-chevron-circle-right"></i></a> -->
                          </div>
                      </div>
                  </div>
      </div> 

      <diAv class="row">
        <div class="col-lg-8">
            <div class="card-box">
                <h5 class="mt-0 font-14">Most Recent Properties Map View</h5>
                <div id="googleMap2" class="gmaps" style="height: 482px;"></div>
                                    <!-- <div class="text-center">
                                       <div id="panorama" class="gmaps-panaroma"></div> 
                                   </div> -->
                                   <div id="dashboard-bar-stacked" class="morris-chart" dir="ltr"  ></div>
                               </div>
                           </div>
                           <!-- end col -->

                           <div class="col-lg-4">
                            <div class="card-box">
                                <h5 class="mt-0 font-14">
                                    @if($auser->roles[0]->slug == 'agent')
                                    AGENT
                                    @endif
                                    @if($auser->roles[0]->slug != 'agent')
                                    AGENTS
                                    @endif  <!-- <select 
                                                            style="float:right;">
                                                          <option value="">sort by :</option>
                                                          <option></option>
                                                      </select> --></h5>

                                                      <table id="example" class="table table-hover dt-responsive" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                                                        <thead>
                                                            <tr>
                                                                <th>ID</th>
                                                                <th>Name</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                         @foreach($agents as $ag)
                                                         <tr>
                                                            <td><img src="{{ get_object_image($ag->profile_image) }}" width="40"></td>
                                                            <td>
                                                                <b>{{$ag->name}}</b>
                                                                <br>
                                                                {{$ag->title}}
                                                            </td>
                                                            <td>
                                                                @if($ag->status=='published')
                                                                <label class="success-label">Verified</label>
                                                                @else
                                                                <label class="danger-label">Unverified</label>   
                                                                @endif
                                                                <br>
                                                                {{isset($ag->properties)?$ag->properties->count():0}}
                                                            </td>
                                                        </tr>

                                                        @endforeach                                            
                                                    </tbody>
                                                </table>


                                                @foreach($agents as $ag)
<!--                                     <div class="row mt-1">
                                        <div class="col-md-3">
                                            <img src="{{ get_object_image($ag->profile_image) }}" width="40">
                                        </div>
                                        <div class="col-md-9">

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="font-12">{{$ag->name}}</h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        @if($ag->status=='published')
                                                        <label class="success-label">Verified</label>    
                                                        @else
                                                        <label class="danger-label">Unverified</label>    
                                                        @endif
                                                    </div>

                                                </div>



                                        </div>
                                    </div> -->
                                    @endforeach
                                </div>
                            </div>
                            <!-- end col -->
                        </div>
                        <!-- end row -->

                        
                        <!--end row -->

                        
                        <!-- end row -->

                        
                        <!-- end row -->

                    </div>
                    <!-- end container-fluid -->

                    

                    <!-- Footer Start -->
                    <footer class="footer">
                        <div class="container-fluid">
                            <div class="row">
                                <!-- <div class="col-md-12">
                                    2017 - 2020 &copy; Simple theme by <a href="">Coderthemes</a>
                                </div> -->
                            </div>
                        </div>
                    </footer>
                    <!-- end Footer -->

                </div>
                <!-- end content -->

            </div>
            <!-- END content-page -->

            @stop


            @section('jsOutside')



            <script type="text/javascript">

                $(document).ready(function(){


                    var prop = <?php echo json_encode($properties) ?>    
                    var map = new google.maps.Map(document.getElementById('googleMap2'), {
                      zoom: 10,
                      center: { lat: 25.276987, lng: 55.296249 },
                      mapTypeId: google.maps.MapTypeId.ROADMAP
                  });

                    var infowindow = new google.maps.InfoWindow();

                    var marker, i;

                    for(i=0;i<prop.length;i++){
                      marker = new google.maps.Marker({
                        position: new google.maps.LatLng(prop[i].lat, prop[i].long),
                        map: map
                    });

                      google.maps.event.addListener(marker, 'click', (function(marker, i) {
                        return function() {
                          infowindow.setContent('<h4>'+prop[i].name+'</h4>');
                          infowindow.open(map, marker);
                      }
                  })(marker, i));
                  }


              })

          </script>

          @endsection