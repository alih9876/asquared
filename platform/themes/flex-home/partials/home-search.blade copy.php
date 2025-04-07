<div class="form-a d-n-xs">

  <div class="search-area">
   <h1 class="pt-127">Find your home in Dubai</h1>
   <div id="search-area-tags">
    @if(request()->input('location') && !empty(request()->input('location')))
    @php $i = 0;
    if(is_array(request()->input('location'))){
    $locs = request()->input('location');
    foreach(request()->input('location') as $loc):
    $i++;
    @endphp
    <div class="tag" id="tag-{{$i}}">{{$loc}}<i class="fa fa-times" aria-hidden="true"></i></div>
    <input type="hidden" name="location[]" value="{{$loc}}" id="input_location_{{$i}}">
    @php
    endforeach;
  }else{
  @endphp
  <div class="tag" id="tag-0">{{request()->input('location')}}<i class="fa fa-times" aria-hidden="true"></i></div>
  <input type="hidden" name="location[]" value="{{request()->input('location')}}" id="input_location_0">
  @php
  $locs = array(request()->input('location'));
}

@endphp
@endif
      <!-- <div class="tag" id="tag-1">Downtown Dubai <i class="fa fa-times" aria-hidden="true"></i></div>
        <div class="tag" id="tag-2">Downtown Dubai <i class="fa fa-times" aria-hidden="true"></i></div> -->
      </div>
      <div class="search-box  @if (Route::getCurrentRoute()->uri() != '/') sgray @endif clearfix" style="position: relative;">
        <form action="{{ route('public.properties') }}"  id="frmhomesearch" method="get">
          @if(request()->input('location'))
          @php $i = 0;
          foreach($locs as $loc):
          $i++;
          @endphp
          <input type="hidden" name="location[]" value="{{$loc}}" id="input_location_{{$i}}">
          @php
          endforeach;
          @endphp
          @endif
          <input type="hidden" name="type" value="properties" id="txttypesearch">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <div class="dropdown ext">
                <button type="button" class="btn btn-m dropdown-toggle" data-toggle="dropdown" id="selection">
                  @if (request()->input('purpose') == 'sale')
                  Buy
                  @elseif (request()->input('purpose') == 'rent' )
                  Rent
                  @elseif (request()->input('purpose') == 'commercial-rent' )
                  Commercial Rent
                  @elseif (request()->input('purpose') == 'commercial-buy')
                  Commercial buy
                  @else
                  Buy
                  @endif
                </button>
                <div class="dropdown-menu" id="search-list">
                  <a class="dropdown-item buy-rent-select" id="buy-select">Buy</a>
                  <a class="dropdown-item buy-rent-select"  id="rent-select">Rent</a>
                  <a class="dropdown-item buy-rent-select"  id="comm-rent-select">Commercial rent</a>
                  <a class="dropdown-item buy-rent-select"  id="comm-buy-select">Commercial buy</a>
                </div>
                <input type="hidden" name="purpose" value="@if ( !empty(request()->input('purpose') ) ) request()->input('purpose') @else sale @endif" id="select-purpose">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
              </div>
            </div>
            <input type="text" class="form-control" aria-label="Search input with dropdown button" placeholder="Community or Tower" id="txtkey" autocomplete="off">
            <div class="location-suggest">
              <ul id="location-list">
              </ul>
            </div>

            <div class="input-group-append">
              <button class="btn btn-success" type="submit">Search</button>
            </div>
          </div>


          <ul class="select-d clearfix" id="fr-1">
            <li>
              <div class="s-ot">
                <!-- Categories -->
                <select class="form-control" id="prop-type" name="property_type">
                  <option value="">Property Type</option>
                  @foreach($categoriess as $category)
                  @php
                  $p_types = json_decode($category->p_type);
                  if(!empty($p_types))
                  $p_types = implode(" ", $p_types);
                  @endphp
                  <option class="{{$p_types}}" value="{{ $category->id }}" @if (request()->input('property_type') == $category->id) selected @endif>{{ $category->name }}</option>
                  @endforeach
                </select>
              </select>
            </div>
          </li>
          <li id="rent-cycle-select">
            <div class="select-border">
              <div class="row">
                <div class="col-md-12 col-sm-12 p-z-r">
                  <div class="s-ot">
                    <select class="form-control b-l" id="rent_cycle" name="rent_cycle">
                      <option  @if (request()->input('rent_cycle') == 'yearly') selected @endif value="yearly">Yearly</option>
                      <option  @if (request()->input('rent_cycle') == 'monthly') selected @endif value="monthly">Monthly</option>
                      <option  @if (request()->input('rent_cycle') == 'weekly') selected @endif value="weekly">Weekly</option>
                      <option  @if (request()->input('rent_cycle') == 'daily') selected @endif value="daily">Daily</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li>
            <div class="select-border" id="price-select">
              <div class="row">
                <div class="col-md-6 col-sm-6 p-z-r">
                  <div class="s-ot">
                    <select class="form-control b-l" id="min_price" name="min_price" onchange="min_changed('min_price', 'max_price')">
                      <option value="">Min. Price</option>
                      <option value="20000">20,000 AED/year</option>
                      <option value="30000">30,000 AED/year</option>
                      <option value="40000">40,000 AED/year</option>
                      <option value="50000">50,000 AED/year</option>
                      <option value="60000">60,000 AED/year</option>
                      <option value="70000">70,000 AED/year</option>
                      <option value="80000">80,000 AED/year</option>
                      <option value="90000">90,000 AED/year</option>
                      <option value="100000">100,000 AED/year</option>
                      <option value="110000">110,000 AED/year</option>
                      <option value="120000">120,000 AED/year</option>
                      <option value="130000">130,000 AED/year</option>
                      <option value="140000">140,000 AED/year</option>
                      <option value="150000">150,000 AED/year</option>
                      <option value="160000">160,000 AED/year</option>
                      <option value="170000">170,000 AED/year</option>
                      <option value="180000">180,000 AED/year</option>
                      <option value="190000">190,000 AED/year</option>
                      <option value="200000">200,000 AED/year</option>
                      <option value="225000">225,000 AED/year</option>
                      <option value="250000">250,000 AED/year</option>
                      <option value="275000">275,000 AED/year</option>
                      <option value="300000">300,000 AED/year</option>
                      <option value="350000">350,000 AED/year</option>
                      <option value="400000">400,000 AED/year</option>
                      <option value="450000">450,000 AED/year</option>
                      <option value="500000">500,000 AED/year</option>
                      <option value="750000">750,000 AED/year</option>
                      <option value="1000000">1000,000 AED/year</option>
                      <option value="1500000">1500,000 AED/year</option>
                      <option value="2000000">2000,000 AED/year</option>
                      <option value="2500000">2500,000 AED/year</option>
                      <option value="3000000">3000,000 AED/year</option>
                      <option value="3250000">3,250,000 AED/year</option>
                      <option value="3500000">3,500,000 AED/year</option>
                      <option value="3750000">3,750,000 AED/year</option>
                      <option value="4000000">4,000,000 AED/year</option>
                      <option value="4250000">4,250,000 AED/year</option>
                      <option value="4500000">4,500,000 AED/year</option>
                      <option value="4750000">4,750,000 AED/year</option>
                      <option value="5000000">5,000,000 AED/year</option>
                      <option value="6000000">6,000,000 AED/year</option>
                      <option value="7000000">7,000,000 AED/year</option>
                      <option value="8000000">8,000,000 AED/year</option>
                      <option value="9000000">9,000,000 AED/year</option>
                      <option value="10000000">10,000,000 AED/year</option>
                      <option value="25000000">25,000,000 AED/year</option>
                      <option value="50000000">50,000,000 AED/year</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 col-sm-6 p-z-l">
                  <div class="s-ot">
                    <select class="form-control"  id="max_price" name="max_price" onchange="max_changed('min_price', 'max_price')">
                      <option value="">Max. Price</option>
                      <option value="20000">20,000 AED/year</option>
                      <option value="30000">30,000 AED/year</option>
                      <option value="40000">40,000 AED/year</option>
                      <option value="50000">50,000 AED/year</option>
                      <option value="60000">60,000 AED/year</option>
                      <option value="70000">70,000 AED/year</option>
                      <option value="80000">80,000 AED/year</option>
                      <option value="90000">90,000 AED/year</option>
                      <option value="100000">100,000 AED/year</option>
                      <option value="110000">110,000 AED/year</option>
                      <option value="120000">120,000 AED/year</option>
                      <option value="130000">130,000 AED/year</option>
                      <option value="140000">140,000 AED/year</option>
                      <option value="150000">150,000 AED/year</option>
                      <option value="160000">160,000 AED/year</option>
                      <option value="170000">170,000 AED/year</option>
                      <option value="180000">180,000 AED/year</option>
                      <option value="190000">190,000 AED/year</option>
                      <option value="200000">200,000 AED/year</option>
                      <option value="225000">225,000 AED/year</option>
                      <option value="250000">250,000 AED/year</option>
                      <option value="275000">275,000 AED/year</option>
                      <option value="300000">300,000 AED/year</option>
                      <option value="350000">350,000 AED/year</option>
                      <option value="400000">400,000 AED/year</option>
                      <option value="450000">450,000 AED/year</option>
                      <option value="500000">500,000 AED/year</option>
                      <option value="750000">750,000 AED/year</option>
                      <option value="1000000">1000,000 AED/year</option>
                      <option value="1500000">1500,000 AED/year</option>
                      <option value="2000000">2000,000 AED/year</option>
                      <option value="2500000">2500,000 AED/year</option>
                      <option value="3000000">3000,000 AED/year</option>
                      <option value="3250000">3,250,000 AED/year</option>
                      <option value="3500000">3,500,000 AED/year</option>
                      <option value="3750000">3,750,000 AED/year</option>
                      <option value="4000000">4,000,000 AED/year</option>
                      <option value="4250000">4,250,000 AED/year</option>
                      <option value="4500000">4,500,000 AED/year</option>
                      <option value="4750000">4,750,000 AED/year</option>
                      <option value="5000000">5,000,000 AED/year</option>
                      <option value="6000000">6,000,000 AED/year</option>
                      <option value="7000000">7,000,000 AED/year</option>
                      <option value="8000000">8,000,000 AED/year</option>
                      <option value="9000000">9,000,000 AED/year</option>
                      <option value="10000000">10,000,000 AED/year</option>
                      <option value="25000000">25,000,000 AED/year</option>
                      <option value="50000000">50,000,000 AED/year</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li>
            <div class="select-border">
              <div class="row">
                <div class="col-md-6 col-sm-6 p-z-r">
                  <div class="s-ot">
                    <select class="form-control b-l" id="min_bed" name="min_bed" onchange="min_changed('min_bed', 'max_bed')">
                      <option value="">Min. Bed</option>
                      <option value="studio">Studio</option>
                      <option value="1">1 Bedroom</option>
                      <option value="2">2 Bedroom</option>
                      <option value="3">3 Bedroom</option>
                      <option value="4">4 Bedroom</option>
                      <option value="5">5 Bedroom</option>
                      <option value="6">6 Bedroom</option>
                      <option value="7">7 Bedroom</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 col-sm-6 p-z-l">
                  <div class="s-ot">
                    <select class="form-control" id="max_bed" name="max_bed" onchange="max_changed('min_bed', 'max_bed')">
                      <option value="">Max. Bed</option>
                      <option value="studio">Studio</option>
                      <option value="1">1 Bedroom</option>
                      <option value="2">2 Bedroom</option>
                      <option value="3">3 Bedroom</option>
                      <option value="4">4 Bedroom</option>
                      <option value="5">5 Bedroom</option>
                      <option value="6">6 Bedroom</option>
                      <option value="7">7 Bedroom</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li id="area-select">
            <div class="select-border">
              <div class="row">
                <div class="col-md-6 col-sm-6 p-z-r">
                  <div class="s-ot">
                    <select class="form-control b-l" id="min_area" name="min_area" onchange="min_changed('min_area', 'max_area')">
                      <option value="">Min. Area</option>
                      <option value="500">500 sqft</option>
                      <option value="600">600 sqft</option>
                      <option value="700">700 sqft</option>
                      <option value="800">800 sqft</option>
                      <option value="900">900 sqft</option>
                      <option value="1100">1,100 sqft</option>
                      <option value="1300">1,300 sqft</option>
                      <option value="1400">1,400 sqft</option>
                      <option value="1500">1,500 sqft</option>
                      <option value="1600">1,600 sqft</option>
                      <option value="1800">1,800 sqft</option>
                      <option value="2000">2,000 sqft</option>
                      <option value="2200">2,200 sqft</option>
                      <option value="2400">2,400 sqft</option>
                      <option value="2600">2,600 sqft</option>
                      <option value="2800">2,800 sqft</option>
                      <option value="3000">3,000 sqft</option>
                      <option value="3200">3,200 sqft</option>
                      <option value="3400">3,400 sqft</option>
                      <option value="3600">3,600 sqft</option>
                      <option value="3800">3,800 sqft</option>
                      <option value="4200">4,200 sqft</option>
                      <option value="4600">4,600 sqft</option>
                      <option value="5000">5,000 sqft</option>
                      <option value="5400">5,400 sqft</option>
                      <option value="5800">5,800 sqft</option>
                      <option value="6200">6,200 sqft</option>
                      <option value="6600">6,600 sqft</option>
                      <option value="7000">7000 sqft</option>
                      <option value="7400">74,00 sqft</option>
                      <option value="7800">7,800 sqft</option>
                      <option value="8200">82,00 sqft</option>
                      <option value="9000">9,000 sqft</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 col-sm-6 p-z-l">
                  <div class="s-ot">
                    <select class="form-control b-l" id="max_area" name="max_area" onchange="max_changed('min_area', 'max_area')">
                      <option value="">Max. Area</option>
                      <option value="500">500 sqft</option>
                      <option value="600">600 sqft</option>
                      <option value="700">700 sqft</option>
                      <option value="800">800 sqft</option>
                      <option value="900">900 sqft</option>
                      <option value="1100">1,100 sqft</option>
                      <option value="1300">1,300 sqft</option>
                      <option value="1400">1,400 sqft</option>
                      <option value="1500">1,500 sqft</option>
                      <option value="1600">1,600 sqft</option>
                      <option value="1800">1,800 sqft</option>
                      <option value="2000">2,000 sqft</option>
                      <option value="2200">2,200 sqft</option>
                      <option value="2400">2,400 sqft</option>
                      <option value="2600">2,600 sqft</option>
                      <option value="2800">2,800 sqft</option>
                      <option value="3000">3,000 sqft</option>
                      <option value="3200">3,200 sqft</option>
                      <option value="3400">3,400 sqft</option>
                      <option value="3600">3,600 sqft</option>
                      <option value="3800">3,800 sqft</option>
                      <option value="4200">4,200 sqft</option>
                      <option value="4600">4,600 sqft</option>
                      <option value="5000">5,000 sqft</option>
                      <option value="5400">5,400 sqft</option>
                      <option value="5800">5,800 sqft</option>
                      <option value="6200">6,200 sqft</option>
                      <option value="6600">6,600 sqft</option>
                      <option value="7000">7000 sqft</option>
                      <option value="7400">74,00 sqft</option>
                      <option value="7800">7,800 sqft</option>
                      <option value="8200">82,00 sqft</option>
                      <option value="9000">9,000 sqft</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </li>
        </ul>
        <ul class="select-d clearfix" id="fr-2">

          <li id="amenities-select">
            <div class="s-ot">
              <select class="form-control" id="amenities" name="amenities">
                <option value="">Amenities</option>
                @foreach($features as $featureId => $featureName)
                <option value="{{ $featureId }}" @if (request()->input('amenities') == $featureId) selected @endif>{{ $featureName }}</option>
                @endforeach
              </select>
            </div>
          </li>
          <li id="completion-status-select">
            <div class="s-ot">
              <select class="form-control" id="completion_status" name="completion_status">
                <option value="">Completion Status</option>
                <option @if (request()->input('completion_status') == 'off_plan') selected @endif value="off_plan">Off plan</option>
                <option @if (request()->input('completion_status') == 'ready') selected @endif value="ready">Ready</option>
              </select>
            </div>
          </li>
          <li id="furnishing-select">
            <div class="select-border">
              <div class="row">
                <div class="col-md-12 col-sm-12 p-z-r">
                  <div class="s-ot">
                    <select class="form-control" id="furnishings" name="furnishings">
                      <option value="">All furnishings</option>
                      <option @if (request()->input('furnishings') == 'furnished') selected @endif value="furnished">Furnished</option>
                      <option @if (request()->input('furnishings') == 'unfurnished') selected @endif value="unfurnished">Unfurnished</option>
                      <option @if (request()->input('furnishings') == 'partly-furnished') selected @endif value="partly-furnished">Partly furnished</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </li>
            <!-- <li id="vv-select">
              <div class="s-ot">
                <select class="form-control" id="viewings" name="viewings">
                  <option value="">All Virtual Viewings</option>
                  <option value="360-tours">360 Tours</option>
                  <option value="video-tours">Video Tours</option>
                  <option value="live-viewings">Live Viewings</option>
                </select>
              </div>
            </li> -->
            <li>
              <div class="input-space">
                <input type="text" placeholder="Keywords" name="k" value="{{request()->input('k')}}">
              </div>
            </li>
          </ul>
          <ul class="select-d clearfix"  id="fr-3">

          </ul>
        </form>
        @if (Route::getCurrentRoute()->uri() == '/')
        <p>Search our vast information database for comprehensive data on 200+ projects in Dubai.</p>
        @endif
        <a id="reset-search" class="pull-right reset-btn  @if (Route::getCurrentRoute()->uri() != '/') absolute @endif " >Reset</a>
      </div>

      <!-- <div class="clearfix"></div> -->
    </div>
  </div>
  <script type="text/javascript">
  </script>
  <script>
    <?php
    if(isset($master_locations)):
      if(count($master_locations) > 0):
        foreach($master_locations as $location): ?>
          dubai_areas.push("<?php echo $location;?>");
        <?php endforeach;
      endif;
    endif;
    ?>
    jQuery(document).ready(function(){
      buy_select();
      @if(request()->input('purpose') == 'buy')
      buy_select();
      @elseif(request()->input('purpose') == 'rent')
      rent_select();
      @elseif(request()->input('purpose') == 'commercial-buy')
      comm_buy_select();
      @elseif(request()->input('purpose') == 'commercial-rent')
      comm_rent_select();
      @endif

      @if(!empty(request()->input('min_price')))
      $("#min_price").val({{request()->input('min_price')}});
      min_changed('min_price', 'max_price');

      @endif
      @if(!empty(request()->input('max_price')))
      $("#max_price").val({{request()->input('max_price')}});
      max_changed('min_price', 'max_price');
      @endif


      @if(!empty(request()->input('min_bed')))
      $("#min_bed").val({{request()->input('min_bed')}});
      min_changed('min_bed', 'max_bed');

      @endif
      @if(!empty(request()->input('max_bed')))
      $("#max_bed").val({{request()->input('max_bed')}});
      max_changed('min_bed', 'max_bed');
      @endif

      @if(!empty(request()->input('min_area')))
      $("#min_area").val({{request()->input('min_area')}});
      min_changed('min_area', 'max_area');

      @endif
      @if(!empty(request()->input('max_area')))
      $("#max_area").val({{request()->input('max_area')}});
      max_changed('min_area', 'max_area');
      @endif




    });
    $(document).ready(function(){
      $(".reset-btn").on('click', function(){
        $("#frmhomesearch")[0].reset();
        $("#buy-select").trigger("click");
        $("#search-area-tags").html('');
        $("#txtkey").val('');
        $("input[name='location[]']").remove();
        $("#search-list").hide();
      });
    });
  </script>
  <style type="text/css">
    #txtkey{
      background: white;
      margin-top: 7px;
      height: 38px;
      border-radius: 4px !important;
      position: initial;
    }

  </style>
