@php
use Botble\RealEstate\Enums\ProjectStatusEnum;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;

$properties = collect([]);

if (is_plugin_active('real-estate')) {
$projects = app(PropertyInterface::class)->advancedGet([
'condition' => [
're_properties.is_featured' => true,
],
'take'      => 12,
'with'      => ['currency'],
]);
}
@endphp
@if ($properties->count())
<section class="featured-property visible-xs">
  <div class="buildings"></div>
  <div class="container-fluidz paddz">
    <h1>Featured Properties</h1>
    <div id="owl-demo4" class="owl-carousel owl-theme">
        @foreach ($properties as $property)
        <div class="item">
         <div class="box-items">
            <img src="{{ get_object_image($property->image) }}" class="img-respoinsive">
            <div class="box-desc">
               <div class="p-area">
                 <div class="row">
                   <div class="col-md-9 col-9">
                     <h6>@if(strlen($property->name) > 25 )
                        {{substr($property->name,0,25).'...'}}
                        @else
                        {{$property->name}}
                    @endif</h6>
                    <p>{{$property->location}}</p>
                    <h5 class="green">{{ format_price($property->price, $property->currency) }}</h5>
                </div>
                <div class="col-md-3 col-3">
                  <div class="img-area">
                     <img src="{{ get_image_url(theme_option('logo')) }}" class="flight">
                 </div>
             </div>
         </div>

     </div>
     <div class="white-area">
       <ul class="specs-list clearfix">
          <li>


            <i class="fa fa-circle" aria-hidden="true"></i> {{$property->square}} Sqft
        </li>
        <li>
            <i class="fa fa-circle" aria-hidden="true"></i> {{$property->number_bedroom}} Beds</li>
             @if($property->completion_status)
                           <li>
              <i class="fa fa-circle" aria-hidden="true"></i>
              {{ucwords(str_replace("-"," ", $property->completion_status))}}
              </li>
              @endif

          </ul>
      </div>
  </div>
</div>
</div>
</div>
@endforeach
<div class="text-center" style="padding-bottom: 32px;">
    <a href="{{URL::to('/')}}/properties" class="green-btn m-b">View All Listings</a>
</div>
</div>
</section>
@endif
