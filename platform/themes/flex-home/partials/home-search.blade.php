<div class="form-a1 d-n-xs h-srch" style="">
    <!-- <h1 class="pt-127">Find your home in Dubai</h1> -->
    <!-- If homepage then add class "homepage-search-area" otherwise not  -->
    <div class="search-area1 p-10"> 
        <div class="row">
            <div class="col-lg-10 col-md-9">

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
</div>
{{-- <div class="col-lg-2 col-md-3 text-right">
    <a href="#!" class="email-alert"><img src="{{ Theme::asset()->url('images/bell.png') }}" width="15"
        class="mr-1">Email alert</a>
    </div> --}}
</div>
<form action="{{ route('public.properties') }}" id="frmhomesearch" method="get">
    @csrf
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
    <input type="hidden" name="purpose" value="{request()->input('purpose')}}" id="select-purpose-web">
    <input type="hidden" name="type" value="properties" id="txttypesearch">
    <input type="hidden" name="projectsrch" value="{{route('public.projects')}}" id="projectsrch">
    <input type="hidden" name="propsrch" value="{{route('public.properties')}}" id="propsrch">
    <div class="row g-5">
        <div class="col-md-12">
            <div class="row g-5 ">
<!--                        <div class="col-lg-12 col-md-12">
                            <div class="dropdown dropdown-buy">
                                <button class="dropdown-select" id="selection" type="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <span class="dropdown-text"> @if (request()->
                                        input('purpose') =='' || request()->
                                        input('purpose') == 'sale') {{'Buy'}}
                                        @else  {{ request()->input('purpose') }}
                                        @endif
                                    </span>
                                </button>        
                                <ul class="dropdown-menu" id="search-list" aria-labelledby="sort-m">
                                    <li class="buy-rent-select purpose-select @if (request()->
                                        input('purpose') =='sale') {{ 'active' }} @endif" data-val="buy" id="buy-select" >Buy</li>
                                    <li class="buy-rent-select purpose-select  @if (request()->
                                        input('purpose') =='rent') {{ 'active' }} @endif" data-val="rent" id="rent-select"  >Rent</li>
                                    <li class="buy-rent-select purpose-select @if (request()->
                                        input('purpose') =='commercial-rent') {{ 'active' }} @endif" data-val="commercial-rent" id="comm-rent-select" >Commercial rent</li>
                                    <li class="buy-rent-select purpose-select @if (request()->
                                        input('purpose') =='commercial-buy') {{ 'active' }} @endif" data-val="commercial-buy" id="comm-buy-select" >Commercial buy</li>
                                </ul>
                                <input type="hidden" name="purpose" value="sale" id="select-purpose-web">
                            </div>
                        </div>-->
                        <div class="col-md-12 m-b-10">
                            <button class="col-md-2 btn @if(request()->input('purpose') == 'sale') search-box-active @endif search-box-btn m-r-10" type="button" >Buy</button>     
                            <button class="@if(request()->input('purpose') == 'rent') search-box-active @endif  col-md-2 btn search-box-btn m-r-10" type="button" >Rent</button>     
                            <button class="col-md-2 btn @if(request()->input('purpose') == 'off_plan') search-box-active @endif  search-box-btn m-r-10" type="button" >Off-Plan</button>     
                        </div>
                        
                        <div class="col-lg-12 col-md-12">
                            <div class="input-group search-text search-box-search-area">
                                <input type="text" class="input-text text-lg"
                                aria-label="Search input with dropdown button" placeholder="Search Neighbourhood, City or Building"
                                id="txtkey" autocomplete="off">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="basic-addon2"><button class="btn btn-success"
                                        type="submit"  id="submit-search" >Search</button></span>
                                    </div>
                                    <div class="location-suggest">
                                        <ul id="location-list">
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-5  m-t-5" id="ad-search">
                            <div class="col-lg-2 col-md-4">
                                <!-- <span class="dropdown-text-dubai" style="top: 10px !important;"> Dubai </span> -->
                            </div>
                            <div class="col-lg-2 col-md-4">
                                <div class="dropdown search-dropdown-main" role="button">
                                    <button class="dropdown-select clr-fff" type="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <span class="dropdown-text" id='proptypelable'> All Property Type </span>
                                </button>
                                <ul class="dropdown-menu prop-type-select" id="prop-type" aria-labelledby="sort-m">
                                    <li >Property Type</li>
                                    @foreach($categoriess as $category)
                                    @php
                                    $p_types = json_decode($category->p_type);
                                    try{
                                        if(!empty($p_types))
                                        $p_types = implode(" ", $p_types);
                                    }catch(Exception $e){

                                    }
                                    @endphp
                                    <li class="prop-type-li  {{$p_types}} {{ $category->id }} @if (request()->
                                        input('property_type') == $category->id) active @endif"
                                        data-val="{{ $category->id }}"
                                        id="{{'proptypeid_'.$category->id}}">{{ $category->name }}
                                    </li>
                                    @endforeach
                                </ul>
                                <input type="hidden" name="property_type" id="prop-type-web" value="@if (request()->
                                input('property_type') !='' ){{request()->input('property_type')}}@endif">
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="row g-5">
                                <div class="col-md-6">
                                    <div class="dropdown search-dropdown-main" role="button">
                                        <button class="dropdown-select clr-fff" type="button" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <span class="dropdown-text" id="minbedlable"> Beds (min) </span>
                                    </button>
                                    <ul class="dropdown-menu" id="min_bed" aria-labelledby="sort-m">
                                        <li class="min_bed_li" data-val="studio" id="min_bed_studio">Studio</li>
                                        <li class="min_bed_li" data-val="1" id="min_bed_1">1 Bedroom</li>
                                        <li class="min_bed_li" data-val="2" id="min_bed_2">2 Bedroom</li>
                                        <li class="min_bed_li" data-val="3" id="min_bed_3">3 Bedroom</li>
                                        <li class="min_bed_li" data-val="4" id="min_bed_4">4 Bedroom</li>
                                        <li class="min_bed_li" data-val="5" id="min_bed_5">5 Bedroom</li>
                                        <li class="min_bed_li" data-val="6" id="min_bed_6">6 Bedroom</li>
                                        <li class="min_bed_li" data-val="7" id="min_bed_7">7 Bedroom</li>
                                    </ul>
                                    <input type="hidden" name="min_bed" id="min_bed_text"
                                    value="@if (request()->input('min_bed') !='' ) {{request()->input('min_bed')}}@endif">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="dropdown search-dropdown-main" role="button">
                                    <button class="dropdown-select clr-fff" type="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <span class="dropdown-text" id="maxbedlable"> Beds (max) </span>
                                </button>
                                <ul class="dropdown-menu" id="max_bed" aria-labelledby="sort-m">
                                    <li class="max_bed_li" data-val="studio" id="max_bed_studio">Studio</li>
                                    <li class="max_bed_li" data-val="1" id="max_bed_1">1 Bedroom</li>
                                    <li class="max_bed_li" data-val="2" id="max_bed_2">2 Bedroom</li>
                                    <li class="max_bed_li" data-val="3" id="max_bed_3">3 Bedroom</li>
                                    <li class="max_bed_li" data-val="4" id="max_bed_4">4 Bedroom</li>
                                    <li class="max_bed_li" data-val="5" id="max_bed_5">5 Bedroom</li>
                                    <li class="max_bed_li" data-val="6" id="max_bed_6">6 Bedroom</li>
                                    <li class="max_bed_li" data-val="7" id="max_bed_7">7 Bedroom</li>
                                </ul>
                                <input type="hidden" name="max_bed" id="max_bed_text"
                                value="@if (request()->input('max_bed') !='' ) {{request()->input('max_bed')}}@endif">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="row g-5">
                        <div class="col-md-6">
                            <div class="dropdown search-dropdown-main" role="button">
                                <button class="dropdown-select clr-fff" type="button" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <span class="dropdown-text" id="minpricelable"> Price (min) </span>
                            </button>
                            <ul class="dropdown-menu" id="min_price" aria-labelledby="sort-m">
                                <li class="min-price-li" data-val="20000" id="min_price_20000">20,000 AED/year</li>
                                <li class="min-price-li" data-val="30000" id="min_price_30000">30,000 AED/year</li>
                                <li class="min-price-li" data-val="40000" id="min_price_40000">40,000 AED/year</li>
                                <li class="min-price-li" data-val="50000" id="min_price_50000">50,000 AED/year</li>
                                <li class="min-price-li" data-val="60000" id="min_price_60000">60,000 AED/year</li>
                                <li class="min-price-li" data-val="70000" id="min_price_70000">70,000 AED/year</li>
                                <li class="min-price-li" data-val="80000" id="min_price_80000">80,000 AED/year</li>
                                <li class="min-price-li" data-val="90000" id="min_price_90000">90,000 AED/year</li>
                                <li class="min-price-li" data-val="100000" id="min_price_100000">100,000 AED/year</li>
                                <li class="min-price-li" data-val="110000" id="min_price_110000">110,000 AED/year</li>
                                <li class="min-price-li" data-val="120000" id="min_price_120000">120,000 AED/year</li>
                                <li class="min-price-li" data-val="130000" id="min_price_130000">130,000 AED/year</li>
                                <li class="min-price-li" data-val="140000" id="min_price_140000">140,000 AED/year</li>
                                <li class="min-price-li" data-val="150000" id="min_price_150000">150,000 AED/year</li>
                                <li class="min-price-li" data-val="160000" id="min_price_160000">160,000 AED/year</li>
                                <li class="min-price-li" data-val="170000" id="min_price_170000">170,000 AED/year</li>
                                <li class="min-price-li" data-val="180000" id="min_price_180000">180,000 AED/year</li>
                                <li class="min-price-li" data-val="190000" id="min_price_190000">190,000 AED/year</li>
                                <li class="min-price-li" data-val="200000" id="min_price_200000">200,000 AED/year</li>
                                <li class="min-price-li" data-val="225000" id="min_price_225000">225,000 AED/year</li>
                                <li class="min-price-li" data-val="250000" id="min_price_250000">250,000 AED/year</li>
                                <li class="min-price-li" data-val="275000" id="min_price_275000">275,000 AED/year</li>
                                <li class="min-price-li" data-val="300000" id="min_price_300000">300,000 AED/year</li>
                                <li class="min-price-li" data-val="350000" id="min_price_350000">350,000 AED/year</li>
                                <li class="min-price-li" data-val="400000" id="min_price_400000">400,000 AED/year</li>
                                <li class="min-price-li" data-val="450000" id="min_price_450000">450,000 AED/year</li>
                                <li class="min-price-li" data-val="500000" id="min_price_500000">500,000 AED/year</li>
                                <li class="min-price-li" data-val="750000" id="min_price_750000">750,000 AED/year</li>
                                <li class="min-price-li" data-val="1000000" id="min_price_1000000">1000,000 AED/year</li>
                                <li class="min-price-li" data-val="1500000" id="min_price_1500000">1500,000 AED/year</li>
                                <li class="min-price-li" data-val="2000000" id="min_price_2000000">2000,000 AED/year</li>
                                <li class="min-price-li" data-val="2500000" id="min_price_2500000">2500,000 AED/year</li>
                                <li class="min-price-li" data-val="3000000" id="min_price_3000000">3000,000 AED/year</li>
                                <li class="min-price-li" data-val="3250000" id="min_price_3250000">3,250,000 AED/year</li>
                                <li class="min-price-li" data-val="3500000" id="min_price_3500000">3,500,000 AED/year</li>
                                <li class="min-price-li" data-val="3750000" id="min_price_3750000">3,750,000 AED/year</li>
                                <li class="min-price-li" data-val="4000000" id="min_price_4000000">4,000,000 AED/year</li>
                                <li class="min-price-li" data-val="4250000" id="min_price_4250000">4,250,000 AED/year</li>
                                <li class="min-price-li" data-val="4500000" id="min_price_4500000">4,500,000 AED/year</li>
                                <li class="min-price-li" data-val="4750000" id="min_price_4750000">4,750,000 AED/year</li>
                                <li class="min-price-li" data-val="5000000" id="min_price_5000000">5,000,000 AED/year</li>
                                <li class="min-price-li" data-val="6000000" id="min_price_6000000">6,000,000 AED/year</li>
                                <li class="min-price-li" data-val="7000000" id="min_price_7000000">7,000,000 AED/year</li>
                                <li class="min-price-li" data-val="8000000" id="min_price_8000000">8,000,000 AED/year</li>
                                <li class="min-price-li" data-val="9000000" id="min_price_9000000">9,000,000 AED/year</li>
                                <li class="min-price-li" data-val="10000000" id="min_price_10000000">10,000,000 AED/year</li>
                                <li class="min-price-li" data-val="25000000" id="min_price_25000000">25,000,000 AED/year</li>
                                <li class="min-price-li" data-val="50000000" id="min_price_50000000">50,000,000 AED/year</li>
                            </ul>
                            <input type="hidden" value="" name="min_price" id="min_price_text"
                            value="@if (request()->input('min_price') !='' ){{request()->input('min_price')}}@endif" >
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="dropdown search-dropdown-main" role="button">
                            <button class="dropdown-select clr-fff " type="button" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <span class="dropdown-text" id="maxpricelable"> Price (max) </span>
                        </button>
                        <ul class="dropdown-menu" id="max_price" aria-labelledby="sort-m">
                            <li class="max-price-li" data-val="20000" id="max_price_20000">20,000 AED/year</li>
                            <li class="max-price-li" data-val="30000" id="max_price_30000">30,000 AED/year</li>
                            <li class="max-price-li" data-val="40000" id="max_price_40000">40,000 AED/year</li>
                            <li class="max-price-li" data-val="50000" id="max_price_50000">50,000 AED/year</li>
                            <li class="max-price-li" data-val="60000" id="max_price_60000">60,000 AED/year</li>
                            <li class="max-price-li" data-val="70000" id="max_price_70000">70,000 AED/year</li>
                            <li class="max-price-li" data-val="80000" id="max_price_80000">80,000 AED/year</li>
                            <li class="max-price-li" data-val="90000" id="min_price_90000">90,000 AED/year</li>
                            <li class="max-price-li" data-val="100000" id="max_price_100000">100,000 AED/year</li>
                            <li class="max-price-li" data-val="110000" id="max_price_110000">110,000 AED/year</li>
                            <li class="max-price-li" data-val="120000" id="max_price_120000">120,000 AED/year</li>
                            <li class="max-price-li" data-val="130000" id="max_price_130000">130,000 AED/year</li>
                            <li class="max-price-li" data-val="140000" id="max_price_140000">140,000 AED/year</li>
                            <li class="max-price-li" data-val="150000" id="max_price_150000">150,000 AED/year</li>
                            <li class="max-price-li" data-val="160000" id="max_price_160000">160,000 AED/year</li>
                            <li class="max-price-li" data-val="170000" id="max_price_170000">170,000 AED/year</li>
                            <li class="max-price-li" data-val="180000" id="max_price_180000">180,000 AED/year</li>
                            <li class="max-price-li" data-val="190000" id="max_price_190000">190,000 AED/year</li>
                            <li class="max-price-li" data-val="200000" id="max_price_200000">200,000 AED/year</li>
                            <li class="max-price-li" data-val="225000" id="max_price_225000">225,000 AED/year</li>
                            <li class="max-price-li" data-val="250000" id="max_price_250000">250,000 AED/year</li>
                            <li class="max-price-li" data-val="275000" id="max_price_275000">275,000 AED/year</li>
                            <li class="max-price-li" data-val="300000" id="max_price_300000">300,000 AED/year</li>
                            <li class="max-price-li" data-val="350000" id="max_price_350000">350,000 AED/year</li>
                            <li class="max-price-li" data-val="400000" id="max_price_400000">400,000 AED/year</li>
                            <li class="max-price-li" data-val="450000" id="max_price_450000">450,000 AED/year</li>
                            <li class="max-price-li" data-val="500000" id="max_price_500000">500,000 AED/year</li>
                            <li class="max-price-li" data-val="750000" id="max_price_750000">750,000 AED/year</li>
                            <li class="max-price-li" data-val="1000000" id="max_price_1000000">1000,000 AED/year</li>
                            <li class="max-price-li" data-val="1500000" id="max_price_1500000">1500,000 AED/year</li>
                            <li class="max-price-li" data-val="2000000" id="max_price_2000000">2000,000 AED/year</li>
                            <li class="max-price-li" data-val="2500000" id="max_price_2500000">2500,000 AED/year</li>
                            <li class="max-price-li" data-val="3000000" id="max_price_3000000">3000,000 AED/year</li>
                            <li class="max-price-li" data-val="3250000" id="max_price_3250000">3,250,000 AED/year</li>
                            <li class="max-price-li" data-val="3500000" id="max_price_3500000">3,500,000 AED/year</li>
                            <li class="max-price-li" data-val="3750000" id="max_price_3750000">3,750,000 AED/year</li>
                            <li class="max-price-li" data-val="4000000" id="max_price_4000000">4,000,000 AED/year</li>
                            <li class="max-price-li" data-val="4250000" id="max_price_4250000">4,250,000 AED/year</li>
                            <li class="max-price-li" data-val="4500000" id="max_price_4500000">4,500,000 AED/year</li>
                            <li class="max-price-li" data-val="4750000" id="max_price_4750000">4,750,000 AED/year</li>
                            <li class="max-price-li" data-val="5000000" id="max_price_5000000">5,000,000 AED/year</li>
                            <li class="max-price-li" data-val="6000000" id="max_price_6000000">6,000,000 AED/year</li>
                            <li class="max-price-li" data-val="7000000" id="max_price_7000000">7,000,000 AED/year</li>
                            <li class="max-price-li" data-val="8000000" id="max_price_8000000">8,000,000 AED/year</li>
                            <li class="max-price-li" data-val="9000000" id="max_price_9000000">9,000,000 AED/year</li>
                            <li class="max-price-li" data-val="10000000" id="max_price_10000000">10,000,000 AED/year</li>
                            <li class="max-price-li" data-val="25000000" id="max_price_25000000">25,000,000 AED/year</li>
                            <li class="max-price-li" data-val="50000000" id="max_price_50000000">50,000,000 AED/year</li>
                        </ul>
                        <input type="hidden" name="max_price" id="max-price-text"
                        value="@if (request()->input('max_price') !='' ) {{request()->input('max_price')}}@endif">
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
</div>


</form>
<a id="reset-search" class="reset-btn-right" style="">Reset</a>

</div>

<!-- <div class="clearfix"></div> -->
<!-- <p>Search our vast information database for comprehensive data on 200+ projects in Dubai.</p> -->
</div>
</div>
<script type="text/javascript">
</script>
<script>
    var dubai_areas=[];
    var dubai_projects = [];
    <?php
    if(isset($master_locations)):
      if(count($master_locations) > 0):
        foreach($master_locations as $location): ?>
            dubai_areas.push("<?php echo $location;?>");
        <?php endforeach;
    endif;
endif;
?>
<?php
if(isset($master_projects)):
  if(count($master_projects) > 0):
    foreach($master_projects as $location): ?>
        dubai_projects.push("<?php echo $location;?>");
    <?php endforeach;
endif;
endif;
?>
jQuery(document).ready(function() {


    @if (request()->input('min_bed') !='' )
    var min_bed = '<?php echo request()->input('min_bed');?>';
    @endif
    // buy_select();
    <?php
    if(isset($_REQUEST['purpose']) && $_REQUEST['purpose']!='' && $_REQUEST['purpose'] == 'commercial-buy') {?>
        commercial_buy_select();
    <?php } else if(  isset($_REQUEST['purpose']) && $_REQUEST['purpose']!='' && $_REQUEST['purpose'] == 'rent') { ?>
        rent_select();
    <?php } else if( isset($_REQUEST['purpose']) && $_REQUEST['purpose']!='' && $_REQUEST['purpose'] == 'commercial-rent') { ?>
        alert("function calling");
        console.log("function calling");
        comm_rent_select();
        console.log("function called");
    <?php } else  { ?>
        buy_select();
    <?php } ?>

    <?php
    if(isset($_REQUEST['property_type']) && $_REQUEST['property_type']!=''){?>

        var id = <?php echo $_REQUEST['property_type']?>;
        var name =  jQuery("#proptypeid_"+id).text();
        jQuery("#proptypelable").text(name)
    <?php }
    if(isset($_REQUEST['min_price']) && $_REQUEST['min_price']!=''){?>
        var minprice = <?php echo $_REQUEST['min_price']?>;
        var minpricename =  jQuery("#min_price_"+minprice).text();
        jQuery("#minpricelable").text(minpricename)
        jQuery("#min_price_"+minprice).addClass('active')
    <?php } if(isset($_REQUEST['max_price']) && $_REQUEST['max_price']!=''){?>
        var maxprice = <?php echo $_REQUEST['max_price']?>;
        var maxpricename =  jQuery("#max_price_"+maxprice).text();
        jQuery("#maxpricelable").text(maxpricename)
        jQuery("#max_price_"+maxprice).addClass('active')
    <?php } if(isset($_REQUEST['min_bed']) && $_REQUEST['min_bed']!=''){?>
        var minbed= "<?php echo $_REQUEST['min_bed']?>";
            // alert("minbed");
            var minbedname =  jQuery("#min_bed_"+minbed).text();
            jQuery("#minbedlable").text(minbedname)
            jQuery("#min_bed_"+minbed).addClass('active')
        <?php   } if(isset($_REQUEST['max_bed']) && $_REQUEST['max_bed']!=''){?>
            var maxbed= "<?php echo $_REQUEST['max_bed']?>";
            var maxbedname =  jQuery("#max_bed_"+maxbed).text();
            jQuery("#maxbedlable").text(maxbedname)
            jQuery("#max_bed_"+maxbed).addClass('active')
        <?php    } if(isset($_REQUEST['min_area']) && $_REQUEST['min_area']!=''){?>
            var minarea= <?php echo $_REQUEST['min_area']?>;
            var minareaname =  jQuery("#min_area_"+minarea).text();
            jQuery("#minarealable").text(minareaname)
            jQuery("#min_area_"+minarea).addClass('active')
        <?php    } if(isset($_REQUEST['max_area']) && $_REQUEST['max_area']!=''){?>
            var maxarea= <?php echo $_REQUEST['max_area']?>;
            var maxareaname =  jQuery("#max_area_"+maxarea).text();
            jQuery("#maxarealable").text(maxareaname)
            jQuery("#max_area_"+maxarea).addClass('active')
        <?php    } if(isset($_REQUEST['amenities']) && $_REQUEST['amenities']!=''){?>
            var ame= <?php echo $_REQUEST['amenities']?>;
            var amename =  jQuery("#amenities_"+ame).text();
            jQuery("#amenitieslable").text(amename)
            jQuery("#amenities_"+ame).addClass('active')
        <?php    } if(isset($_REQUEST['completion_status']) && $_REQUEST['completion_status']!=''){?>
            var ame= '<?php echo $_REQUEST['completion_status']?>';
            var amename =  jQuery("#status_"+ame).text();
            jQuery("#statuslable").text(amename)
            jQuery("#status_"+ame).addClass('active');
        <?php  } if(isset($_REQUEST['furnishings']) && $_REQUEST['furnishings']!=''){?>
            var ame= '<?php echo $_REQUEST['furnishings']?>';
            var amename =  jQuery("#furnishing_"+ame).text();
            jQuery("#furnishinglable").text(amename)
            jQuery("#furnishing_"+ame).addClass('active')
        <?php    } if(isset($_REQUEST['min_bathroom']) && $_REQUEST['min_bathroom']!=''){?>
            var ame= <?php echo $_REQUEST['min_bathroom']?>;
            var amename =  jQuery("#min_bathroom_"+ame).text();
            jQuery("#minbathroomlable").text(amename)
            jQuery("#min_bathroom-"+ame).addClass('active')
        <?php    } if(isset($_REQUEST['max_bathroom']) && $_REQUEST['max_bathroom']!=''){?>
            var ame= <?php echo $_REQUEST['max_bathroom']?>;
            var amename =  jQuery("#max_bathroom_"+ame).text();
            jQuery("#maxbathroomlable").text(amename)
            jQuery("#max_bathroom-"+ame).addClass('active')
        <?php    }
        ?>

    });
jQuery(document).ready(function(){
      /*buy_select();
      @if(request()->input('purpose') == 'buy')
      buy_select();
      @elseif(request()->input('purpose') == 'rent')
      rent_select();
      @elseif(request()->input('purpose') == 'commercial-buy')
      comm_buy_select();
      @elseif(request()->input('purpose') == 'commercial-rent')
      comm_rent_select();
      @endif*/

      @if(!empty(request()->input('min_price')))
      
      min_changed('min_price', 'max_price');

      @endif
      @if(!empty(request()->input('max_price')))
      
      max_changed('min_price', 'max_price');
      @endif


      @if(!empty(request()->input('min_bed')))
      
      min_changed('min_bed', 'max_bed');

      @endif
      @if(!empty(request()->input('max_bed')))
      
      max_changed('min_bed', 'max_bed');
      @endif

      @if(!empty(request()->input('min_area')))
      
      min_changed('min_area', 'max_area');

      @endif
      @if(!empty(request()->input('max_area')))
      
      max_changed('min_area', 'max_area');
      @endif

      


  });

$(document).ready(function() {

    jQuery("#reset-search").on('click', function(e) {
        jQuery("#frmhomesearch")[0].reset();
        jQuery("#buy-select").trigger("click");
        jQuery("#search-area-tags").html('');
        jQuery("#txtkey").val('');
        jQuery("input[name='location[]']").remove();
        jQuery("#search-list").hide();
        jQuery("#proptypelable").html(' Property Type ');
        jQuery("#minpricelable").html('Min. Price');
        jQuery("#maxpricelable").html(' Max. Price ');
        jQuery("#minbedlable").html(' Min. Bed ');
        jQuery("#maxbedlable").html(' Max. Bed ');
        jQuery("#minbathroomlable").html(' Min. Bathroom ');
        jQuery("#maxbathroomlable").html(' Max Bathroom ');
        jQuery("#minarealable").html('  Min. Area ');
        jQuery("#maxarealable").html('  Max Area ');
        jQuery("#amenitieslable").html(' Amenities ');
        jQuery("#statuslable").html(' Completion Status ');
        jQuery("#furnishinglable").html(' All furnishings ');
        // $("#submit-search").trigger('click');
        e.preventDefault();
    });

    /*$("#reset-search").on('click', function() {
        $("#frmhomesearch")[0].reset();
        $("#buy-select").trigger("click");
        $("#search-area-tags").html('');
        $("#txtkey").val('');
        $("input[name='location[]']").remove();
        $("#search-list").hide();
        $("#submit-search").trigger('click');
    });*/



});
</script>

