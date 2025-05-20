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
        top: 129px;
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
            <form id="property-form" method="post" action="{{route('admin-save-property')}}"
                enctype="multipart/form-data">
                {{csrf_field()}}

                <button id="publish-property"   style="position:fixed;"    title="Publish property" type="button" class="btn submit-btn btn-success float-right" onclick="return checkform();">
                    <i class="fa fa-check-double"></i>
                        
                </button>
                <!-- <button id="draft-property" title="Save as Draft" type="button" class="btn draft-btn btn-default float-right" onclick="return checkform();">
                    <i class="fa fa-check"></i>
                </button> -->
                <input type="hidden" name="form_key" id="form_key" value="">


                <!--                             data row -->
                <div class="row">


                    <div class="tab-content">
                        <div class="tab-pane active" id="property_details">

                         <div class="row">
                                        <div class="col-12 mt-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <!-- start  -->
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div>
                                                                <h4 class="header-title text-primary mb-3"><span><i
                                                                            class="fab fa-accusoft"></i></span>&nbsp;Specifications
                                                                </h4>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end row -->

                                                    <div class="row">

                                                        <div class="col-lg-12">

                                                            <label class="col-md-12 col-form-label">Status</label>
                                                            <div class="col-md-12">
                                                                <div class="switchery-demo" style="text-align: left">

                                                                <?php if($property->moderation_status=='approved'){ $value = 1; } else { $value = 0; } ?>

                                                                    <input type="checkbox" name="status_type" value="{{$value}}"
                                                                        checked data-plugin="switchery"
                                                                        data-color="blue" data-size="small" />
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="col-lg-6">

                                                            <div class="form-group row">
                                                                <label class="col-md-12 col-form-label">Select an Agent
                                                                    <span style="color: red"> * </span></label>
                                                                <div class="col-md-12">
                                                                    <select required class="custom-select required"
                                                                        name="agent_id">
                                                                        <option selected="">Choose One</option>
                                                                        @foreach($agents as $c)
                                                                        <option value="{{$c->id}}"  
                                                                        <?php if($property->agent_id==$c->id) echo "selected='selected'"; ?> value="{{$c->id}}"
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
                                                                    <input type="textbox" name="reference"
                                                                        class="form-control"    value="{{$property->Property_Ref_No}}"></div>
                                                            </div>

                                                        </div>


                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label">Property Type</label>
                                                        <div class="col-md-12">
                                                            <select required class="custom-select required" name="type"
                                                                id="p_type">
                                                                <option selected="" value="{{NULL}}">Choose One</option>
                                                                @foreach($categories as $c)
                                                                <option value="{{$c->id}}"  <?php if($property->category_id==$c->id) echo "selected='selected'"; ?> value="{{$c->id}}">{{$c->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-6">

                                                        <div class="form-group">
                                                            <label class="col-md-6 col-form-label">Bedrooms <span
                                                                    style="color: red"> * </span></label>
                                                            <div class="col-md-12">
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
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">

                                                            <label class="col-md-12 col-form-label">Bathrooms <span
                                                                    style="color: red"> * </span></label>
                                                            <div class="col-md-12">
                                                                <select required class="form-control required"
                                                                    name="no_of_bathrooms" id="no_of_bathrooms">
                                                                    <option>Choose One</option>
                                                                    <option <?php if($property->number_bedroom=='0') echo "selected='selected'"; ?>  value="0">None</option>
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
                                                    </div>
                                                </div>



                                                <div class="col-lg-12">

                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label"
                                                            for="example-textarea">Area in Sqft</label>
                                                        <div class="col-md-12">
                                                            <input required type="text" class="form-control required"
                                                                name="total_plot_size"  value="{{$property->square}}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">

                                                            <label class="col-md-12 col-form-label">Furnished</label>
                                                            <div class="col-md-12">
                                                                <select required class="form-control required"
                                                                    name="furnishing_type">
                                                                    <option selected="">Choose One</option>
                                                        <option <?php if($property->furnish_type=='0') echo "selected='selected'"; ?> value="No">No</option>
                                                        <option <?php if($property->furnish_type=='1') echo "selected='selected'"; ?> value="Yes">Yes</option>
                                                        <option <?php if($property->furnish_type=='2') echo "selected='selected'"; ?> value="Partly">Partly</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                    </div>


                                                    <div class="col-lg-6">
                                                        <div class="form-group">

                                                            <label class="col-md-12 col-form-label"
                                                                for="example-password">Parking</label>
                                                            <div class="col-md-12">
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
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                            </div>


                                        </div>
                                    </div>



                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12  rounded mt-2">

                                    <div class="row">
                                        <div class="col-12 mt-3">
                                            <div class="card">
                                                <div class="card-body widget-inline">
                                                    <h5 class="mt-0 font-14 text-primary"><span><i
                                                                class="fas fa-id-badge"></i></span>&nbsp;Type</h5>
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
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- end row -->

                                   
                                </div>





                                <!-- <div class="col-lg-4 col-md-4 col-sm-12 mt-3">
    <div class="row">
        <div class="col-12">
           <h4 class="header-title text-primary mb-3 font-weight-bold"><span><i class="text-primary fas fa-envelope-open"></i></span>&nbsp;Draft property</h4>

           <div class="formright">
            <label class="lbl1">Status</label>
            
            <br>
            <label class="lbl1">Last update: &nbsp;<span><input type="textbox" disabled name="last_updated" class="border-0"></span>
            </label>
            <label class="lbl1">Creation date: &nbsp;<span><input type="textbox" disabled name="creation_date" class="border-0"></span>
            </label>
            <label >Created by: &nbsp;<span><input type="textbox" name="created_at" class="border-0" value="admin" ></span>
            </label>

        </div>


        <div class="border p-4 mt-1">

            <h6 class="text-uppercase">listing status</h6>
            <div class="pt-4 smallblock">
               <label><i class="fas fa-shield-alt"></i>&nbsp; <span><input type="textbox" name="listing" class="form-control border-0" placeholder="VERFY YOUR lISTING"></span></label>
           </div>
       </div>
       <div class="border p-2 mt-2">
        <div class="row">
            <div class="col-6">
              <label class="mt-2">
                <h6 class="text-uppercase">quality score &nbsp;<i class="fas fa-info-circle"></i></h6>

            </label>
        </div>
        <div class="col-6 text-right ">
            <label class="mt-3 mr-3">
                <select class="form-control border-0 text-right" name="quality_store">
                    <option></option>
                    <option>1</option>
                    <option>2</option>
                </select>
            </label>
        </div>

    </div>


</div>


<div class="row mt-2">

    <div class="col-12">
        <h4 class="header-title text-primary mb-3 font-weight-bold"><span><i class="text-primary fab fa-monero"></i></span>&nbsp;Management</h4>

        
    </div>

</div>


<div class="mt-4">

    <h6 class="text-uppercase">available</h6>
    <div>
        <label><input type="radio" value="available" name="available">&nbsp;Available</label><br>
        <label><input type="radio" value="exclusivity" name="available">&nbsp;Exclusivity</label>
    </div>

</div>
</div>


</div>



</div> -->



                            </div>
                            <!-- end row -->


                            <div class="row ">
                                <div class="col-12 mt-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="col-lg-12 col-sm-12 col-md-12">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div>
                                                            <h4 class="header-title text-primary mb-3"><span
                                                                    class="text-primary">$</span>&nbsp;Pricing</h4>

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
                                                                        <input type="text" name="yearly_price"
                                                                            id="yearly_price" class="price_input">

                                                                    </div>

                                                                </div>

                                                            </div>
                                                            <div class="row pt-3 pb-0 mt-0">

                                                                <div class="col-lg-12">
                                                                    <label><input type="radio" name="price_type"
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
                                                                        <input type="text" name="monthly_price"
                                                                            id="monthly_price" class="price_input">

                                                                    </div>

                                                                </div>

                                                            </div>
                                                            <div class="row pt-3 pb-0 mt-0">

                                                                <div class="col-lg-12">
                                                                    <label><input type="radio" name="price_type"
                                                                    <?php if($property->period=='month') echo "checked='checked'"; ?> 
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
                                                                            id="daily_price" class="price_input">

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
                                                                    

                                                                    <option value="{{NULL}}">Choose One</option>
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
                                                                    <label class="col-md-12 col-form-label">Price
                                                                        (AED)</label>
                                                                    <div class="col-md-12">
                                                                        <input type="text" required
                                                                            class="form-control required" name="price"  value="{{$property->price}}">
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
                                                                            <option <?php if($property->completion_status=='completed_property') echo "selected='selected'"; ?> value="completed_property">Complete</option>
                            <option <?php if($property->completion_status=='off_plan') echo "selected='selected'"; ?> value="off_plan">Off Plan</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="col-md-6">
                                                                <div class="form-group row">
                                                                    <label class="col-md-12 col-form-label">Price on
                                                                        Application</label>
                                                                    <div class="col-md-12">
                                                                        <label><input type="radio" value="1" <?php if($property->price_on_application==1) echo "checked='checked'"; ?> 
                                                                                name="price_on_application">&nbsp;Yes</label><br>
                                                                        <label><input type="radio"  
                                                                        <?php if($property->price_on_application==0) echo "checked='checked'"; ?>
                                                                         value="0"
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



                            <div class="row">


                            
                                <div class="col-12 mt-3">
                                    <div class="card">
                                        <div class="card-body widget-inline">
                                            <h5 class="mt-0 font-14 text-primary"><span><i
                                                        class="fas fa-file"></i></span>&nbsp;Description</h5>
                                            <div class="row">
                                                <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12">
                                                    <label class="col-md-2 col-form-label" for="example-textarea">Title
                                                        <span style="color: red"> * </span></label>
                                                    <div class="col-md-12">
                                                        <input type="text" required class="form-control required"
                                                        value="{{$property->title}}"
                                                            name="title">
                                                    </div>
                                                </div>

                                                <!--   <div class="col-xl-3 col-sm-12 col-md-9 col-lg-9">
                    <div class="col-md-10">
                        <label>English</label>
                        <input required type="radio" name="title_language" value="english" id="example-placeholder">
                        <label>عربی</label>
                        <input required type="radio" name="title_language" value="arabic" id="example-placeholder">
                    </div>
                </div> -->


                                                <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12 ">
                                                    <label class="col-md-2 col-form-label"
                                                        for="example-textarea">Description <span style="color: red"> *
                                                        </span></label>
                                                    <div class="col-md-12">
                                                        <textarea required type="text" class="form-control required"
                                                            name="description_name" value="{!!$property->description!!}">{!!$property->description!!}</textarea>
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
                                <div class="col-12 mt-3">
                                    <div class="card">
                                        <div class="card-body widget-inline">
                                            <h5 class="mt-0 font-14 text-primary"><span><i
                                                        class="fas fa-info-circle"></i></span>&nbsp;Select Amenities
                                            </h5>
                                            <div class="row" style="max-height: 300px;overflow: auto;"
                                                id="amenities_div">
                                                @foreach($features as $f)
                                                <div class="col-md-3">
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


                            <!-- <div class="row">
    <div class="col-12 mt-3">
        <div class="card">
            <div class="card-body widget-inline">
                <h5 class="mt-0 font-14 text-primary"><span><i class="fas fa-info-circle"></i></span>&nbsp;Custom <FIELDSET></FIELDSET></h5>
                <div class="row">
                    <div class="col-xl-6 col-sm-12 col-md-6 col-lg-6">
                        <label class="col-md-12 col-form-label" for="example-textarea"> Where are the keys ?</label>
                        <div class="col-md-12">
                           <input type="text" class="form-control" name="where_keys">
                       </div>
                   </div>


                   <div class="col-xl-6 col-sm-12 col-md-6 col-lg-6">
                       <label class="col-md-12 col-form-label" for="example-textarea">Available from date</label>
                       <div class="col-md-12">
                           <input type="date" class="form-control" name="available_date">
                       </div>
                   </div> 

                   <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12">
                       <label class="col-md-12 col-form-label" for="example-textarea">Where are the keys ?</label>
                       <div class="col-md-12">
                           <input type="text" class="form-control" name="where_keys_2">
                       </div>
                   </div>                                                

               </div>
           </div>
       </div>
   </div>
</div> -->
                            <!-- end row -->


                            <!-- end row -->
                        <div class="tab-pane" id="media"  style="display:block !important;">
                            <div class="card" style="height: 100%;min-height: 550px;">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">

                                        </div>

                                        <div class="col-md-4">
                                         <div style="height:0px;overflow:hidden">
                                            <input type="file" id="fileInput" name="images[]" multiple />
                                            </div>
                                            <div class="col-md-4"></div>

                                            <button type="button" class="btn btn-info float-right mr-1"
                                                onclick="chooseFile();"><i class="fa fa-camera"></i></button>

                                            <!-- <button type="button" id="default_image_btn"
                                                class="mr-2 btn btn-info float-right">Set As Default</button> -->

                                            <input type="hidden" id="swap1">
                                            <input type="hidden" id="swap2">
                                            <input type="file" id="default_img" name="default_img"  style="display:none;">
                                        </div>
                                        
                                        <div class="container">
                                        
                                                <div class="flex  main-canvas"  > 

                                                        <div   class="row"  id="tableLocation">

                                                        @php $it=0; @endphp 
                                                         @foreach($property->images as $img)

                                                        <div class="card ml-2" style="width: 8rem;">
                                                                    <img class="card-img-top" src="{{asset('storage/'.$img)}}" alt="Card image cap" style="height:105px;overflow:hidden;">
                                                                    <div class="card-body" style="padding:0.5rem  !important;">
                                                                    <input type="radio" name="default">
                                                                    Default
                                                                    <i class="fa fa-trash  text-danger ml-3 deleteImg"></i>
                                                                    </div>
                                                        </div>

                                                        @php $it++; @endphp 
                                                        @endforeach

                                                                
                                                        
                                                        </div>

                                              
                                                </div>

                                        </div><!-- container -->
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
                        <div class="tab-pane" id="location" style="display:block !important;">
                            <div class="card">
                                <div class="card-body">

                                    <h5>Property Address</h5>
                                    <div class="row">
                                        <div class="col-lg-12" style="position: relative;">

                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="rowformm" >
                                                <!-- <div class="form-group col-md-12">
                    <label class="col-md-12 col-form-label" for="example-textarea">Property Location*</label>
                    <div class="col-md-12">
                     <input type="text" class="form-control" id="property_location" name="property_location" style="width: 310px;display: block;top: 10">

                 </div>
             </div>   -->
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
                    
                                                                                     "
                    
                                                >
                                                            <ul id="lc_suggest_list">

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
            <label class="col-md-12 col-form-label">Community</label>
            <div class="col-md-12">

                <select required class="form-control custom-select required" name="community" id="community-dd">
                    <option selected="" value="{{NULL}}">Choose One</option>
                    @foreach($communities as $c)
                    <option <?php if($property->Community==$c->community) echo "selected='selected'"; ?> value="{{$c->id}}">{{$c->community}}</option>
                    @endforeach
                </select>                                            
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-12 col-form-label">Sub Community</label>
            <div class="col-md-12">
                <select required class="form-control custom-select required" name="subcommunity" id="subcommunity-ddnew">
                    <option selected="" value="{{NULL}}">Choose One</option>
                    @foreach($subcommunities as $c)
                    <option comm="{{$c->community}}" <?php if($property->subcommunity==$c->subcommunity) echo "selected='selected'"; ?> value="{{$c->id}}">{{$c->subcommunity}}</option>
                    @endforeach
                </select>                                            
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-12 col-form-label">Property</label>
            <div class="col-md-12">
                <select required class="form-control custom-select required" name="property_name"  id="prop-ddnew">
                    <option selected="" value="-1">Choose One</option>
                    @foreach($property_locations as $c)
                    <option subc="{{$c->subcommunity}}" <?php if($property->name==$c->property) echo "selected='selected'"; ?> comm="{{$c->community}}" value="{{$c->id}}">{{$c->property}}</option>
                    @endforeach
                </select>                                            
            </div>
        </div>
                                               


                                                <!-- <div class="form-group col-md-12">
                <label class="col-md-12 col-form-label" for="example-textarea">Property Name</label>
                <div class="col-md-12">
                 <input type="text" class="form-control" id="property_location_text" name="property_name">
             </div>
         </div>  -->


                                                <!-- <div class="form-group row">
    <label class="col-md-12 col-form-label" for="example-textarea">Unit No</label>
    <div class="col-md-12">
       <input type="text" class="form-control" name="unit_no">
   </div>
</div>  -->
                                                <!-- 
<div class="form-group row">
    <label class="col-md-12 col-form-label" for="example-textarea">Latitude</label>
    <div class="col-md-12">
       <input type="text" class="form-control" name="latitude" id="latitude" value="0.00">
   </div>
</div> 


<div class="form-group row">
    <label class="col-md-12 col-form-label" for="example-textarea">Longitude</label>
    <div class="col-md-12">
       <input type="text" class="form-control" name="longitude" id="longitude" value="0.00">
   </div>
</div>  -->

                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <h5>Maps</h5>
                                            <div id="googleMap" style="width:100%;height:400px;"></div>

                                        </div>

                                        <div class="col-md-6"></div>
                                    </div>


    <!-- <div class="row">
    <div class="col-md-12"><h5>Floor Plan</h5></div>
    <div class="col-md-12"><label>My Floor Plans</label></div>

    <div class="col-md-12">

     <input type="file" name="floor_plan"> 

 </div>
</div> -->

                                </div>
                            </div>

                        </div>
                        <div class="tab-pane" id="publishing"   style="display:block !important;">

                            <div class="row mx-1">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="col-md-3">
                                            <div class="col-md-12"
                                                style="text-align: center;background-color: silver;height: 100px;">
                                                <img src="https://www.propertyfinder.com/images/logo/logo-en.svg"
                                                    style="width: 40%;" class="mt-4">
                                            </div>

                                            <div class="col-md-12">

                                                <h3>Property Finder (XML)</h3>
                                                <div class="row">
                                                    <div class="col-md-10">
                                                        <label>Creation Date</label>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label>...</label>
                                                    </div>


                                                    <div class="col-md-10">
                                                        <label>Generation Date</label>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label>...</label>
                                                    </div>

                                                    <div class="col-md-10">
                                                        <label>Fetching Date</label>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <label>...</label>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="switchery-demo" style="text-align: right">

                                                            <input type="checkbox" name="xml_feed" value="1" checked
                                                                data-plugin="switchery" data-color="#98a6ad"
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
                        <div class="tab-pane" id="notes_div"    style="display:block !important;">

                            <div class="card" style="width: 100%">
                                <div class="card-body">
                                    <div class="col-xl-12 col-sm-12 col-md-12">
                                        <label>Notes</label>
                                        <textarea class="form-control" name="notes_name"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="tab-pane" id="documents"    style="display:block !important;">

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
    <footer class="footer">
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
        $("body").on("click","#lc_suggest_list>li",function(){

            var value=$(this).data('value');
            var id=$(this).data('id');

            
            $("#property_lookup").val(value);

            var data={id:id,title:value};

            loadLocationData(data);


        });

        $("body").on("change",".locationdDropDown",function(){

            var value=$(this).data('value');
            var id=$(this).data('id');


            $("#property_lookup").val(value);

            var data={id:id,title:value};

            loadLocationData(data);

            


        });


        $("body").on("click",".deleteImg",function(){

            $(this).closest('.card').remove();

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

</script>

@endsection
