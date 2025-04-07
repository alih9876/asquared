
@foreach($properties as $p)

<tr id="tr{{$p->id}}">
    <td><input type="checkbox" class="cbp" name="checkbox[]" value="{{$p->id}}"></td>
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

        <div id="showhover{{$p->id}}" class="container border col-4 quality_score_div">
            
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

                                            <label class="ml-3 text-primary">Submit document for verification</label>
                                            
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-5 col-md-5 col-sm-5">

                                                @if($sizeimg < 10)
                                                <div class="border p-1 col-8 bg-danger">
                                                    @elseif($sizeimg < 20)
                                                    <div class="border p-1 col-8 bg-warning">
                                                        @else
                                                        <div class="border p-1 col-8 bg-success">
                                                            @endif

                                                            <h6 class="pl-2 text-capitalize text-white">{{$sizeimg}}/30</h6>
                                                        </div>

                                                        
                                                    </div>

                                                    <div class="col-lg-7 col-md-7 col-sm-7">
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

                                <td>
                                    @if($p->moderation_status=='approved') 
                                    <label class="btn btn-success">Online</label> @elseif($p->moderation_status == 'rejected') 
                                    <label title="{{$p->notes}}" class="btn btn-warning">Rejected</label> 
                                    @else 
                                    <label title="{{$p->notes}}" class="btn btn-danger">Offline</label> 
                                    @endif
                                </td>
                                <td>{{$p->number_bedroom}}</td>
                                <td>{{$p->square}}</td>
                                <td>{{$p->permit_number}}</td>
                                <td>{{date('d F Y h:i a',strtotime($p->created_at))}}</td>
                                <td>{{$p->subcommunity}}</td>
                                <td>{{$p->unit_number}}</td>
                                
                                <td>


                                 <div class="dropdown">
                                    <button class="btn btn-info dropdown-toggle" type="button" data-toggle="dropdown"><strong>...</strong></button>
                                    <ul class="dropdown-menu dropdown-menu-right" style="padding: 10px;left: -85px">
                                      <a  style="color: black" href="{{route('admin/edit/property',['id'=>$p->id])}}">
                                        <li>
                                            <i class="fa fa-edit"></i> Edit
                                        </li>
                                    </a>

                                    <li><a  href="{{$p->url}}" target="_blank" style="color: black" href="#"><i class="fa fa-search"></i> View Ad</a></li>

                                    @if((Auth::user()->roles[0]->slug=='admin' || Auth::user()->roles[0]->slug=='sub-admin'))
                                    <li  class="unpublish-property" data-url="{{route('admin-unpublish-property',['id'=>$p->id])}}"><a style="color: black;cursor: pointer;"><i class="fa fa-eye"></i>@if($p->moderation_status=='approved') Unpublish @else Publish @endif</a>
                                    </li>
                                    @if($p->moderation_status == 'pending')
                                      <li class="reject-property" data-url="{{route('admin-reject-property',['id'=>$p->id])}}"><a style="color: black;cursor: pointer;"><i class="fa fa-eye"></i>Reject</a></li>
                                      @endif
                                      @endif
@if(Auth::user()->roles[0]->slug != 'agent')
                                    <li class="delete-property" data-href="{{route('admin/delete/property',['id'=>$p->id])}}"><a  style="color: black"><i class="fa fa-trash"></i> Delete</a></li>
                                    @endif

                                </ul>
                            </div>


                        </td>                                                                                                                                                            
                    </tr>

                    @endforeach
                    <tr>
                      <td colspan="14">
                        
                        {{$properties->appends($_GET)->links()}}
                    </td>
                </tr>