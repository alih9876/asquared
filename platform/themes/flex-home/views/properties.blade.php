
<?php
$svg_green_filled = '<span class="icon_svg "> <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M19.7001 9.59998L12.2001 17.3C11.6001 18 10.5001 18 9.80013 17.4C9.80013 17.4 9.80013 17.4 9.70013 17.3L2.20013 9.59998C0.200131 7.49998 0.200131 3.99998 2.30013 1.79998C4.30013 -0.300018 7.70013 -0.400018 9.90013 1.59998C9.90013 1.59998 10.3001 1.99998 11.0001 2.69998C11.7001 1.89998 12.1001 1.59998 12.1001 1.49998C14.3001 -0.500018 17.6001 -0.400018 19.7001 1.69998C21.8001 3.89998 21.8001 7.39998 19.7001 9.59998Z" fill="#73bf45"/>
</svg></span>';
$svg_green = '<span class="icon_svg ">
<svg class="button__icon--style6" viewBox="0 0 22 18"
xmlns="http://www.w3.org/2000/svg">
<path
d="M18.6001 8.69998C20.2001 6.99998 20.2001 4.39998 18.6001 2.69998C17.1001 1.19998 14.6001 1.09998 13.1001 2.49998C13.1001 2.49998 12.5001 3.09998 11.5001 4.09998L11.0001 4.69998L10.5001 4.19998C10.0001 3.59998 9.40013 3.09998 8.90013 2.59998C7.30013 1.09998 4.90013 1.19998 3.40013 2.79998C1.80013 4.49998 1.80013 7.09998 3.40013 8.79998L10.9001 16.5C11.0001 16.6 11.1001 16.6 11.2001 16.5L18.6001 8.69998ZM12.1001 1.49998C14.3001 -0.500018 17.6001 -0.400018 19.7001 1.69998C21.8001 3.89998 21.8001 7.39998 19.7001 9.59998L12.2001 17.3C11.6001 18 10.5001 18 9.80013 17.4C9.80013 17.4 9.80013 17.4 9.70013 17.3L2.20013 9.59998C0.200131 7.49998 0.200131 3.99998 2.30013 1.79998C4.30013 -0.300018 7.70013 -0.400018 9.90013 1.59998C9.90013 1.59998 10.3001 1.99998 11.0001 2.69998C11.7001 1.89998 12.1001 1.59998 12.1001 1.49998Z" />
</svg>
</span>';
?>
<!-- Theme Header -->
<div class="inner-bga">
    <header class="head-main2 hight-auto">
        {!! Theme::partial('side-bar') !!}
        <!-- Top Bar -->
        {!! Theme::partial('header-bar') !!}
        <!-- Main Menu -->
        {!! Theme::partial('menu') !!}
    </header>
    <div class="td-main mt-2">
        <div class="container-fluid">
            {!! Theme::partial('home-search', ['categoriess' => $categoriess, 'features' => $features, 'categories' =>
            $categories, 'master_locations' => $master_locations, 'master_projects' => $master_projects]) !!}
        </div>
    </div>

    <section class="prop-lists">
        <div class="td-main">
            <div class="container-fluid">

                <div class="row mt-4 align-items-center">
                    <div class="col-lg-7 col-md-3">
                        <h4 class="title-h4 mb-1">Properties for {{isset($_GET['purpose']) && !empty($_GET['purpose']) ? ucfirst($_GET['purpose']) : 'for sale and rent' }}  {{isset($_GET['location']) && !empty($_GET['location']) && !is_array($_GET['location']) ? 'in '.implode(", ", array($_GET['location'])) : ''}} </h4>
                        <span class="results-count">{{$properties->total()}} results</span>
                    </div>
                    <div class="col-lg-5 col-md-9">
                        <div class="prop_header-right">
                            <a class="filter-map d-block d-sm-none" href="#" id="a3" data-tabb="{{request()->input('purpose')}}"                               >
                                <i class="fa fa-filter"></i> Filter
                            </a>
                            <span class="sort-text d-none d-sm-block">Sort by:</span>
                            <div class="dropdown dropdown-sort" role="button">
                                <button id="sort-m" class="dropdown-select" type="button" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                    <span class="dropdown-text">
                                        <?php
                                        if (request()->input('sort') && !empty(request()->input('sort')))
                                            echo ucwords(request()->input('sort'));
                                        else
                                            echo 'Featured';
                                        ?>
                                    </span>
                                </button>
                                <ul class="dropdown-menu sort-by" id="sort-by"  aria-labelledby="sort-m">
                                    <li data-value="price-lh" class="@if(request()->input('sort') == 'price-lh') active @endif">Price</li>
                                    <li class="@if(request()->input('sort') == 'featured') active @endif"
                                        data-value="featured">Featured</li>
                                    <li class="@if(request()->input('sort') == 'newest' ) active @endif"
                                        data-value="newest">Newest
                                    </li>
                                    <li class="@if(request()->input('sort') == 'price-hl' ) active @endif"
                                        data-value="price-hl">Price
                                        High to low</li>
                                </ul>
                            </div>
                            <a href='#!' class="filter-map">
                                <span class="icon_svg">
                                    <svg class="button__icon--style4" viewBox="0 0 18 22"
                                         xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8.99979 0.200012C11.3998 0.200012 13.6798 1.16001 15.3598 2.84001C18.8398 6.44001 18.8398 12.2 15.3598 15.68L10.1998 21.32C9.83978 21.68 9.47978 21.8 8.99979 21.8C8.51978 21.8 8.15979 21.56 7.79979 21.32L2.63979 15.8C-0.840215 12.2 -0.840215 6.44001 2.63979 2.96001C4.31979 1.16001 6.59979 0.200012 8.99979 0.200012ZM14.5198 14.84C17.5198 11.72 17.5198 6.80001 14.5198 3.68001C13.0798 2.24001 11.0398 1.40001 8.99979 1.40001C6.95978 1.40001 4.91979 2.24001 3.47979 3.68001C0.479786 6.80001 0.479786 11.72 3.47979 14.84L8.63978 20.36C8.75978 20.6 8.87979 20.6 8.99979 20.6C9.11979 20.6 9.23979 20.6 9.35979 20.48L14.5198 14.84ZM8.99979 5.00001C11.0398 5.00001 12.5998 6.56001 12.5998 8.60001C12.5998 10.64 11.0398 12.2 8.99979 12.2C6.95978 12.2 5.39979 10.64 5.39979 8.60001C5.39979 6.56001 6.95978 5.00001 8.99979 5.00001ZM8.99979 6.20001C7.67979 6.20001 6.59979 7.28001 6.59979 8.60001C6.59979 9.92001 7.67979 11 8.99979 11C10.3198 11 11.3998 9.92001 11.3998 8.60001C11.3998 7.28001 10.3198 6.20001 8.99979 6.20001Z" />
                                    </svg>
                                </span>
                                Map View
                                <span class="tag-new d-none d-sm-block"> New</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="property-type">
                            <ul>
                                @php
                                $url = url()->full();
                                $parsedUrl = parse_url($url);
                                $query = isset($parsedUrl['query']) ? $parsedUrl['query'] : '';
                                $ptype = isset($_GET['property_type']) ? $_GET['property_type'] : '';
                                $pstring = 'property_type='.$ptype;
                                $psort1 = isset($_GET['sort']) ? $_GET['sort'] : '';
                                $psort = 'sort='.$psort1;
                                @endphp
                                <input type="hidden" name="sort_byh" id="sort_byh" value="{{$url}}">
                                @foreach($result_cats as $cat => $catg)
<?php $new_qs = str_replace($pstring, 'property_type=' . $catg[0], $query); ?>
                                <li>
                                    <a href="{{URL::to('/')}}/properties?{{$new_qs}}" class="text-success">{{$cat}}<span>({{$catg[1]}})</span></a>
                                </li>
                                @endforeach
                                <!-- <li>
                                    <a href="#!" class="text-success">Full Floors <span>(1)</span></a>
                                </li>
                                <li>
                                    <a href="#!" class="text-success">Land <span>(1)</span></a>
                                </li> -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <div class="clearfix"></div>


    <div class="main-cont">
        <div class="container-fluid">

            <div class="pr-main" style="width: 100%;">

                <div class="w-100 form-a pdl-0">

                    <div class="row ">

                        <div class="col-12 visible-xs bg-white p-1">
                            {{-- <a class="greem-text" href="#" id="a3" data-tabb="{{request()->input('purpose')}}"  style="color: #3e4e7b;float: right;font-family: 'Montserrat-Bold'">
                            <i class="fa fa-filter" align="right" ></i> Filter
                            </a> --}}

                        </div>
                        <div class="w-100 bg-white mb-2 visible-xs">
                            <div class="br-l" style="width: 0%;">
                                {{-- <div class="d-flex">
                                    <div class="col-3 pt-2" id="sort-arrow">
                                        <i class="fa fa-arrow-up nag-up" aria-hidden="true"></i>
                                        <i class="fa fa-arrow-down pos-do" aria-hidden="true"></i>
                                    </div>
                                    <div class="col-9">
                                        <select name="sort" style="border:none !important;" class="form-control font-weight-lighter border rounded" id="sort-m">
                                            <option @if(request()->input('sort') == 'price-lh')  selected @endif value="price-lh">Price Low to High</option>
                                            <option @if(request()->input('sort') == 'featured') selected @endif value="featured">Sort by featured</option>
                                            <option @if(request()->input('sort') == 'newest' ) selected @endif value="newest">Newest</option>
                                            <option @if(request()->input('sort') == 'price-hl' ) selected @endif value="price-hl">Price High to low</option>

                                        </select>
                                    </div>
                                </div> --}}


                                <!-- Featured -->


                            </div>

                        </div>


                        <div class="col-md-9">
                            @if ($properties->count())

                            @foreach ($properties as $in=>$property)


                            <!-- Property Card -->
                            <div class="prop_card-list">
                                <a  class="prop_card-list-item"  style="cursor:pointer"  >
                                    <div class="prop_card-image"  >
                                        <div class="owl-theme owl-carousel  prop__image image-carousel" id="image-carousel-{{$property->id}}">
                                            @foreach ($property->images as $ind=>$image)
<?php if ($ind == 3) break; ?>
                                            <div class="item">
                                                @if(file_exists(public_path('storage/'.get_object_image_thumb($image,225) ) ) )
                                                <img src="{{ get_object_image(get_object_image_thumb($image,225)) }}" class="old-img">
                                                @else
                                                <img src="{{ get_object_image($image) }}" class="old-img">
                                                @endif
                                            </div>
                                            @endforeach
                                            <!--  <div class="item">
                                                     <img src="https://springfieldproperties.ae/storage/properties/60b356c884de0.jpg"
                                                     class="old-img " alt="{{ $property->name }}">
                                             </div>
                                             <div class="item">
                                                     <img src="https://springfieldproperties.ae/storage/properties/60b356c884de0.jpg"
                                                     class="old-img " alt="{{ $property->name }}">
                                             </div>
                                             <div class="item">
                                                     <img src="https://springfieldproperties.ae/storage/properties/60b356c884de0.jpg"
                                                     class="old-img " alt="{{ $property->name }}">
                                                 </div> -->

                                        </div>
                                        <!-- <div class="prop__image"> -->

                                                <!-- <img data-src="https://springfieldproperties.ae/storage/properties/60b356c884de0.jpg" id="{{$property->id}}_images" class="lazy" style="height: 100%"> -->
                                                <!-- <img data-src="{{ get_object_image($property->image, 'medium') }}" id="{{$property->id}}_images" class="lazy" style="height: 100%"> -->
                                        <!-- </div> -->
                                        @if(!empty($property->viewings))
                                        <div class="prop__btn-360">
                                            <span class="icon_svg">
                                                <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.69527 17.9958C11.3488 17.9958 12.6902 17.2653 12.6902 15.3196V15.0938C12.6902 14.1376 12.1789 13.6129 11.4816 13.354C12.0726 13.0817 12.3914 12.2782 12.3914 11.4149C12.3914 9.82114 11.2558 9.27661 9.75503 9.27661C7.723 9.27661 7.05894 10.4719 7.05894 11.395C7.05894 11.9661 7.16519 12.1387 8.01519 12.1387C8.69917 12.1387 8.87847 11.8665 8.87847 11.4614C8.87847 11.0032 9.1773 10.8571 9.75503 10.8571C10.2398 10.8571 10.6316 11.0231 10.6316 11.7071C10.6316 12.6633 10.1601 12.7231 9.70855 12.7231C9.30347 12.7231 9.1773 13.0751 9.1773 13.4337C9.1773 13.7856 9.31011 14.1442 9.70855 14.1442C10.3593 14.1442 10.8441 14.2969 10.8441 15.0872V15.313C10.8441 16.0833 10.5586 16.3755 9.75503 16.3755C9.22378 16.3755 8.69917 16.2426 8.69917 15.6915C8.69917 15.2399 8.50659 15.0739 7.7562 15.0739C7.10542 15.0739 6.87964 15.2133 6.87964 15.7512C6.87964 16.754 7.66323 17.9958 9.69527 17.9958Z" fill="white"/>
                                                <path d="M17.02 10.8836C17.5778 10.8836 18.0493 11.1227 18.0493 11.5676C18.0493 12.1122 18.5009 12.245 19.0056 12.245C19.5966 12.245 19.8688 12.0657 19.8688 11.5012C19.8688 10.5184 19.0786 9.27661 17.0798 9.27661C15.3731 9.27661 14.0649 10.0336 14.0649 12.0657V15.2C14.0649 17.2321 15.3399 17.9891 16.9735 17.9891C18.6071 17.9891 19.8688 17.2321 19.8688 15.2V15.0938C19.8688 13.2012 18.7333 12.6102 17.3852 12.6102C16.8208 12.6102 16.2829 12.7164 15.9044 13.1282V12.0657C15.9044 11.2489 16.3161 10.8836 17.02 10.8836ZM16.9602 14.0313C17.6376 14.0313 18.0227 14.3633 18.0227 15.2266V15.3328C18.0227 16.1496 17.6309 16.5016 16.9669 16.5016C16.3028 16.5016 15.9044 16.1496 15.9044 15.3328V15.1203C15.9044 14.3368 16.3161 14.0313 16.9602 14.0313Z" fill="white"/>
                                                <path d="M24.1986 17.9958C25.8322 17.9958 27.1072 17.2388 27.1072 15.2067V12.0724C27.1072 10.0404 25.8322 9.28333 24.1986 9.28333C22.565 9.28333 21.3032 10.0404 21.3032 12.0724V15.2067C21.2966 17.2388 22.565 17.9958 24.1986 17.9958ZM23.1427 12.0657C23.1427 11.2489 23.5345 10.8837 24.1986 10.8837C24.8626 10.8837 25.2611 11.2489 25.2611 12.0657V15.2001C25.2611 16.0169 24.856 16.3821 24.1986 16.3821C23.5411 16.3821 23.1427 16.0169 23.1427 15.2001V12.0657Z" fill="white"/>
                                                <path d="M30.1286 12.7829C29.7036 12.4907 29.1193 12.597 28.8271 13.022C28.5349 13.447 28.6411 14.0313 29.0661 14.3235C29.9825 14.9544 31.065 15.9571 31.065 17.1923C31.065 18.3079 30.1353 19.4634 28.4486 20.4528C26.6025 21.5286 23.9595 22.3255 21.0111 22.704C20.4997 22.7704 20.1345 23.2353 20.2009 23.7466C20.2607 24.2181 20.6658 24.5634 21.124 24.5634C21.1638 24.5634 21.2036 24.5634 21.2435 24.5567C24.4841 24.145 27.2997 23.2817 29.3849 22.0665C31.7025 20.7118 32.931 19.0317 32.931 17.1923C32.9376 15.572 31.9681 14.0513 30.1286 12.7829Z" fill="white"/>
                                                <path d="M15.1672 20.7317C14.802 20.3665 14.2109 20.3665 13.8457 20.7317C13.4805 21.097 13.4805 21.688 13.8457 22.0532L14.6559 22.8634C11.6676 22.6509 8.925 22.0333 6.7668 21.0638C4.32305 19.9747 2.92852 18.5602 2.92852 17.1856C2.92852 16.0899 3.83164 14.9411 5.47852 13.9716C5.92344 13.7059 6.06953 13.1348 5.80391 12.6899C5.53828 12.245 4.96719 12.0989 4.52227 12.3645C1.6668 14.0645 1.0625 15.9239 1.0625 17.1923C1.0625 19.3704 2.82227 21.3559 6.00977 22.777C8.43359 23.8595 11.5016 24.5434 14.8152 24.7493L13.8523 25.7122C13.4871 26.0774 13.4871 26.6684 13.8523 27.0337C14.0316 27.213 14.2707 27.3059 14.5098 27.3059C14.7488 27.3059 14.9879 27.213 15.1672 27.0337L17.6574 24.5434C18.0227 24.1782 18.0227 23.5872 17.6574 23.222L15.1672 20.7317Z" fill="white"/>
                                                </svg>
                                            </span>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="prop_card-content">
                                        <div class="prop_card-header"  onclick="javascript:openurl('{{ $property->url }}')"  >
                                            <div class="prop_card-price">
                                                <p class="price name-head greem-text price-prop">

                                                    {{ format_price($property->price, $property->currency) }}</p>
                                            </div>
                                            <h2 class="prop_card-title">
                                                @if(strlen($property->name) > 40 )
                                                {{$property->name}}
                                                @else
                                                {{$property->name}}
                                                @endif
                                                {{-- NEW LAUNCH -Madinat Jumeirah Living-Let's Talk --}}
                                            </h2>
                                            <p class="prop_card-location ">
                                                <span class="icon_svg d-none d-sm-block">
                                                    <svg class="button__icon--style4" viewBox="0 0 20 20"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12.9165 7.08335C12.9165 6.25002 12.6665 5.58335 12.0832 5.00002C11.4998 4.41669 10.8332 4.16669 9.99984 4.16669C9.1665 4.16669 8.49984 4.41669 7.9165 5.00002C7.33317 5.58335 7.08317 6.25002 7.08317 7.08335C7.08317 7.91669 7.33317 8.58335 7.9165 9.16669C8.49984 9.75002 9.1665 10 9.99984 10C10.8332 10 11.4998 9.75002 12.0832 9.16669C12.6665 8.58335 12.9165 7.91669 12.9165 7.08335ZM15.8332 7.08335C15.8332 7.91669 15.6665 8.58335 15.4165 9.16669L11.2498 18C11.1665 18.25 10.9165 18.4167 10.6665 18.5834C10.4165 18.75 10.1665 18.8334 9.9165 18.8334C9.6665 18.8334 9.4165 18.75 9.1665 18.5834C8.9165 18.4167 8.74984 18.25 8.6665 18L4.49984 9.16669C4.24984 8.58335 4.1665 7.91669 4.1665 7.08335C4.1665 5.50002 4.74984 4.08335 5.9165 2.91669C7.08317 1.75002 8.4165 1.16669 10.0832 1.16669C11.7498 1.16669 13.0832 1.75002 14.2498 2.91669C15.4165 4.08335 15.8332 5.41669 15.8332 7.08335Z" />
                                                    </svg>
                                                </span>
                                                <span class="prop_card-location-text"> {{ $property->location }}</span>
                                            </p>
                                        </div>
                                        <div class="prop-card-info">
                                            <div class="prop_card-info-content">
                                                <ul class="prop_card-amenities">
                                                    <li>
                                                        {{$property->category->name}}
                                                    </li>
                                                    @if($property->living_type != 'commercial')
                                                    <li>
                                                        @if($property->number_bedroom == 'ST') Studio
                                                        @elseif($property->number_bedroom == '0') Studio @else
                                                        {{ $property->number_bedroom }} Beds @endif
                                                        <span class="icon_svg">
                                                            <svg class="button__icon--style5" viewBox="0 0 22 18"
                                                                 xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M21.2858 11.9143C21.2858 10.7143 21.0286 9.68573 20.5144 8.9143V7.7143C20.5144 5.74287 19.7429 3.94287 18.2858 2.57145C16.9144 1.20002 15.0286 0.428589 13.0572 0.428589H8.94293C6.9715 0.428589 5.08578 1.20002 3.62864 2.57145C2.25721 3.94287 1.40007 5.82859 1.40007 7.7143V9.00002C0.971498 9.77145 0.714355 10.8 0.714355 11.9143C0.714355 11.9143 0.714355 12.1714 0.714355 12.3429V16.5429C0.714355 17.1429 1.14293 17.5714 1.65721 17.5714H2.51436C3.02864 17.5714 3.45721 17.1429 3.45721 16.6286C3.45721 15.7714 3.9715 15.1714 4.65721 15.1714H17.5144C18.2001 15.1714 18.7144 15.8572 18.7144 16.6286C18.7144 17.1429 19.1429 17.5714 19.6572 17.5714H20.5144C21.0286 17.5714 21.4572 17.1429 21.4572 16.6286V12.4286C21.2858 12.2572 21.2858 11.9143 21.2858 11.9143ZM3.62864 8.48573H18.2858C19.2286 8.48573 20.0858 9.77145 20.2572 11.4H1.74293C1.91436 9.77145 2.68578 8.48573 3.62864 8.48573ZM17.7715 7.54287H11.5144V5.3143C11.5144 5.05716 11.6858 4.88573 11.9429 4.88573H17.4286C17.6858 4.88573 17.8572 5.05716 17.8572 5.3143V7.54287H17.7715ZM10.4858 7.54287H4.22864V5.3143C4.22864 5.05716 4.40007 4.88573 4.65721 4.88573H10.1429C10.4001 4.88573 10.5715 5.05716 10.5715 5.3143V7.54287H10.4858ZM8.94293 1.37145H13.0572C16.6572 1.37145 19.4858 4.20002 19.4858 7.7143V7.88573C19.2286 7.7143 18.9715 7.62859 18.7144 7.54287V5.3143C18.7144 4.54287 18.1144 3.94287 17.3429 3.94287H11.8572C11.5144 3.94287 11.1715 4.02859 11.0001 4.28573C10.7429 4.1143 10.4858 3.94287 10.1429 3.94287H4.65721C3.88578 3.94287 3.28578 4.62859 3.28578 5.3143V7.54287C3.02864 7.62859 2.7715 7.7143 2.51436 7.88573V7.7143C2.42864 4.28573 5.34293 1.37145 8.94293 1.37145ZM20.3429 16.6286H19.6572C19.6572 15.2572 18.6286 14.1429 17.4286 14.1429H4.5715C3.3715 14.1429 2.34293 15.2572 2.34293 16.6286H1.65721V12.4286H20.2572V16.6286H20.3429Z" />
                                                            </svg>
                                                        </span>
                                                    </li>
                                                    @endif
                                                    <li>
                                                        {{ $property->number_bathroom }}
                                                        <span class="icon_svg">
                                                            <svg class="button__icon--style5" viewBox="0 0 20 20"
                                                                 xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M11.2002 3.57141H11.8002C12.1431 3.57141 12.4002 3.82856 12.4002 4.17141C12.4002 4.51427 12.1431 4.77141 11.8002 4.77141H9.3145C8.97164 4.77141 8.7145 4.51427 8.7145 4.17141C8.7145 3.82856 8.97164 3.57141 9.3145 3.57141H10.0002C10.0002 1.6857 11.6288 0.0571289 13.6859 0.0571289C15.7431 0.0571289 17.3716 1.59999 17.3716 3.57141V9.39999H19.2574C19.6002 9.39999 19.8574 9.65713 19.8574 9.99999C19.8574 10.3428 19.6002 10.6 19.2574 10.6H18.6574V12.3143C18.6574 14.5428 17.1145 16.5143 15.0574 17.2L15.5716 19.1714C15.6574 19.5143 15.4859 19.7714 15.1431 19.8571C14.8002 19.9428 14.4574 19.7714 14.3716 19.4286L13.8574 17.5428H6.14307L5.62878 19.4286C5.54307 19.7714 5.20021 19.9428 4.85735 19.8571C4.5145 19.7714 4.34307 19.4286 4.42878 19.1714L4.94307 17.2C2.80021 16.4286 1.34307 14.5428 1.34307 12.3143V10.6H0.743066C0.400209 10.6 0.143066 10.3428 0.143066 9.99999C0.143066 9.65713 0.400209 9.39999 0.743066 9.39999H16.1716V3.57141C16.1716 2.2857 15.0574 1.25713 13.6859 1.25713C12.3145 1.25713 11.2002 2.37141 11.2002 3.57141ZM2.62878 10.6V12.3143C2.62878 14.5428 4.60021 16.3428 6.91449 16.3428H13.0859C15.4859 16.3428 17.3716 14.5428 17.3716 12.3143V10.6H2.62878Z" />
                                                            </svg>

                                                        </span>
                                                    </li>
                                                    <li>
                                                        {{ $property->square }} sqft
                                                    </li>
                                                </ul>

                                            </div>
                                        </div>
                                        <div class="prop-card-actions" style="display: inline-flex">
                                            <button class="btn btn-default-outline btn-md callnumber" data-id="{{$property->id}}" data-num="{{$property->agent->phone}}">
                                                <span class="icon_svg ">
                                                    <svg viewBox="0 0 20 20" class="button__icon--style6"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M19.8679 15.8389C19.8679 16.1074 19.8679 16.3758 19.7359 16.9128C19.6038 17.3154 19.6038 17.7181 19.4718 17.8523C19.3397 18.3893 18.6794 18.7919 17.755 19.3289C16.8305 19.8658 16.0381 20 15.1137 20C14.8496 20 14.5855 20 14.3213 20C14.0572 20 13.7931 19.8658 13.529 19.8658C13.2649 19.7315 13.0007 19.7315 12.8687 19.5973C12.7366 19.5973 12.4725 19.4631 12.0763 19.3289C11.6801 19.1946 11.416 19.0604 11.416 19.0604C10.4916 18.7919 9.69919 18.3893 8.90682 17.8523C7.71827 17.047 6.52971 16.1074 5.2091 14.7651C3.88848 13.4228 2.96405 12.2148 2.17168 11.0067C1.7755 10.3356 1.37931 9.39597 0.983125 8.45638C0.983125 8.32215 0.851064 8.18792 0.719002 7.78524C0.586941 7.51678 0.58694 7.24832 0.454879 7.11409C0.454879 6.97987 0.322817 6.71141 0.190756 6.44295C0.190756 6.1745 0.190756 5.90604 0.0586941 5.63758C-0.0733676 5.36913 0.0586941 5.10067 0.0586941 4.83221C0.0586941 3.89262 0.322817 3.08725 0.719002 2.14765C1.24725 1.20805 1.77549 0.671141 2.30374 0.402685C2.56786 0.268456 2.83199 0.134228 3.22817 0.134228C3.62436 0.134228 4.02054 0 4.28467 0C4.41673 0 4.54879 0 4.54879 0C4.68085 0 4.94497 0.402685 5.34116 1.07383C5.47322 1.20805 5.60528 1.47651 5.73734 1.87919C5.86941 2.28188 6.00147 2.55034 6.13353 2.81879C6.26559 3.08725 6.52971 3.3557 6.66178 3.62416C6.66178 3.62416 6.79384 3.75839 6.9259 4.02685C7.05796 4.16107 7.19002 4.42953 7.19002 4.56376C7.19002 4.56376 7.32208 4.69799 7.32208 4.83221C7.32208 4.96644 7.19002 5.2349 6.9259 5.50336C6.52971 5.90604 6.26559 6.1745 6.00147 6.30872C5.73734 6.57718 5.34116 6.84564 5.07704 7.11409C4.81291 7.38255 4.68085 7.65101 4.68085 7.78524C4.68085 7.91946 4.68085 7.91946 4.81291 8.05369C4.81291 8.18792 4.94497 8.32215 4.94497 8.32215C4.94497 8.32215 5.07704 8.45638 5.07704 8.72483C5.2091 8.85906 5.2091 8.99329 5.2091 8.99329C5.86941 10.3356 6.79384 11.4094 7.71827 12.349C8.6427 13.2886 9.69919 14.094 11.0198 14.8993C11.0198 14.8993 11.1519 14.8993 11.2839 15.0336C11.416 15.1678 11.5481 15.1678 11.6801 15.1678C11.6801 15.1678 11.8122 15.302 11.9442 15.302C12.0763 15.302 12.2084 15.4362 12.2084 15.4362C12.3404 15.4362 12.6045 15.302 12.8687 15.0336C13.1328 14.7651 13.3969 14.4966 13.661 14.094C13.9252 13.8255 14.1893 13.4228 14.4534 13.1544C14.7175 12.8859 14.9817 12.7517 15.1137 12.7517C15.2458 12.7517 15.3778 12.7517 15.5099 12.8859C15.642 12.8859 15.774 13.0201 16.0382 13.1544C16.1702 13.2886 16.3023 13.4228 16.4343 13.4228C16.6985 13.557 16.9626 13.6913 17.2267 13.8255C17.4908 13.9597 17.755 14.094 18.1511 14.3624C18.4153 14.4966 18.6794 14.6309 18.9435 14.7651C19.6038 15.0336 20 15.302 20 15.5705C19.8679 15.7047 19.8679 15.7047 19.8679 15.8389Z" />
                                                    </svg>
                                                </span>
                                                <span id="{{$property->id}}_call">Call</span>
                                            </button>

                                            <button class="btn btn-default-outline btn-md emailbtn" data-email="{{$property->agent->email}}">

                                                <span class="icon_svg ">
                                                    <svg class="button__icon--style6" viewBox="0 0 20 14"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M19.434 13.2727C19.0566 13.7273 18.3962 14 17.7358 14H2.16981C1.50943 14 0.943396 13.7273 0.471698 13.2727L6.88679 7.09091L8.67925 8.81818C9.33962 9.45455 10.4717 9.45455 11.2264 8.81818L13.0189 7.09091L19.434 13.2727ZM20 12L13.9623 6.18182L19.5283 0.818181C19.8113 1.18182 20 1.63636 20 2.18182V11.8182C20 11.9091 20 11.9091 20 12ZM0 12C0 11.9091 0 11.9091 0 11.8182V2.18182C0 1.72727 0.188679 1.18182 0.471698 0.818181L6.03774 6.18182C5.9434 6.18182 0 12 0 12ZM18.3962 0.090909L10.283 7.90909C10.0943 8.09091 9.81132 8.09091 9.62264 7.90909L1.60377 0.090909C1.79245 -8.80523e-08 1.98113 0 2.26415 0H17.8302C18.0189 0 18.2075 0.090909 18.3962 0.090909Z" />
                                                    </svg>
                                                </span>Email
                                            </button>

                                            <button class="btn btn-default-outline btn-md img1  mark-fav" data-id="{{$property->id}}">
                                                <span id="svButton{{$property->id}}">
                                                    <?php
                                                    if ($property->favourite) :
                                                        echo $svg_green_filled;
                                                    else :
                                                        echo $svg_green;
                                                    endif;
                                                    ?>
                                                </span>
                                                <span id="savetext{{$property->id}}">@if($property->favourite) Saved @else Save @endif</span></button>

                                            <button class="btn btn-default-outline btn-md img1 text-nowrap" data-id="{{$property->id}}" onclick="fetchPropDetail({{$property->id}}, 2);">
                                                Send an offer</button>
                                            
                                            
                                            <button class="btn btn-default-outline btn-md img1 text-nowrap" data-id="{{$property->id}}" onclick="fetchPropDetail({{$property->id}}, 1);">
                                                Book a Viewing</button>

                                        </div>
                                    </div>
                                    <div class="prop-card-logo">
                                        @if($property->is_featured == 1)
                                        <p class="prop_card-tag">
                                            PREMIUM
                                        </p>
                                        @endif
                                        <div class="prop_card-broker-image">

                                            <img src="{{ Theme::asset()->url('images/logo-blue.svg') }}" width="80">
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <!-- End Property Card -->
                            @endforeach
                            @else
                            <p class="item">{{ __('no results found') }}</p>
                            @endif
                        </div>


                        <div class="col-md-3 pl-md-0 pr-md-0 position-relative d-n-xs">



                            <div style="position: sticky;  top: 80px;  display: inline-block;">


                                <a href="{{URL::to('/')}}/contact">
                                    <div class="tower">
                                        <h1 class="list-head text-center">
                                            List your property with us
                                        </h1>
                                        <button class="btn yelllow-btn">List your property</button>
                                    </div>
                                </a>
                                <div class="pup-searches">
                                    <b>Popular Searches</b>
                                    <ul>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Properties for sale</a></li>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=1&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Apartment for sale</a></li>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=31&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Villa for sale</a></li>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=8&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Townhouses for sale</a></li>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=9&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Penthouses for sale</a></li>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=10&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Compounds for sale</a></li>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=11&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Duplexes for sale</a></li>
                                        <li><a href="{{config('app.url')}}/properties?type=properties&purpose=sale&property_type=33&rent_cycle=yearly&min_price=&max_price=&min_bed=&max_bed=&min_area=&max_area=&amenities=&completion_status=&furnishings=&k=">Land for sale</a></li>
                                    </ul>

                                </div>
                                <div class="pup-searches mt-3">
                                    <b>Contact Us</b>
                                    <ul class="address-lists">
                                        <li><i class="fa fa-map-marker" aria-hidden="true"></i> 401, Bay Square Building 6, Business Bay, Dubai, UAE.</li>
                                        <li><i class="fa fa-mobile" aria-hidden="true"></i> <a href="#">+971 4 4542588</a></li>
                                        <li><i class="fa fa-print" aria-hidden="true"></i> <a href="#">+971 4 4542599</a></li>
                                        <li><i class="fa fa-envelope" aria-hidden="true"></i> <a href="#">sales@springfield-re.com</a></li>
                                    </ul>
                                </div>

                            </div>


                        </div>


                        <div class="col-12 mt-4">

                            <nav aria-label="Page navigation example " class="custom-pagination text-center d-n-xs">
                                {!! $properties->withQueryString()->links() !!}
                            </nav>
                            <nav aria-label="Page navigation example" class="visible-xs">
                                {!! $properties->withQueryString()->links() !!}
                            </nav>


                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

</div>

<!--book a viewing Modal -->
<div class="modal fade mobile-model-fix" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog book-box" role="document">
        <div class="modal-content">


            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <div class="modal-body">
                <div class="calender1 d-n-xs">
                    <H4 id="dateTime"></H4>

                    <form method="post" id="bookingForm">

                        <input  type="hidden" name="date" id="date_input">

                        <input type="hidden"  name="property_id" id="property_id" value="">

                        <input type="hidden"  name="meeting_time" value="">

                        <input type="hidden"  name="duration" value="30">




                        <div class="app__main" style="background-color: #152554;">
                            <div class="calendar">
                                <div id="calendar"></div>
                            </div>
                        </div>
                </div>
                <div class="book-view">
                    <h4 class="name-head">
                        Book a viewing
                    </h4>
                    <div  class="alert  alert-danger" id="bookingErrorMessage"  style="display:none;">
                        Error,message
                    </div>
                    <div class="visible-xs">
                        <h3 class="long-need">When woukd you like to meet</h3>
                        <select class="form-control font-weight-lighter border rounded" id="sel1">
                            <option>Monday, May 14,2020</option>
                            <option>1PM-2PM</option>
                            <option>2PM-3PM</option>
                            <option>3PM-4PM</option>
                            <option>4PM-5PM</option>
                        </select>
                    </div>
                    <h3 class="long-need"> How long do you need</h3>

                    <!--radio button-->


                    <div class="custom01">

                        <input type="radio" id="radio02-01"  name="meeting_duration" value="30" checked/><label for="radio02-01">30 Minutes</label>
                        <input type="radio" id="radio02-02"   name="meeting_duration" value="60"  /><label for="radio02-02">1 Hour</label>

                    </div>

                    <h3 class="long-need"> When would you like to meet</h3>



                    <!--radio button end-->

                    <div id="owl-demoo-text1" class="owl-carousel owl-theme text-card1" style="display: inline-flex;">
                        <div class="item">
                            <div class="box-items">
                                <a href="#" class="border btn border2 " data-time="09:00am to 10:00am">
                                    <span > 9 <sup>Am</sup> - 10 <sup>Am</sup></span>

                                </a>
                            </div>
                        </div>
                        <div class="item  ml-1">
                            <div class="box-items">
                                <a href="#" class="border btn border2"  data-time="10:00am to 11:00am">
                                    <span> 10 <sup>Am</sup> - 11 <sup>Am</sup></span>

                                </a>
                            </div>
                        </div>
                        <div class="item  ml-1">
                            <div class="box-items">
                                <a href="#" class="border btn border2"  data-time="11:00am to 12:00pm">
                                    <span > 11 <sup>Am</sup> - 12 <sup>pm</sup></span>

                                </a>
                            </div>
                        </div>
                        <div class="item  ml-1">
                            <div class="box-items">
                                <a href="#" class="border btn border2"  data-time="12:00pm to 01:00pm">
                                    <span > 12 <sup>Pm</sup> - 1 <sup>Pm</sup></span>

                                </a>
                            </div>
                        </div>
                        <div class="item  ml-1">
                            <div class="box-items">
                                <a href="#" class="border btn border2"  data-time="01:00pm to 02:00pm">
                                    <span > 1 <sup>Pm</sup> - 2 <sup>Pm</sup></span>

                                </a>
                            </div>
                        </div>
                        <div class="item  ml-1">
                            <div class="box-items">
                                <a href="#" class="border btn border2"  data-time="02:00pm to 03:00pm">
                                    <span > 2 <sup>Pm</sup> - 3 <sup>Pm</sup></span>

                                </a>
                            </div>
                        </div>

                    </div>
                    <!--text end slider-->
                    <div class="w-100 sh">
                        <div class="shad mt-3">
                            <div class="row">

                                <div class="col-5">

                                    <img class="popupimage" style="height: 100px;" src="images/pr.png" class="img-fluid" alt="">

                                </div>
                                <div class="col-7 pl-md-0">
                                    <h3 class="long-need-inner spz prop_name"></h3>
                                    <span class="location-sp spc prop_location">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>

                                    </span>
                                    <span class="greem-text d-block n-sp prop_price"></span>
                                    <ul class="specs sp clearfix">
                                        <li >
                                            <span class="prop_square"></span> Sqft
                                        </li>
                                        <li>
                                            <span  class="prop_number_bedroom"></span> Beds</li>
                                        <li>
                                            <span class="prop_Property_Ref_No"></span></li>

                                    </ul>
                                    <span class="location-sp visible-xs">
                                        3570 Sqft, 2 beds, 2baths
                                    </span>

                                </div>
                            </div>
                        </div>
                        <div class="w-100 text-center">
                            <button class="btn btn-success wd" type="button"  id="bookingBtn">
                                <div class="spinner-border" id="spinner-border2" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <svg id="tick-ok2" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                                </svg>
                                <span id="book-viewing">Book my viewing</span>
                            </button>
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
</div>

<!--snd and offer model-->
<div class="modal fade" id="exampleModa2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabe2" aria-hidden="true">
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

                        <h3 class="long-need">Choose the number of payments</h3>
                        <div class="btn-group d-n-xs" role="group" aria-label="Basic example">
                            <button type="button" class="btn btn-outline-primary adjust-border rad" data-payments="1" id="payment1">1 Payment</button>
                            <button type="button" class="btn btn-outline-primary adjust-border" data-payments="2" id="payment2">2 Payment</button>
                            <button type="button" class="btn btn-outline-primary adjust-border" data-payments="4" id="payment4">4 Payment</button>
                            <button type="button" class="btn btn-outline-primary adjust-border rad2" data-payments="12" id="payment12">12 Payment</button>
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
                        <input type="range" name="offer_range" id="offer"  onchange="updatePrice(this.value);">
                        <input type="hidden" id="offer_price" name="offer" value="" />
                        <input type="hidden" id="property" name="property" value="" />
                        <input type="hidden" id="payment" name="payment" value="" />


                        <br>
                        <br>



                        <div class="shad">
                            <div class="row">

                                <div class="col-5">

                                    <img class="popupimage" style="height: 100px;" src="images/pr.png" class="img-fluid" alt="">

                                </div>
                                <div class="col-7 pl-md-0">
                                    <h3 class="long-need-inner spz prop_name"></h3>
                                    <span class="location-sp spc prop_location">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>

                                    </span>
                                    <span class="greem-text d-block n-sp prop_price">AED</span>
                                    <ul class="specs sp clearfix">
                                        <li >
                                            <span class="prop_square"></span> Sqft
                                        </li>
                                        <li>
                                            <span  class="prop_number_bedroom"></span> Beds</li>
                                        <li>
                                            <span class="prop_Property_Ref_No"></span></li>

                                    </ul>
                                    <span class="location-sp visible-xs">
                                        3570 Sqft, 2 beds, 2baths
                                    </span>

                                </div>
                            </div>
                        </div>
                        <div class="w-100 text-center">
                            <button class="btn btn-success wd2" type="button" id="offerBtn">
                                <div class="spinner-border" id="spinner-border" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <svg id="tick-ok" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                                </svg>
                                <span id="send-offer">Send my offer</span>
                            </button>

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
</div>

<div class="modal fade" id="modalEmail" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header p-0 pb-2">
                <h5 class="modal-title pt-0" id="exampleModalLongTitle">Email agent</h5>
                <button type="button" class="close p-0" data-dismiss="modal" aria-label="Close">
                    <span class="icon_svg">
                        <svg viewBox="0 0 30 20" class="modal_close">
                        <g id="svg-close"><rect transform="rotate(-45) translate(-14, 15)" x="5" y="1" width="25" height="3" rx="2" ry="2"></rect><rect transform="rotate(45) translate(0, -20)" x="5" y="15" width="25" height="3" rx="2" ry="2"></rect></g>
                        </svg>
                    </span>
                </button>
            </div>
            <form class="modal-form__form modal-form__form--big">
                <div class="modal-body">
                    <div class="modal-form-detail">
                        <div class="modal-form-image">
                            <img src="{{ Theme::asset()->url('images/l1.png') }}">
                        </div>
                        <div class="modal-form-info">
                            <div class="modal-form__info-title">
                                <div class="modal-form__title">Available Now | Interior Designed | Exclusive</div>
                                <div class="modal-form__price">250,000 AED/year</div>
                            </div>
                            <div class="modal-form__amenities">
                                <span class="modal-form__amenities-list">2
                                    <span class="svg">
                                        <svg viewBox="0 0 70.098 53.605" class="button__icon--style5">
                                        <g id="svg-bed"><g><path fill="#39434E" d="M68.496 31.402c0-3.722-3.028-6.75-6.75-6.75H8.351c-3.722 0-6.75 3.028-6.75 6.75l0.003 12.914h66.894 L68.496 31.402z M5.116 40.785l-0.015-9.383c0-1.793 1.458-3.25 3.25-3.25h53.395c1.791 0 3.2 1.5 3.2 3.25v9.383H5.116z"></path><rect x="5.2" y="47.8" fill="#39434E" width="7.3" height="3.5"></rect><rect x="57.6" y="47.8" fill="#39434E" width="7.3" height="3.5"></rect></g><g><path fill="#39434E" d="M8.886 21.652V11.061c0-2.895 2.354-5.25 5.25-5.25h41.829c2.896 0 5.2 2.4 5.2 5.25v10.592h0.218 c1.151 0 2.3 0.2 3.3 0.564V11.061c0-4.824-3.925-8.75-8.75-8.75H14.136c-4.825 0-8.75 3.926-8.75 8.75v11.153 c1.027-0.357 2.128-0.562 3.277-0.562H8.886z"></path><path fill="#39434E" d="M17.612 14.635c0-0.679 0.572-1.25 1.25-1.25h9.111c0.678 0 1.2 0.6 1.2 1.25v7.018h3.5v-7.018 c0-2.619-2.131-4.75-4.75-4.75h-9.111c-2.619 0-4.75 2.131-4.75 4.75v7.018h3.5V14.635z"></path><path fill="#39434E" d="M40.875 14.635c0-0.679 0.572-1.25 1.25-1.25h9.111c0.678 0 1.2 0.6 1.2 1.25v7.018h3.5v-7.018 c0-2.619-2.131-4.75-4.75-4.75h-9.111c-2.619 0-4.75 2.131-4.75 4.75v7.018h3.5V14.635z"></path></g></g>
                                        </svg>
                                    </span>
                                </span>
                                <span class="modal-form__amenities-list modal-form__amenities-list--bath">3
                                    <span class="svg">
                                        <svg viewBox="0 0 70.098 53.605" class="button__icon--style5">
                                        <g id="svg-bath"><g><path fill="#39434E" d="M65.527 13.563V6.726C65.527 3 62.8 0 59.4 0s-6.165 3.018-6.165 6.7 c0 1 0.8 1.8 1.8 1.75s1.75-0.783 1.75-1.75c0-1.748 1.221-3.226 2.665-3.226c1.445 0 2.7 1.5 2.7 3.226v6.836H4.597 C2.062 13.6 0 15.7 0 18.235v0.488c0 2.6 2.1 4.7 4.6 4.674h60.904c2.534 0 4.597-2.096 4.597-4.674v-0.488 C70.098 15.7 68 13.6 65.5 13.563z M66.598 18.724c0 0.637-0.502 1.175-1.097 1.175h-7.272H4.597 c-0.595 0-1.097-0.538-1.097-1.175v-0.488c0-0.637 0.502-1.174 1.097-1.174h60.904c0.595 0 1.1 0.5 1.1 1.174V18.724z"></path><path fill="#39434E" d="M11.004 47.376l-2.282 3.59c-0.491 0.832-0.214 1.9 0.6 2.395c0.279 0.2 0.6 0.2 0.9 0.2 c0.599 0 1.182-0.309 1.509-0.861l2.282-3.59c0.054-0.092 0.095-0.188 0.131-0.283c-1.084-0.43-2.118-0.953-3.102-1.555 C11.035 47.3 11 47.4 11 47.376z"></path><path fill="#39434E" d="M59.095 47.376c-0.013-0.021-0.03-0.039-0.044-0.061c-0.984 0.602-2.018 1.125-3.102 1.6 c0.035 0.1 0.1 0.2 0.1 0.283l2.281 3.59c0.326 0.6 0.9 0.9 1.5 0.861c0.303 0 0.609-0.078 0.888-0.244 c0.833-0.49 1.11-1.562 0.618-2.395L59.095 47.376z"></path><path fill="#39434E" d="M61.776 30.048c0 7.307-5.943 13.25-13.25 13.25H21.572c-7.306 0-13.25-5.943-13.25-13.25V26.46h-3.5v3.588 c0 9.2 7.5 16.8 16.8 16.75h26.954c9.236 0 16.75-7.514 16.75-16.75V26.46h-3.5V30.048z"></path></g></g>
                                        </svg>
                                    </span>
                                </span>
                            </div>
                            <div class="modal-form__list">
                                <div class="modal-form__list-label">Agent:</div>
                                <div class="modal-form__list-content">Millie Rae</div>
                            </div>
                            <div class="modal-form__list">
                                <div class="modal-form__list-label">Broker:</div>
                                <div class="modal-form__list-content">haus &amp; haus</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-form__input-container modal-form__text-area">
                        <textarea class="input modal-form__area " placeholder="Your message" spellcheck="false"></textarea>
                    </div>
                    <div class="modal-form__user-info">
                        <div class="modal-form__input-container modal-form__name">
                            <input class="input " placeholder="Your name" name="name"></div>
                        <div class="modal-form__input-container modal-form__email">
                            <input name="email" class="input " placeholder="Your email">
                        </div>
                    </div>
                    <div class="modal-form__input-container">
                        <div class="telephone__input-container ">

                            <div class="telephone__input-field-container">
                                <input class="input telephone__input-field" placeholder="Your phone">
                            </div>

                        </div>

                    </div>
                </div>
        </div>
        <div class="contact-form__button-area d-flex justify-content-between align-items-center">
            <div class="contact-form__checkbox-area">
                <label for="createAlert"><input id="createAlert" type="checkbox" class="contact-form__checkbox">Email me similar properties</label>
            </div>
            <div class="contact-form__button">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
        </form>
    </div>

</div>
</div>
</div>

<div style="display: none" id="svg_green">
<?php echo $svg_green; ?>
</div>

<div style="display: none" id="svg_green_filled">
<?php echo $svg_green_filled; ?>
</div>

<!--model ends-->
{!! Theme::partial('mobile-search', ['categoriess' => $categoriess, 'features' => $features, 'categories' => $categories, 'master_locations' => $master_locations]) !!}


<script type="text/javascript">

    function updatePrice(val) {
    var val1 = parseFloat(val);
    console.log(Number.parseFloat(val).toPrecision(4));
    $('.prop_price').html(priceLabel(val1.toFixed(2)));
    $("#offer_price").val(val);
    // $("#payment").val($(".active-btn")[0].data("payments"));
    }



    jQuery(document).ready(function(){
    var base_url = "{{URL('/')}}";
    // alert(base_url);
    $("#spinner-border").hide();
    $("#tick-ok").hide();
    $("#spinner-border2").hide();
    $("#tick-ok2").hide();
    $(".adjust-border").on('click', function(){
    $('.adjust-border').removeClass('active-btn');
    $(this).toggleClass('active-btn');
    $("#payment").val($(this).data("payments"));
    });
    $(".border2").on('click', function(){
    $('.border2').removeClass('active-btn');
    $(this).toggleClass('active-btn');
    });
    jQuery("#sort-by li").on("click", function(){
    var url = jQuery("#sort_byh").val();
    var sort = "{{isset($_GET['sort']) ? $_GET['sort'] : ''}}";
    var sortstring = 'sort=' + sort;
    var newsortstring = 'sort=' + jQuery(this).data('value');
    url = url.replace("&" + sortstring, "");
    url = url.replace(sortstring + "&", "");
    url = url + "&" + newsortstring;
    location.href = url;
    });
    jQuery("#sort-arrow").on("click", function(){
    jQuery("#sort-m").trigger("click");
    });
    jQuery("#sort-m").on("change", function(){
    jQuery("#sort-m-val").val(jQuery(this).val());
    jQuery("#frmhomesearch-m")[0].submit();
    });
    jQuery(".sort-by li").on("click", function(){

    });
    $(".image-carousel").owlCarousel({

    // stagePadding: 40,
    loop:true,
            margin: 8,
            loop: true,
            dots:true,
            nav:true,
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
    });
    var config = {
    isAuth:"{{Auth::check()}}",
    };
    function priceLabel(labelValue)
    {
    // Nine Zeroes for Billions
    return Math.abs(Number(labelValue)) >= 1.0e+9

            ? Math.abs(Number(labelValue)) / 1.0e+9 + " billion"
            // Six Zeroes for Millions 
            : Math.abs(Number(labelValue)) >= 1.0e+6

            ? Math.abs(Number(labelValue)) / 1.0e+6 + " million"
            // Three Zeroes for Thousands
            : Math.abs(Number(labelValue)) >= 1.0e+3

            ? Math.abs(Number(labelValue)) / 1.0e+3 + " K"

            : Math.abs(Number(labelValue));
    }
    function fetchPropDetail(obj, modal){
    var base_url = "{{URL('/')}}";
    var prop_id = obj;
    var image = $("#" + prop_id + "_images").prop('src');
    if (config.isAuth){
    $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
            type:'POST',
            url:"{{route('fetchDetails')}}",
            data:{
            prop_id:prop_id
            },
            success:function(data) {


            $('.prop_name').html(data.name);
            $('.prop_location').html(data.location);
            $('.prop_square').html(data.square);
            $('.prop_price').html(priceLabel(data.price));
            $('.prop_number_bedroom').html(data.number_bedroom);
            $('.prop_Property_Ref_No').html(data.Property_Ref_No);
            $('.popupimage').attr("src", base_url + "/storage/" + data.default_image);
            if (modal == 1){
            $('#property_id').val(data.id);
            $("#exampleModal").modal("show");
            } else if (modal == 2){
            var a5 = (data.price / 100) * 5;
            $("#offer").attr("min", data.price - Math.round(a5));
            console.log(parseFloat(data.price));
            console.log(parseInt(data.price));
            $("#offer").attr("max", data.price);
            $('input[name="property"]').val(data.id);
            $("#exampleModa2").modal("show");
            $("#offer").val(parseInt(data.price));
            $("#offer_price").val(data.price);
            }
            //hide


            }
    });
    } else{
    $("#exampleModal").modal("hide");
    $("#loginModal").modal("show");
    }
    }
    $(function(){

    $("body").on("click", ".mark-fav", function(){

    if (config.isAuth)
    {

    var id = $(this).data('id');
    markAsFavourite(id);
    } else{
    $("#loginModal").modal("show");
    }
    });
    $("body").on("click", ".remove-fav", function(){

    if (config.isAuth)
    {

    var id = $(this).data('id');
    removeAsFavourite(id);
    } else{
    $("#loginModal").modal("show");
    }
    });
    });
    function  markAsFavourite(id)
    {
    var idsave = "#savetext" + id;
    var svButton = "#svButton" + id;
    $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
            type:'POST',
            url:"{{route('mark-fav')}}",
            data:{id:id},
            success:function(data) {
            console.log(data);
            if (data.state == '0'){
            $(idsave).html("Save");
            $(svButton).html($("#svg_green").html());
            } else if (data.state == '1'){
            $(idsave).html("Saved");
            $(svButton).html($("#svg_green_filled").html());
            }
            }
    });
    }


    function  removeAsFavourite(id)
    {
    $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
            type:'POST',
            url:"{{route('remove-fav')}}",
            data:{id:id},
            success:function(data) {

            alert(data.message);
            }
    });
    }

    $(function(){

    $(document).on("click", ".day", function(){

    //
    var day = $(this).html();
    var date = $(".datepicker-days  > .table-condensed >thead > tr:eq(0) > th:eq(1)").html();
    var date_string = day + " " + date;
    $("#dateTime").html(date_string);
    //convert-date

    var date_value = formatDate(new Date(date_string));
    $("#date_input").val(date_value);
    });
    });
    function formatDate(date) {
    var monthNames = [
            "January", "February", "March",
            "April", "May", "June", "July",
            "August", "September", "October",
            "November", "December"
    ];
    var day = date.getDate();
    var monthIndex = date.getMonth() + 1;
    var year = date.getFullYear();
    return day + '/' + monthIndex + '/' + year;
    }

    $(function(){

    $(document).on("change", "input[name='meeting_duration']", function(){

    var value = $(this).val();
    $("input[name='duration']").val(value);
    });
    //
    $("#exampleModal").on("show.bs.modal", function(e){

    });
    $(document).on("click", ".box-items>a", function(){

    //alert('clickd');

    var time = $(this).data('time');
    $('input[name="meeting_time"]').val(time);
    });
    $(document).on("click", ".callnumber", function(){
    var val = $(this).data('num');
    var id = $(this).data('id');
    $("#" + id + '_call').text('+' + val);
    });
    //bookingModal
    $("#bookingBtn").on("click", function(){

    $("#spinner-border2").show();
    $(this).attr("disabled", "disabled");
    //
    var form = $("#bookingForm");
    var data = form.serialize();
    var modal = $('#exampleModal').find('.modal-body');
    var meeting_time = modal.find('input[name="meeting_time"]').val();
    var meeting_date = modal.find('input[name="date"]').val();
    var message = '';
    console.log(meeting_time);
    var error = false;
    if (meeting_time == "")
    {
    error = true;
    message = "Please select meeting time";
    }

    if (meeting_date == "")
    {
    error = true;
    message = "Please select meeting date";
    }

    //if-date-is-past
    if (meeting_date != "")
    {

    var validDate = checkDate(meeting_date);
    console.log(validDate);
    if (validDate)
    {
    error = true;
    message = 'Past Date is selected!';
    }
    }

    if (!error)
    {
    modal.find('#bookingErrorMessage').hide();
    saveBooking(data);
    } else{
    //show-error
    modal.find('#bookingErrorMessage').show();
    modal.find('#bookingErrorMessage').text(message);
    $("#spinner-border2").hide();
    $("#tick-ok2").hide();
    $(this).removeAttr("disabled");
    //alert(message);
    }




    });
    });
    function checkDate(date) {

    var selectedDate = new Date(date);
    var now = new Date();
    if (selectedDate < now) {
    return  true;
    }

    return false;
    }

    function saveBooking(data)
    {

    $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
            type:'POST',
            url:"{{route('save-booking')}}",
            data:data,
            success:function(data) {
            $("#spinner-border2").hide();
            $("#tick-ok2").show();
            $("#book-viewing").html("Booking request sent!");
            }
    });
    }

    // ----------------------------------------------------------Offer modal----------------------------------------


    $(function(){


    $("#payment1").on("click", function(){
    $("#payment").val("1");
    });
    $("#payment2").on("click", function(){
    $("#payment").val("2");
    });
    $("#payment4").on("click", function(){
    $("#payment").val("4");
    });
    $("#payment12").on("click", function(){
    $("#payment").val("12");
    });
    //
    $("#exampleModa2").on("hide.bs.modal", function(e){
    $("#tick-ok").hide();
    $("#spinner-border").hide();
    $("#send-offer").html("Send my offer");
    $(".adjust-border").removeClass("active-btn");
    });
    $("#exampleModal").on("hide.bs.modal", function(e){
    $("#tick-ok2").hide();
    $('input[name="meeting_time"]').val('');
    $('input[name="date"]').val('');
    $("#spinner-border2").hide();
    $("#book-viewing").html("Book my viewing");
    $("bookingBtn").removeAttr("disabled");
    $("#spinner-border2").hide();
    $("#tick-ok2").hide();
    $(".border2").removeClass("active-btn");
    $("#dateTime").html('');
    $("#bookingBtn").removeAttr("disabled");
    });
    $(".emailbtn").on("click", function (e) {
    var val = $(this).data('email');
    if (val != ''){
    window.location.href = "mailto:" + val;
    }
    })


            //bookingModal
            $("#offerBtn").on("click", function(){

    //
    $("#offerBtn").attr("disabled", "disabled");
    $("#spinner-border").show();
    var form = $("#OfferForm");
    var data = form.serialize();
    var modal = $('#exampleModa2').find('.modal-body');
    var error = false;
    if (!error)
    {
    saveoffer(data);
    } else{
    //show-error
    modal.find('#bookingErrorMessage').show();
    modal.find('#bookingErrorMessage').text(message);
    //alert(message);
    }

    });
    });
    function saveoffer(data)
    {

    $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
            type:'POST',
            url:"{{route('save-offer')}}",
            data:data,
            success:function(data) {
            $("#offerBtn").removeAttr("disabled");
            $("#spinner-border").hide();
            $("#tick-ok").show();
            $("#send-offer").html("Offer Sent!")
            }
    });
    }

    function openurl (params) {
    window.location.href = params;
    }
    $(document).on('change', '#offer', function(){
    $("#payment")
    });


</script>
<style>
    table{
        width: 100%;
    }
    .prop_card-list .prop_card-list-item .prop_card-image .prop__image img {

        height: 100%;
    }

    input[type=range] {
        -webkit-appearance: none;
        margin: 10px 0;
        width: 100%;
    }
    input[type=range]:focus {
        outline: none;
    }
    input[type=range]::-webkit-slider-runnable-track {
        width: 100%;
        height: 8px;
        cursor: pointer;
        animate: 0.2s;
        background: #25408f;
        border-radius: 10px;
        border: none;
    }
    input[type=range]::-webkit-slider-thumb {
        border: 2px solid #72bf44;
        height: 23px;
        width: 23px;
        border-radius: 23px;
        background: white;
        cursor: pointer;
        -webkit-appearance: none;
        margin-top: -7px;
    }
    input[type=range]:focus::-webkit-slider-runnable-track {

    }
    input[type=range]::-moz-range-track {
        width: 100%;
        height: 8px;
        cursor: pointer;
        animate: 0.2s;
        background: #25408f;
        border-radius: 10px;
        border: none;
    }
    input[type=range]::-moz-range-thumb {
        border: 2px solid #72bf44;
        height: 23px;
        width: 23px;
        border-radius: 23px;
        background: white;
        cursor: pointer;
        -webkit-appearance: none;
        margin-top: -7px;
    }
    input[type=range]::-ms-track {
        width: 100%;
        height: 12px;
        cursor: pointer;
        animate: 0.2s;
        background: transparent;
        border-color: transparent;
        color: transparent;
    }
    input[type=range]::-ms-fill-lower {
        background: #205928;
        border: 1px solid #18D501;
        border-radius: 2px;
        box-shadow: 1px 1px 1px #002200;
    }
    input[type=range]::-ms-fill-upper {
        background: #205928;
        border: 1px solid #18D501;
        border-radius: 2px;
        box-shadow: 1px 1px 1px #002200;
    }
    input[type=range]::-ms-thumb {
        margin-top: 1px;
        box-shadow: 3px 3px 3px #00AA00;
        border: 2px solid #83E584;
        height: 23px;
        width: 23px;
        border-radius: 23px;
        background: #439643;
        cursor: pointer;
    }
    input[type=range]:focus::-ms-fill-lower {
        background: #205928;
    }
    input[type=range]:focus::-ms-fill-upper {
        background: #205928;
    }
    .active-btn{
        background-color: #25408f !important;
        color: white !important;
    }
    .spinner-border{
        display: none;
    }
    .spinner-border {
        display: inline-block;
        width: 1rem;
        height: 1rem;
        color: white;
        margin-right: 10px;
    }
</style>