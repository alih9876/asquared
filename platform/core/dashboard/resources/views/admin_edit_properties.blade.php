@extends('core/base::layouts.admin.master')
@section('content')
<!-- Navigation Bar-->

<!-- End Navigation Bar-->

<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->
<style type="text/css">
.content-page .content {
    padding: inherit !important;
}

.ccard {
    background: #e5ebf1;

    border: none;
}

.submit-btn {
    border-radius: 50%;
    position: absolute;
    right: 59px;
    z-index: 9;
    top: 66px;
    height: 43px;
}

.draft-btn {
    border-radius: 50%;
    position: absolute;
    right: 106px;
    z-index: 9;
    top: 129px;
    background: gray;
    height: 43px;
}

</style>
<div class="content-page">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <div class="content bg-light">
        @include('core/base::layouts.admin.alert')
        <div class="alerts" id="alerts" style="display: none">
        </div>
        <!-- Start container-fluid -->
        <div class="container-fluid">
            <form id="property-form" method="post" action="{{route('admin-update-property')}}"
            enctype="multipart/form-data">
            {{csrf_field()}}


            <div class="row">
                <div class="col-12 mt-3">
                    <div class="card">
                        <div class="card-body widget-inline">
                            <h5 class="mt-0 font-14 text-primary"><span><i
                                class="fas fa-id-badge"></i></span>&nbsp;Property Type</h5>
                                <div class="row">
                                    <div class="col-xl-3 col-lg-1   col-sm-6 ">
                                        <div class="text-center p-3">
                                            <input type="radio" required name="living_type"
                                            class="required living_type" 
                                            <?php if($property->living_type=='residential') echo "checked='checked'"; ?>
                                            value="residential">
                                            <h2 class="mt-2"><span><i
                                                class="fas fa-home mr-2 text-primary"></i></span>
                                            </h2>
                                            <p class="text-muted mb-0 text-uppercase">residential
                                            </p>
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-lg-1   col-sm-6 widget-inline-box">
                                        <div class="text-center p-3">
                                            <input type="radio" required name="living_type"
                                            class="required living_type" value="commercial"
                                            <?php if($property->living_type=='commercial') echo "checked='checked'"; ?>
                                            >
                                            <h2 class="mt-2"><i
                                                class="far fa-building mr-2 text-primary"></i>
                                            </h2>
                                            <p class="text-muted mb-0 text-uppercase">commercial</p>
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-lg-1   col-sm-6">
                                        <div class="text-center p-3">
                                            <input type="radio" required id="rent_check"
                                            class="required property_type" name="property_type"
                                            <?php if($property->purpose=='Rent') echo "checked='checked'"; ?>
                                            value="rent">
                                            <h2 class="mt-2"><i
                                                class="text-teal mr-2 fas fa-shopping-bag"></i>
                                            </h2>
                                            <p class="text-muted mb-0 text-uppercase">rent{{$property->purpose}}</p>
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-lg-1   col-sm-6">
                                        <div class="text-center p-3">
                                            <input type="radio" required id="sale_check"
                                            class="required property_type" name="property_type"
                                            <?php if($property->purpose=='Sale') echo "checked='checked'"; ?>
                                            value="sale">
                                            <h2 class="mt-2"><i
                                                class="text-teal mr-2 fas fa-cart-arrow-down"></i>
                                            </h2>
                                            <p class="text-muted mb-0 text-uppercase">sale</p>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-6" id="comp-status"
                                style="display: none">
                                <div class="form-group row">
                                    <label class="col-md-12 col-form-label">Completion
                                    Status</label>
                                    <div class="col-md-12">
                                        <select class="form-control"
                                        name="completion_status"
                                        id="completion_status">

                                        <option <?php if($property->completion_status=='completed_property') echo "selected='selected'"; ?> value="completed_property">Ready</option>
                                        <option <?php if($property->completion_status=='off_plan') echo "selected='selected'"; ?> value="off_plan">Off Plan</option>

                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- end property type row -->

        <div class="row " id="off_plan_aats" style="">
            <div class="col-12 mt-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                           <div class="col-12">
                            <div>
                                <h4 class="header-title text-primary mb-3"><span
                                    class="text-primary"></span>&nbsp;Offplan Attributes</h4>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Developer Name</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="developer_name" id="developer_name" value="{{$property->company}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Price Per Sqft</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="per_sqft" id="per_sqft"  value="{{$property->per_sqft}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Bedroom Option</label>
                            <div class="col-md-8">
                                <textarea class="form-control" name="bedroom_option" id="bedroom_option">{{$property->bedroom_option}}</textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">DLD Waiver</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="dld_waiver" id="dld_waiver" value="{{$property->dld_waiver}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Service Fee Waiver</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="service_fee_waiver" id="service_fee_waiver" value="{{$property->service_fee_waiver}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Completion Date</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="completion_date" id="completion_date" value="{{$property->completion_date}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Floor Plan</label>
                            <div class="col-md-8">
                                <input type="text" @if($property->floor_plans) value="{{implode(',',$property->floor_plans)}}" @endif class="form-control" name="floor_plans" id="floor_plans">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Video</label>
                            <div class="col-md-8">
                                <input type="url" class="form-control" name="viedo" id="video" value="{{$property->video}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-12">
                                <div>
                                    <h5 class="header-title text-primary mb-3">
                                        <span class="text-primary"></span>&nbsp;Installments
                                    </h5>
                                </div>
                            </div>
                            <div class="col-12" id="insta-div">
                                @if($property->installments > 0)
                                <?php 
                                $property->installments = $property->installments+1;
                        // echo $property->installment_details;
                                $ind = explode("\n", $property->installment_details);
                        // print_r($ind);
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

                        //Adjust Indexes
                        //Installment Details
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
                                    <div class="form-group row insta-row" id="insta-row1" >
                                        <div class="col-md-3">
                                            <input class="form-control" type="text" id="inst{{($i+1)}}" name="installment[]" placeholder="Installment" value="{{$ind[$i]}}">
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" type="text" id="ms{{($i+1)}}" name="milestone[]" placeholder="Milestone" value="{{$mstns[$i]}}">
                                        </div>
                                        <div class="col-md-3">
                                            <input class="form-control" type="text" id="ms{{($i+1)}}" name="milestone_due[]" placeholder="Milestone Due On" value="{{$mstns_due[$i]}}">
                                        </div>
                                        <div class="col-md-2">
                                            <input class="form-control" type="text" id="payment{{($i+1)}}" name="payment[]" placeholder="Payment" value="{{$mstp[$i]}}">
                                        </div>
                                        @if($i == 0)
                                        <div class="col-md-1">
                                            <a class="add_installment btn btn-primary" data-row="{($i+1)}}"><i class="fa fa-plus"></i></a>
                                        </div>
                                        @else
                                        <div class="col-md-1">
                                            <a class="remove_installment btn btn-primary" data-row="{{($i+1)}}"><i class="fa fa-minus"></i></a>
                                        </div>
                                        @endif

                                    </div>
                                    @endfor
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- end row -->


            <!-- end offplan attributes row -->

            <input type="hidden" name="form_key" id="form_key" value="{{$property->id}}">


            <div class="row" id="property_details">
                <div class="col-12 mt-3">
                    <div class="card">
                        <div class="card-body">
                            <!-- start  -->
                            <div class="row">
                                <div class="col-12">
                                    <h4 class="header-title text-primary mb-3"><span><i
                                        class="fab fa-accusoft"></i></span>&nbsp;Agent Details
                                    </h4>

                                </div>
                            </div>
                            <!-- end row -->
                            <div class="row">
                                <div class="col-6">
                                    <div class="col-lg-6">
                                        <div class="form-group row">
                                            <label class="col-md-12 col-form-label">Select an Agent
                                                <span style="color: red"> * </span></label>
                                                <div class="col-md-12">
                                                    <select required class="custom-select required"
                                                    name="agent_id">
                                                    <option value="">Choose One</option>
                                                    @foreach($agents as $c)
                                                    <option value="{{$c->id}}"  
                                                        <?php if($property->agent_id==$c->id) echo "selected='selected'"; ?>
                                                        >{{$c->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group row">
                                                <label class="col-md-12 col-form-label">Reference <span
                                                    style="color: red"> * </span></label>
                                                    <div class="col-md-12">
                                                        <input type="textbox" disabled name="reference"
                                                        class="form-control"     value="{{$property->Property_Ref_No}}"></div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-6" align="left">
                                                <div class="form-group row">
                                                    <div class="col-md-6">
                                                        <label class="col-md-12 col-form-label">Permit Number</label>

                                                        <input  type="textbox" name="permit_number"  
                                                        class="form-control" value="{{$property->permit_number}}"></div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="property_details">
                                <div class="col-12 mt-3">
                                    <div class="card">
                                        <div class="card-body">

                                            <h4 class="header-title text-primary mb-3"><span><i
                                                class="fa fa-map-marker"></i></span>&nbsp;Location
                                            </h4>
                                            <div class="row">
                                                <div class="col-lg-12" style="position: relative;">

                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="rowformm"   >
                                                       <div class="form-group row" style="position: relative;" id="locationInput">
                                                        <label class="col-md-12 col-form-label">Select a location</label>
                                                        <div class="col-md-12">
                                                            <input autocomplete="off" type="text" class="form-control"
                                                            id="property_lookup" name="property_location">
                                                            <i class="lc_spinner fa fa-spinner fa-spin fa-3x fa-fw"
                                                            id="loc-spinner"></i>
                                                            <div class="lc_suggest" style="
                                                            position: absolute;
                                                            z-index: 9999999;
                                                            background: white;
                                                            border: 1px solid #ced4da;
                                                            border-radius: 0px;
                                                            max-height: 150px;
                                                            width: 95.6%;
                                                            overflow: auto;
                                                            display: none;
                                                            top: 36px;

                                                            ">
                                                            <ul id="lc_suggest_list">

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row" id="comm-div">
                                                    <label class="col-md-12 col-form-label">Community</label>
                                                    <div class="col-md-12">
                                                        <select class="form-control custom-select required locationdDropDown"
                                                        name="community" id="community-dd">

                                                        <option selected="" value="">Choose One</option>
                                                        @foreach($communities as $c)
                                                        <option <?php if($property->Community==$c->community) echo "selected='selected'"; ?> value="{{$c->community}}">{{$c->community}}</option>
                                                        @endforeach

                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row" id="scomm-div">
                                                <label class="col-md-12 col-form-label">Sub Community</label>
                                                <div class="col-md-12">
                                                    <select  class="form-control custom-select locationdDropDown"
                                                    name="subcommunity" id="subcommunity-dd">
                                                    <option  value="">Choose One</option>
                                                    @foreach($subcommunities as $c)
                                                    <option comm="{{$c->community}}" <?php if($property->subcommunity==$c->subcommunity) echo "selected='selected'"; ?> value="{{$c->subcommunity}}">{{$c->subcommunity}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row" id="prop-div" >
                                            <label class="col-md-12 col-form-label">Property</label>
                                            <div class="col-md-12">
                                                <select class="form-control custom-select locationdDropDown"
                                                name="property" id="property-dd">
                                                <option  value="-1">Choose One</option>
                                                @foreach($property_locations as $c)
                                                <option subc="{{$c->subcommunity}}" <?php if($property->name==$c->property) echo "selected='selected'"; ?> comm="{{$c->community}}" value="{{$c->property}}">{{$c->property}}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row" id="reset-prop-div">
                                        <div class="col-md-12" align="right">
                                            <a style="color: white" class="btn btn-success reset-prop" >Reset</a>
                                        </div>
                                    </div>

                                </div>
                            </div>


                            <div class="col-md-6">
                                <h5>Maps</h5>
                                <div id="googleMap" style="width:100%;height:400px;"></div>

                            </div>

                            <div class="col-md-6"></div>
                        </div>
                    </div>
                </div>







                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title text-primary mb-3"><span><i
                            class="fa fa-home"></i></span>&nbsp;Property Infromation
                        </h4>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group row">
                                    <label class="col-md-12 col-form-label">Property Type</label>
                                    <input type="hidden" id="ap_type" value="{{$property->category_id}}">
                                    <select required class="custom-select required" name="type"
                                    id="p_type">
                                    <option selected="" value="">Choose One</option>
                                    @foreach($categories as $c)
                                    <option value="{{$c->id}}"  <?php if($property->category_id==$c->id) echo "selected"; ?> value="{{$c->id}}">{{$c->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-6">

                                    <div class="form-group">
                                        <label class="col-md-6 col-form-label">Bedrooms <span
                                            style="color: red"> * </span></label>
                                            <select class="custom-select required" required
                                            name="no_of_bedrooms" id="no_of_bedrooms">
                                            <option>Choose One</option>
                                            <option <?php if($property->number_bedroom=='0') echo "selected='selected'"; ?>  value="0">Studio</option>
                                            <option <?php if($property->number_bedroom=='1') echo "selected='selected'"; ?>  value="1">1</option>
                                            <option <?php if($property->number_bedroom=='2') echo "selected='selected'"; ?>  value="2">2</option>
                                            <option <?php if($property->number_bedroom=='3') echo "selected='selected'"; ?>  value="3">3</option> 
                                            <option <?php if($property->number_bedroom=='4') echo "selected='selected'"; ?>  value="4">4</option>
                                            <option <?php if($property->number_bedroom=='5') echo "selected='selected'"; ?>  value="5">5</option>                                                    
                                            <option <?php if($property->number_bedroom=='6') echo "selected='selected'"; ?>  value="6">6</option>
                                            <option <?php if($property->number_bedroom=='7') echo "selected='selected'"; ?>  value="7">7</option>
                                            <option <?php if($property->number_bedroom=='7+') echo "selected='selected'"; ?>  value="7+">7+</option>
                                            <option <?php if($property->number_bedroom=='N/A') echo "selected='selected'"; ?>  value="N/A">N/A</option> 
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">

                                        <label class="col-md-12 col-form-label">Bathrooms{{$property->number_bathroom}} <span
                                            style="color: red"> * </span></label>

                                            <select required class="form-control required"
                                            name="no_of_bathrooms" id="no_of_bathrooms">

                                            <option>Choose One</option>
                                            <option <?php if($property->number_bathroom=='0') echo "selected='selected'"; ?>  value="0">None</option>
                                            <option <?php if($property->number_bathroom=='1') echo "selected='selected'"; ?>  value="1">1</option>
                                            <option <?php if($property->number_bathroom=='2') echo "selected='selected'"; ?>  value="2">2</option>
                                            <option <?php if($property->number_bathroom=='3') echo "selected='selected'"; ?>  value="3">3</option>
                                            <option <?php if($property->number_bathroom=='4') echo "selected='selected'"; ?>  value="4">4</option>
                                            <option <?php if($property->number_bathroom=='5') echo "selected='selected'"; ?>  value="5">5</option>                                                    
                                            <option <?php if($property->number_bathroom=='6') echo "selected='selected'"; ?>  value="6">6</option>
                                            <option <?php if($property->number_bathroom=='7') echo "selected='selected'"; ?>  value="7">7</option>
                                            <option <?php if($property->number_bathroom=='7+') echo "selected='selected'"; ?>  value="7+">7+</option>
                                            <option <?php if($property->number_bathroom=='N/A') echo "selected='selected'"; ?>  value="N/A">N/A</option>

                                        </select>


                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-6">
                                    <input type="hidden" id="total_plot_size" name="total_plot_size" value="{{$property->square}}" />
                                    <label class="col-form-label"
                                    for="example-textarea">Area in Sqft</label>
                                    <input required type="text" class="form-control required"
                                    name="atotal_plot_size" id="atotal_plot_size"  value="{{$property->square}}">
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">

                                        <label class="col-md-12 col-form-label">Furnished</label>
                                        <div class="col-md-12">
                                            <select required class="form-control required"
                                            name="furnishing_type">
                                            <option value="">{{$property->furnish_type}}</option>
                                            <option <?php if($property->furnish_type=='0') echo "selected='selected'"; ?> value="No">No</option>
                                            <option <?php if($property->furnish_type=='1') echo "selected='selected'"; ?> value="Yes">Yes</option>
                                            <option <?php if($property->furnish_type=='2') echo "selected='selected'"; ?> value="Partly">Partly</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-12">


                                <label class="col-form-label"
                                for="example-password">Parking</label>

                                <select name="no_of_parking_space" class="form-control"
                                id="parking" aria-invalid="false">
                                <option <?php if($property->Parking=='0') echo "selected='selected'"; ?> value="0">No</option>
                                <option <?php if($property->Parking=='1') echo "selected='selected'"; ?> value="1">1</option>
                                <option <?php if($property->Parking=='2') echo "selected='selected'"; ?> value="2">2</option>
                                <option <?php if($property->Parking=='3') echo "selected='selected'"; ?> value="3">3</option>
                                <option <?php if($property->Parking=='4') echo "selected='selected'"; ?> value="4">4</option>
                                <option <?php if($property->Parking=='5') echo "selected='selected'"; ?> value="5">5</option>
                                <option <?php if($property->Parking=='6') echo "selected='selected'"; ?> value="6">6</option>
                                <option <?php if($property->Parking=='7') echo "selected='selected'"; ?> value="7">7</option>
                                <option <?php if($property->Parking=='8') echo "selected='selected'"; ?> value="8">8</option>
                                <option <?php if($property->Parking=='9') echo "selected='selected'"; ?> value="9">9</option>
                                <option <?php if($property->Parking=='10') echo "selected='selected'"; ?> value="10">10</option>
                                <option <?php if($property->Parking=='') echo "selected='selected'"; ?> value="11">10+</option>

                            </select>

                            <label class="col-form-label"
                            for="example-password">Unit Number</label>



                            <input   type="text" name="unit_number"  placeholder="Unit Number" required  value="{{$property->unit_number}}" class="form-control">


                        </div>
                    </div>


                    <div class="form-group row">
                        <div class="col-lg-12">
                            <label class="col-form-label"
                            for="example-password">New Launch</label>

                            <select name="new_launch" class="form-control"
                            id="new_launch" aria-invalid="false">
                                <option <?php if($property->new_launch == 1) echo "selected='selected'"; ?> value="1">Yes</option>
                                <option <?php if($property->new_launch == 0) echo "selected='selected'"; ?> value="0">No</option>
                        </select>
                    </div>
                    </div>


                </div>
                <div class="col-lg-6">
                    <div class="row">

                        <label class="col-md-2 col-form-label" for="example-textarea">Title
                            <span style="color: red"> * </span></label>
                            <div class="col-md-12">
                                <input type="text" required class="form-control required"
                                name="title"     value="{{$property->title}}">
                            </div>
                            <label class="col-form-label"
                            for="example-textarea">Description <span style="color: red"> *
                            </span></label>
                            <div class="col-md-12">
                                <textarea required type="text" class="form-control required"
                                name="description_name">{!!$property->description!!}</textarea>
                            </div>

                        </div>
                    </div>

                </div>
            </div>


        </div>

    </div>


</div>
</div>





<div class="row ">
    <div class="col-12 mt-3">
        <div class="card">
            <div class="card-body">
                <div class="col-lg-12 col-sm-12 col-md-12">
                    <div class="row">
                        <div class="col-12">
                            <div>
                                <h4 class="header-title text-primary mb-3"><span
                                    class="text-primary"></span>&nbsp;Pricing</h4>

                                </div>
                            </div>
                        </div>
                        <div>
                            <h6>Price <span style="color: red"> * </span></h6>
                        </div>
                        <div class="row" id="price-r">

                            <!-- block 1 -->
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="p-4 border">

                                    <h4 class="text-center">YEAR</h4>
                                    <div class=" p-1">
                                        <div class="row pt-1 pl-1 pb-0 bg-light">

                                            <div class="col-6 text-center">

                                                <h6><small>year</small></h6>
                                                <span>
                                                    <h6>AED</h6>
                                                </span>

                                            </div>
                                            <div class="col-6">


                                                <p class="text-center pt-4">AED</p>
                                                <input type="hidden" name="yearly_price" id="ayearly_price" @if($property->rent_cycle == 'year') value="{{$property->price}}" @endif>
                                                <input type="text" name="ayearly_price"
                                                id="yearly_price" class="price_input">

                                            </div>

                                        </div>

                                    </div>
                                    <div class="row pt-3 pb-0 mt-0">

                                        <div class="col-lg-12">
                                            <label>
                                                <input type="radio" name="price_type"
                                                <?php if($property->period=='year') echo "checked='checked'"; ?> 
                                                value="year"> &nbsp; <span>Default
                                                price</span></label>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                                <!-- end -->
                                <!-- block 2 -->
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="p-4 border">

                                        <h4 class="text-center">MONTH</h4>
                                        <div class=" p-1">
                                            <div class="row pt-1 pl-1 pb-0 bg-light">

                                                <div class="col-6 text-center">

                                                    <h6><small>month</small></h6>
                                                    <span>
                                                        <h6>AED</h6>
                                                    </span>

                                                </div>
                                                <div class="col-6">


                                                    <p class="text-center pt-4">AED</p>
                                                    <input type="hidden" name="monthly_price" id="amonthly_price" @if($property->rent_cycle == 'month') value="{{$property->price}}" @endif>
                                                    <input type="text" name="amonthly_price"
                                                    id="monthly_price" class="price_input">

                                                </div>

                                            </div>

                                        </div>
                                        <div class="row pt-3 pb-0 mt-0">

                                            <div class="col-lg-12">
                                                <label>
                                                    <input type="radio" name="price_type"
                                                    value="month"   <?php if($property->period=='month') echo "checked='checked'"; ?> > &nbsp; <span>Default
                                                    price</span></label>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <!-- end -->


                                    <!-- block 3 -->
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="p-4 border">

                                            <h4 class="text-center">WEEK</h4>
                                            <div class=" p-1">
                                                <div class="row pt-1 pl-1 pb-0 bg-light">

                                                    <div class="col-6 text-center">

                                                        <h6><small>week</small></h6>
                                                        <span>
                                                            <h6>AED</h6>
                                                        </span>

                                                    </div>
                                                    <div class="col-6">


                                                        <p class="text-center pt-4">AED</p>
                                                        <input type="hidden" name="weekly_price" @if($property->rent_cycle == 'weeks') value="{{$property->price}}" @endif id="aweekly_price">
                                                        <input type="text" name="weekly_price"
                                                        id="weekly_price" class="price_input">

                                                    </div>

                                                </div>

                                            </div>
                                            <div class="row pt-3 pb-0 mt-0">

                                                <div class="col-lg-12">
                                                    <label><input type="radio" name="price_type"
                                                        <?php if($property->period=='week') echo "checked='checked'"; ?> 
                                                        value="week"> &nbsp; <span>Default
                                                        price</span></label>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                        <!-- end -->

                                        <!-- block 4 -->
                                        <div class="col-lg-3 col-md-3 col-sm-12">
                                            <div class="p-4 border">

                                                <h4 class="text-center">DAY</h4>
                                                <div class=" p-1">
                                                    <div class="row pt-1 pl-1 pb-0 bg-light">

                                                        <div class="col-6 text-center">

                                                            <h6><small>day</small></h6>
                                                            <span>
                                                                <h6>AED</h6>
                                                            </span>

                                                        </div>
                                                        <div class="col-6">


                                                            <p class="text-center pt-4">AED</p>
                                                            <input type="text" name="daily_price"
                                                            id="daily_price" class="price_input" @if($property->rent_cycle == 'year') value="{{$property->price}}" @endif>

                                                        </div>

                                                    </div>

                                                </div>


                                                <div class="row pt-3 pb-0 mt-0">

                                                    <div class="col-lg-12">
                                                        <label><input type="radio" name="price_type"
                                                            <?php if($property->period=='day') echo "checked='checked'"; ?>  
                                                            value="day"> &nbsp; <span>Default
                                                            price</span></label>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>


                                            <div class="col-md-12">
                                                <p><i class="fa fa-info-circle"></i> Property Finder support all
                                                    prices, other portals fallback on the selected default
                                                price.</p>
                                            </div>

                                            <div class="col-md-6" id="cheques-div">
                                              <div class="form-group row">
                                                <label class="col-md-12 col-form-label">Cheques</label>
                                                <div class="col-md-12">
                                                    <select class="form-control" name="cheques"
                                                    id="cheques">
                                                    <option value="">Choose One</option>
                                                    <option <?php if($property->Cheques=='1') echo "selected='selected'"; ?> value="1">1</option>
                                                    <option <?php if($property->Cheques=='2') echo "selected='selected'"; ?> value="2">2</option>
                                                    <option <?php if($property->Cheques=='3') echo "selected='selected'"; ?> value="3">3</option>
                                                    <option <?php if($property->Cheques=='4') echo "selected='selected'"; ?> value="4">4</option>
                                                    <option <?php if($property->Cheques=='5') echo "selected='selected'"; ?> value="6">6</option>
                                                    <option <?php if($property->Cheques=='6') echo "selected='selected'"; ?> value="12">12</option>

                                                </select>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group row">
                                            <label class="col-md-12 col-form-label">Service Charges
                                            (Monthly)</label>
                                            <div class="col-md-12">
                                                <input type="text" required
                                                class="form-control required"
                                                name="service_charges"  value="{{$property->service_charges}}">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- end -->
                                </div>

                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6" id="price-s" style="display: none">
                                                <div class="form-group row">
                                                    <label class="col-md-12 col-form-label">
                                                    AED</label>
                                                    <div class="col-md-12">
                                                        <input type="hidden" name="price" id="aprice" value="{{$property->price}}" >
                                                        <input  id="price" type="text" required
                                                        value="{{$property->price}}"
                                                        class="form-control required" name="aprice">
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-md-12 col-form-label">QR Code</label>
                                                        <div class="col-md-12">
                                                            <input type="file" id="qr_code" name="qr_code">
                                                        </div>
                                                    </div>
                                            </div>



                                         





                                       




                                                            <!-- <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-md-12 col-form-label">Financial Status</label>
                    <div class="col-md-12">
                        <select class="form-control" name="financial_status">
                            <option selected="">Choose One</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                </div>
            </div>  -->
        </div>
    </div>


</div>

</div>

</div>
</div>
</div>
</div>



<!-- end row -->





<div class="row">
    <div class="col-md-12" style="position: relative;">
        <p align="right" class="images-count"><span id="img-count">{{count($property->images)}}</span>/30</p>
        <div class="card">
            <div class="card-body" style="    border-style: dashed;
            border-color: lightgray;">


            <div class="row mb-10">
                <div  align="right" class="w-100">
                    <button type="button" class="btn btn-info mr-1"
                    onclick="chooseFile();"><i class="fa fa-camera"></i>&nbsp;&nbsp;Select Images
                </button>
            </div>
        </div>
        <div style="height:0px;overflow:hidden">


            <input type="file" id="fileInput" name="images[]" value="" multiple />
        </div>


        <input  type="hidden" name="lat" id="lat">
        <input  type="hidden" name="long" id="long">

        <input type="hidden" id="swap1">
        <input type="hidden" id="swap2">
       
        <input type="file" id="default_img" name="default_img"  style="display:none;">
        <div   class="row sortable"  id="tableLocation" >
            @php $it=0; @endphp 

            @foreach($property->images as $index=>$img)

            @php   

            $checked="";

            if($property->default_image==$img)               {
                $checked="checked";

            }

            @endphp
            <div class="col-2 img-sf card" style="width: 8rem;"   >
                <input type="hidden" name="existing_images[]" value="{{$img}}">
                <input type="hidden" name="existing_qr_code" value="{{$property->qr_code}}">
                <img class="card-img-top" src="{{asset('storage/'.$img)}}" alt="Card image cap" style="height:105px;overflow:hidden;">
                <span class="card-body" style="padding:0.5rem  !important;">
                    <input value="{{$index}}" type="radio" class="radio-def" name="default" {{$checked}} >
                    Default
                    <i class="fa fa-trash  text-danger ml-3 deleteImg"></i>
                </span>
            </div>
            @php $it++; @endphp 
            @endforeach
        </div>  
    </div>
</div>

</div>
<div class="col-12 mt-3">
    <div class="card">
        <div class="card-body widget-inline">
            <!-- <h5 class="mt-0 font-14 text-primary"><span><i
                class="fas fa-info-circle"></i></span>&nbsp;Select Amenities
            </h5> -->
            <div class="col-12 pl-0 pb-2" style="position: relative;">
                <input type="text"  placeholder="Search Amenities" name="search-amenity" id="search-amenity" class="w-100 form-input">
                <i class="fa fa-times clear-amenities" ></i>
            </div>
            <div class="row" style="max-height: 300px;overflow: auto;"
            id="amenities_div">
            @foreach($features as $f)
            <div class="col-md-6 amenities_check_box_div">
                <label>

                    @if($property_features->contains('feature_id', $f->id))

                    <input type="checkbox" class="amenities_check_box" checked="checked" name="amenities[]" value="{{$f->id}}" data-name="{{$f->name}}"> 

                    @else

                    <input type="checkbox" class="amenities_check_box" name="amenities[]" value="{{$f->id}}" data-name="{{$f->name}}"> 

                    @endif    



                    {{$f->name}}
                </label>
            </div>
            @endforeach
        </div>
        <div class="row">


            <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12">


                <div class="row">
                    <div class="col-md-12">
                        <ul>

                        </ul>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="col-md-12" style="text-align: center;">
                </div>
                <div class="col-md-12">
                    <div class="row" id="amenities">


                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
</div>

<style type="text/css">
#lc_suggest_list {
    list-style: none;
    padding-left: 15px;
}

#lc_suggest_list li {
    cursor: pointer;
}

#lc_suggest_list li:hover {
    background: lightgray;
    padding: 5px;
}

.lc_spinner {
    position: absolute;
    right: 11px;
    top: 6px;
    font-size: 26px;
    display: none;
}

</style>

@if (Auth::user()->roles[0]->slug=='admin' || Auth::user()->roles[0]->slug=='sub-admin')

<div class="tab-pane" id="publishing"   style="display:block !important;">

    <div class="row mx-1">
        <div class="card">
            <div class="card-body">
                <h3>XML Feeds</h3>
                <div class="row">
                    <div class="col-md-3">
                        <div class="col-md-12"
                        style="text-align: center;background-color: silver;height: 100px;">
                        <img src="https://www.propertyfinder.com/images/logo/logo-en.svg"
                        style="width: 40%;" class="mt-4">
                    </div>

                    <div class="col-md-12">

                        <h4>Property Finder </h4>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="switchery-demo" style="text-align: right">

                                    <input type="checkbox" name="xml_feed" value="1" @if($property->xml_feed == 1)  checked @endif
                                    data-plugin="switchery"  data-color="#008c44"
                                    data-size="small" />
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="col-md-3">
                    <div class="col-md-12"
                    style="text-align: center;background-color: silver;height: 100px;">
                    <img src="https://www.bayut.com/assets/logoBayutGreenEN_noinline.12de515dafc9592be3cc709d3e3da5a9.svg"
                    style="width: 40%;" class="mt-4">
                </div>

                <div class="col-md-12">

                    <h4>Bayut </h4>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="switchery-demo" style="text-align: right">

                                <input type="checkbox" name="bayut_feed" value="1" @if($property->bayut_feed == 1)  checked @endif
                                data-plugin="switchery"  data-color="#008c44"
                                data-size="small" />
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <div class="col-md-3">
                <div class="col-md-12"
                style="text-align: center;background-color: silver;height: 100px;">
                <img src="{{ Theme::asset()->url('images/logo-blue.svg') }}"
                style="width: 40%;" class="mt-4">
            </div>

            <div class="col-md-12">

                <h4>Springfield </h4>
                <div class="row">
                    <div class="col-md-12">
                        <div class="switchery-demo" style="text-align: right">

                            <input type="checkbox" name="generic_feed" value="1" @if($property->generic_feed == 1)  checked @endif
                            data-plugin="switchery" data-color="#008c44"
                            data-size="small" />
                        </div>
                    </div>

                </div>

            </div>
        </div>
        <div class="col-md-3">
            <div class="col-md-12"
            style="text-align: center;background-color: silver;height: 100px;">
            <img src="https://dbzstatic-a.akamaihd.net/images/location_switcher/logos/dubizzle-logo.png"
            style="width: 40%;" class="mt-4">
        </div>

        <div class="col-md-12">

            <h4>Dubizzle </h4>
            <div class="row">
                <div class="col-md-12">
                    <div class="switchery-demo" style="text-align: right">

                        <input type="checkbox" name="dubizzle_feed" value="1" @if($property->dubizzle_feed == 1)  checked @endif
                        data-plugin="switchery" data-color="#008c44"
                        data-size="small" />
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
</div>
</div>

</div>
@endif




</div>
<div class="tab-pane" id="notes_div1"    style="display:block !important;">
    <div class="card" style="width: 100%">
        <div class="card-body">
            <div class="col-xl-12 col-sm-12 col-md-12">
                <label class="col-form-label"
                    for="example-textarea">Content Bayut </label>
                <textarea class="form-control"
                name="content_bayut">{!!$property->content_bayut!!}</textarea>
            </div>
        </div>
    </div>
</div>


<div class="tab-pane" id="notes_div2"    style="display:block !important;">
    <div class="card" style="width: 100%">
        <div class="card-body">
            <div class="col-xl-12 col-sm-12 col-md-12">
                <label class="col-form-label"
                    for="example-textarea">Content Property Finder </label>
                <textarea class="form-control"
                name="content_property_finder">{!!$property->content_property_finder!!}</textarea>
            </div>
        </div>
    </div>
</div>




<div class="tab-pane" id="notes_div3"    style="display:block !important;">
    <div class="card" style="width: 100%">
        <div class="card-body">
            <div class="col-xl-12 col-sm-12 col-md-12">
                <label class="col-form-label"
                    for="example-textarea">Content Dubizzle </label>
                <textarea class="form-control"
                name="content_dubizzle">{!!$property->content_dubizzle!!}</textarea>
            </div>
        </div>
    </div>
</div>


<div class="tab-pane" id="notes_div"    style="display:block !important;">

    <div class="card" style="width: 100%">
        <div class="card-body">
            <div class="col-xl-12 col-sm-12 col-md-12">
                <label>Notes</label>
                <textarea class="form-control" name="notes">{{$property->notes}}</textarea>
            </div>
        </div>
        <div   class="card-footer row">

            @if((Auth::user()->roles[0]->slug=='admin' || Auth::user()->roles[0]->slug=='sub-admin'))


            
            @if(Auth::user()->roles[0]->slug=='admin')
            @if($property->moderation_status == 'rejected') 
            <div class="col-md-4">
                <input type="checkbox" name="rejcted" value="1"  checked data-plugin="switchery" data-calss="status_switch"  data-color="#008c44"  data-size="small"  > Rejected
                @else
                <input type="checkbox" name="rejcted" value="1"  data-plugin="switchery" data-calss="status_switch"  data-color="#008c44"  data-size="small"  > Rejected
            </div>

            @endif
            @endif
            


            <?php if($property->moderation_status=='approved'){ $value = 1; } else { $value = 0; } ?>
            <div class="col-md-4">
                <input type="checkbox" name="status_type" value="1" @if($value==1) checked @endif data-plugin="switchery" data-calss="status_switch"  data-color="#008c44"  data-size="small"  />

                <label class="col-form-label">Publish Status (Live or Draft)</label>
            </div>

            @if(Auth::user()->roles[0]->slug=='admin')
            <?php
            $checked="";

            if($property->show_home==1)
            {
                $checked="checked";
            }

            ?>
            <div class="col-md-4">
               <label class="col-form-label">Show on Homepage</label>


               <input type="checkbox" name="show_home" value="1" data-plugin="switchery"class="ml-25" {{$checked}} data-color="darkblue" data-size="small" />
           </div>
           <div class="col-md-4">
            <label class="col-form-label">Featured</label>

            <?php
            $checked="";

            if($property->is_featured==1)
            {
                $checked="checked";
            }

            ?>


            <input type="checkbox" name="is_featured" value="1"
            data-plugin="switchery"
            {{$checked}}
            data-color="#008c44" data-size="small" />
        </div>
        @endif
        <?php  $text="Update  Property" ?>

        @else   

        <?php  $text="Save As draft" ?>

        @endif



        <button style="background:#008c44" type="submit"  class="btn btn-success float-right"
        id="publish-property"  onclick="return checkform();">{{$text}}</button>
    </div>

    </div>

</div>
<div class="tab-pane" id="documents"    style="display:none !important;">

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-10">
                    <h5>Property Verfication Status</h5>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-default">Not Submitted</button>
                </div>

                <div class="col-md-12">
                    <h6>This Property has not been submitted for verification</h6>
                </div>

                <div class="col-md-12">
                    <a href="#" style="color: red">View Listing</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="tab-pane" id="calls"    style="display:block !important;"></div>
<div class="tab-pane" id="transaction"  style="display:block !important;"></div>



</div>


</div>

<!--                             data row -->
</div>

<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-xl">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="myExtraLargeModalLabel">Choose Amenities </h5>
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        </div>
        <div class="modal-body">
            <div class="row">

            </div>
        </div>
    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div>



</form>

</div>
<!-- end container-fluid -->





<!-- Footer Start -->
<footer class="footer"  style="border-top:none !important;">
    <div class="container-fluid">
        <div class="row">
                <!--                                 <div class="col-md-12">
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


            <script src="https://cdn.ckeditor.com/4.15.0/standard/ckeditor.js"></script>
            <script>
                CKEDITOR.replace('description_name');
                CKEDITOR.replace('content_bayut');
                CKEDITOR.replace('content_property_finder');
                CKEDITOR.replace('content_dubizzle');
                CKEDITOR.replace('notes_name');

            </script>
            <script type="text/javascript">
                function checkform() {

                    var numFiles = $('#fileInput').get(0).files.length;
                    if (numFiles == 0) {

                        x = '<div class="alert alert-warning alert-dismissible" role="alert">' +
                        '<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Upload Images</div>';

                        $('#alerts').html(x);
                        $('#alerts').show();

                    } 
        // else if ($('#prop-dd').val() == -1 || $('#prop-dd').val() == null) {

        //     x = '<div class="alert alert-warning alert-dismissible" role="alert">' +
        //         '<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Select Location</div>';

        //     $('#alerts').html(x);
        //     $('#alerts').show();

        // }
        else {

            //$('#property-form').submit();

        }

    }



    $(function(){

        //
        // $("body").on("click","#lc_suggest_lists>li",function(){

        //     var value=$(this).data('value');
        //     var id=$(this).data('id');


        //     $("#property_lookup").val(value);

        //     var data={id:id,title:value};

        //     loadLocationData(data);


        // });

        // $("body").on("change",".locationdDropDown",function(){

        //     var value=$(this).data('value');
        //     var id=$(this).data('id');


        //     $("#property_lookup").val(value);

        //     var data={id:id,title:value};

        //     loadLocationData(data);




        // });


        $("body").on("click",".deleteImg",function(){

            $(this).closest('.card').remove();
            $("#img-count").html($(".img-sf").length);

        });



    });


    function    loadLocationData(data){
         //send-Ajax-Request-get-subChilds

         $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type:'POST',
            url:'/admin/get/subChilds',
            data:data,
            success:function(data) {
             var  html=``;

             var type=data.type;
             if(type=="community")
             {
                html+=`<div class="form-group row">
                <label class="col-md-12 col-form-label">Community</label>
                <div class="col-md-12">
                <select required class="form-control custom-select required locationdDropDown"
                name="community" id="community-dd">
                <option selected="" value="`+data.communites[0].id+`">
                `+data.communites[0].community+`</option>

                </select>
                </div>
                </div>`;

                            //load-Sub-Communites-if-they-are-not-null
                            if(data.sub_communites.length>0)
                            {

                                html+=`
                                <div class="form-group row">
                                <label class="col-md-12 col-form-label">Sub Community</label>
                                <div class="col-md-12">
                                <select required class="form-control custom-select required locationdDropDown"
                                name="subcommunity" id="subcommunity-ddnew">

                                `;
                                $.each(data.sub_communites,function(index,item){

                                    if(item.subcommunity!="")
                                    {
                                        html+=`<option   value="`+item.id+`">`+item.subcommunity+`</option>`;
                                    }

                                });

                                html+=`       
                                </select>
                                </div>
                                </div>`;
                            }



                    //load-properties-if-they-are-not-null
                    if(data.properties.length>0)
                    {

                        html+=`<div class="form-group row">
                        <label class="col-md-12 col-form-label">Property</label>
                        <div class="col-md-12">
                        <select required class="form-control custom-select required locationdDropDown"
                        name="property_name" id="prop-ddnew">`;

                        $.each(data.properties,function(index,item){

                            if(item.property!="")
                            {
                                html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
                            }

                        });




                        html+=`       
                        </select>
                        </div>
                        </div>`;



                    }
                }


                    //subcommunity

                    if(type=="subcommunity")
                    {

                        //load-communties-if-they-are-not-null
                        if(data.communites.length>0){

                            html+=`<div class="form-group row">
                            <label class="col-md-12 col-form-label">Community</label>
                            <div class="col-md-12">
                            <select required class="form-control custom-select required locationdDropDown"
                            name="community" id="community-dd">`
                            $.each(data.communites,function(index,item){

                                if(item.community!="")
                                {

                                    html+=     `<option selected="" value="`+item.id+`">
                                    `+item.community+`</option>`;
                                }

                            });




                            html+=    `  </select>
                            </div>
                            </div>`;


                        }





                        html+=`<div class="form-group row">
                        <label class="col-md-12 col-form-label">Sub Community</label>
                        <div class="col-md-12">
                        <select required class="form-control custom-select required locationdDropDown"
                        name="subcommunity" id="subcommunity-ddnew">
                        <option selected="" value="`+data.sub_communites[0].id+`">`+data.sub_communites[0].subcommunity+`</option>

                        </select>
                        </div>
                        </div>`;

                                                //load-properties-if-they-are-not-null
                                                if(data.properties.length>0)
                                                {

                                                    html+=`<div class="form-group row">
                                                    <label class="col-md-12 col-form-label">Property</label>
                                                    <div class="col-md-12">
                                                    <select required class="form-control custom-select required locationdDropDown"
                                                    name="property_name" id="prop-ddnew">`;

                                                    $.each(data.properties,function(index,item){

                                                        if(item.properties!="")
                                                        {
                                                            html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
                                                        }

                                                    });




                                                    html+=`       
                                                    </select>
                                                    </div>
                                                    </div>`;



                                                }
                                            }


                    ///subcomunnit


                    /*****
                    *   Property
                    */

                     //properties





                     if(type=="property")
                     {

                         //load-communties-if-they-are-not-null
                         if(data.communites.length>0){

                            html+=`<div class="form-group row">
                            <label class="col-md-12 col-form-label">Community</label>
                            <div class="col-md-12">
                            <select required class="form-control custom-select required locationdDropDown"
                            name="community" id="community-dd">`
                            $.each(data.communites,function(index,item){

                                if(item.community!="")
                                {

                                    html+=     `<option selected="" value="`+item.id+`">
                                    `+item.community+`</option>`;
                                }

                            });




                            html+=    `  </select>
                            </div>
                            </div>`;


                        }


                       //load-sub-communites-if-they-are-not-null

                       if(data.sub_communites.length>0)
                       {

                        html+=`
                        <div class="form-group row">
                        <label class="col-md-12 col-form-label">Sub Community</label>
                        <div class="col-md-12">
                        <select required class="form-control custom-select required locationdDropDown"
                        name="subcommunity" id="subcommunity-ddnew">

                        `;
                        $.each(data.sub_communites,function(index,item){

                            if(item.subcommunity!="")
                            {
                                html+=`<option   value="`+item.id+`">`+item.subcommunity+`</option>`;
                            }

                        });

                        html+=`       
                        </select>
                        </div>
                        </div>`;
                    }



                    html+=` <div class="form-group row">
                    <label class="col-md-12 col-form-label">Property</label>
                    <div class="col-md-12">
                    <select required class="form-control custom-select required locationdDropDown"
                    name="property_name" id="prop-ddnew">
                    <option selected="" value="`+data.properties[0].id+`">`+data.properties[0].property+`</option>

                    </select>
                    </div>
                    </div>`;
                }


                     /*****
                     *  PROPERTY
                     */



                   //$("#locationInput").html(html);
                   console.log(html);
                   $('#locationInput').nextAll('div').remove();

                   $(html).insertAfter("#locationInput");


               }
           });

}
$(document).ready(function(){
    @foreach($property_features as $feature)        
    amenities_list.push('{{$feature->feature_id}}');
    @endforeach
    console.log(amenities_list);

    @if($property->completion_status == 'off_plan')
    $('#off_plan_aats').show();
    @else
    $('#off_plan_aats').hide();
    @endif

    @if($property->purpose == 'Sale')
    $('#sale_check').trigger('click');
    @endif
    @if($property->purpose == 'Rent')
    $('#rent_check').trigger('click');
    @endif
    $("#p_type").val({{$property->category_id}});
    @if($property->lat && $property->long)
    // alert("hello");
    lat = {{$property->lat}};
    long = {{$property->long}};
    $("#lat").val(lat);
    $("#long").val(long);
    console.log('witihin-function');
    var lat=parseFloat(lat);
    var long=parseFloat(long);

    var myLatlng = new google.maps.LatLng(lat, long);
    var myOptions = {
        zoom: 8,
        center: myLatlng,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    }
    var map = new google.maps.Map(document.getElementById("googleMap"), myOptions);
    map.setCenter(myLatlng);
    map.setZoom(16);

    const marker = new google.maps.Marker({
    // The below line is equivalent to writing:
    // position: new google.maps.LatLng(-34.397, 150.644)
    position: { lat: lat, lng: long },
    map: map,
});
  // You can use a LatLng literal in place of a google.maps.LatLng object when
  // creating the Marker object. Once the Marker object is instantiated, its
  // position will be available as a google.maps.LatLng object. In this case,
  // we retrieve the marker's position using the
  // google.maps.LatLng.getPosition() method.
  const infowindow = new google.maps.InfoWindow({
    content: "<p>Marker Location:" + marker.getPosition() + "</p>",
});
  google.maps.event.addListener(marker, "click", () => {
    infowindow.open(map, marker);
});
  @endif


  $(document).on("click", ".add_installment", function(){
    var insts = $(".insta-row");
    var rows = insts.length;
    var new_row = rows+1;

    var new_row_html = '<div class="form-group row insta-row" id="insta-row'+new_row+'" >';
    new_row_html  += '<div class="col-md-3">';
    new_row_html  += '<input class="form-control" type="text" id="inst'+new_row+'" name="installment[]" placeholder="Installment">';
    new_row_html  += '</div>';
    new_row_html  += ' <div class="col-md-3">';
    new_row_html  += '<input class="form-control" type="text" id="ms'+new_row+'" name="milestone[]" placeholder="Milestone">';
    new_row_html  += '</div>';
    new_row_html  += ' <div class="col-md-3">';
    new_row_html  += '<input class="form-control" type="text" id="ms'+new_row+'" name="milestone_due[]" placeholder="Milestone Due On">';
    new_row_html  += '</div>';
    new_row_html  += '<div class="col-md-2">';
    new_row_html  += '<input class="form-control" type="text" id="payment'+new_row+'" name="payment[]" placeholder="Payment">';
    new_row_html  += '</div>';
    new_row_html  += '<div class="col-md-1">';
    new_row_html  += '<a class="remove_installment btn btn-primary" data-row="'+new_row+'"><i class="fa fa-minus"></i></a>';
    new_row_html  += '</div>';
    new_row_html  += '</div>';

    $("#insta-div").append(new_row_html);

});
  $(document).on("click", ".remove_installment", function(){
    var row = $(this).data('row');
    var remo_roow = "#insta-row"+row;
    $(remo_roow).remove();  
});
  $(document).on("change","#completion_status",function(){
    if($(this).val() == 'off_plan'){
        $('#off_plan_aats').show();
        $("#permit_number").hide();
        $("#price_on_application").hide();
        $("#publishing").hide();
        $("#bedrooms").hide();
        $("#bathrooms").hide();
        $("#area_furnished").hide();
        $("#p_unit").hide();
        $("#ask_for_price").show();
        $("#no_of_bedrooms").attr("required", false);
        $("#no_of_bathrooms").attr("required", false);
    }else{
        $('#off_plan_aats').hide();
        $("#permit_number").show();
        $("#price_on_application").show();
        $("#publishing").show();
        $("#ask_for_price").hide();
        $("#bedrooms").show();
        $("#bathrooms").show();
        $("#area_furnished").show();
        $("#p_unit").show();
    }
});
  $(document).on("click","#afp",function(){
    if($(this).is(":checked")){
        $("#price").attr("required", false);
        $("#price").removeAttr("required");
        $("#pricing").hide();
        $("#price_label").hide();
        $("#price").val('');
    }else{
        $("#price").attr("required", true);
        $("#pricing").show();
        $("#price_label").show();
    }
});
});
</script>



<script>
  /*$( function() {
    $( "#tableLocation" ).sortable();
} );*/
</script>
@endsection
