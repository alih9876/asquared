<!-- Theme Header -->
<style>
    ul.v-social {
        top: 138px;
    }
    @media (min-width: 1900px) and (max-width: 5000px) {
        .container-fluid {
            max-width: 1870px !important;
            padding-top: 105px;
        }
    }
</style>
<header class="head-main2 hight-auto">
    {!! Theme::partial('side-bar') !!}
    <!-- Top Bar -->
    {!! Theme::partial('header-bar') !!}
    <!-- Main Menu -->
    {!! Theme::partial('menu') !!}
</header>
<style type="text/css">
  /*#keyword{
    background: white;
    margin-top: 7px;
    height: 38px;
    border-radius: 4px !important;
    position: initial;
    }*/

</style>
<section class="main-homes ppage" >
    <div class="bgheadproject hidden-xs d-n-xs">
        <div class="description">
            <div class="row rbt" style="margin-left: 0; border-left: none;">
                <div class="container">
                    {!! Theme::partial('search-box', ['type' => 'project', 'categories' => $categories]) !!}
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid w90 padtop30" style="padding: 0;     ">
        <div class="projecthome">
            <div class="arow">
                <div class="d-n-xs">
                    {!! Theme::partial('breadcrumb') !!}
                </div>

                <section class="prop-lists">
                    <div class="">
                        <div >
                            <div class="row align-items-center mb-2 ml-2 mr-2">
                                <div class="col-lg-7 col-md-3">
                                    <h4 class="title-h4 mb-1">Found {{$projects->total()}} new projects in Dubai </h4>
                                </div>
                                <div class="col-lg-5 col-md-9" style="padding: 0;">
                                    <div class="prop_header-right">
                                        <a href="#" id="a3" data-tabb="offplan" class="filter-map d-block d-sm-none">
                                            <i class="fa fa-filter">
                                            </i> Filter
                                        </a>
                                        <span class="sort-text d-none d-sm-block">Sort by:</span>
                                        <div role="button" class="dropdown dropdown-sort">
                                            <button id="sort-m" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-select">
                                                <span class="dropdown-text">
                                                    @if(!empty(request()->input('sort_by')))
                                                    {{ucwords(request()->input('sort_by'))}}       
                                                    @else
                                                    Featured
                                                    @endif
                                                </span>
                                            </button>
                                            <ul id="sort-by" aria-labelledby="sort-m" class="dropdown-menu sort-by">
                                                <li data-value="featured">Featured</li>
                                                <li data-value="price-lh">Price</li>
                                                
                                                <li data-value="newest">Newest
                                                </li>
                                                <li data-value="price-hl">Price
                                                High to low</li>
                                            </ul>
                                        </div>
                                        <!-- <a href="#!" class="filter-map">
                                            <span class="icon_svg">
                                                <svg viewBox="0 0 18 22" xmlns="http://www.w3.org/2000/svg" class="button__icon--style4">
                                                    <path d="M8.99979 0.200012C11.3998 0.200012 13.6798 1.16001 15.3598 2.84001C18.8398 6.44001 18.8398 12.2 15.3598 15.68L10.1998 21.32C9.83978 21.68 9.47978 21.8 8.99979 21.8C8.51978 21.8 8.15979 21.56 7.79979 21.32L2.63979 15.8C-0.840215 12.2 -0.840215 6.44001 2.63979 2.96001C4.31979 1.16001 6.59979 0.200012 8.99979 0.200012ZM14.5198 14.84C17.5198 11.72 17.5198 6.80001 14.5198 3.68001C13.0798 2.24001 11.0398 1.40001 8.99979 1.40001C6.95978 1.40001 4.91979 2.24001 3.47979 3.68001C0.479786 6.80001 0.479786 11.72 3.47979 14.84L8.63978 20.36C8.75978 20.6 8.87979 20.6 8.99979 20.6C9.11979 20.6 9.23979 20.6 9.35979 20.48L14.5198 14.84ZM8.99979 5.00001C11.0398 5.00001 12.5998 6.56001 12.5998 8.60001C12.5998 10.64 11.0398 12.2 8.99979 12.2C6.95978 12.2 5.39979 10.64 5.39979 8.60001C5.39979 6.56001 6.95978 5.00001 8.99979 5.00001ZM8.99979 6.20001C7.67979 6.20001 6.59979 7.28001 6.59979 8.60001C6.59979 9.92001 7.67979 11 8.99979 11C10.3198 11 11.3998 9.92001 11.3998 8.60001C11.3998 7.28001 10.3198 6.20001 8.99979 6.20001Z">
                                                    </path>
                                                </svg>
                                            </span>
                                            Map View
                                            <span class="tag-new d-none d-sm-block"> New</span>
                                        </a> -->
                                    </div>
                                </div>
                            </div> 

                        </div>
                    </section>
                </div>


                <div class="row container-fluids">
                    <div class="col-md-9 projects col-sm-12">
                        @if ($projects->count())

                        @foreach ($projects as $in=>$project)


                        <!-- Property Card -->
                        <div class="prop_card-list"  onclick="javascript:openurl('{{ $project->url }}')">
                            <a  class="prop_card-list-item"  style="cursor:pointer"  >
                                <div class="aprop_card-image" style="position: relative;">
                                    <img src="{{ get_object_image($project->banner) }}" class="sold-img">
                                    
                                <!-- <div class="owl-theme owl-carousel  prop__image image-carousel" id="image-carousel-{{$project->id}}">
                                    @foreach ($project->images as $ind=>$image)
                                    <?php if ($ind == 3) break; ?>
                                    <div class="item">
                                        @if(file_exists(public_path('storage/'.get_object_image_thumb($image,225) ) ) )
                                        <img src="{{ get_object_image(get_object_image_thumb($image,225)) }}" class="old-img">
                                        @else
                                        <img src="{{ get_object_image($image) }}" class="old-img">
                                        @endif
                                    </div>
                                    @endforeach


                                </div> -->
                            </div>
                            <div class="prop_card-content">
                                <div class="prop_card-header"  onclick="javascript:openurl('{{ $project->url }}')"  >
                                    @if(!empty($project->investor->name))
                                    <div class="prop_card-price">
                                        <p class="price name-head greem-text price-prop capt">
                                            {{$project->investor->name}} . {{$project->completion_status}}
                                            <!-- {{ format_price($project->price, $project->currency) }} -->
                                        </p>
                                    </div>
                                    @endif
                                    <h2 class="prop_card-title">
                                        @if(strlen($project->name) > 40 )
                                        {{$project->name}}
                                        @else
                                        {{$project->name}}
                                        @endif

                                    </h2>
                                    <p class="prop_card-location ">
                                        <span class="icon_svg d-none d-sm-block">
                                            <svg class="button__icon--style4" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                            d="M12.9165 7.08335C12.9165 6.25002 12.6665 5.58335 12.0832 5.00002C11.4998 4.41669 10.8332 4.16669 9.99984 4.16669C9.1665 4.16669 8.49984 4.41669 7.9165 5.00002C7.33317 5.58335 7.08317 6.25002 7.08317 7.08335C7.08317 7.91669 7.33317 8.58335 7.9165 9.16669C8.49984 9.75002 9.1665 10 9.99984 10C10.8332 10 11.4998 9.75002 12.0832 9.16669C12.6665 8.58335 12.9165 7.91669 12.9165 7.08335ZM15.8332 7.08335C15.8332 7.91669 15.6665 8.58335 15.4165 9.16669L11.2498 18C11.1665 18.25 10.9165 18.4167 10.6665 18.5834C10.4165 18.75 10.1665 18.8334 9.9165 18.8334C9.6665 18.8334 9.4165 18.75 9.1665 18.5834C8.9165 18.4167 8.74984 18.25 8.6665 18L4.49984 9.16669C4.24984 8.58335 4.1665 7.91669 4.1665 7.08335C4.1665 5.50002 4.74984 4.08335 5.9165 2.91669C7.08317 1.75002 8.4165 1.16669 10.0832 1.16669C11.7498 1.16669 13.0832 1.75002 14.2498 2.91669C15.4165 4.08335 15.8332 5.41669 15.8332 7.08335Z" />
                                        </svg>
                                    </span>
                                    <span class="prop_card-location-text"> {{ $project->location }}</span>
                                </p>
                            </div>
                            <div class="prop-card-info">
                                <div class="prop_card-info-content">
                                    <ul class="prop_card-amenities">
                                        <li>
                                            {{$project->category->name}}
                                        </li>
                                        @if($project->living_type != 'commercial')
                                        <li>
                                            @if($project->number_bedroom == 'ST') Studio
                                            @elseif($project->number_bedroom == '0') Studio @else
                                            {{ $project->number_bedroom }} Beds @endif
                                            <span class="icon_svg">
                                                <svg class="button__icon--style5" viewBox="0 0 22 18"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                d="M21.2858 11.9143C21.2858 10.7143 21.0286 9.68573 20.5144 8.9143V7.7143C20.5144 5.74287 19.7429 3.94287 18.2858 2.57145C16.9144 1.20002 15.0286 0.428589 13.0572 0.428589H8.94293C6.9715 0.428589 5.08578 1.20002 3.62864 2.57145C2.25721 3.94287 1.40007 5.82859 1.40007 7.7143V9.00002C0.971498 9.77145 0.714355 10.8 0.714355 11.9143C0.714355 11.9143 0.714355 12.1714 0.714355 12.3429V16.5429C0.714355 17.1429 1.14293 17.5714 1.65721 17.5714H2.51436C3.02864 17.5714 3.45721 17.1429 3.45721 16.6286C3.45721 15.7714 3.9715 15.1714 4.65721 15.1714H17.5144C18.2001 15.1714 18.7144 15.8572 18.7144 16.6286C18.7144 17.1429 19.1429 17.5714 19.6572 17.5714H20.5144C21.0286 17.5714 21.4572 17.1429 21.4572 16.6286V12.4286C21.2858 12.2572 21.2858 11.9143 21.2858 11.9143ZM3.62864 8.48573H18.2858C19.2286 8.48573 20.0858 9.77145 20.2572 11.4H1.74293C1.91436 9.77145 2.68578 8.48573 3.62864 8.48573ZM17.7715 7.54287H11.5144V5.3143C11.5144 5.05716 11.6858 4.88573 11.9429 4.88573H17.4286C17.6858 4.88573 17.8572 5.05716 17.8572 5.3143V7.54287H17.7715ZM10.4858 7.54287H4.22864V5.3143C4.22864 5.05716 4.40007 4.88573 4.65721 4.88573H10.1429C10.4001 4.88573 10.5715 5.05716 10.5715 5.3143V7.54287H10.4858ZM8.94293 1.37145H13.0572C16.6572 1.37145 19.4858 4.20002 19.4858 7.7143V7.88573C19.2286 7.7143 18.9715 7.62859 18.7144 7.54287V5.3143C18.7144 4.54287 18.1144 3.94287 17.3429 3.94287H11.8572C11.5144 3.94287 11.1715 4.02859 11.0001 4.28573C10.7429 4.1143 10.4858 3.94287 10.1429 3.94287H4.65721C3.88578 3.94287 3.28578 4.62859 3.28578 5.3143V7.54287C3.02864 7.62859 2.7715 7.7143 2.51436 7.88573V7.7143C2.42864 4.28573 5.34293 1.37145 8.94293 1.37145ZM20.3429 16.6286H19.6572C19.6572 15.2572 18.6286 14.1429 17.4286 14.1429H4.5715C3.3715 14.1429 2.34293 15.2572 2.34293 16.6286H1.65721V12.4286H20.2572V16.6286H20.3429Z" />
                                            </svg>
                                        </span>
                                    </li>
                                    @endif

                                </ul>

                            </div>
                        </div>
                        <div class="prop-card-actions" style="display: inline-flex;    justify-content: space-between;">
                            <h5 class="proj_price">From {{ format_price($project->price_from, $project->currency) }}</h5>
                            

                        </div>
                    </div>
                    <div class="prop-card-logo prj-card-logo">
                        @if($project->is_featured == 1)
                        <p class="prop_card-tag">
                            FEATURED
                        </p>
                        @endif
                        <div class="prop_card-broker-image">
                            <img src="{{!empty($project->investor->developer_logo) ? get_object_image($project->investor->developer_logo) : Theme::asset()->url('images/logo-blue.svg') }}" width="80">

                        </div>
                        <button class="pull-right btn btn-default-outline btn-md img1 text-nowrap" data-id="{{$project->id}}" onclick="fetchPropDetail({{$project->id}}, 1);">
                            Learn more</button>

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
                            List your project with us
                        </h1>
                        <button class="btn yelllow-btn">List your project</button>
                    </div>
                </a>
                <div class="pup-searches ">
                    <b>Contact Us</b>
                    <ul class="address-lists">
                        <li>
                            <i class="fa fa-map-marker" aria-hidden="true">
                            </i> 401, Bay Square Building 6, Business Bay, Dubai, UAE.</li>
                            <li>
                                <i class="fa fa-mobile" aria-hidden="true">
                                </i>
                                <a href="#">+971 4 4542588</a>
                            </li>
                            <li>
                                <i class="fa fa-print" aria-hidden="true">
                                </i>
                                <a href="#">+971 4 4542599</a>
                            </li>
                            <li>
                                <i class="fa fa-envelope" aria-hidden="true">
                                </i>
                                <a href="#">sales@springfield-re.com</a>
                            </li>
                        </ul>
                    </div>

                </div>


            </div>
        </div>
    </div>
</div>
</section>
<br>
<div class="col-sm-12">
    <nav class="d-flex justify-content-center pt-3" aria-label="Page navigation example">
        {!! $projects->links() !!}
    </nav>
</div>
<br>
<br>

<style type="text/css">
    .location-suggest {
        position: absolute;
        left: 0;
        width: 100% !important;
        max-height: 300px;
        overflow-y: auto;
        box-shadow: 0 0 10px 1px #0003;
        padding: 10px;
        top: 69px;
    }
</style>
<script type="text/javascript">
    var dubai_areas=[];
    var dubai_projects = [];
    <?php
    if(isset($master_projects)):
      if(count($master_projects) > 0):
        foreach($master_projects as $location): ?>
            dubai_projects.push("<?php echo $location;?>");
        <?php endforeach;
    endif;
endif;
?>
$(document).ready(function(){
    $("#sort-by li").on("click", function(){
        var fl = $(this).data("value");
        $("#sort_by").val(fl);
        $("#submit").trigger('click');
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

</script>
<input type="hidden" name="projectsrch" value="{{route('public.projects')}}" id="projectsrch">
<input type="hidden" name="propsrch" value="{{route('public.properties')}}" id="propsrch">
{!! Theme::partial('mobile-search', ['categoriess' => $categoriess, 'features' => $features, 'categories' => $categories, 'master_locations' => $master_projects]) !!}