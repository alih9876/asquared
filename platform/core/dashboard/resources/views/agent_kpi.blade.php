@extends('core/base::layouts.agent.master')
@section('content')
            

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                                


                <!-- Small boxes (Stat box) -->
                <div class="row">
            <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-success">
                  <div class="ct-chart" id="salechart"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Sales</h4>
                  <p class="card-category">
                    <span class="text-success"><i class="fa fa-long-arrow-up"></i> 55% </span> increase in today sales.</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> updated 4 minutes ago
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-warning">
                  <div class="ct-chart" id="readypropertysold"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Ready Property Sold</h4>
                  <p class="card-category">Last Campaign Performance</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> campaign sent 2 days ago
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-danger">
                  <div class="ct-chart" id="property_listed"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Property Listed</h4>
                  <p class="card-category">Last Campaign Performance</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> campaign sent 2 days ago
                  </div>
                </div>
              </div>
            </div>


  <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-info">
                  <div class="ct-chart" id="last_compaign_performance"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Leads</h4>
                  <p class="card-category">Last Campaign Performance</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> campaign sent 2 days ago
                  </div>
                </div>
              </div>
            </div>



  <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-blue" style="background-color: blue">
                  <div class="ct-chart" id="rental_deals"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Rental Deals</h4>
                  <p class="card-category">Last Campaign Performance</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> campaign sent 2 days ago
                  </div>
                </div>
              </div>
            </div>




  <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-lightgreen" style="background-color: lightgreen">
                  <div class="ct-chart" id="offplandeals"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Off Plan Deals</h4>
                  <p class="card-category">Last Campaign Performance</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> campaign sent 2 days ago
                  </div>
                </div>
              </div>
            </div>




  <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-purple" style="background-color: purple">
                  <div class="ct-chart" id="meetings"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Off Viewing and Meetings</h4>
                  <p class="card-category">Last Campaign Performance</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> campaign sent 2 days ago
                  </div>
                </div>
              </div>
            </div>



  <div class="col-md-4">
              <div class="card card-chart">
                <div class="card-header card-header-orangered" style="background-color: orangered">
                  <div class="ct-chart" id="dealsinpipeline"></div>
                </div>
                <div class="card-body">
                  <h4 class="card-title">Deals In Pipeline</h4>
                  <p class="card-category">Last Campaign Performance</p>
                </div>
                <div class="card-footer">
                  <div class="stats">
                    <i class="material-icons">access_time</i> campaign sent 2 days ago
                  </div>
                </div>
              </div>
            </div>


          </div>
            

                            
                        </div>
                    </div>

                </div>
            </div>
        </div>


@stop

@section('jsOutside')

 <script>
    $(document).ready(function() {
      // Javascript method's body can be found in assets/js/demos.js
      md.initDashboardPageCharts();

    });
  </script>

@endsection