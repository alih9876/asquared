<header class="head-main2 hight-auto">

    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}

    <!--cover section end-->
    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}

</header>

<div class="td-main">
    <div class="container-fluid">
        <div class="row pt-2 ">
            <div class="col-sm-12 pt-5 pt-md-0 ">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{Request::server('HTTP_REFERER')}}" class="btn btn-link back-searh">
                        <i class="fa fa-chevron-left" aria-hidden="true"></i>
                        Back to Search
                    </a>
                    <a class="search-toggle d-none d-sm-block" data-toggle="collapse" href="#collapseExample"
                    role="button" aria-expanded="false" aria-controls="collapseExample">
                    Change search
                </a>
            </div>


            <div class="collapse mb-2" id="collapseExample">
                {!! Theme::partial('home-search', ['categoriess' => $categoriess, 'features' => $features,
                'categories' =>
                $categories, 'master_locations' => $master_locations]) !!}

            </div>

            <div class="col-lg-8 col-md-8 pr-md-2 position-relative ">
                <div class="d-n-xs">
                    @foreach ($property->images as $image)
                    <div class="imageGallery1">
                        <a href="{{ get_object_image($image) }}">
                            <img data-src="{{ get_object_image($image) }}" class="old-img lazy"
                            alt="{{ $property->name }}">
                        </a>
                    </div>
                    @php break; @endphp
                    @endforeach
                    <div class="btn-holder">
                        <a href="#!" class="btn btn-white">
                            @if(!empty($property->viewings))
                            <img src="{{ Theme::asset()->url('images/360_ic.svg') }}">View 360 tour
                        </a>
                        @endif
                        @if(count($property->images) > 0)
                        <a href="#!" class="btn btn-white">
                            <img src="{{ Theme::asset()->url('images/camera_ic.svg') }}">Show
                            {{count($property->images)}} Photos
                        </a>
                        @endif
                            <!-- <a href="#!" class="btn btn-white">
                                    <img rc="{{ Theme::asset()->url('images/pin_ic.svg') }}">View on map
                                </a> -->
                            </div>
                        </div>
                        <div class="owl-theme owl-carousel visible-xs" id="ready-carousel">
                            @foreach ($property->images as $image)
                            <div class="item">
                                <a href="{{ get_object_image($image) }}">
                                    <img data-src="{{ get_object_image($image) }}" class="old-img lazy"
                                    alt="{{ $property->name }}"></a>
                                </div>
                                @endforeach
                            </div>
                    <!-- <button class="btn btn-dark btn-sm down-left">
            <img src="{{ Theme::asset()->url('images/360.png') }}" class="img-fluid" alt="">
        </button>
        <button class="btn btn-dark btn-sm down-left left-90">
           Compare
       </button> -->
                    <!-- <button class="btn btn-dark btn-sm down-left left-180">
          <i class=" fa fa-map-marker"></i>
          <a href="#map" style="color: white">Map</a>
      </button> -->
                    <!--  <button class="btn btn-dark btn-sm down-left">
            <img src="{{ Theme::asset()->url('images/360.png') }}" class="img-fluid" alt="">
        </button> -->
    </div>
    <div class="col-lg-4 col-md-4  pl-md-0 imageGallery1 d-n-xs">
        @if(isset($property->images) && array_key_exists(1,$property->images))
        @php $image = $property->images;
        $image = $image[1];
        @endphp
        <a href="{{ get_object_image($image) }}">
            <img data-src="{{ get_object_image($image) }}" class="second-col mt-2 mt-md-0 lazy"
            alt="{{ $property->name }}">
        </a>
        @endif
        @if(isset($property->images) && array_key_exists(2,$property->images))
        @php $image = $property->images;
        $image = $image[2];
        @endphp
        <a href="{{ get_object_image($image) }}"><img data-src="{{ get_object_image($image) }}"
            class="second-col mt-2 lazy" alt="{{ $property->name }}"></a>
            @endif

        </div>
        <div class="imageGallery1" style="display: none">
            @php $i = 0; @endphp
            @foreach ($property->images as $image)
            @php
            if($i <= 2){ $i++; continue; } @endphp <a href="{{ get_object_image($image) }}">
                <img data-src="{{ get_object_image($image) }}" class="second-col mt-2 mt-md-0 lazy"
                alt="{{ $property->name }}">
            </a>
            @endforeach
        </div>

        <!--2nd row start from here-->
        <div class="col-xl-8 col-lg-8 col-md-12 mt-4">
            <div class="property-detail-container">
              <div class="d-flex justify-content-between property-detail-right-list">
                  <h4 class="property-name">{{$property->name}}</h4>
                  <div class="">
                    <a class="propertydetails" href="#payment-plan">
                        <i class="fa fa-credit-card mr-1" aria-hidden="true"></i>
                        Payment Plan
                    </a>
                    <a class="propertydetails" href="#floor-plan" >
                        <i class="fa fa-building-o mr-1" aria-hidden="true"></i>
                        Floor Plan
                    </a>
                    @if(!empty($property->brochures))

                    @foreach($property->brochures as $i=>$pp)
                    @if (filter_var($pp, FILTER_VALIDATE_URL) !== FALSE)
                    <a class="propertydetails" href="{{$pp}}">
                        <i class="fa fa-building-o mr-1" aria-hidden="true"></i> Brochure</a>
                        @else
                        <a class="propertydetails" href="{{asset('storage/'.$pp)}}">
                            <i class="fa fa-building-o mr-1" aria-hidden="true"></i> Brochure </a>
                            @endif
                            @endforeach

                        </a>
                        @endif
                    <!-- <a class="propertydetails" href="#pdf-broucher">
                        <i class="fa fa-file-pdf-o mr-1" aria-hidden="true"></i>
                        PDF Brochure
                    </a> -->
                </div>

            </div>


            <h2 class="property-title">{{$property->title}}</h2>

            <ul class="property-specs">
                <li>
                    <div class="icon_svg">
                        <svg class="property-facts__icon" viewBox="0 0 28 28"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                        d="M9.79995 19C8.09995 19 6.69995 20.4 6.69995 22.1V23.6V24.5V24.9C6.69995 25.1 6.79995 25.2 6.99995 25.2H7.59995C7.79995 25.2 7.89995 25.1 7.89995 24.9V24.5V23.6V22.1C7.89995 21.1 8.69995 20.2 9.79995 20.2C10.8 20.2 11.7 21 11.7 22.1V23.6V24.5V24.9C11.7 25.1 11.8 25.2 12 25.2H12.6C12.8 25.2 12.9 25.1 12.9 24.9V24.5V23.6V22.1C12.9 20.4 11.5 19 9.79995 19Z" />
                        <path
                        d="M23.3 2.80005H14.6C13.9 2.80005 13.4 3.40005 13.4 4.00005V15.2H4.7C4 15.2 3.5 15.8 3.5 16.4V23.5V24.4V24.8C3.5 25 3.6 25.1 3.8 25.1H4.4C4.6 25.1 4.7 25 4.7 24.8V24.4V23.5V16.4H17.1V23.5V24.4V24.8C17.1 25 17.2 25.1 17.4 25.1H18C18.2 25.1 18.3 25 18.3 24.8V24.4V23.5V16.4C18.3 15.7 17.7 15.2 17.1 15.2H14.6V4.00005H23.3V23.5V24.4V24.8C23.3 25 23.4 25.1 23.6 25.1H24.2C24.4 25.1 24.5 25 24.5 24.8V24.4V23.5V4.00005C24.6 3.40005 24 2.80005 23.3 2.80005Z" />
                        <path
                        d="M21.2 10.3H20.9H17.2H16.9C16.7 10.3 16.6 10.4 16.6 10.6V10.9C16.6 10.9 16.6 10.9 16.6 11C16.6 11.1 16.6 11 16.6 11.1V11.4C16.6 11.6 16.7 11.7 16.9 11.7H17.2H20.9H21.2C21.4 11.7 21.5 11.6 21.5 11.4V10.8C21.5 10.4 21.3 10.3 21.2 10.3Z" />
                        <path
                        d="M21.2 6.5H20.9H17.2H16.9C16.7 6.5 16.6 6.6 16.6 6.8V7.1C16.6 7.1 16.6 7.1 16.6 7.2C16.6 7.2 16.6 7.2 16.6 7.3V7.6C16.6 7.8 16.7 7.9 16.9 7.9H17.2H20.9H21.2C21.4 7.9 21.5 7.8 21.5 7.6V6.8C21.5 6.7 21.3 6.5 21.2 6.5Z" />
                    </svg>

                </div>
                <span class="specs-item-name">Property Type:</span>
                <strong>{{$property->category->name}}</strong>
            </li>
            @if($property->number_bedroom>0)
            <li>
                <div class="icon_svg">
                    <svg class="property-facts__icon" viewBox="0 0 25 20"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                    d="M24 13.4C24 12 23.7 10.8 23.1 9.9V8.5C23.1 6.2 22.2 4.1 20.5 2.5C18.9 0.9 16.7 0 14.4 0H9.6C7.3 0 5.1 0.9 3.4 2.5C1.8 4.1 0.8 6.3 0.8 8.5V10C0.3 10.9 0 12.1 0 13.4C0 13.4 0 13.7 0 13.9V18.8C0 19.5 0.5 20 1.1 20H2.1C2.7 20 3.2 19.5 3.2 18.9C3.2 17.9 3.8 17.2 4.6 17.2H19.6C20.4 17.2 21 18 21 18.9C21 19.5 21.5 20 22.1 20H23.1C23.7 20 24.2 19.5 24.2 18.9V14C24 13.8 24 13.4 24 13.4ZM3.4 9.4H20.5C21.6 9.4 22.6 10.9 22.8 12.8H1.2C1.4 10.9 2.3 9.4 3.4 9.4ZM19.9 8.3H12.6V5.7C12.6 5.4 12.8 5.2 13.1 5.2H19.5C19.8 5.2 20 5.4 20 5.7V8.3H19.9ZM11.4 8.3H4.1V5.7C4.1 5.4 4.3 5.2 4.6 5.2H11C11.3 5.2 11.5 5.4 11.5 5.7V8.3H11.4ZM9.6 1.1H14.4C18.6 1.1 21.9 4.4 21.9 8.5V8.7C21.6 8.5 21.3 8.4 21 8.3V5.7C21 4.8 20.3 4.1 19.4 4.1H13C12.6 4.1 12.2 4.2 12 4.5C11.7 4.3 11.4 4.1 11 4.1H4.6C3.7 4.1 3 4.9 3 5.7V8.3C2.7 8.4 2.4 8.5 2.1 8.7V8.5C2 4.5 5.4 1.1 9.6 1.1ZM22.9 18.9H22.1C22.1 17.3 20.9 16 19.5 16H4.5C3.1 16 1.9 17.3 1.9 18.9H1.1V14H22.8V18.9H22.9Z" />
                </svg>
            </div>
            <span class="specs-item-name">Bedrooms:</span>
            <strong>{{$property->number_bedroom}}</strong>
        </li>
        @endif
        <li>
            <div class="icon_svg">

                <svg class="property-facts__icon" viewBox="0 0 22 20"
                xmlns="http://www.w3.org/2000/svg">
                <path
                d="M12.7 12.5H21V13.6H12.7V17.6H11.6V1.6H12.7V12.5ZM3.80005 16.6C4.00005 16.4 4.40005 16.4 4.60005 16.6C4.80005 16.8 4.80005 17.2 4.60005 17.4L2.80005 19.3C2.70005 19.4 2.60005 19.5 2.40005 19.5C2.30005 19.5 2.10005 19.4 2.00005 19.3L0.200049 17.4C4.88311e-05 17.2 4.88311e-05 16.8 0.200049 16.6C0.400049 16.4 0.800049 16.4 1.00005 16.6L1.90005 17.6V2.4L1.00005 3.4C0.800049 3.6 0.400049 3.6 0.200049 3.4C4.88311e-05 3.2 4.88311e-05 2.8 0.200049 2.6L2.00005 0.7C2.10005 0.6 2.20005 0.5 2.40005 0.5C2.50005 0.5 2.70005 0.6 2.80005 0.7L4.60005 2.6C4.80005 2.8 4.80005 3.2 4.60005 3.4C4.40005 3.6 4.00005 3.6 3.80005 3.4L2.90005 2.4V17.6L3.80005 16.6ZM7.70005 0.5H20.9C21.5 0.5 22 1 22 1.6V17.6C22 18.2 21.5 18.7 20.9 18.7H7.70005C7.10005 18.7 6.60005 18.2 6.60005 17.6V1.6C6.60005 1 7.10005 0.5 7.70005 0.5ZM7.70005 1.6V17.6H20.9V1.6H7.70005ZM11.6 1.6H12.7H11.6ZM12.7 17.7H11.6H12.7ZM20.9 12.5V13.6V12.5Z" />
            </svg>

        </div>
        <span class="specs-item-name">Property Size:</span>
        <strong>{{$property->square}}</strong>
    </li>
    @if(!empty($property->per_sqft))
    <li>
        <div class="icon_svg">

            <svg class="property-facts__icon" viewBox="0 0 22 20"
            xmlns="http://www.w3.org/2000/svg">
            <path
            d="M12.7 12.5H21V13.6H12.7V17.6H11.6V1.6H12.7V12.5ZM3.80005 16.6C4.00005 16.4 4.40005 16.4 4.60005 16.6C4.80005 16.8 4.80005 17.2 4.60005 17.4L2.80005 19.3C2.70005 19.4 2.60005 19.5 2.40005 19.5C2.30005 19.5 2.10005 19.4 2.00005 19.3L0.200049 17.4C4.88311e-05 17.2 4.88311e-05 16.8 0.200049 16.6C0.400049 16.4 0.800049 16.4 1.00005 16.6L1.90005 17.6V2.4L1.00005 3.4C0.800049 3.6 0.400049 3.6 0.200049 3.4C4.88311e-05 3.2 4.88311e-05 2.8 0.200049 2.6L2.00005 0.7C2.10005 0.6 2.20005 0.5 2.40005 0.5C2.50005 0.5 2.70005 0.6 2.80005 0.7L4.60005 2.6C4.80005 2.8 4.80005 3.2 4.60005 3.4C4.40005 3.6 4.00005 3.6 3.80005 3.4L2.90005 2.4V17.6L3.80005 16.6ZM7.70005 0.5H20.9C21.5 0.5 22 1 22 1.6V17.6C22 18.2 21.5 18.7 20.9 18.7H7.70005C7.10005 18.7 6.60005 18.2 6.60005 17.6V1.6C6.60005 1 7.10005 0.5 7.70005 0.5ZM7.70005 1.6V17.6H20.9V1.6H7.70005ZM11.6 1.6H12.7H11.6ZM12.7 17.7H11.6H12.7ZM20.9 12.5V13.6V12.5Z" />
        </svg>

    </div>
    <span class="specs-item-name">Price Per Sqft.</span>
    <strong>{{$property->per_sqft}}</strong>
</li>
@endif
@if($property->number_bedroom>0)
<li>
    <div class="icon_svg">

        <svg class="property-facts__icon" viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg">
        <path
        d="M13.4 4.50002H14.1C14.5 4.50002 14.8 4.80002 14.8 5.20002C14.8 5.60002 14.5 5.90002 14.1 5.90002H11.2C10.8 5.90002 10.5 5.60002 10.5 5.20002C10.5 4.80002 10.8 4.50002 11.2 4.50002H12C12 2.30002 13.9 0.400024 16.3 0.400024C18.7 0.400024 20.6 2.20002 20.6 4.50002V11.3H22.8C23.2 11.3 23.5 11.6 23.5 12C23.5 12.4 23.2 12.7 22.8 12.7H22.1V14.7C22.1 17.3 20.3 19.6 17.9 20.4L18.5 22.7C18.6 23.1 18.4 23.4 18 23.5C17.6 23.6 17.2 23.4 17.1 23L16.5 20.8H7.5L6.9 23C6.8 23.4 6.4 23.6 6 23.5C5.6 23.4 5.4 23 5.5 22.7L6.1 20.4C3.6 19.5 1.9 17.3 1.9 14.7V12.7H1.2C0.8 12.7 0.5 12.4 0.5 12C0.5 11.6 0.8 11.3 1.2 11.3H19.2V4.50002C19.2 3.00002 17.9 1.80002 16.3 1.80002C14.7 1.80002 13.4 3.10002 13.4 4.50002ZM3.4 12.7V14.7C3.4 17.3 5.7 19.4 8.4 19.4H15.6C18.4 19.4 20.6 17.3 20.6 14.7V12.7H3.4Z" />
    </svg>

</div>
<span class="specs-item-name">Bathrooms:</span>
<strong>{{$property->number_bedroom}}</strong>
</li>
@endif
<li>
    <div class="icon_svg">
        <svg class="property-facts__icon" viewBox="0 0 24 16"
        xmlns="http://www.w3.org/2000/svg">
        <path
        d="M20 11H23C23.3 11 23.6 11.3 23.6 11.6V15.3C23.6 15.6 23.3 15.9 23 15.9H1.00002C0.700024 15.9 0.400024 15.6 0.400024 15.3V11.6C0.400024 11.3 0.600024 11 1.00002 11H4.00002V8.49999H1.00002C0.700024 8.49999 0.400024 8.19999 0.400024 7.89999V4.19999C0.400024 3.89999 0.700024 3.59999 1.00002 3.59999H8.30002C8.60002 3.59999 8.90002 3.89999 8.90002 4.19999V7.29999H19.3C19.6 7.29999 19.9 7.59999 19.9 7.89999V11H20ZM19.3 12.2H16.2V14.7H22.3V12.2H19.3ZM15.1 12.2H9.00002V14.7H15.1V12.2ZM18.7 11V8.49999H12.6V11H18.7ZM8.30002 11H11.4V8.49999H5.30002V11H8.30002ZM7.70002 14.7V12.2H1.60002V14.7H7.70002ZM7.70002 7.29999V4.79999H1.60002V7.29999H7.70002ZM10.7 1.99999L17.8 0.0999876C18.1 -1.24425e-05 18.5 0.199988 18.6 0.499988L19.6 4.09999C19.7 4.39999 19.5 4.79999 19.2 4.89999L12 6.69999C11.7 6.79999 11.3 6.59999 11.2 6.29999L10.2 2.69999C10.2 2.39999 10.4 2.09999 10.7 1.99999ZM12.3 5.39999L18.2 3.79999L17.6 1.39999L11.7 2.99999L12.3 5.39999Z" />
    </svg>
</div>
<span class="specs-item-name">Completion:</span>
<strong>{!! Theme::partial('completion-status', ['status' =>
    $property->completion_status,
    'purpose' =>
    $property->purpose]) !!}</strong>
</li>

@if(!empty($property->dld_waiver))
<li>
    <div class="icon_svg">

        <svg class="property-facts__icon" viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg">
        <path
        d="M13.4 4.50002H14.1C14.5 4.50002 14.8 4.80002 14.8 5.20002C14.8 5.60002 14.5 5.90002 14.1 5.90002H11.2C10.8 5.90002 10.5 5.60002 10.5 5.20002C10.5 4.80002 10.8 4.50002 11.2 4.50002H12C12 2.30002 13.9 0.400024 16.3 0.400024C18.7 0.400024 20.6 2.20002 20.6 4.50002V11.3H22.8C23.2 11.3 23.5 11.6 23.5 12C23.5 12.4 23.2 12.7 22.8 12.7H22.1V14.7C22.1 17.3 20.3 19.6 17.9 20.4L18.5 22.7C18.6 23.1 18.4 23.4 18 23.5C17.6 23.6 17.2 23.4 17.1 23L16.5 20.8H7.5L6.9 23C6.8 23.4 6.4 23.6 6 23.5C5.6 23.4 5.4 23 5.5 22.7L6.1 20.4C3.6 19.5 1.9 17.3 1.9 14.7V12.7H1.2C0.8 12.7 0.5 12.4 0.5 12C0.5 11.6 0.8 11.3 1.2 11.3H19.2V4.50002C19.2 3.00002 17.9 1.80002 16.3 1.80002C14.7 1.80002 13.4 3.10002 13.4 4.50002ZM3.4 12.7V14.7C3.4 17.3 5.7 19.4 8.4 19.4H15.6C18.4 19.4 20.6 17.3 20.6 14.7V12.7H3.4Z" />
    </svg>

</div>
<span class="specs-item-name">DLD FEE Waiver:</span>
<strong>{{$property->dld_waiver}}</strong>
</li>
@endif
@if(!empty($property->service_fee_waiver))
<li>
    <div class="icon_svg">

        <svg class="property-facts__icon" viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg">
        <path
        d="M13.4 4.50002H14.1C14.5 4.50002 14.8 4.80002 14.8 5.20002C14.8 5.60002 14.5 5.90002 14.1 5.90002H11.2C10.8 5.90002 10.5 5.60002 10.5 5.20002C10.5 4.80002 10.8 4.50002 11.2 4.50002H12C12 2.30002 13.9 0.400024 16.3 0.400024C18.7 0.400024 20.6 2.20002 20.6 4.50002V11.3H22.8C23.2 11.3 23.5 11.6 23.5 12C23.5 12.4 23.2 12.7 22.8 12.7H22.1V14.7C22.1 17.3 20.3 19.6 17.9 20.4L18.5 22.7C18.6 23.1 18.4 23.4 18 23.5C17.6 23.6 17.2 23.4 17.1 23L16.5 20.8H7.5L6.9 23C6.8 23.4 6.4 23.6 6 23.5C5.6 23.4 5.4 23 5.5 22.7L6.1 20.4C3.6 19.5 1.9 17.3 1.9 14.7V12.7H1.2C0.8 12.7 0.5 12.4 0.5 12C0.5 11.6 0.8 11.3 1.2 11.3H19.2V4.50002C19.2 3.00002 17.9 1.80002 16.3 1.80002C14.7 1.80002 13.4 3.10002 13.4 4.50002ZM3.4 12.7V14.7C3.4 17.3 5.7 19.4 8.4 19.4H15.6C18.4 19.4 20.6 17.3 20.6 14.7V12.7H3.4Z" />
    </svg>

</div>
<span class="specs-item-name">Service Fee Waiver</span>
<strong>{{$property->service_fee_waiver}}</strong>
</li>
@endif
</ul>
<div class="row pb-4">
    <div class="col-lg-6 col-md-12 location-box">
        <h4 class="title-h4">Location</h4>
        <div class="d-flex">

            <div class="l-img" style="overflow:hidden;border-radius:70%">
                <iframe height="100px" id="gmap_canvas" class="po-st1" width="100%"
                src="https://maps.google.com/maps?q={{ urlencode($property->location) }}%20&t=&z=13&ie=UTF8&iwloc=&output=embed"
                frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                {{-- <img src="{{ Theme::asset()->url('images/map-img.png') }}"> --}}
                {{-- <a href="#!" class="btn btn-primary btn-sm ">Map</a> --}}
            </div>
            <div class="l-text">
                <span class="mb-3 d-block">{{$property->name}}</span>
                <p>{{$property->location}}</p>
            </div>
        </div>
    </div>

    {{-- {{dd($property->created_at)}} --}}

    <div class="col-lg-6 col-md-12 agent-box">
        <h4 class="title-h4">Agent</h4>
        <div class="d-flex">
            <div class="a-img">
                @if($property->agent->profile_image)
                <img data-src="{{ get_object_image($property->agent->profile_image) }}" alt=""
                class="lazy">
                @else
                <img data-src="{{ Theme::asset()->url('images/tm-profile.png') }}" class="lazy"
                alt="">
                @endif
            </div>

            <div class="a-text">
                <a href="#">{{$property->agent->name}}</a>
                <br>
                <span class="position">{{$property->agent->title}}</span>


                <ul class="property-specs">
                    <li>
                        <div class="icon_svg">
                            <svg class="property-facts__icon" viewBox="0 0 28 28"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                            d="M19.8679 15.8389C19.8679 16.1074 19.8679 16.3758 19.7359 16.9128C19.6038 17.3154 19.6038 17.7181 19.4718 17.8523C19.3397 18.3893 18.6794 18.7919 17.755 19.3289C16.8305 19.8658 16.0381 20 15.1137 20C14.8496 20 14.5855 20 14.3213 20C14.0572 20 13.7931 19.8658 13.529 19.8658C13.2649 19.7315 13.0007 19.7315 12.8687 19.5973C12.7366 19.5973 12.4725 19.4631 12.0763 19.3289C11.6801 19.1946 11.416 19.0604 11.416 19.0604C10.4916 18.7919 9.69919 18.3893 8.90682 17.8523C7.71827 17.047 6.52971 16.1074 5.2091 14.7651C3.88848 13.4228 2.96405 12.2148 2.17168 11.0067C1.7755 10.3356 1.37931 9.39597 0.983125 8.45638C0.983125 8.32215 0.851064 8.18792 0.719002 7.78524C0.586941 7.51678 0.58694 7.24832 0.454879 7.11409C0.454879 6.97987 0.322817 6.71141 0.190756 6.44295C0.190756 6.1745 0.190756 5.90604 0.0586941 5.63758C-0.0733676 5.36913 0.0586941 5.10067 0.0586941 4.83221C0.0586941 3.89262 0.322817 3.08725 0.719002 2.14765C1.24725 1.20805 1.77549 0.671141 2.30374 0.402685C2.56786 0.268456 2.83199 0.134228 3.22817 0.134228C3.62436 0.134228 4.02054 0 4.28467 0C4.41673 0 4.54879 0 4.54879 0C4.68085 0 4.94497 0.402685 5.34116 1.07383C5.47322 1.20805 5.60528 1.47651 5.73734 1.87919C5.86941 2.28188 6.00147 2.55034 6.13353 2.81879C6.26559 3.08725 6.52971 3.3557 6.66178 3.62416C6.66178 3.62416 6.79384 3.75839 6.9259 4.02685C7.05796 4.16107 7.19002 4.42953 7.19002 4.56376C7.19002 4.56376 7.32208 4.69799 7.32208 4.83221C7.32208 4.96644 7.19002 5.2349 6.9259 5.50336C6.52971 5.90604 6.26559 6.1745 6.00147 6.30872C5.73734 6.57718 5.34116 6.84564 5.07704 7.11409C4.81291 7.38255 4.68085 7.65101 4.68085 7.78524C4.68085 7.91946 4.68085 7.91946 4.81291 8.05369C4.81291 8.18792 4.94497 8.32215 4.94497 8.32215C4.94497 8.32215 5.07704 8.45638 5.07704 8.72483C5.2091 8.85906 5.2091 8.99329 5.2091 8.99329C5.86941 10.3356 6.79384 11.4094 7.71827 12.349C8.6427 13.2886 9.69919 14.094 11.0198 14.8993C11.0198 14.8993 11.1519 14.8993 11.2839 15.0336C11.416 15.1678 11.5481 15.1678 11.6801 15.1678C11.6801 15.1678 11.8122 15.302 11.9442 15.302C12.0763 15.302 12.2084 15.4362 12.2084 15.4362C12.3404 15.4362 12.6045 15.302 12.8687 15.0336C13.1328 14.7651 13.3969 14.4966 13.661 14.094C13.9252 13.8255 14.1893 13.4228 14.4534 13.1544C14.7175 12.8859 14.9817 12.7517 15.1137 12.7517C15.2458 12.7517 15.3778 12.7517 15.5099 12.8859C15.642 12.8859 15.774 13.0201 16.0382 13.1544C16.1702 13.2886 16.3023 13.4228 16.4343 13.4228C16.6985 13.557 16.9626 13.6913 17.2267 13.8255C17.4908 13.9597 17.755 14.094 18.1511 14.3624C18.4153 14.4966 18.6794 14.6309 18.9435 14.7651C19.6038 15.0336 20 15.302 20 15.5705C19.8679 15.7047 19.8679 15.7047 19.8679 15.8389Z" />
                        </svg>

                    </div>
                    <span class="specs-item-name">{{$property->agent->phone}}</span>

                </li>
                <br>
                <li>
                    <div class="icon_svg">
                        <svg class="property-facts__icon" viewBox="0 0 28 28"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                        d="M19.434 13.2727C19.0566 13.7273 18.3962 14 17.7358 14H2.16981C1.50943 14 0.943396 13.7273 0.471698 13.2727L6.88679 7.09091L8.67925 8.81818C9.33962 9.45455 10.4717 9.45455 11.2264 8.81818L13.0189 7.09091L19.434 13.2727ZM20 12L13.9623 6.18182L19.5283 0.818181C19.8113 1.18182 20 1.63636 20 2.18182V11.8182C20 11.9091 20 11.9091 20 12ZM0 12C0 11.9091 0 11.9091 0 11.8182V2.18182C0 1.72727 0.188679 1.18182 0.471698 0.818181L6.03774 6.18182C5.9434 6.18182 0 12 0 12ZM18.3962 0.090909L10.283 7.90909C10.0943 8.09091 9.81132 8.09091 9.62264 7.90909L1.60377 0.090909C1.79245 -8.80523e-08 1.98113 0 2.26415 0H17.8302C18.0189 0 18.2075 0.090909 18.3962 0.090909Z" />
                    </svg>

                </div>
                <span class="specs-item-name">{{$property->agent->email}}</span>

            </li>

        </ul>

    </div>
</div>
</div>
</div>
<div class="row">
    <div class="col-md-12">
        <!-- <div class="calculate-box"> -->
                                <!-- <a href="#!" class="info-popup">
                <span class="icon_svg time-disclaimer">
                    <svg class="time-disclaimer-icon" viewBox="0 0 19 19"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                    d="M9.50003 1.35718C5.02146 1.35718 1.35718 5.02146 1.35718 9.50003C1.35718 13.9786 5.02146 17.6429 9.50003 17.6429C13.9786 17.6429 17.6429 13.9786 17.6429 9.50003C17.6429 5.02146 13.9786 1.35718 9.50003 1.35718ZM11.2643 13.9786C10.8572 14.1143 10.45 14.25 10.3143 14.3857C10.0429 14.5215 9.77146 14.5215 9.50003 14.5215C8.95718 14.5215 8.55003 14.3857 8.27861 14.1143C7.87146 13.8429 7.73575 13.5715 7.73575 13.1643C7.73575 13.0286 7.73575 12.8929 7.73575 12.7572C7.73575 12.6215 7.73575 12.4857 7.87146 12.2143L8.41432 10.3143C8.41432 10.1786 8.55003 9.90718 8.55003 9.77146C8.55003 9.63575 8.55003 9.50003 8.55003 9.36432C8.55003 9.09289 8.55003 8.95718 8.41432 8.82146C8.27861 8.82146 8.14289 8.82146 7.87146 8.82146C7.73575 8.82146 7.60003 8.82146 7.46432 8.82146C7.32861 8.82146 7.19289 8.95718 7.05718 8.95718L7.19289 8.41432C7.46432 8.27861 7.87146 8.14289 8.14289 8.00718C8.41432 7.87146 8.68575 7.87146 9.09289 7.87146C9.63575 7.87146 10.0429 8.00718 10.3143 8.27861C10.5857 8.55003 10.7215 8.82146 10.7215 9.22861C10.7215 9.36432 10.7215 9.50003 10.7215 9.63575C10.7215 9.90718 10.7215 10.0429 10.5857 10.1786L10.0429 12.0786C10.0429 12.2143 9.90718 12.35 9.90718 12.6215C9.90718 12.7572 9.90718 12.8929 9.90718 13.0286C9.90718 13.3 9.90718 13.4357 10.0429 13.5715C10.0429 13.5715 10.3143 13.5715 10.5857 13.5715C10.7215 13.5715 10.8572 13.5715 10.9929 13.5715C11.1286 13.5715 11.2643 13.4357 11.4 13.4357L11.2643 13.9786ZM11.1286 6.51432C10.8572 6.65003 10.5857 6.78575 10.1786 6.78575C9.90718 6.78575 9.63575 6.65003 9.36432 6.51432C9.09289 6.24289 8.95718 5.97146 8.95718 5.70003C8.95718 5.42861 9.09289 5.15718 9.36432 4.88575C9.63575 4.61432 9.90718 4.47861 10.3143 4.47861C10.7215 4.47861 10.9929 4.61432 11.1286 4.88575C11.4 5.15718 11.5357 5.42861 11.5357 5.70003C11.5357 5.97146 11.4 6.24289 11.1286 6.51432Z" />
                </svg>
            </span> -->
                                <!-- <div class="tooltip2 tooltip2--bottom">
                <div class="tooltip2__content tooltip2__content--style2 travel-time-tooltip">
                Travel time calculations provided by MapBox</div>
            </div> -->
            <!-- </a> -->
                                <!-- <span class="car-icon">
            <img src="{{ Theme::asset()->url('images/iconcar.png') }}">
        </span> -->
                                <!-- <div class="calculate--text">
            <h4>Calculate Travel Times</h4>
            <p>Find out how long your daily travel will take from this property. Maximum 3
                travel
            times.</p>
        </div>
        <div class="search-input">
            <div class="form-group">
                <img src="{{ Theme::asset()->url('images/search-icon.png') }}">
                <input type="text" placeholder="Building, School, Metro station...">
            </div>
        </div> -->

        <!-- </div> -->
    </div>
</div>

<hr>
{{-- {{dd($property->features)}} --}}


<div class="row">
    <div class="col-md-12">
        <h4 class="title-h4">Description</h4>
        <div id="less-text" class="readmore" id="readmorediv">

            {!! $property->content !!}


        </div>
        @if(strlen($property->content) > 250)
        <div id="read-more-div" class="read-more" id="readlessdiv">
            {!! $property->content !!}
        </div>
        @endif
        <br>
        @if(strlen($property->content) > 250)
        <a class="btn btn-readmore btn-default readmore-btn" style="cursor: pointer"><img
            src="{{ Theme::asset()->url('images/down.png') }}" class="img-fluid" alt="">
            <span id="readmoretext"> Read more </span></a>
            @endif
            {{-- <a href="#!" class="btn btn-readmore btn-default btn-link back-searh read-less-link read-m-link"><img
                src="{{ Theme::asset()->url('images/down.png') }}" class="img-fluid" alt=""> Read
            more</a> --}}



            {{-- <div id="less-text" class="readmore">
                {!! $property->content !!}
                <span class="readmore-link greem-text"></span>
            </div>
            <div id="read-more-div" class="read-more">
                {!! $property->content !!}
                <br>
                <a href="#!" class="btn btn-link back-searh read-less-link read-m-link">
                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                    Read Less
                </a> --}}
            </div>
        </div>

        <hr>
        @if($property->installments > 0)
        <div id="payment-plan" class="align-items-center d-flex justify-content-between mb-2">
            <div class="row" style="width: 100%;">
                <div class="col-md-6">
                   <h4 class="title-h4 mb-0">Payment Plan <small>{{$property->installments}} installments</small></h4>
               </div>
               <div class="col-md-6 pull-right" align="right">
                @if(!empty($property->payment_plans))
                Download :
                @foreach($property->payment_plans as $i=>$pp)
                @if (filter_var($pp, FILTER_VALIDATE_URL) !== FALSE)
                <a href="{{$pp}}">Plan {{($i+1)}}</a>
                @else
                <a href="{{asset('storage/'.$pp)}}">Plan {{($i+1)}}</a>
                @endif
                @endforeach
                @endif
            </div>
        </div>

            <!-- <button class="green-btn3 m-b d-inline-block mt-2 float-right  laptopview">
                Download All
            </button> -->
        </div>
        <div class="row">
            <?php 
            $property->installments = $property->installments+1;
                        // echo $property->installment_details;
            $ind = explode("\n", $property->installment_details);
            if(count($ind)==1)
                $ind = explode(",", $property->installment_details);
            $mstns = explode("\n", $property->milestones);
            if(count($mstns)==1)
                $mstns = explode(",", $property->milestones);
            $mstns_due = explode("\n", $property->milestones_due);
            if(count($mstns_due)==1)
                $mstns_due = explode(",", $property->milestones_due);
            $mstp = explode("\n", $property->milestone_payments);
            if(count($mstp)==1)
                $mstp = explode(",", $property->milestone_payments);
            if(count($ind) > 0 ){
                if(count($ind) != $property->installments){
                    for ($i=0; $i < $property->installments; $i++) { 
                        if(!array_key_exists($i, $ind)){
                            $ind[$i] = '';
                        }
                    }
                }
            }else{
                for ($i=0; $i < $property->installments; $i++) { 
                    if(!array_key_exists($i, $ind)){
                        $ind[$i] = '';
                    }
                }
            }

                        //Milestone
            if(count($mstns) > 0 ){
                if(count($mstns) != $property->installments){
                    for ($i=0; $i < $property->installments; $i++) { 
                        if(!array_key_exists($i, $mstns)){
                            $mstns[$i] = '';
                        }
                    }
                }
            }else{
                for ($i=0; $i < $property->installments; $i++) { 
                    if(!array_key_exists($i, $mstns)){
                        $mstns[$i] = '';
                    }
                }
            }


                        //Milestone Payments
            if(count($mstp) > 0 ){
                if(count($mstp) != $property->installments){
                    for ($i=0; $i < $property->installments; $i++) { 
                        if(!array_key_exists($i, $mstp)){
                            $mstp[$i] = '';
                        }
                    }
                }
            }else{
                for ($i=0; $i < $property->installments; $i++) { 
                    if(!array_key_exists($i, $mstp)){
                        $mstp[$i] = '';
                    }
                }
            }

                        //Milestone Payments Due On
            if(count($mstns_due) > 0 ){
                if(count($mstns_due) != $property->installments){
                    for ($i=0; $i < $property->installments; $i++) { 
                        if(!array_key_exists($i, $mstns_due)){
                            $mstns_due[$i] = '';
                        }
                    }
                }
            }else{
                for ($i=0; $i < $property->installments; $i++) { 
                    if(!array_key_exists($i, $mstns_due)){
                        $mstns_due[$i] = '';
                    }
                }
            }

            ?>
            @for($i=0; $i<$property->installments; $i++)
                <div class="col-12 mt-3 col-md-4 pr-0">
                    <span class="percent">
                        {{$mstp[$i]}}
                    </span>
                    <span class="instalments">
                        <!-- 1<span class="st">st</span> Instalment -->
                        {{$ind[$i]}} {{$mstns[$i]}}
                        <span class="purchase-date">{{$mstns_due[$i]}}</span>
                    </span>

                </div>
                @endfor
            <!-- <div class="col-12 mt-3 col-md-4 pr-0">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    2<span class="st">nd</span> Instalment
                    <span class="purchase-date">2 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    3<span class="st">Rd</span> Instalment
                    <span class="purchase-date">7 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    4<span class="st">th</span> Instalment
                    <span class="purchase-date">12 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    5<span class="st">th</span> Instalment
                    <span class="purchase-date">17 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    6<span class="st">th</span> Instalment
                    <span class="purchase-date">22 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    7<span class="st">th</span> Instalment
                    <span class="purchase-date">25 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    8<span class="st">th</span> Instalment
                    <span class="purchase-date">26 Months from Purchase</span>
                </span>

            </div>
            <div class="col-12 mt-3 col-md-4 pr-0 mt-4">
                <span class="percent">
                    5%
                </span>
                <span class="instalments">
                    9<span class="st">th</span> Instalment
                    <span class="purchase-date">33 Months from Purchase</span>
                </span>
            </div> -->
        </div>
        @endif
        @if(!empty($property->floor_plans))
        
        <hr>
        <h2 class="overbiw mt-4 pt-md-3 mt-md-5 mb-4 pb-md-2" id="floor-plan">Floor Plan</h2>
        <!-- <button class="btn btn-gray rounded">1BHK</button>
        <button class="btn btn-gray rounded">2BHK</button>
        <button class="btn btn-gray rounded">3BHK</button>
        <button class="btn btn-gray rounded">4BHK</button> -->
        
        
        


        @foreach($property->floor_plans as $i=>$pp)
        @if (filter_var($pp, FILTER_VALIDATE_URL) !== FALSE)
        <div class="row">
            <div class="col-md-12"><iframe src ="{{$pp}}" style="width:100% !important;height:600px !important;"></iframe>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-md-12"><iframe src ="{{ asset('storage/'.$pp)}}" style="width:100% !important;height:600px !important;"></iframe>
            </div>
        </div>  
        @endif
        @endforeach
        



        <!-- <button class="green-btn3 m-b float-right p-t laptopview">
            <img src="{{ Theme::asset()->url('images/pd-download.png') }}" class="img-fluid d-inline-block"
            alt="">
        Download All</button> -->



       <!--  <div class="col-10 col-md-10 m-auto pt-5 text-center">
            <img src="{{ Theme::asset()->url('images/pad-map.png') }}" class="img-fluid" alt="">
        </div> -->
        <br>
        @endif
        <div class="row mt-3">
            <div class="col-md-12 amenities">
                <h4 class="title-h4">Amenities</h4>
                <ul>
                    @if ($property->features)
                    @foreach ($property->features as $feature )
                    <li>
                        @if(!empty($feature->icon))
                        <img data-src="{{ Theme::asset()->url('images/'.str_replace("\"","", $feature->icon)) }}"
                        class="img-fluid lazy" alt="">
                        @else
                        <img data-src="{{ Theme::asset()->url('images/Frameunfurnished.png') }}"
                        class="img-fluid lazy" alt="">
                        @endif
                        {{$feature->name}}
                    </li>

                    @endforeach

                    @endif

                </ul>
            </div>
        </div>


    </div>

    <div class="w-100 mb-4 d-none">
        <span class="para2">
            <span class="location-sp">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                {{$property->name}}
            </span>
            <span class="price">{{$property->title}}</span>
        </span>

    </div>
    <div class="col-md-12 mt-4 mb-4 sqft-etc d-none">
        <ul class="specs clearfix">

            <li>
                <img src="{{ Theme::asset()->url('images/hut.png') }}">
                {!! Theme::partial('completion-status', ['status' => $property->completion_status, 'purpose'
                =>
                $property->purpose]) !!}
            </li>
            <li class="img-list float-right text-right">
                @if($property->agent)
                @if($property->agent->email)
                <a href="mailto:{{$property->agent->email}}">
                    <img
                    src="{{ Theme::asset()->url('images/pol-msg.png') }}" class="img1" alt=""></a>
                    <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}&title={{ $property->name }}">
                        <img src="{{ Theme::asset()->url('images/pold-forward.png') }}" class="img1" alt="">
                    </a>
                    @endif
                    @if($property->agent->phone)
                    <a href="tel:{{$property->agent->phone}}">
                        <img
                        src="{{ Theme::asset()->url('images/pold-phone.png') }}" class="img1" alt=""> </a>
                        @php
                        $text_msg = "Hello,\n I would like to get more information about this property you posted on
                        ".URL::to('/')."\n Reference: ".$property->Property_Ref_No.", \n,
                        Type:".$property->category->name.", \nPrice: ".$property->price." AED, \nLocation:
                        ".$property->location.", \n\nLink: ".$property->url;
                        @endphp
                        <a target="_blank"
                        href="https://api.whatsapp.com/send?phone=971{{$property->agent->phone}}&text={{$text_msg}}"><img
                        src="{{ Theme::asset()->url('images/prt-whatsapp.png') }}" class="img1" alt=""></a>
                        @endif
                        @endif
                    </li>
                </ul>

            </div>
            <div class=" d-none">
                <div class=" mb-3 w-100 img-thumbnail p-3 mt-4 text-center">
                    <span class="price">
                        {{ format_price($property->price, $property->currency) }}
                    </span>
                </div>
            </div>
            <div class="col-md-12">

                <div class="row d-none" id="map">
                    <div class="col-lg-6 iner-box2">
                        <h2 class="overbiw mt-5 pt-md-2 mb-4">Location</h2>
                        <iframe height="176px" id="gmap_canvas" class="po-st1" width="100%"
                        src="https://maps.google.com/maps?q={{ urlencode($property->location) }}%20&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        frameborder="0" scrolling="no" marginheight="0" marginwidth="0">

                    </iframe>
                </div>
                <div class=" col-lg-6 iner-box2">
                    <h2 class="overbiw mt-5 pt-md-2 mb-4">Agent Detail</h2>

                    <div class="row">
                        <div class="col-md-12 col-lg-6 pt-md-1 pold-man">
                            @if($property->agent->profile_image)
                            <img data-src="{{ get_object_image($property->agent->profile_image) }}"
                            class="img-fluid img-thumbnail lazy" alt="">
                            @else
                            <img data-src="{{ Theme::asset()->url('images/tm-profile.png') }}"
                            class="img-fluid img-thumbnail lazy" alt="">
                            @endif
                        </div>
                        <div class="col-md-12 col-lg-6 pl-md-0 pold-man text-left">
                            <h4>{{$property->agent->name}}</h4>
                            <span class="position">{{$property->agent->title}}</span>
                            <ul class="address-lists1">
                                <li class="phone"> <a
                                    href="tel:{{$property->agent->phone}}">{{$property->agent->phone}}</a>
                                </li>
                                <li class="message"> <a
                                    href="mailto:{{$property->agent->email}}">{{$property->agent->email}}</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-12 pold-cen">
                            <a href="{{$property->agent->facebook}}">
                                <img src="{{ Theme::asset()->url('images/tm-facebook.png') }}"
                                class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            <a href="{{$property->agent->instagram}}">
                                <img src="{{ Theme::asset()->url('images/tm-instaram.png') }}"
                                class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            <a href="{{$property->agent->linkedin}}">
                                <img src="{{ Theme::asset()->url('images/tm-in.png') }}"
                                class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>
                            <a href="{{$property->agent->twitter}}">
                                <img src="{{ Theme::asset()->url('images/tm-twiter.webp') }}"
                                class="rounded-circle img-thumbnail" width="30px" alt="">
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-12 ">
        <div class="value-contact ml-0">
            <h4 class=" float-left mr-2 mt-1">@if($property->price == -3250 ) Ask for Price @else {{ format_price($property->price, $property->currency) }}@endif </h4>
            <img alt="" title="" src="http://127.0.0.1:8000/themes/flex-home/images/logo-blue.svg" class="img-responsive property-user">

                <!-- <p>Estimated Mortgage<span><img src="{{ Theme::asset()->url('images/calc.png') }}">4,168
                AED/month</span></p> -->
                <div class="row g-8 w-100 social-media-btn">
                    @if($property->agent->phone)
                    <div class="col-md-6 mb-2">
                        <a href="tel:{{$property->agent->phone}}" class="btn btn-primary btn-xl btn-block"><img
                            src="{{ Theme::asset()->url('images/call-white.png') }}">Call 
                        </a>
                    </div>
                    @endif
                    <div class="col-md-6 mb-2">
                        <a href="mailto:{{$property->agent->email}}" class="btn btn-success btn-xl btn-block"><img
                            src="{{ Theme::asset()->url('images/mail-white.png') }}">Email 
                        </a>
                    </div>
                    @if($property->agent->phone)
                    <div class="col-md-6 mb-2 sm-mb-0">

                        @php
                        $text_msg = "Hello,\n I would like to get more information about this property you posted on
                        ".URL::to('/')."\n Reference: ".$property->Property_Ref_No.", \n,
                        Type:".$property->category->name.", \nPrice: ".$property->price." AED, \nLocation:
                        ".$property->location.", \n\nLink: ".$property->url;
                        @endphp
                        <a target="_blank" style="padding: 16px 8px;" href="https://api.whatsapp.com/send?phone=971{{$property->agent->phone}}&text={{$text_msg}}"
                            class="btn btn-info btn-xl btn-block">
                            <img
                            src="{{ Theme::asset()->url('images/prt-whatsapp.png') }}"> Whatsapp 
                        </a>
                    </div>
                    @endif
                    <div class="col-md-6 mb-2 sm-mb-0">
                        <a href="#!" class="btn btn-warning btn-xl btn-block" style="padding: 16px 8px;">
                            <img
                            src="{{ Theme::asset()->url('images/offer.svg') }}" width="20px"
                            data-id="{{$property->id}}" data-toggle="modal"
                            onclick="fetchPropDetail({{$property->id}});" data-target="#exampleModa2"> Book Viewing 
                        </a>
                    </div>
                </div>
                <hr>
                <!-- <div class="row">
                                        <div class="col-md-12 text-center">
                                            <a id="mark-fav" data-val="{{$property->id}}" class="btn btn-default">
                                                <img src="{{ Theme::asset()->url('images/heart.png') }}">
                                                <span id="savetext">
                                                    @if(!$property->favourite)
                                                    Save to Shortlist
                                                    @else
                                                    Saved
                                                    @endif
                                                </span>
                                            </a>
                                        </div>
                                    </div> -->
                                </div>
                                <div class="property-detail-register">
                                    <div class="position-relative  laptopview ">
                                        <div class="rounded">
                                            <h3>Register your interest</h3>
                                            <p>
                                                Fill in your details below to recieve more information on this development
                                            </p>


                                            <div class="d-inline-block form-div">
                                                {!! Theme::partial('consult-form', ['type' => 'property', 'data' => $property]) !!}

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <h2 class="overbiw mt-5 pt-md-2 mb-4"> Video / 360o virtual tour</h2>
                                @if (filter_var($property->video, FILTER_VALIDATE_URL) !== FALSE)
                                <div class="m-auto">
                                    <!-- <img src="{{ Theme::asset()->url('images/pd-laptop.webp') }}" class="img-fluid" alt=""> -->
                                    <iframe src="{{str_replace('watch?v=', 'embed/', $property->video)}}"></iframe>
                                </div>
                                @endif
                                <div class="row justify-content-center">
                                    <div class="col-md-12">
                                        {{-- Morgage calculator --}}

                                        @if($property->purpose == 'Rent' || $property->purpose == 'rent' || $property->purpose ==
                                        'commerical-rent')
                                        <div class="own-property">
                                            <h5>Own this propery from just</h5>
                                            <h2>{{format_price($property->price/12)}} <span>/month</span></h2>
                                            <!-- <span class="fix-rate">Fixed rates from 2.21 %</span> -->
                                            <!-- <a href="#!" class="btn btn-default btn-xl">Get pre-approved</a> -->
                                            <span class="partner-text">In partnership with</span>
                                            <img src="{{ Theme::asset()->url('images/logo-blue.svg') }}" width="100">
                                        </div>
                                        @endif

                                    </div>
                                </div>

                                {{-- <div class="w-100 img-thumbnail p-3 mt-4 text-center">
                                    <span class="price">
                                        {{ format_price($property->price, $property->currency) }}
                                    </span> --}}
            <!-- <div class="btn-group mt-2" role="group" aria-label="Basic example">
              <button type="button" class="btn  bl text-white rounded mr-1">
                Send an Offer
              </button>
              <button type="button" class="btn  gr text-white rounded ml-1">Book a Viewing</button>

          </div> -->
      {{-- </div>
  </div> --}}


</div>

</div>


</div>
<section class="similar-property">
    <div class="td-main">
        <div class="container-fluid">
            <h4 class="title-h4">More available in the same area</h4>
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="row">

                        @if($related_properties->count() > 0)
                        <div class="col-md-12">
                            <div class="row sim-prop d-n-xs g-5">
                                @foreach($related_properties as $aprop)
                                <div class="col-md-6 col-lg-3  mb-3">
                                    <div class="owl-item active">
                                        <div class="item">
                                            <div class="prop-items">
                                                <a href="{{$aprop->url}}">
                                                    <div class="img-holder">
                                                        <img data-src="{{ get_object_image($aprop->image) }}"
                                                        class="lazy">
                                                    </div>
                                                    <div class="prop-desc">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <h6>{{substr($aprop->name,0,25).'...'}}</h6>
                                                                <h3>{{ format_price($aprop->price, $aprop->currency) }}
                                                                </h3>
                                                                <p> {{$aprop->location}}</p>
                                                            </div>
                                                        </div>
                                                        <ul class="spec-items clearfix">
                                                            <li>
                                                                <img src="{{ Theme::asset()->url('images/bedrooms.png') }}"
                                                                width="18">
                                                                {{$aprop->number_bedroom}}
                                                            </li>
                                                            <li>
                                                                <img src="{{ Theme::asset()->url('images/bathrooms.png') }}"
                                                                width="18">
                                                                {{$aprop->number_bedroom}}
                                                            </li>
                                                            <!-- <li>
                    <img src="{{ Theme::asset()->url('images/hut.png') }}">
                    {!! Theme::partial('completion-status', ['status'=>$aprop->completion_status,'purpose'=>$aprop->purpose]) !!}
                </li> -->
                <li>
                    <img src="{{ Theme::asset()->url('images/property-size.png') }}"
                    width="18">
                    {{$aprop->square}} Sqft
                </li>
            </ul>
        </div>
    </a>
</div>
</div>
</div>
</div>
@endforeach
</div>
<div id="mob-similar" class="visible-xs owl-carousel owl-theme">
    @foreach($related_properties as $aprop)
    <div class="item">
        <div class="prop-items">
            <a href="{{$aprop->url}}">
                <div class="img-holder">
                    <!-- <img src="{{ Theme::asset()->url('images/p1.png') }}"> -->
                    <img data-src="{{ get_object_image($aprop->image) }}"
                    class="img-fluid lazy">
                </div>
                <div class="prop-desc">
                    <div class="row">
                        <div class="col-md-12">
                            <h6>{{substr($aprop->name,0,25).'...'}}</h6>
                            <h3>{{ format_price($aprop->price, $aprop->currency) }}</h3>
                            <p> {{$aprop->location}}</p>
                        </div>
                    </div>
                    <ul class="spec-items clearfix">
                        <li>
                            <img src="{{ Theme::asset()->url('images/bedrooms.png') }}"
                            width="18">
                            {{$aprop->number_bedroom}}
                        </li>
                        <li>
                            <img src="{{ Theme::asset()->url('images/bathrooms.png') }}"
                            width="18">
                            {{$aprop->number_bedroom}}
                        </li>
                                                    <!-- <li>
                    <img src="{{ Theme::asset()->url('images/hut.png') }}">
                    {!! Theme::partial('completion-status', ['status'=>$aprop->completion_status,'purpose'=>$aprop->purpose]) !!}
                </li> -->
                <li>
                    <img src="{{ Theme::asset()->url('images/property-size.png') }}"
                    width="18">
                    {{$aprop->square}} Sqft
                </li>
            </ul>
        </div>
    </a>
</div>
</div>
@endforeach
</div>
</div>
@endif
</div>
</div>

</div>
</div>
</div>
</section>
<div class="w-100 inner-bg d-none">
    <div class="td-main">
        <div class="container-fluid">
            <div class="iner-box pad-top2">
                <div class="row">
                    @if($related_properties->count() > 0)
                    <div class="col-md-12">
                        <h3 class="font-weight-bold text-center pb-4 pl-5">Similar Properties</h3>
                        <div class="row sim-prop d-n-xs">
                            @foreach($related_properties as $aprop)
                            <div class="col-md-4 col-lg-3  pr-md-0">
                                <div class="owl-item active">
                                    <div class="item">
                                        <div class="box-items">
                                            <a href="{{$aprop->url}}"> <img src="{{ get_object_image($aprop->image) }}"
                                                class="img-fluid sprop-img">
                                                <div class="box-desc">
                                                    <div class="p-area">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <h6>{{substr($aprop->name,0,25).'...'}}</h6>
                                                                <p><i class="fa fa-map-marker"
                                                                    aria-hidden="true"></i>{{$aprop->location}}</p>
                                                                    <h5 class="green">
                                                                        {{ format_price($aprop->price, $aprop->currency) }}
                                                                    </h5>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="img-area">
                                                                        <img src="{{ Theme::asset()->url('images/color-logo.png') }}"
                                                                        class="flight">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <ul class="specs clearfix">
                                                            <li>

                                                                <img src="{{ Theme::asset()->url('images/square.png') }}">
                                                                {{$aprop->square}} Sqft
                                                            </li>
                                                            <li><img src="{{ Theme::asset()->url('images/bed.webp') }}">
                                                                {{$aprop->number_bedroom}} Beds</li>
                                                                <li><img src="{{ Theme::asset()->url('images/hut.png') }}">
                                                                    {!! Theme::partial('completion-status',
                                                                    ['status'=>$aprop->completion_status,'purpose'=>$aprop->purpose])
                                                                    !!}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div id="mob-similar" class="visible-xs owl-carousel owl-theme">
                                    @foreach($related_properties as $aprop)
                                    <div class="item">
                                        <div class="box-items">
                                            <a href="{{$aprop->url}}"> <img src="{{ get_object_image($aprop->image) }}"
                                                class="img-fluid sprop-img">
                                                <div class="box-desc">
                                                    <div class="p-area">
                                                        <div class="row">
                                                            <div class="col-md-9">
                                                                <h6>{{substr($aprop->name,0,25).'...'}}</h6>
                                                                <p><i class="fa fa-map-marker"
                                                                    aria-hidden="true"></i>{{$aprop->location}}</p>
                                                                    <h5 class="green">
                                                                        {{ format_price($aprop->price, $aprop->currency) }}</h5>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div class="img-area">
                                                                            <img src="{{ Theme::asset()->url('images/color-logo.png') }}"
                                                                            class="flight">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <ul class="specs clearfix">
                                                                <li>

                                                                    <img src="{{ Theme::asset()->url('images/square.png') }}">
                                                                    {{$aprop->square}} Sqft
                                                                </li>
                                                                <li><img src="{{ Theme::asset()->url('images/bed.webp') }}">
                                                                    {{$aprop->number_bedroom}} Beds</li>
                                                                    <li><img src="{{ Theme::asset()->url('images/hut.png') }}">
                                                                        {!! Theme::partial('completion-status',
                                                                        ['status'=>$aprop->completion_status,'purpose'=>$aprop->purpose])
                                                                        !!}
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="modal fade" id="exampleModa2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabe2"
                    aria-hidden="true">
                    <div class="modal-dialog snd-offer" role="document">
                        <div class="modal-content">


                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <div class="modal-body">

                                <div class="book-view w-75">
                                    <form method="post" id="OfferForm">
                                        <h4 class="name-head">
                                            Send an Offer
                                        </h4>

                                        <h3 class="long-need">Chooce the number of payments</h3>
                                        <div class="btn-group d-n-xs" role="group" aria-label="Basic example">
                                            <button type="button" class="btn btn-outline-primary adjust-border rad" id="payment1">1
                                            Payment</button>
                                            <button type="button" class="btn btn-outline-primary adjust-border" id="payment2">2
                                            Payment</button>
                                            <button type="button" class="btn btn-outline-primary adjust-border" id="payment4">4
                                            Payment</button>
                                            <button type="button" class="btn btn-outline-primary adjust-border rad2" id="payment12">12
                                            Payment</button>
                                        </div>

                                        <div class="mt-4 mb-3">
                                            <span class="greem-text d-inline-block amount prop_price">AED</span>
                                            <img src="images/pr-info.png" class="float-right d-inline-block" alt="">
                                        </div>
                                        <div>
                                            <b>
                                                Make an offer

                                            </b>
                                        </div>


                                        <input type="number" id="offer" name="offer" value="" />
                                        <input type="hidden" id="property" name="property" value="" />
                                        <input type="hidden" id="payment" name="payment" value="" />


                                        <br>
                                        <br>



                                        <div class="shad">
                                            <div class="row">

                                                <div class="col-5">

                                                    <img src="images/pr.png" class="img-fluid" alt="">

                                                </div>
                                                <div class="col-7 pl-md-0">
                                                    <h3 class="long-need-inner spz prop_name"></h3>
                                                    <span class="location-sp spc prop_location">
                                                        <i class="fa fa-map-marker" aria-hidden="true"></i>

                                                    </span>
                                                    <span class="greem-text d-block n-sp prop_price">AED</span>
                                                    <ul class="specs sp clearfix">
                                                        <li>
                                                            <span class="prop_square"></span> Sqft
                                                        </li>
                                                        <li>
                                                            <span class="prop_number_bedroom"></span> Beds
                                                        </li>
                                                        <li>
                                                            <span class="prop_Property_Ref_No"></span>
                                                        </li>

                                                    </ul>
                                                    <span class="location-sp visible-xs">
                                                        3570 Sqft, 2 beds, 2baths
                                                    </span>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="w-100 text-center">
                                            <button class="btn btn-success wd" type="button" id="offerBtn">Send my offer</button>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
        <!--
          <div class="modal-body">

         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
           <button type="button" class="btn btn-primary">Save changes</button>
         </div>
     -->

 </div>
</div>
<script>
    function fetchPropDetail(obj) {
        var prop_id = obj;

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

            type: 'POST',
            url: "{{route('fetchDetails')}}",
            data: {
                prop_id: prop_id
            },
            success: function(data) {

                $('.prop_name').html(data.name);
                $('.prop_location').html(data.location);
                $('.prop_square').html(data.square);
                $('.prop_price').html(data.price);
                $('.prop_number_bedroom').html(data.number_bedroom);
                $('.prop_Property_Ref_No').html(data.Property_Ref_No);
            //hide


        }
    });
    }
    $(document).ready(function(e) {
        $("#ready-carousel").owlCarousel({

            stagePadding: 40,
            loop: true,
            margin: 8,
            loop: true,
            dots: false,
            nav: false,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 1
                },
                1000: {
                    items: 1
                }
            }
        });
        $(document).on('click', '#mark-fav', function() {
            id = $(this).data('val');
            var idsave = "#savetext";
            var svButton = "#svButton";
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                type: 'POST',
                url: "{{route('mark-fav')}}",
                data: {
                    id: id
                },
                success: function(data) {
                    console.log(data);
                    if (data.state == '0') {
                        $(idsave).html("Save to shortlist");
                    // $(svButton).html($("#svg_green").html());
                } else if (data.state == '1') {
                    $(idsave).html("Saved");
                    // $(svButton).html($("#svg_green_filled").html());
                }
            }
        });
        });

        $(".readmore-btn").click(function(e) {
        // record if our text is expanded
        var isExpanded = $(this).hasClass("expand");
        //close all open paragraphs
        $(".readmore.expand").removeClass("expand");
        $(".readmore-btn.expand").removeClass("expand");
        $("#readmoretext").text("Read More")
        // if target wasn't expand, then expand it
        if (!isExpanded) {
            $(".readmore").addClass("expand");
            $(this).addClass("expand");
            $("#readmoretext").text("Read Less")
        }
    });
    });
</script>