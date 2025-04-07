@extends('core/base::layouts.admin.master')
@section('content')
<!-- Navigation Bar-->

<!-- End Navigation Bar-->

<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->
<style type="text/css">
    .loader{
           text-align: center;
    display: block;
    text-align: center;
    display: block;
    position: absolute;
    /* left: 50%; */
    width: 100%;
    height: 100%;
    /* top: 40%;
    }
</style>
<div class="content-page">
    <div class="content">


        @include('core/base::layouts.admin.alert')
<!-- 
                    <div id="dashboard-alerts">
                        <verify-license-component verify-url="{{ route('settings.license.verify') }}" setting-url="{{ route('settings.options') }}"></verify-license-component>
                    </div>
                    {!! apply_filters(DASHBOARD_FILTER_ADMIN_NOTIFICATIONS, null) !!}
                    <div class="row">
                        {!! apply_filters(DASHBOARD_FILTER_TOP_BLOCKS, null) !!}
                    </div>
                -->



                <!-- Start container-fluid -->
                <div class="container-fluid">
                    <div class="row top-buttons">
                        <a href="{{route('admin/create-properties')}}" class="btn btn-success"><i class="fa fa-plus"></i> Add New Property</a>
                    </div>
                    <div class="row search-filters">

                    </div>
                    <div class="row mt-1">
                        <div class="col-12">

                            <div class="card">
                                <div class="card-body">


                                    <div class="table-responsive">
                                        <div class="loader" style="text-align: center;display: none">
                                            <img src="{{asset('themes/new_theme/assets/images/loadergif.gif')}}" style="width: 50px;margin-top: 40%;">
                                        </div>                                            
                                        <table class="table table-bordered table-responsive" style="min-height: 300px;">

                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Reference</th>
                                                    <th>Listing</th>
                                                    <th>Agent</th>
                                                    <th>Category</th>
                                                    <th>Type</th>
                                                    <th>Location</th>
                                                    <th>Price</th>
                                                    <th>Quality Score</th>
                                                    <th>Status</th>
                                                    <th>Bed</th>
                                                    <th>Sqft</th>
                                                    <th>Insert</th>
                                                    <th>Actions</th>
                                                </tr>
                                                <tr>
                                                    <!-- <th style="width: 50px;"><input type="checkbox"  name="select_all" id="select_all"></th> -->

                                                    <th style="width: 50px;"><input class="form-control filter-input" value="{{NULL}}" type="text" data-type="id" id="webid" /></th>

                                                    <th style="width: 50px;"><input id="reference" data-type="reference" value="{{NULL}}"  class="form-control filter-input" type="text" /></th>

                                                    <th style="width: 50px;"><select data-type="listing"  id="listing"  
                                                     class="form-control filter-input">
                                                     <option value="{{NULL}}" selected></option>
                                                     <option value="0">Standard</option>
                                                     <option value="1">Featured</option>

                                                 </select> </th>

                                                 <th style="width: 50px;"><select data-type="agent"  id="agent"
                                                     class="form-control filter-input">
                                                     <option value="{{NULL}}" selected></option>
                                                     @foreach($agents as $a)
                                                     <option id="{{$a->id}}">{{$a->name}}</option>
                                                     @endforeach
                                                 </select></th>

                                                 <th style="width: 50px;"><select id="list_category" 
                                                     class="form-control filter-input" data-type="category" >
                                                     <option value="{{NULL}}" selected></option>
                                                     <option value="rent">Residential For Rent</option>
                                                     <option value="buy">Residential For Sale</option>
                                                     <option value="commerical-rent">Commercial For Rent</option>
                                                     <option value="commerical-buy">Commercial For Sale</option>
                                                 </select></th>

                                                 <th style="width: 50px;"><select id="list_type"
                                                     class="form-control filter-input" data-type="type" >
                                                     <option value="{{NULL}}" selected></option>
                                                     @foreach($categories as $c)
                                                     <option value="{{$c->id}}">{{$c->name}}</option>
                                                     @endforeach
                                                 </select></th>

                                                 <th style="width: 50px;"><select id="location"
                                                     class="form-control filter-input" data-type="location" >
                                                     <option value="{{NULL}}"></option>
                                                 </select></th>

                                                 <th style="width: 50px;"></th>

                                                 <th style="width: 50px;"></th>

                                                 <th style="width: 50px;"><select id="status" 
                                                     class="form-control filter-input" data-type="status" >
                                                     <option value="{{NULL}}" selected></option>
                                                     <option value="approved">Online</option>
                                                     <option value="pending">Offline</option>
<!--                                                           <option>Need Update</option>
                                                          <option>Outside</option>
                                                          <option>Pending Verification</option>
                                                          <option>Verification Rejected</option>
                                                        <option>Verified</option>
                                                        <option>Verification Expired</option>
                                                        <option>Under Review</option>
                                                        <option>Rera Expired</option>
                                                        <option>Rera Invalid Permit</option> -->

                                                    </select></th>

                                                    <th style="width: 50px;"><select id="bed"
                                                     class="form-control filter-input" data-type="bed" >
                                                     <option value="{{NULL}}" selected></option>
                                                     <option value="ST">Studio</option>
                                                     <option value="1">1</option>
                                                     <option value="2">2</option>
                                                     <option value="3">3</option> 
                                                     <option value="4">4</option>
                                                     <option value="5">5</option>                                                    
                                                     <option value="6">6</option>
                                                     <option value="7">7</option>
                                                     <option value="7+">7+</option>
                                                     <option value="N/A">N/A</option>
                                                 </select> </th>

                                                 <th style="width: 50px;"></th>

                                                 <th style="width: 50px;"></th>

                                                 <th style="width: 50px;"></th>
                                             </tr>
                                         </thead>
                                         <tbody id="tbody">
                                            @foreach($properties as $p)

                                            <tr id="tr{{$p->id}}">
                                                <!-- <td><input type="checkbox" name="checkbox" value="{{$p->id}}"></td> -->
                                                <td>{{$p->id}}</td>
                                                <td>{{$p->Property_Ref_No}}</td>
                                                <td>@if($p->is_featured==1) Featured @else Standard @endif </td>
                                                <td>{{$p->agent->name}}</td>
                                                <td>@if($p->living_type=='residential')
                                                    Residential
                                                    @else
                                                    Commercial
                                                    @endif

                                                    @if($p->type=='rent')
                                                    For Rent
                                                    @else
                                                    For Sale
                                                    @endif
                                                </td>
                                                <td>{{$p->category->name}}</td>
                                                <td>{{$p->location}}</td>
                                                <td>{{ format_price($p->price, $p->currency) }}</td>
                                                <td style="position: relative;left: 0;"> 

                                                    <?php

                                                    $total = 100;
                                                    $final = 0;    
                                                    $images = $p->images;
                                                    $sizeimg = sizeof($images);
                                                    if($sizeimg > 11){
                                                        $final =$final + 25;
                                                    }

                                                    if(empty($p->title)){
                                                        $titles = -1;
                                                    }else{
                                                        $titles = 1;
                                                        $final =$final + 25;
                                                    }

                                                    if(empty($p->description)){
                                                        $descriptioni = -1;
                                                    }else{
                                                        $descriptioni = 1;
                                                        $final =$final + 25;                                                            
                                                    }

                                                    $locationi = 0;
                                                    if(!empty($p->Property_Name)){
                                                        $locationi++;
                                                    }

                                                    if(!empty($p->Community)){
                                                        $locationi++;
                                                    }

                                                    if(!empty($p->subcommunity)){
                                                        $locationi++;
                                                    } 

                                                    if($locationi > 1){
                                                        $final =$final + 25;                                                            
                                                    }

                                                    ?>    

                                                    @if($final < 35)
                                                    @php $color = 'bg-danger'; @endphp
                                                    @elseif($final < 70)
                                                    @php $color = 'bg-warning'; @endphp
                                                    @else
                                                    @php $color = 'bg-success'; @endphp
                                                    @endif                                                    

                                                    <div class="progress mb-3 showhover" data-div="showhover{{$p->id}}" data-tr='tr{{$p->id}}' style="height: 1.25rem">
                                                        <div class="progress-bar {{$color}}" role="progressbar" aria-valuenow="{{$final}}" aria-valuemin="0" aria-valuemax="100" style="width: {{$final}}%;">{{$final}}%
                                                            <span class="sr-only">{{$final}}% Complete</span>
                                                        </div>
                                                    </div>
                                                    <!--                                                         <span class="showhover" data-div="showhover{{$p->id}}" data-toggle="tooltip"  data-tr='tr{{$p->id}}'>80%</span> -->

                                                    <div id="showhover{{$p->id}}" class="container border col-4 quality_score_div" style="position: absolute;">

                                                        <p class="text-uppercase"><strong>quality score of selected listing</strong></p>

                                        <!-- <div class="row">
                                            <div class="col-lg-5 col-md-5 col-sm-5">


                                                <div class="border p-1 col-8 bg-danger">
                                                    <h6 class="pl-2 text-capitalize">no</h6>
                                                </div>

                                                
                                            </div>

                                            <div class="col-lg-7 col-md-7 col-sm-7">
                                                <label class="pt-1 text-left text-danger">Verified</label>
                                            </div>
                                            
                                        </div> -->
                                        

                                        <div class="row">
                                            <div class="col-lg-5 col-md-5 col-sm-5">

                                                @if($sizeimg < 10)
                                                <div class="border p-1 col-8 bg-danger">
                                                    @elseif($sizeimg < 20)
                                                    <div class="border p-1 col-9 bg-warning">
                                                        @else
                                                        <div class="border p-1 col-8 bg-success">
                                                            @endif

                                                            <h6 class="pl-2 text-capitalize text-white">{{$sizeimg}}/30</h6>
                                                        </div>


                                                    </div>

                                                    <div class="col-lg-3 col-md-3 col-sm-3">
                                                        <label class="pt-1 text-left text-success">Photos</label>
                                                    </div>

                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-5 col-md-5 col-sm-5">

                                                     @if($titles==1)
                                                     <div class="border p-1 col-8 bg-success">
                                                        <h6 class="pl-2 text-capitalize text-white">OK</h6>
                                                    </div>
                                                    @else
                                                    <div class="border p-1 col-8 bg-danger">
                                                        <h6 class="pl-2 text-capitalize text-white">No</h6>
                                                    </div>
                                                    @endif


                                                </div>

                                                <div class="col-lg-7 col-md-7 col-sm-7">
                                                    <label class="pt-1 text-left text-success">Title</label>
                                                </div>

                                            </div>


                                            <div class="row">
                                                <div class="col-lg-5 col-md-5 col-sm-5">
                                                    @if($descriptioni==1)
                                                    <div class="border p-1 col-8 bg-success">
                                                        <h6 class="pl-2 text-capitalize text-white">OK</h6>
                                                    </div>
                                                    @else
                                                    <div class="border p-1 col-8 bg-danger">
                                                        <h6 class="pl-2 text-capitalize text-white">No</h6>
                                                    </div>
                                                    @endif


                                                </div>

                                                <div class="col-lg-7 col-md-7 col-sm-7">
                                                    <label class="pt-1 text-left text-success">Description</label>
                                                </div>

                                            </div>


                                            <div class="row">
                                                <div class="col-lg-5 col-md-5 col-sm-5">

                                                 @if($locationi > 1)
                                                 <div class="border p-1 col-8 bg-success ">
                                                    <h6 class="pl-2 text-capitalize text-white">{{$locationi}}/3</h6>
                                                </div>                                                
                                                @else
                                                <div class="border p-1 col-8 bg-danger ">
                                                    <h6 class="pl-2 text-capitalize text-white">{{$locationi}}/3</h6>
                                                </div>                                               
                                                @endif
                                            </div>

                                            <div class="col-lg-7 col-md-7 col-sm-7">
                                                <label class="pt-1 text-left text-success">Full Location</label>
                                            </div>
                                            
                                        </div>


                                    </div>






                                </td>   

                                <td>@if($p->moderation_status=='approved') <label class="btn btn-success">Online</label> @else <label class="btn btn-danger">Offline</label> @endif</td>
                                <td>{{$p->number_bedroom}}</td>
                                <td>{{$p->square}}</td>
                                <td>{{date('d F Y h:i a',strtotime($p->created_at))}}</td>

                                <td>


                                 <div class="dropdown">
                                    <button class="btn btn-info dropdown-toggle" type="button" data-toggle="dropdown"><strong>...</strong></button>
                                    <ul class="dropdown-menu dropdown-menu-right" style="padding: 10px;left: -85px">
                                    <a  style="color: black" href="{{route('admin/edit/property',['id'=>$p->id])}}">
                                     <li    data-href="{{route('admin/edit/property',['id'=>$p->id])}}">
                                      
                                     
                                      <i class="fa fa-edit"></i> Edit
                                    
                                      
                                      </li>
                                        </a>
                                      
<a  href="{{$p->url}}" target="_blank" style="color: black" href="#">
                                      <li  data-href="{{$p->url}}">

                                      
                                      <i class="fa fa-search"></i> View Ad
                                      
                                      
                                      </li>
                                      </a>

                                      <li class="unpublish-property"   data-url="{{route('admin-unpublish-property',['id'=>$p->id])}}"><a style="color: black;cursor: pointer;"><i class="fa fa-eye"></i>@if($p->moderation_status=='approved') Unpublish @else Publish @endif</a></li>

                                      <li class="delete-property" data-href="{{route('admin/delete/property',['id'=>$p->id])}}"><a  style="color: black"><i class="fa fa-trash"></i> Delete</a></li>

                                  </ul>
                              </div>


                          </td>                                                                                                                                                            
                      </tr>

                      @endforeach
                      <tr>
                          <td colspan="14">
                                
                                {{$properties->links()}}

                          </td>
                      </tr>
                  </tbody>
              </table>
          </div>

          
      </div>
  </div>
</div>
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

            <script>

                $('.filter-input').keyup(function(){

                    $('.table-responsive').addClass('loaderdiv');
                    $('.loader').show();
                    val = $(this).val();
                    type = $(this).attr('data-type');
                    var url = '{{url("get-property-list-search")}}?'+type+'='+val;
                    $('.filter-input').each(function(){

                        dtype = $(this).attr('data-type');
                        dval = $(this).val();

                        if(dtype!=type){
                           var param = '&'+dtype+'='+dval; 
                           url = url + param;
                       }

                   });

                    $.ajax({
                        type:'GET',
                        url:url,
                        data:{_token: "{{ csrf_token() }}"
                    },
                    success: function( msg ) {
                        $('#tbody').html(msg);
                        $('.table-responsive').removeClass('loaderdiv');   
                        $('.loader').hide();                                     
                    }
                });
                });




                $('.filter-input').change(function(){

                    $('.table-responsive').addClass('loaderdiv');
                    $('.loader').show();
                    val = $(this).val();

                    type = $(this).attr('data-type');
                    var url = '{{url("get-property-list-search")}}?'+type+'='+val;
                    $('.filter-input').each(function(){

                        dtype = $(this).attr('data-type');
                        dval = $(this).val();

                        if(dtype!=type){
                           var param = '&'+dtype+'='+dval; 
                           url = url + param;
                       }

                   });

                    $.ajax({
                        type:'GET',
                        url:url,
                        data:{_token: "{{ csrf_token() }}"
                    },
                    success: function( msg ) {
                        $('#tbody').html(msg);
                        $('.table-responsive').removeClass('loaderdiv');   
                        $('.loader').hide();                                     
                    }
                });
                });

            </script>

            @endsection