<div class="item-content-two mb-menu" id="i2">
  <div class="logo-ar">
    <img src="{{ Theme::asset()->url('images/logo-blue.svg') }}">
    {{-- <img src="{{ get_image_url(theme_option('logo')) }}"> --}}
    <button type="button" class="close">×</button>
  </div>
  <ul class="tabs clearfix">
    <li data-idd="buy-select" class=" buy-rent-select-m tab-link @if(request()->input('purpose') == 'sale') current @endif" id="buy-tab" data-tab="tab-rent">Buy</li>
    <li data-idd="rent-select" class=" buy-rent-select-m tab-link  @if(request()->input('purpose') == 'rent') current @endif" id="rent-tab" data-tab="tab-rent">Rent</li>
    <li data-idd="offplan-select" class=" buy-rent-select-m tab-link  @if(request()->input('purpose') == 'offplan') current @endif" id="offplan-tab" data-tab="tab-rent">Offplan</li>

  </ul>

  <div id="tab-buy" class="tab-content">
  </div>
  <div id="tab-rent" class="tab-content current">
    <form action="{{ route('public.properties') }}"  id="frmhomesearch-m" method="get">
      <div id="search-area-tags-m"></div>
      <input type="hidden" name="type" value="properties" id="txttypesearch">
      <div class="input-icon">
        <input id="txtkey-m" type="text" placeholder="Comunity or Tower"><i class="fa fa-map-marker" aria-hidden="true"></i>
        <div class="location-suggest">
          <ul id="location-list-m">
          </ul>
        </div>
      </div>
      <input type="hidden" name="sort" value="price-lh" id="sort-m-val">
      <input type="hidden" name="purpose" value="sale" id="select-purpose-m" value="{{request()->input('purpose')}}">
      <div class="input-space">
       <select id="prop-type-m" name="property_type">
        <option value="">Property Type</option>
        @foreach($categoriess as $category)
        @php
        $p_types = json_decode($category->p_type);
        try{
          if(!empty($p_types))
          $p_types = implode(" ", $p_types);
        }catch(Exception $e){

        }
        @endphp
        <option class="{{$p_types}}" value="{{ $category->id }}" @if (request()->input('property_type') == $category->id) selected @endif>{{ $category->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="input-spaces clearfix">
     <!-- <div class="input-space" id="yearly-select">
      <select  id="rent_cycle-m" name="rent_cycle">
        <option value="">Rent Cycle</option>
        <option value="yearly">Yearly</option>
        <option value="monthly">Monthly</option>
        <option value="weekly">Weekly</option>
        <option value="daily">Daily</option>
      </select>
    </div>  -->
    <div class="col-l">
      <select id="min_price-m" name="min_price" onchange="min_changed('min_price', 'max_price')">
        <option value="">Min. Price</option>
        <option @if(request()->input('min_price') == 20000) selected @endif value="20000">20,000 AED/year</option>
        <option @if(request()->input('min_price') == 30000) selected @endif value="30000">30,000 AED/year</option>
        <option @if(request()->input('min_price') == 40000) selected @endif value="40000">40,000 AED/year</option>
        <option @if(request()->input('min_price') == 50000) selected @endif value="50000">50,000 AED/year</option>
        <option @if(request()->input('min_price') == 60000) selected @endif value="60000">60,000 AED/year</option>
        <option @if(request()->input('min_price') == 70000) selected @endif value="70000">70,000 AED/year</option>
        <option @if(request()->input('min_price') == 80000) selected @endif value="80000">80,000 AED/year</option>
        <option @if(request()->input('min_price') == 90000) selected @endif value="90000">90,000 AED/year</option>
        <option @if(request()->input('min_price') == 100000) selected @endif value="100000">100,000 AED/year</option>
        <option @if(request()->input('min_price') == 110000) selected @endif value="110000">110,000 AED/year</option>
        <option @if(request()->input('min_price') == 120000) selected @endif value="120000">120,000 AED/year</option>
        <option @if(request()->input('min_price') == 130000) selected @endif value="130000">130,000 AED/year</option>
        <option @if(request()->input('min_price') == 140000) selected @endif value="140000">140,000 AED/year</option>
        <option @if(request()->input('min_price') == 150000) selected @endif value="150000">150,000 AED/year</option>
        <option @if(request()->input('min_price') == 160000) selected @endif value="160000">160,000 AED/year</option>
        <option @if(request()->input('min_price') == 170000) selected @endif value="170000">170,000 AED/year</option>
        <option @if(request()->input('min_price') == 180000) selected @endif value="180000">180,000 AED/year</option>
        <option @if(request()->input('min_price') == 190000) selected @endif value="190000">190,000 AED/year</option>
        <option @if(request()->input('min_price') == 200000) selected @endif value="200000">200,000 AED/year</option>
        <option @if(request()->input('min_price') == 225000) selected @endif value="225000">225,000 AED/year</option>
        <option @if(request()->input('min_price') == 250000) selected @endif value="250000">250,000 AED/year</option>
        <option @if(request()->input('min_price') == 275000) selected @endif value="275000">275,000 AED/year</option>
        <option @if(request()->input('min_price') == 300000) selected @endif value="300000">300,000 AED/year</option>
        <option @if(request()->input('min_price') == 350000) selected @endif value="350000">350,000 AED/year</option>
        <option @if(request()->input('min_price') == 400000) selected @endif value="400000">400,000 AED/year</option>
        <option @if(request()->input('min_price') == 450000) selected @endif value="450000">450,000 AED/year</option>
        <option @if(request()->input('min_price') == 500000) selected @endif value="500000">500,000 AED/year</option>
        <option @if(request()->input('min_price') == 750000) selected @endif value="750000">750,000 AED/year</option>
        <option @if(request()->input('min_price') == 1000000) selected @endif value="1000000">1000,000 AED/year</option>
        <option @if(request()->input('min_price') == 1500000) selected @endif value="1500000">1500,000 AED/year</option>
        <option @if(request()->input('min_price') == 2000000) selected @endif value="2000000">2000,000 AED/year</option>
        <option @if(request()->input('min_price') == 2500000) selected @endif value="2500000">2500,000 AED/year</option>
        <option @if(request()->input('min_price') == 3000000) selected @endif value="3000000">3000,000 AED/year</option>
        <option @if(request()->input('min_price') == 3500000) selected @endif value="3500000">3,500,000 AED/year</option>
        <option @if(request()->input('min_price') == 3750000) selected @endif value="3750000">3,750,000 AED/year</option>
        <option @if(request()->input('min_price') == 4000000) selected @endif value="4000000">4,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 4250000) selected @endif value="4250000">4,250,000 AED/year</option>
        <option @if(request()->input('min_price') == 4500000) selected @endif value="4500000">4,500,000 AED/year</option>
        <option @if(request()->input('min_price') == 4750000) selected @endif value="4750000">4,750,000 AED/year</option>
        <option @if(request()->input('min_price') == 5000000) selected @endif value="5000000">5,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 6000000) selected @endif value="6000000">6,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 7000000) selected @endif value="7000000">7,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 8000000) selected @endif value="8000000">8,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 9000000) selected @endif value="9000000">9,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 10000000) selected @endif value="10000000">10,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 25000000) selected @endif value="25000000">25,000,000 AED/year</option>
        <option @if(request()->input('min_price') == 50000000) selected @endif value="50000000">50,000,000 AED/year</option>
      </select>
    </div>
    <div class="col-f">
      <select  id="max_price-m" name="max_price" onchange="max_changed('min_price', 'max_price')">
        <option value="">Max. Price</option>
        <option @if(request()->input('max_price') == 20000) selected @endif value="20000">20,000 AED/year</option>
        <option @if(request()->input('max_price') == 30000) selected @endif value="30000">30,000 AED/year</option>
        <option @if(request()->input('max_price') == 40000) selected @endif value="40000">40,000 AED/year</option>
        <option @if(request()->input('max_price') == 50000) selected @endif value="50000">50,000 AED/year</option>
        <option @if(request()->input('max_price') == 60000) selected @endif value="60000">60,000 AED/year</option>
        <option @if(request()->input('max_price') == 70000) selected @endif value="70000">70,000 AED/year</option>
        <option @if(request()->input('max_price') == 80000) selected @endif value="80000">80,000 AED/year</option>
        <option @if(request()->input('max_price') == 90000) selected @endif value="90000">90,000 AED/year</option>
        <option @if(request()->input('max_price') == 100000) selected @endif value="100000">100,000 AED/year</option>
        <option @if(request()->input('max_price') == 110000) selected @endif value="110000">110,000 AED/year</option>
        <option @if(request()->input('max_price') == 120000) selected @endif value="120000">120,000 AED/year</option>
        <option @if(request()->input('max_price') == 130000) selected @endif value="130000">130,000 AED/year</option>
        <option @if(request()->input('max_price') == 140000) selected @endif value="140000">140,000 AED/year</option>
        <option @if(request()->input('max_price') == 150000) selected @endif value="150000">150,000 AED/year</option>
        <option @if(request()->input('max_price') == 160000) selected @endif value="160000">160,000 AED/year</option>
        <option @if(request()->input('max_price') == 170000) selected @endif value="170000">170,000 AED/year</option>
        <option @if(request()->input('max_price') == 180000) selected @endif value="180000">180,000 AED/year</option>
        <option @if(request()->input('max_price') == 190000) selected @endif value="190000">190,000 AED/year</option>
        <option @if(request()->input('max_price') == 200000) selected @endif value="200000">200,000 AED/year</option>
        <option @if(request()->input('max_price') == 225000) selected @endif value="225000">225,000 AED/year</option>
        <option @if(request()->input('max_price') == 250000) selected @endif value="250000">250,000 AED/year</option>
        <option @if(request()->input('max_price') == 275000) selected @endif value="275000">275,000 AED/year</option>
        <option @if(request()->input('max_price') == 300000) selected @endif value="300000">300,000 AED/year</option>
        <option @if(request()->input('max_price') == 350000) selected @endif value="350000">350,000 AED/year</option>
        <option @if(request()->input('max_price') == 400000) selected @endif value="400000">400,000 AED/year</option>
        <option @if(request()->input('max_price') == 450000) selected @endif value="450000">450,000 AED/year</option>
        <option @if(request()->input('max_price') == 500000) selected @endif value="500000">500,000 AED/year</option>
        <option @if(request()->input('max_price') == 750000) selected @endif value="750000">750,000 AED/year</option>
        <option @if(request()->input('max_price') == 1000000) selected @endif value="1000000">1000,000 AED/year</option>
        <option @if(request()->input('max_price') == 1500000) selected @endif value="1500000">1500,000 AED/year</option>
        <option @if(request()->input('max_price') == 2000000) selected @endif value="2000000">2000,000 AED/year</option>
        <option @if(request()->input('max_price') == 2500000) selected @endif value="2500000">2500,000 AED/year</option>
        <option @if(request()->input('max_price') == 3250000) selected @endif value="3250000">3,250,000 AED/year</option>
        <option @if(request()->input('max_price') == 3500000) selected @endif value="3500000">3,500,000 AED/year</option>
        <option @if(request()->input('max_price') == 3750000) selected @endif value="3750000">3,750,000 AED/year</option>
        <option @if(request()->input('max_price') == 4000000) selected @endif value="4000000">4,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 4250000) selected @endif value="4250000">4,250,000 AED/year</option>
        <option @if(request()->input('max_price') == 4500000) selected @endif value="4500000">4,500,000 AED/year</option>
        <option @if(request()->input('max_price') == 4750000) selected @endif value="4750000">4,750,000 AED/year</option>
        <option @if(request()->input('max_price') == 5000000) selected @endif value="5000000">5,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 6000000) selected @endif value="6000000">6,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 7000000) selected @endif value="7000000">7,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 8000000) selected @endif value="8000000">8,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 9000000) selected @endif value="9000000">9,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 10000000) selected @endif value="10000000">10,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 25000000) selected @endif value="25000000">25,000,000 AED/year</option>
        <option @if(request()->input('max_price') == 50000000) selected @endif value="50000000">50,000,000 AED/year</option>
      </select>
    </div>

  </div>

  <div class="input-spaces clearfix">
   <div class="col-l">
     <select  id="min_bed-m" name="min_bed" onchange="min_changed('min_bed', 'max_bed')">
      <option value="">Min. Bed</option>
      <option @if(request()->input('min_bed') == 'studio' ) selected @endif value="studio">Studio</option>
      <option @if(request()->input('min_bed') == 1 ) selected @endif value="1">1 Bedroom</option>
      <option @if(request()->input('min_bed') == 2 ) selected @endif value="2">2 Bedroom</option>
      <option @if(request()->input('min_bed') == 3 ) selected @endif value="3">3 Bedroom</option>
      <option @if(request()->input('min_bed') == 4 ) selected @endif value="4">4 Bedroom</option>
      <option @if(request()->input('min_bed') == 5 ) selected @endif value="5">5 Bedroom</option>
      <option @if(request()->input('min_bed') == 6 ) selected @endif value="6">6 Bedroom</option>
      <option @if(request()->input('min_bed') == 7 ) selected @endif value="7">7 Bedroom</option>
    </select>
  </div>
  <div class="col-f">

    <select id="max_bed-m" name="max_bed" onchange="max_changed('min_bed', 'max_bed')">
      <option value="">Max. Bed</option>
      <<option @if(request()->input('max_bed') == 'studio' ) selected @endif value="studio">Studio</option>
      <option @if(request()->input('max_bed') == 1 ) selected @endif value="1">1 Bedroom</option>
      <option @if(request()->input('max_bed') == 2 ) selected @endif value="2">2 Bedroom</option>
      <option @if(request()->input('max_bed') == 3 ) selected @endif value="3">3 Bedroom</option>
      <option @if(request()->input('max_bed') == 4 ) selected @endif value="4">4 Bedroom</option>
      <option @if(request()->input('max_bed') == 5 ) selected @endif value="5">5 Bedroom</option>
      <option @if(request()->input('max_bed') == 6 ) selected @endif value="6">6 Bedroom</option>
      <option @if(request()->input('max_bed') == 7 ) selected @endif value="7">7 Bedroom</option>
    </select>
  </div>

</div>
<div class="input-spaces clearfix">
 <div class="col-l">
  <select id="min_area-m" name="min_area" onchange="min_changed('min_area', 'max_area')">
    <option value="">Min. Area</option>
    <option @if(request()->input('min_area') == 500) selected @endif value="500">500 sqft</option>
    <option @if(request()->input('min_area') == 600) selected @endif value="600">600 sqft</option>
    <option @if(request()->input('min_area') == 700) selected @endif value="700">700 sqft</option>
    <option @if(request()->input('min_area') == 800) selected @endif value="800">800 sqft</option>
    <option @if(request()->input('min_area') == 900) selected @endif value="900">900 sqft</option>
    <option @if(request()->input('min_area') == 1100) selected @endif value="1100">1,100 sqft</option>
    <option @if(request()->input('min_area') == 1300) selected @endif value="1300">1,300 sqft</option>
    <option @if(request()->input('min_area') == 1400) selected @endif value="1400">1,400 sqft</option>
    <option @if(request()->input('min_area') == 1500) selected @endif value="1500">1,500 sqft</option>
    <option @if(request()->input('min_area') == 1600) selected @endif value="1600">1,600 sqft</option>
    <option @if(request()->input('min_area') == 1800) selected @endif value="1800">1,800 sqft</option>
    <option @if(request()->input('min_area') == 2000) selected @endif value="2000">2,000 sqft</option>
    <option @if(request()->input('min_area') == 2200) selected @endif value="2200">2,200 sqft</option>
    <option @if(request()->input('min_area') == 2400) selected @endif value="2400">2,400 sqft</option>
    <option @if(request()->input('min_area') == 2600) selected @endif value="2600">2,600 sqft</option>
    <option @if(request()->input('min_area') == 2800) selected @endif value="2800">2,800 sqft</option>
    <option @if(request()->input('min_area') == 3000) selected @endif value="3000">3,000 sqft</option>
    <option @if(request()->input('min_area') == 3200) selected @endif value="3200">3,200 sqft</option>
    <option @if(request()->input('min_area') == 3400) selected @endif value="3400">3,400 sqft</option>
    <option @if(request()->input('min_area') == 3600) selected @endif value="3600">3,600 sqft</option>
    <option @if(request()->input('min_area') == 3800) selected @endif value="3800">3,800 sqft</option>
    <option @if(request()->input('min_area') == 4200) selected @endif value="4200">4,200 sqft</option>
    <option @if(request()->input('min_area') == 4600) selected @endif value="4600">4,600 sqft</option>
    <option @if(request()->input('min_area') == 5000) selected @endif value="5000">5,000 sqft</option>
    <option @if(request()->input('min_area') == 5400) selected @endif value="5400">5,400 sqft</option>
    <option @if(request()->input('min_area') == 5800) selected @endif value="5800">5,800 sqft</option>
    <option @if(request()->input('min_area') == 6200) selected @endif value="6200">6,200 sqft</option>
    <option @if(request()->input('min_area') == 6600) selected @endif value="6600">6,600 sqft</option>
    <option @if(request()->input('min_area') == 7000) selected @endif value="7000">7000 sqft</option>
    <option @if(request()->input('min_area') == 7400) selected @endif value="7400">74,00 sqft</option>
    <option @if(request()->input('min_area') == 7800) selected @endif value="7800">7,800 sqft</option>
    <option @if(request()->input('min_area') == 8200) selected @endif value="8200">82,00 sqft</option>
    <option @if(request()->input('min_area') == 9000) selected @endif value="9000">9,000 sqft</option>
  </select>
</div>
<div class="col-f">
  <select  id="max_area-m" name="max_area" onchange="max_changed('min_area', 'max_area')">
    <option value="">Max. Area</option>
    <option @if(request()->input('max_area') == 500) selected @endif value="500">500 sqft</option>
    <option @if(request()->input('max_area') == 600) selected @endif value="600">600 sqft</option>
    <option @if(request()->input('max_area') == 700) selected @endif value="700">700 sqft</option>
    <option @if(request()->input('max_area') == 800) selected @endif value="800">800 sqft</option>
    <option @if(request()->input('max_area') == 900) selected @endif value="900">900 sqft</option>
    <option @if(request()->input('max_area') == 1100) selected @endif value="1100">1,100 sqft</option>
    <option @if(request()->input('max_area') == 1300) selected @endif value="1300">1,300 sqft</option>
    <option @if(request()->input('max_area') == 1400) selected @endif value="1400">1,400 sqft</option>
    <option @if(request()->input('max_area') == 1500) selected @endif value="1500">1,500 sqft</option>
    <option @if(request()->input('max_area') == 1600) selected @endif value="1600">1,600 sqft</option>
    <option @if(request()->input('max_area') == 1800) selected @endif value="1800">1,800 sqft</option>
    <option @if(request()->input('max_area') == 2000) selected @endif value="2000">2,000 sqft</option>
    <option @if(request()->input('max_area') == 2200) selected @endif value="2200">2,200 sqft</option>
    <option @if(request()->input('max_area') == 2400) selected @endif value="2400">2,400 sqft</option>
    <option @if(request()->input('max_area') == 2600) selected @endif value="2600">2,600 sqft</option>
    <option @if(request()->input('max_area') == 2800) selected @endif value="2800">2,800 sqft</option>
    <option @if(request()->input('max_area') == 3000) selected @endif value="3000">3,000 sqft</option>
    <option @if(request()->input('max_area') == 3200) selected @endif value="3200">3,200 sqft</option>
    <option @if(request()->input('max_area') == 3400) selected @endif value="3400">3,400 sqft</option>
    <option @if(request()->input('max_area') == 3600) selected @endif value="3600">3,600 sqft</option>
    <option @if(request()->input('max_area') == 3800) selected @endif value="3800">3,800 sqft</option>
    <option @if(request()->input('max_area') == 4200) selected @endif value="4200">4,200 sqft</option>
    <option @if(request()->input('max_area') == 4600) selected @endif value="4600">4,600 sqft</option>
    <option @if(request()->input('max_area') == 5000) selected @endif value="5000">5,000 sqft</option>
    <option @if(request()->input('max_area') == 5400) selected @endif value="5400">5,400 sqft</option>
    <option @if(request()->input('max_area') == 5800) selected @endif value="5800">5,800 sqft</option>
    <option @if(request()->input('max_area') == 6200) selected @endif value="6200">6,200 sqft</option>
    <option @if(request()->input('max_area') == 6600) selected @endif value="6600">6,600 sqft</option>
    <option @if(request()->input('max_area') == 7000) selected @endif value="7000">7000 sqft</option>
    <option @if(request()->input('max_area') == 7400) selected @endif value="7400">74,00 sqft</option>
    <option @if(request()->input('max_area') == 7800) selected @endif value="7800">7,800 sqft</option>
    <option @if(request()->input('max_area') == 8200) selected @endif value="8200">82,00 sqft</option>
    <option @if(request()->input('max_area') == 9000) selected @endif value="9000">9,000 sqft</option>
  </select>
</div>

</div>
<div class="input-space">
  <select  id="amenities-m" name="amenities">
    <option value="">Amenities</option>
    @foreach($features as $featureId => $featureName)
    <option value="{{ $featureId }}" @if (request()->input('amenities') == $featureId) selected @endif>{{ $featureName }}</option>
    @endforeach
  </select>
</div>
<script>
  jQuery(document).ready(function(){
    @if( request()->input('purpose') )
    @if(request()->input('purpose') == 'sale')
    buy_select();
    @elseif(request()->input('purpose') == 'commerical-buy')
    commercial_buy_select();
    @elseif(request()->input('purpose') == 'commerical-rent')
    commercial_rent_select()
    @elseif(request()->input('purpose') == 'rent')
    rent_select();
    @else
    buy_select();
    @endif
    @else
    buy_select()
    @endif
  });

</script>
<div class="input-space" id="completion_status-select-m">
  <select class="form-control" id="completion_status-m" name="completion_status">
    <option value="">Completion Status</option>
    <option @if(request()->input('completion_status') == 'Off_plan') selected @endif   value="Off_plan">Off plan</option>
    <option @if(request()->input('completion_status') == 'ready') selected @endif   value="ready">Ready</option>
  </select>
</div>
<!-- <div class="input-space" id="furnishing-select-m">
  <select  id="furnishings-m" name="furnishings">
    <option value="">All furnishings</option>
    <option value="furnished">Furnished</option>
    <option value="unfurnished">Unfurnished</option>
    <option value="partly-furnished">Partly furnished</option>
  </select>
</div> -->
<!-- <div class="input-space">
  <select  id="viewings-m" name="viewings">
    <option value="">All Virtual Viewings</option>
    <option value="360-tours">360 Tours</option>
    <option value="video-tours">Video Tours</option>
    <option value="live-viewings">Live Viewings</option>
  </select>
</div> -->
<div class="input-spacez">
 <input type="text" placeholder="Keywords" name="k" value="@if (request()->input('k') !='' ){{request()->input('k')}}@endif">
</div>
<div class="row">
  <div class="col-4"><button type="button" class="reset-btn reset-search-m" >Reset</button></div>
  <div class="col-8 p-l"><button class="search-btn" type="submit">Search</button></div>
</div>
</form>
</div>
</div>
