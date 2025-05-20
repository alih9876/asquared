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
.fpdf{
    display: grid;
    text-align: center;
}
.fpdf .fa-times{
    color: red;
    cursor: pointer;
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
            <form id="property-form" method="post" action="{{route('admin-save-property')}}"
            enctype="multipart/form-data">
            {{csrf_field()}}

            <!-- Property Type  -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12  rounded mt-2">

                    <div class="row">
                        <div class="col-12 mt-3">
                            <div class="card">
                                <div class="card-body widget-inline">
                                    <h4 class="header-title text-primary mb-3"><span><i
                                        class="fab fa-id-badge"></i></span>&nbsp;Property Type
                                    </h4>
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-1   col-sm-6 ">
                                            <div class="text-center p-3">
                                                <input type="radio" required name="living_type"
                                                class="required living_type" value="residential">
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
                                                class="required living_type" value="commercial">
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
                                                value="rent">
                                                <h2 class="mt-2"><i
                                                    class="text-teal mr-2 fas fa-shopping-bag"></i>
                                                </h2>
                                                <p class="text-muted mb-0 text-uppercase">rent</p>
                                            </div>
                                        </div>

                                        <div class="col-xl-3 col-lg-1   col-sm-6">
                                            <div class="text-center p-3">
                                                <input type="radio" required id="sale_check"
                                                class="required property_type" name="property_type"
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
                                        <h4 class="header-title text-primary mb-3"><span><i
                                            class="fab fa-id-badge"></i></span>&nbsp;Completion Status
                                        </h4>
                                        <div class="col-md-12">
                                            <select class="form-control" selected
                                            name="completion_status"
                                            id="completion_status">
                                            <option value="completed_property">Ready
                                            </option>
                                            <option value="off_plan">Off Plan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- end row -->


        </div>
    </div>
    <!-- end property type row -->

    <!-- Offplan Attributes -->
    <div class="row " id="off_plan_aats" style="display: none;">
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
                        <label class="col-md-3 col-form-label">Developer Name</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="developer_name" id="developer_name">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Price Per Sqft From</label>
                        <div class="col-md-9">
                            <!-- <input type="text" class="form-control" name="" id="per_sqft"> -->
                            <input type="hidden" name="per_sqft" id="asqprice" >
                            <input id="per_sqft" type="text" required class="form-control required" name="asqprice">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Starting Price</label>
                        <div class="col-md-9">
                            <input type="hidden" name="starting_price" id="sprice" >
                            <input id="starting_price" type="text" required class="form-control required" name="sprice">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Area From</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="starting_price" id="area_from">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Bedroom Option</label>
                        <div class="col-md-9">
                            <textarea class="form-control" name="bedroom_option" id="bedroom_option"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">DLD Waiver</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="dld_waiver" id="dld_waiver">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Service Fee Waiver</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="service_fee_waiver" id="service_fee_waiver">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Completion Date</label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" name="completion_date" id="completion_date">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Floor Plan</label>
                        <div class="col-md-2">
                            <button class="btn btn-primary" id="fp_files_btn">Select Files</button>
                            <input type="checkbox" name="fp_url" id="fp_url" value="1"> URL
                        </div>
                        <div class="col-md-7" id="floor_plans">
                            <div class="row" id="fprow">
                                </div>
                                <input type="file" name="fp_files[]" class="d-n" id="fp_files" multiple accept=".pdf">
                                <input type="url" class="form-control d-n" name="floor_plans" id="floor_plans_url" placeholder="Enter Full PDF URL">
                            </div>
                        </div>

                        <div class="form-group row">
                        <label class="col-md-3 col-form-label">Payment Plan</label>
                        <div class="col-md-2">
                            <button class="btn btn-primary" id="pp_files_btn">Select Files</button>
                            <input type="checkbox" name="pp_url" id="pp_url" value="1"> URL
                        </div>
                        <div class="col-md-7" id="payment_plans">
                            <div class="row" id="pprow">
                                </div>
                                <input type="file" name="pp_files[]" id="pp_files" multiple accept=".pdf" style="display: none;">
                                <input type="url" class="form-control d-n" name="payment_plans" id="payment_plans_url" placeholder="Enter Full PDF URL">
                            </div>
                        </div>

                        <div class="form-group row">
                        <label class="col-md-3 col-form-label">Brochure</label>
                        <div class="col-md-2">
                            <button class="btn btn-primary" id="b_files_btn">Select Files</button>
                            <input type="checkbox" name="b_url" id="b_url" value="1"> URL
                        </div>
                        <div class="col-md-7" id="brochures">
                            <div class="row" id="brow">
                                </div>
                                <input type="file" name="b_files[]" id="b_files" multiple accept=".pdf" style="display: none;">
                                <input type="url" class="form-control d-n" name="brochures" id="brochures_url" placeholder="Enter Full PDF URL">
                                
                            </div>
                        </div>


                        


                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Video</label>
                            <div class="col-md-9">
                                <input type="url" class="form-control" name="video" id="video">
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
                                <div class="form-group row insta-row" id="insta-row1" >
                                    <div class="col-md-3">
                                        <input class="form-control" type="text" id="inst1" name="installment[]" placeholder="Installment">
                                    </div>
                                    <div class="col-md-3">
                                        <input class="form-control" type="text" id="ms1" name="milestone[]" placeholder="Milestone">
                                    </div>
                                    <div class="col-md-3">
                                        <input class="form-control" type="text" id="ms1" name="milestone_due[]" placeholder="Milestone Due On">
                                    </div>
                                    <div class="col-md-2">
                                        <input class="form-control" type="text" id="payment1" name="payment[]" placeholder="Payment">
                                    </div>
                                    <div class="col-md-1">
                                        <a class="add_installment btn btn-primary" data-row="1"><i class="fa fa-plus"></i></a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Offplan attributes -->

        <input type="hidden" name="form_key" id="form_key" value="">

        <div class="row " id="property_details">
            <div class="col-12 mt-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h4 class="header-title text-primary mb-3"><span><i
                                    class="fab fa-accusoft"></i></span>&nbsp;Agent Details
                                </h4>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="col-lg-6">
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Select an Agent
                                            <span style="color: red"> * </span>
                                        </label>
                                        <div class="col-md-12">
                                            <select <?php echo $role == 'agent' ? 'readonly' : ''?>  required class="custom-select required"
                                                name="agent_id">
                                                <option value="">Choose One</option>
                                                @foreach($agents as $c)
                                                <option <?php echo $role == 'agent' ? 'selected' : ''?> value="{{$c->id}}">{{$c->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Reference </label>
                                        <div class="col-md-12">
                                            <input disabled type="textbox" name="reference" value="AUTO GENERATED" 
                                            class="form-control"></div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group row" id="permit_number">
                                                        <label class="col-md-12 col-form-label">Permit Number<!-- <span
                                                            style="color: red"> * </span> --></label>
                                                            <div class="col-md-6">
                                                                <input  type="textbox" name="permit_number"  
                                                                class="form-control"></div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>




                                    <div class="row " id="property_details">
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
                                                        <div class="form-group row" id="comm-div" style="display: none;">
                                                            <label class="col-md-12 col-form-label">Community</label>
                                                            <div class="col-md-12">
                                                                <select class="form-control custom-select locationdDropDown"
                                                                name="community" id="community-dd">
                                                                @foreach($communities as $comm)
                                                                <option value="{{$comm->community}}">{{$comm->community}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row" id="scomm-div" style="display: none;">
                                                        <label class="col-md-12 col-form-label">Sub Community</label>
                                                        <div class="col-md-12">
                                                            <select class="form-control custom-select locationdDropDown"
                                                            name="subcommunity" id="subcommunity-dd">
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row" id="prop-div" style="display: none;">
                                                    <label class="col-md-12 col-form-label">Property</label>
                                                    <div class="col-md-12">
                                                        <select class="form-control custom-select locationdDropDown"
                                                        name="property" id="property-dd">
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row" id="reset-prop-div">
                                                <div class="col-md-12" align="right">
                                                    <a style="display: none; color: white" class="btn btn-success reset-prop" >Reset</a>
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
                    </div>
                </div>







                <div class="row " id="property_details">
                    <div class="col-12 mt-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title text-primary mb-3"><span><i
                                    class="fa fa-home"></i></span>&nbsp;Property Infromation
                                </h4>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group row">
                                            <input type="hidden" id="ap_type" value="">
                                            <label class="col-md-12 col-form-label">Property Type</label>
                                            <select required class="custom-select required" name="type"
                                            id="p_type">
                                            <option selected="" value="">Choose One</option>
                                            @foreach($categories as $c)
                                            <option value="{{$c->id}}">{{$c->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6" id="bedrooms">

                                            <div class="form-group"> 
                                                <label class="col-md-6 col-form-label">Bedrooms <span
                                                    style="color: red"> * </span></label>
                                                    <select class="custom-select required" required
                                                    name="no_of_bedrooms" id="no_of_bedrooms">
                                                    <option value="">Choose One</option>
                                                    <option value="0">Studio</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="7+">7+</option>
                                                    <option value="N/A">N/A</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-6" id="bathrooms">
                                            <div class="form-group">

                                                <label class="col-md-12 col-form-label">Bathrooms <span
                                                    style="color: red"> * </span></label>

                                                    <select required class="form-control required"
                                                    name="no_of_bathrooms" id="no_of_bathrooms">
                                                    <option value="">Choose One</option>
                                                    <option value="0">None</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="7+">7+</option>
                                                    <option value="N/A">N/A</option>
                                                </select>


                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row" id="area_furnished">
                                        <div class="col-lg-6">
                                            <label class="col-form-label"
                                            for="example-textarea">Area in Sqft</label>

                                            <input required type="text" class="form-control required"
                                            name="total_plot_size">
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group">

                                                <label class="col-md-12 col-form-label">Furnished</label>
                                                <div class="col-md-12">
                                                    <select required class="form-control required"
                                                    name="furnishing_type">
                                                    <option value="">Choose One</option>
                                                    <option value="No">No</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="Partly">Partly</option>
                                                </select>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="form-group row" id="p_unit">
                                    <div class="col-lg-12">


                                        <label class="col-form-label"
                                        for="example-password">Parking</label>

                                        <select name="no_of_parking_space" class="form-control"
                                        id="parking" aria-invalid="false">
                                        <option value="0">No</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                        <option value="11">10+</option>
                                    </select>
                                    <label class="col-form-label"
                                    for="example-password">Unit Number</label>

                                    <input   type="text" name="unit_number"  placeholder="Unit Number"  class="form-control">
                                </div>
                            </div>



                            <div class="form-group row">
                                <div class="col-lg-12">
                                    <label class="col-form-label"
                                    for="example-password">New Launch</label>

                                    <select name="new_launch" class="form-control"
                                    id="new_launch" aria-invalid="false">
                                        <option value="1">Yes</option>
                                        <option value="0" selected>No</option>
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
                                        name="title">
                                    </div>
                                    <label class="col-form-label"
                                    for="example-textarea">Description <span style="color: red"> *
                                    </span></label>
                                    <div class="col-md-12">
                                        <textarea required type="text" class="form-control required"
                                        name="description_name"></textarea>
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
                                <div id="price_lable">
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
                                                        <input type="hidden" id="ayearly_price" name="yearly_price">
                                                        <input type="text" name="ayearly_price"
                                                        id="yearly_price" class="price_input" >

                                                    </div>

                                                </div>

                                            </div>
                                            <div class="row pt-3 pb-0 mt-0">

                                                <div class="col-lg-12">
                                                    <label><input type="radio" name="price_type"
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
                                                            <input type="hidden" id="amonthly_price" name="monthly_price">
                                                            <input type="text" id="monthly_price" name="amonthly_price"
                                                            id="monthly_price" class="price_input">

                                                        </div>

                                                    </div>

                                                </div>
                                                <div class="row pt-3 pb-0 mt-0">

                                                    <div class="col-lg-12">
                                                        <label><input type="radio" name="price_type"
                                                            value="month"> &nbsp; <span>Default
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
                                                                <input type="hidden" id="aweekly_price" name="weekly_price">
                                                                <input type="text" id="weekly_price" name="aweekly_price"
                                                                id="weekly_price" class="price_input">

                                                            </div>

                                                        </div>

                                                    </div>
                                                    <div class="row pt-3 pb-0 mt-0">

                                                        <div class="col-lg-12">
                                                            <label><input type="radio" name="price_type"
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
                                                                    id="daily_price" class="price_input">

                                                                </div>

                                                            </div>

                                                        </div>


                                                        <div class="row pt-3 pb-0 mt-0">

                                                            <div class="col-lg-12">
                                                                <label><input type="radio" name="price_type"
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
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="6">6</option>
                                                            <option value="12">12</option>

                                                        </select>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label class="col-md-12 col-form-label">Service Charges
                                                    (Monthly)</label>
                                                    <div class="col-md-12">
                                                        <input type="text" 
                                                        class="form-control required"
                                                        name="service_charges">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- end -->
                                        </div>

                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-6" id="price-s" style="display: none">
                                                        <div class="form-group row" id="pricing">
                                                            <label class="col-md-12 col-form-label">AED</label>
                                                            <div class="col-md-12">
                                                                <input type="hidden" name="price" id="aprice" >
                                                                <input id="price" type="text" required
                                                                class="form-control required" name="aprice">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row" id="ask_for_price" style="display:none;">
                                                            <div class="col-md-3">
                                                                <input id="afp" type="checkbox" name="afp">
                                                            </div>
                                                            <label class="col-md-9 col-form-label">Ask for Price</label>
                                                            
                                                        </div>
                                                    </div>




                                                    <div class="col-md-6">
                                                        <div class="form-group row" id="price_on_application">
                                                            <label class="col-md-12 col-form-label">Price on
                                                            Application</label>
                                                            <div class="col-md-12">
                                                                <label><input type="radio" value="1" checked
                                                                    name="price_on_application">&nbsp;Yes</label><br>
                                                                    <label><input type="radio" value="0"
                                                                        name="price_on_application">&nbsp;No</label>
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




<!-- end row -->

<div class="row">
    <div class="col-md-12" style="position: relative;">
        <p align="right" class="images-count"><span id="img-count">0</span>/30</p>
        <div class="card">
            <div class="card-body" style="border-style: dashed;
            border-color: lightgray;">
            <div class="row mb-10">
                <div  align="right" class="w-100">
                    <button type="button" class="btn btn-info mr-1"
                    onclick="chooseFile();"><i class="fa fa-camera"></i>&nbsp;&nbsp;Select Images
                </button>
            </div>
        </div>
        <div style="height:0px;overflow:hidden">
            <input type="file" id="fileInput" name="images[]" multiple />
        </div>
        <input  type="hidden" name="lat" id="lat">
        <input  type="hidden" name="long" id="long">
        <input type="hidden" id="swap1">
        <input type="hidden" id="swap2">
        <input type="file" id="default_img" name="default_img"  style="display:none;">
        <div   class="row sortable"  id="tableLocation">

        </div>
    </div>
</div>
</div>
<div class="col-12">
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
                        <input type="checkbox" class="amenities_check_box"
                        name="amenities[]" value="{{$f->id}}"
                        data-name="{{$f->name}}"> {{$f->name}}
                    </label>
                </div>
                @endforeach
            </div>
            <div class="row">


                <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12">
                    <!-- <h6 class="text-center">There are no amenities for this property</h6> -->

                    <div class="row">
                        <div class="col-md-12">
                            <ul>

                            </ul>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="col-md-12" style="text-align: center;">
                        <!-- <button type="button" class="btn btn-info waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg">CHOOSE AMENITIES</button> -->


                                                        <!--  <button type="button" id="add_amenity" class="col-md-4 btn btn-info"><i class="fa fa-plus"></i> Add Custom Amenities</button>

                        <button style="display: none" type="button" id="remove_new_amenity" class="col-md-4 btn btn-danger"><i class="fa fa-trash"></i> Remove Amenities</button>
                    -->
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

@if( Auth::user()->roles[0]->slug=='admin' || Auth::user()->roles[0]->slug=='sub-admin' )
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

                                    <input type="checkbox" name="xml_feed" value="1" 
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

                    <h4>Bayut</h4>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="switchery-demo" style="text-align: right">

                                <input type="checkbox" name="bayut_feed" value="1" 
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

                            <input type="checkbox" name="generic_feed" value="1" 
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

                        <input type="checkbox" name="dubizzle_feed" value="1" 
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
                name="content_bayut"></textarea>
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
                name="content_property_finder"></textarea>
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
                name="content_dubizzle"></textarea>
            </div>
        </div>
    </div>
</div>



<div class="tab-pane" id="notes_div"    style="display:block !important;">

    <div class="card" style="width: 100%">
        <div class="card-body">
            <div class="col-xl-12 col-sm-12 col-md-12">
                <label>Notes</label>
                <textarea class="form-control" name="notes"></textarea>
            </div>
        </div>
        <div   class="card-footer row">

            @if(Auth::user()->roles[0]->slug=='admin' || Auth::user()->roles[0]->slug=='sub-admin')
            <div class="col-md-4">
                <label class="col-form-label">Publish Status (Live or Draft)</label>


                <input type="checkbox" name="status_type" value="1"
                checked data-plugin="switchery"
                data-color="darkblue" data-size="small" />
            </div>
            @if(Auth::user()->roles[0]->slug=='admin')

            <div class="col-md-4">
                <label class="col-form-label">Featured</label>


                <input type="checkbox" name="is_featured" value="1" data-plugin="switchery"class="ml-25" data-color="darkblue" data-size="small" />
            </div>
            <div class="col-md-4">
               <label class="col-form-label">Show on Homepage</label>


               <input type="checkbox" name="show_home" value="1" data-plugin="switchery"class="ml-25" data-color="darkblue" data-size="small" />
           </div>



           @endif

           <?php  $text="Add New Property" ?>

           @else   

           <?php  $text="Save As draft" ?>

           @endif



           <!-- onclick="return checkform();" -->
       </div>
       <button type="submit"  class="btn btn-success float-right"
       id="publish-property"  >{{$text}}</button>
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


    $(document).ready(function(){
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
    $(function(){

        //
        // $("body").on("click","#lc_suggest_lists>li",function(){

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



                    html+=`<div class="form-group row">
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

</script>
<script>
  $( function() {
    $( "#tableLocation" ).sortable();
});

  //Floor Plan Upload Handling
  $("body").on("click","#fp_files_btn",function(e){
    e.preventDefault();
    $("#fp_files").trigger("click");
});
  $("body").on("change", "#fp_files", function(){
    $("#floor_plans").hide();
    if($("#fp_files").get(0).files.length > 0){
        var fname = '';
        $.each($("#fp_files").get(0).files, function(index, val){
            console.log(val);
            fname += '<div class="col-md-2 fpdf">';
            fname += '<i class="fas fa-file-pdf"></i>';
            fname += val.name;
            fname += '</div>';
        });
        $("#fprow").html(fname);
        $("#floor_plans").show();
    }

    else
       $("#floor_plans").hide();
});



//Payment Plan Upload Handling
$("body").on("click","#pp_files_btn",function(e){
    e.preventDefault();
    $("#pp_files").trigger("click");
});
$("body").on("change", "#pp_files", function(){
    $("#payment_plans").hide();
    if($("#pp_files").get(0).files.length > 0){
        var fname = '';
        $.each($("#pp_files").get(0).files, function(index, val){
            console.log(val);
            fname += '<div class="col-md-2 fpdf">';
            fname += '<i class="fas fa-file-pdf"></i>';
            fname += val.name;
            fname += '</div>';
        });
        $("#pprow").html(fname);
        $("#payment_plans").show();
    }

    else
       $("#payment_plans").hide();
});


//Brochure Upload Handling
$("body").on("click","#b_files_btn",function(e){
    e.preventDefault();
    $("#b_files").trigger("click");
});
$("body").on("change", "#b_files", function(){
    $("#brochures").hide();
    if($("#b_files").get(0).files.length > 0){
        var fname = '';
        $.each($("#b_files").get(0).files, function(index, val){
            console.log(val);
            fname += '<div class="col-md-2 fpdf">';
            fname += '<i class="fas fa-file-pdf"></i>';
            fname += val.name;
            fname += '</div>';
        });
        $("#brow").html(fname);
        $("#brochures").show();
    }

    else
       $("#brochures").hide();
});
$("#fp_url").on('click',function(){
    if($(this).is(":checked")){
        $("#fp_files").val('');
        $("#fp_files_btn").hide();
        $("#fprow").html("");
        $("#floor_plans_url").removeClass("d-n");
    }else{
        $("#fp_files_btn").show();
        $("#floor_plans_url").addClass("d-n");
    }
});

$("#pp_url").on('click',function(){
    if($(this).is(":checked")){
        $("#pp_files").val('');
        $("#pp_files_btn").hide();
        $("#pprow").html("");
        $("#payment_plans_url").removeClass("d-n");
    }else{
        $("#pp_files_btn").show();
        $("#payment_plans_url").addClass("d-n");
    }
});


$("#b_url").on('click',function(){
    if($(this).is(":checked")){
        $("#b_files").val('');
        $("#b_files_btn").hide();
        $("#brow").html("");
        $("#brochures_url").removeClass("d-n");
    }else{
        $("#b_files_btn").show();
        $("#brochures_url").addClass("d-n");
    }
});
</script>
@endsection
