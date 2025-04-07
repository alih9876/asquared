@extends('core/base::layouts.agent.master')
@section('content')
<style type="text/css">
    .content-page .content{
        padding: inherit !important;
    }
    .ccard{
        background: #e5ebf1;

    border: none;
    }
    .submit-btn{
        border-radius: 50%;
    position: absolute;
    right: 59px;
    z-index: 9;
    top: 129px;
    height: 43px;
    }
    .draft-btn{
       border-radius: 50%;
    position: absolute;
    right: 106px;
    z-index: 9;
    top: 129px;
    background: gray;
    height: 43px; 
    }
</style>            

<div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                    @include('core/base::layouts.admin.alert')                            
                    
            <form method="post" action="{{route('admin-update-property')}}" enctype="multipart/form-data" id="property_form">    
                {{csrf_field()}}    

                <button type="submit" onclick="return validate();" class="btn btn-success float-right"><i class="fa fa-check-double"></i></button>


                <input type="hidden" name="form_key" id="form_key" value="{{$property->id}}">
                <div class="row">

                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title mb-4">{{$property->name}}</h4>

                                <ul class="nav nav-tabs tabs-bordered">
                                    <li class="nav-item">
                                        <a href="#property_details" data-toggle="tab" aria-expanded="false" class="nav-link active">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-home-variant-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Property Details</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#media" data-toggle="tab" aria-expanded="true" class="nav-link ">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-account-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Media</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#location" data-toggle="tab" aria-expanded="false" class="nav-link">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-email-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Location</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#publishing" data-toggle="tab" aria-expanded="false" class="nav-link">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-settings-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Publishing</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#notes" data-toggle="tab" aria-expanded="false" class="nav-link">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-settings-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Notes</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#documents" data-toggle="tab" aria-expanded="false" class="nav-link">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-settings-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Documents</span>
                                        </a>
                                    </li>


                                    <li class="nav-item">
                                        <a href="#calls" data-toggle="tab" aria-expanded="false" class="nav-link">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-settings-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Calls</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#transaction" data-toggle="tab" aria-expanded="false" class="nav-link">
                                            <span class="d-block d-sm-none"><i class="mdi mdi-settings-outline font-18"></i></span>
                                            <span class="d-none d-sm-block">Transaction</span>
                                        </a>
                                    </li>

                                </ul>

                            </div>
                        </div>
                    </div>  
                </div>


                <!-- end row -->




                <!--                             data row -->
                <div class="row">


                    <div class="tab-content">
                        <div class="tab-pane active" id="property_details">






                           <div class="row">
                            <div class="col-lg-8 col-md-8 col-sm-12  rounded mt-2" >

                                <div class="row">
                                    <div class="col-12 mt-3">
                                        <div class="card">
                                            <div class="card-body widget-inline">
                                                <h5 class="mt-0 font-14 text-primary"><span><i class="fas fa-id-badge"></i></span>&nbsp;Type</h5>
                                                <div class="row">
                                                    <div class="col-xl-3 col-sm-6 ">
                                                        <div class="text-center p-3">
                                                            <input type="radio" required name="living_type" class="required" value="residential" <?php if($property->living_type=='residential') echo "checked='checked'"; ?> >
                                                            <h2 class="mt-2"><span><i class="fas fa-home mr-2 text-primary"></i></span></h2>
                                                            <p class="text-muted mb-0 text-uppercase">residential</p>
                                                        </div>
                                                    </div>

                                                    <div class="col-xl-3 col-sm-6 widget-inline-box">
                                                        <div class="text-center p-3">
                                                            <input type="radio" required name="living_type" class="required" value="commercial"  <?php if($property->living_type=='commercial') echo "checked='checked'"; ?> >
                                                            <h2 class="mt-2"><i class="far fa-building mr-2 text-primary"></i></h2>
                                                            <p class="text-muted mb-0 text-uppercase">commercial</p>
                                                        </div>
                                                    </div>

                                                    <div class="col-xl-3 col-sm-6">
                                                        <div class="text-center p-3">
                                                            <input type="radio" required id="rent_check" class="required" name="property_type" value="rent"  <?php if($property->type=='rent') echo "checked='checked'"; ?>>
                                                            <h2 class="mt-2"><i class="text-teal mr-2 fas fa-shopping-bag"></i></h2>
                                                            <p class="text-muted mb-0 text-uppercase">rent</p>
                                                        </div>
                                                    </div>

                                                    <div class="col-xl-3 col-sm-6">
                                                        <div class="text-center p-3">
                                                            <input type="radio" required id="sale_check" class="required" name="property_type" value="sale" <?php if($property->type=='sale') echo "checked='checked'"; ?>>
                                                            <h2 class="mt-2"><i class="text-teal mr-2 fas fa-cart-arrow-down"></i></h2>
                                                            <p class="text-muted mb-0 text-uppercase">sale</p>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- end row -->


                                <div class="card">
                                    <div class="card-body">
                                        <!-- start  -->
                                        <div class="row">
                                            <div class="col-12">
                                                <div>
                                                    <h4 class="header-title text-primary mb-3"><span><i class="fab fa-accusoft"></i></span>&nbsp;Specifications</h4>

                                                </div>
                                            </div>
                                        </div>
                                        <!-- end row -->

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <form class="form-horizontal">
                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label">Select Agent</label>
                                                        <div class="col-md-12">
                                                            <select required class="custom-select required" name="agent_id">
                                                                <option value="{{NULL}}">Choose One</option>
                                                                @foreach($agents as $c)
                                                                <option <?php if($property->agent_id==$c->id) echo "selected='selected'"; ?> value="{{$c->id}}">{{$c->name}}</option>
                                                                @endforeach
                                                            </select>                                            
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label">Property Type</label>
                                                        <div class="col-md-12">
                                                            <select required class="custom-select required" name="type" id="p_type">
                                                                <option selected="">Choose One</option>
                                                                @foreach($categories as $c)
                                                                <option <?php if($property->category_id==$c->id) echo "selected='selected'"; ?> value="{{$c->id}}">{{$c->name}}</option>
                                                                @endforeach
                                                            </select>                                            
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label">No. of Bedrooms</label>
                                                        <div class="col-md-12">
                                                            <select class="custom-select required" required name="no_of_bedrooms">
                                                                <option <?php if($property->number_bedroom=='') echo "selected='selected'"; ?> selected="">Choose One</option>
                                                                <option <?php if($property->number_bedroom=='1') echo "selected='selected'"; ?>  value="0">Studio</option>
                                                                <option <?php if($property->number_bedroom=='1') echo "selected='selected'"; ?> value="1">1</option>
                                                                <option <?php if($property->number_bedroom=='2') echo "selected='selected'"; ?> value="2">2</option>
                                                                <option <?php if($property->number_bedroom=='3') echo "selected='selected'"; ?> value="3">3</option> 
                                                                <option <?php if($property->number_bedroom=='4') echo "selected='selected'"; ?> value="4">4</option>
                                                                <option <?php if($property->number_bedroom=='5') echo "selected='selected'"; ?> value="5">5</option>                                                    
                                                                <option <?php if($property->number_bedroom=='6') echo "selected='selected'"; ?> value="6">6</option>
                                                                <option <?php if($property->number_bedroom=='7') echo "selected='selected'"; ?> value="7">7</option>
                                                                <option <?php if($property->number_bedroom=='7+') echo "selected='selected'"; ?> value="7+">7+</option>
                                                                <option <?php if($property->number_bedroom=='N/A') echo "selected='selected'"; ?> value="N/A">N/A</option>                        
                                                            </select>                                            
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label" for="example-password">Parking</label>
                                                        <div class="col-md-12">
                                                            <select name="no_of_parking_space" class="form-control" id="parking" aria-invalid="false">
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
                                                                <option value="11">10+</option></select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-md-12 col-form-label" for="example-password">RERA Permit No.</label>
                                                            <div class="col-md-12">
                                                                <input type="text" required class="form-control required" value="{{$property->permit_number}}" name="permit_number">
                                                            </div>
                                                        </div>

                                                        <!-- <div class="form-group row">
                                                            <label class="col-md-12 col-form-label" for="example-placeholder">Property Developer</label>
                                                            <div class="col-md-12">
                                                                <input type="text" required class="form-control" name="property_developer">
                                                            </div>
                                                        </div> -->
                                                      <!--   <div class="form-group row">
                                                            <label class="col-md-12 col-form-label" for="example-textarea">Build Year</label>
                                                            <div class="col-md-12">
                                                               <select class="form-control" required name="build_year">
                                                                <option selected="">Choose One</option>
                                                                @for($i=1980;$i<=date('Y');$i++)

                                                                <option value="{{$i}}">{{$i}}</option>                                                 

                                                                @endfor
                                                            </select>
                                                        </div>
                                                    </div> -->


                                                    <!-- <div class="form-group row">
                                                        <label class="col-md-12 col-form-label" for="example-textarea">Plot Number</label>
                                                        <div class="col-md-12">
                                                           <input type="text" required class="form-control" name="plot_number">
                                                       </div>
                                                   </div>  -->  


                                                   <!-- <div class="form-group row">
                                                    <label class="col-md-12 col-form-label" for="example-textarea">Renovation Type</label>
                                                    <div class="col-md-12">
                                                       <select required class="custom-select" name="renovation_type">
                                                        <option selected="">Choose One</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                    </select>  
                                                </div>
                                            </div>  -->                                          

                                            <div class="form-group row">
                                                <label class="col-md-12 col-form-label" for="example-textarea">DEWA Number</label>
                                                <div class="col-md-12">
                                                   <input type="text" value="{{$property->dewa_number}}" required class="form-control required" name="dewa_number">
                                               </div>
                                           </div>   


                                       </div>
                                       <!-- end -->

                                       <div class="col-lg-6">    
                                    <!-- <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Size</label>
                                        <div class="col-md-12">
                                            <input type="text" required class="form-control" name="size">
                                        </div>
                                    </div> -->
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">No of Bathroom</label>
                                        <div class="col-md-12">
                                            <select required class="form-control required" name="no_of_bathrooms">
                                                <option <?php if($property->number_bedroom=='') echo "selected='selected'"; ?> selected="">Choose One</option>
                                                <option <?php if($property->number_bedroom=='0') echo "selected='selected'"; ?> value="0">None</option>
                                                <option <?php if($property->number_bedroom=='1') echo "selected='selected'"; ?> value="1">1</option>
                                                <option <?php if($property->number_bedroom=='2') echo "selected='selected'"; ?> value="2">2</option>
                                                <option <?php if($property->number_bedroom=='3') echo "selected='selected'"; ?>  value="3">3</option>
                                                <option <?php if($property->number_bedroom=='4') echo "selected='selected'"; ?> value="4">4</option>
                                                <option <?php if($property->number_bedroom=='5') echo "selected='selected'"; ?> value="5">5</option>                                                    
                                                <option <?php if($property->number_bedroom=='6') echo "selected='selected'"; ?> value="6">6</option>
                                                <option <?php if($property->number_bedroom=='7') echo "selected='selected'"; ?> value="7">7</option>
                                                <option <?php if($property->number_bedroom=='7+') echo "selected='selected'"; ?> value="7+">7+</option>
                                                <option <?php if($property->number_bedroom=='N/A') echo "selected='selected'"; ?> value="N/A">N/A</option>     
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Furnished</label>
                                        <div class="col-md-12">
                                            <select required class="form-control required" name="furnishing_type">
                                                <option value="0" selected="">Choose One</option>
                                                <option <?php if($property->furnish_type=='0') echo "selected='selected'"; ?> value="No">No</option>
                                                <option <?php if($property->furnish_type=='1') echo "selected='selected'"; ?> value="Yes">Yes</option>
                                                <option <?php if($property->furnish_type=='2') echo "selected='selected'"; ?> value="Partly">Partly</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Tenure of the Property</label>
                                        <div class="col-md-12">
                                            <select required class="form-control" name="tenure_of_property">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                    </div> -->

                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label" for="example-textarea">Area in Sqft</label>
                                        <div class="col-md-12">
                                           <input required type="text" class="form-control required" name="total_plot_size" value="{{$property->square}}">
                                       </div>
                                   </div>


                                   <!-- <div class="form-group row">
                                    <label class="col-md-12 col-form-label" for="example-textarea">Build-up Area</label>
                                    <div class="col-md-12">
                                       <input required type="text" class="form-control" name="build_up_area">
                                   </div>
                               </div>  -->   


                               <!-- <div class="form-group row">
                                <label class="col-md-12 col-form-label" for="example-textarea">Layout Type</label>
                                <div class="col-md-12">
                                   <input required type="text" class="form-control" name="layout_type">
                               </div>
                           </div> -->                                        


                       </div>
                   </div>

                   <!-- <div class="row">


                       <div class="col-lg-12 mt-3">    
                        <div class="form-group row">
                            <label class="col-md-12 col-form-label">Views</label>
                            <div class="col-md-12">
                                <input type="text" class="form-control" name="view">
                            </div>
                        </div>
                    </div>

                </div> -->
            </div>
        </div>
        <!-- end row -->


        <div class="row ml-1">
            <div class="card">
                <div class="card-body">
                    <div class="col-lg-12 col-sm-12 col-md-12" >
                        <div class="row">
                            <div class="col-12">
                                <div>
                                    <h4 class="header-title text-primary mb-3"><span class="text-primary">$</span>&nbsp;Pricing</h4>

                                </div>
                            </div>
                        </div>
                        <div>
                            <h6>Price*</h6>
                        </div>
                        <div class="row" id="price-r"> 
                            <?php if($property->type=='rent') { ?>
                            <!-- block 1 -->
                            <div class="col-lg-3 col-md-3 col-sm-12">
                                <div class="p-4 border">

                                    <h4 class="text-center">YEAR</h4>
                                    <div class=" p-1">
                                        <div class="row pt-1 pl-1 pb-0 bg-light">

                                            <div class="col-6 text-center">

                                                <h6><small>year</small></h6>
                                                <span><h6>AED</h6></span>

                                            </div>
                                            <div class="col-6">


                                                <p class="text-center pt-4">AED</p>
                                                <input type="text" name="yearly_price" id="yearly_price" class="price_input">

                                            </div>

                                        </div>

                                    </div>
                                    <div class="row pt-3 pb-0 mt-0">

                                        <div class="col-lg-12">
                                           <label><input type="radio" name="price_type" <?php if($property->period=='year') echo "checked='checked'"; ?> value="year"> &nbsp; <span>Default price</span></label>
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
                                                                <span><h6>AED</h6></span>
                                                                
                                                            </div>
                                                            <div class="col-6">

                                                               
                                                                <p class="text-center pt-4">AED</p>
                                                                <input type="text" name="monthly_price" id="monthly_price" class="price_input">
                                                                
                                                            </div>
                                                            
                                                        </div>
                                                        
                                                    </div>
                                                     <div class="row pt-3 pb-0 mt-0">

                                                        <div class="col-lg-12">
                                                             <label><input type="radio" name="price_type" <?php if($property->period=='month') echo "checked='checked'"; ?> value="month"> &nbsp; <span>Default price</span></label>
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
                                                                <span><h6>AED</h6></span>
                                                                
                                                            </div>
                                                            <div class="col-6">

                                                               
                                                                <p class="text-center pt-4">AED</p>
                                                                <input type="text" name="weekly_price" id="weekly_price" class="price_input">
                                                                
                                                            </div>
                                                            
                                                        </div>
                                                        
                                                    </div>
                                                     <div class="row pt-3 pb-0 mt-0">

                                                        <div class="col-lg-12">
                                                             <label><input type="radio" name="price_type" <?php if($property->period=='week') echo "checked='checked'"; ?> value="week"> &nbsp; <span>Default price</span></label>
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
                                                                <span><h6>AED</h6></span>
                                                                
                                                            </div>
                                                            <div class="col-6">

                                                               
                                                                <p class="text-center pt-4">AED</p>
                                                                <input type="text" name="daily_price"  id="daily_price" class="price_input">
                                                                
                                                            </div>
                                                            
                                                        </div>
                                                        
                                                    </div>


                                                    <div class="row pt-3 pb-0 mt-0">

                                                        <div class="col-lg-12">
                                                             <label><input type="radio" name="price_type" <?php if($property->period=='day') echo "checked='checked'"; ?> value="day"> &nbsp; <span>Default price</span></label>
                                                        </div>
                                                                                                                   
                                                    </div>
                                                </div>

                                            </div>

                                     <?php } ?>       
               <div class="col-md-12">
                <p><i class="fa fa-info-circle"></i> Property Finder support all prices, other portals fallback on the selected default price.</p>
            </div>

            <div class="col-md-12" id="cheques-div">
               <div class="row">
                 <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-md-12 col-form-label">Cheques</label>
                        <div class="col-md-12">
                            <select class="form-control" name="cheques" readonly readonly id="cheques">
                                                                <option value="0" selected="">Choose One</option>
                                                                <option <?php if($property->Cheques=='1') echo "selected='selected'"; ?> value="1">1</option>

                                                                <option <?php if($property->Cheques=='2') echo "selected='selected'"; ?> value="2">2</option>
                                                                
                                                                <option <?php if($property->Cheques=='4') echo "selected='selected'"; ?> value="4">4</option>
                                                
                                                                

                                                                <option <?php if($property->Cheques=='6') echo "selected='selected'"; ?> value="6">6</option>

                                                            </select>
                        </div>
                    </div>
                </div> 
            </div>
        </div>

        <!-- end -->
    </div>

    <div class="row">

        <div class="col-md-12">
            <div class="row">
             <div class="col-md-6" id="price-s"  style="display:<?php if($property->type=='rent') echo "none"; else echo "block"; ?>" >
                <div class="form-group row">
                    <label class="col-md-12 col-form-label">Price (AED)</label>
                    <div class="col-md-12">
                        <input type="text" required class="form-control required" name="price" value="{{$property->price}}">
                    </div>
                </div>
            </div> 
            <div class="col-md-6">
                <div class="form-group row">
                    <label class="col-md-12 col-form-label">Service Charges (Monthly)</label>
                    <div class="col-md-12">
                        <input type="text" required class="form-control required" value="{{$property->service_charges}}" name="service_charges">
                    </div>
                </div>
            </div>
            <div class="col-md-6" id="comp-status" style="display:<?php if($property->type=='rent') echo "none"; else echo "block"; ?>" >
                <div class="form-group row">
                    <label class="col-md-12 col-form-label">Completion Status</label>
                    <div class="col-md-12">
                        <select class="form-control" name="completion_status" id="completion_status">
                            <option <?php if($property->completion_status=='completed_property') echo "selected='selected'"; ?> value="completed_property">Complete</option>
                            <option <?php if($property->completion_status=='off_plan') echo "selected='selected'"; ?> value="off_plan">Off Plan</option>
                        </select>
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



<div class="row">
    <div class="col-12 mt-3">
        <div class="card">
            <div class="card-body widget-inline">
                <h5 class="mt-0 font-14 text-primary"><span><i class="fas fa-file"></i></span>&nbsp;Description</h5>
                <div class="row">
                    <div class="col-xl-9 col-sm-12 col-md-7 col-lg-7">
                       <label class="col-md-2 col-form-label" for="example-textarea">Title*</label>
                       <div class="col-md-10">
                           <input type="text" required class="form-control required" name="title" value="{{$property->title}}">
                       </div>
                   </div>

                   <div class="col-xl-3 col-sm-12 col-md-9 col-lg-9">
                    <div class="col-md-10">
                        <label>English</label>
                        <input <?php if($property->language=='english') echo "checked='checked'"; ?> required type="radio" class="required" name="language" value="english" id="example-placeholder">
                        <label>عربی</label>
                        <input <?php if($property->language=='arabic') echo "checked='checked'"; ?> required type="radio" name="language" class="required"  value="arabic" id="example-placeholder">
                    </div>
                </div>


                <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12 ">
                   <label class="col-md-2 col-form-label" for="example-textarea">Description*</label>
                   <div class="col-md-12">
                       <input required type="text" class="form-control required" value="{{$property->description}}" name="description">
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
                <h5 class="mt-0 font-14 text-primary"><span><i class="fas fa-info-circle"></i></span>&nbsp;Select Amenities</h5>
                <div class="row">


                    <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12" >
                        <h6 class="text-center">There are no amenities for this property</h6>

                        <div class="row">
                            <div class="col-md-12">
                              <ul id="amenities_list">
                                  @foreach($property_features as $prop)

                                        <li class="amenesti_li">{{$prop->name}}</li>

                                 @endforeach
                              </ul>  
                          </div>
                          <div class="clearfix"></div>
                      </div>

                      <div class="col-md-12" style="text-align: center;">    
                        <button type="button" class="btn btn-info waves-effect waves-light" data-toggle="modal" data-target=".bs-example-modal-lg">CHOOSE AMENITIES</button>


                        <button type="button" id="add_amenity" class="col-md-4 btn btn-info"><i class="fa fa-plus"></i> Add Amenities</button>

                        <button style="display: none" type="button" id="remove_new_amenity" class="col-md-4 btn btn-danger"><i class="fa fa-trash"></i> Remove Amenities</button>

                    </div>
                    <div class="col-md-12" >
                        <div class="row" id="amenities" >


                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
</div>


<div class="row" style="display: none">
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
</div>
<!-- end row -->


<!-- end row -->
</div>













<!--                             right side -->



<div class="col-lg-4 col-md-4 col-sm-12 mt-3">
    <div class="row">
        <div class="col-12">
           <h4 class="header-title text-primary mb-3 font-weight-bold"><span><i class="text-primary fas fa-envelope-open"></i></span>&nbsp;Draft property</h4>

           <div class="formright">
            <label class="lbl1">Status</label>
            <select name="status_type" class="border-0">
                <option <?php if($property->status_type=='pending') echo "checked='checked'"; ?>  value="pending">Draft</option>
                <option <?php if($property->status_type=='approved') echo "checked='checked'"; ?>  value="approved">Publish</option>
            </select>
            <br>
            <label class="lbl1">Last update: &nbsp;<span><input type="textbox" disabled name="last_updated" class="border-0"></span>
            </label>
            <label class="lbl1">Creation date: &nbsp;<span><input type="textbox" disabled name="creation_date" class="border-0"></span>
            </label>
            <label >Created by: &nbsp;<span><input type="textbox" name="created_at" class="border-0" value="admin" ></span>
            </label>

        </div>


        <div class="border p-4 mt-5">

            <h6 class="text-uppercase">listing status</h6>
            <div class="pt-4 smallblock">
               <label><i class="fas fa-shield-alt"></i>&nbsp; <span><input type="textbox" name="listing" class="border-0" placeholder="VERFY YOUR lISTING"></span></label>
           </div>
       </div>
       <div class="border p-2 mt-5">
        <div class="row">
            <div class="col-6">
              <label class="mt-2">
                <h6 class="text-uppercase">quality score &nbsp;<i class="fas fa-info-circle"></i></h6>

            </label>
        </div>
        <div class="col-6 text-right ">
            <label class="mt-3 mr-3">
                <select class="border-0 text-right" name="quality_store">
                    <option></option>
                    <option>1</option>
                    <option>2</option>
                </select>
            </label>
        </div>

    </div>


</div>


<div class="row mt-5">

    <div class="col-12">
        <h4 class="header-title text-primary mb-3 font-weight-bold"><span><i class="text-primary fab fa-monero"></i></span>&nbsp;Management</h4>

        <div >
            <label class="lbl1">Reference: &nbsp;<span><input type="textbox" name="reference" class="border-0"></span>
            </label>
            <!-- <div class="row">

                <div class="col-6 col-lg-6 col-sm-6 col-md-6">
                    <label class="lbl2 d-inline-flex">Owner: &nbsp;

                    </label>
                </div>
                <div class="col-6 col-lg-6 col-sm-6 col-md-6">
                    <span class="text-right"> 
                        <select class="border-0 text-right" name="owner">
                            <option></option>
                            <option>1</option>
                            <option>2</option>

                        </select>
                        <i class="fas fa-plus-circle"></i>
                    </span>
                </div>

            </div> -->

        </div>
    </div>

</div>


<div class="mt-4">

    <h6 class="text-uppercase">available</h6>
    <div>
        <label><input type="radio" value="available" name="available">&nbsp;Available</label><br>
        <label><input type="radio" value="exclusivity" name="available">&nbsp;Exclusivity</label>
    </div>
    <h6 class="text-uppercase">Price on Application</h6>
    <div>
        <label><input type="radio" <?php if($property->price_on_application=='1') echo "checked='checked'"; ?> value="1" name="price_on_application">&nbsp;Yes</label><br>
        <label><input type="radio" <?php if($property->price_on_application=='0') echo "checked='checked'"; ?> value="0" name="price_on_application">&nbsp;No</label>
    </div>

</div>
</div>


</div>



</div>




<!-- 
    right side -->

</div>





</div>
<div class="tab-pane" id="media">


    <div class="card" style="height: 100%;min-height: 550px;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-10">

                </div>

                <div class="col-md-2">

                    <div style="height:0px;overflow:hidden">
                     <input type="file" id="fileInput" name="images[]" multiple />
                 </div>

                 <button type="button" class="btn btn-info float-right mr-1" onclick="chooseFile();"><i class="fa fa-camera"></i></button>

                 <button type="button" class="mr-2 btn btn-info float-right" onclick="swap();">Default</button>

                 <input type="hidden" id="swap1">
                 <input type="hidden" id="swap2">

             </div>

             <div class="container">

                <div class="row">
                    
                    
                    @php $it=0; @endphp 
                    @foreach($property->images as $img)
                        <div class="col-md-3">
                                                                            
                        <img class="default_images" src="{{asset('public/storage/'.$img)}}" width="150" height="150">   
                        <br>
                        <a style="color:red" href="{{route('admin/remove/image',['slug'=>$it,'id'=>$property->id])}}">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    @php $it++; @endphp 
                    @endforeach
                </div>

             </div>


             <div class="container">

                <div class="main-canvas">

                    <div data-image="image1" class="box m-1 box1"><img src="#" style="width:100%;height: 150px;display:none" id="image1"></div>
                    <div data-image="image2" class="box m-1 box2"><img src="#" style="width:100%;height: 150px;display:none" id="image2"></div>
                    <div data-image="image3" class="box m-1 box3"><img src="#" style="width:100%;height: 150px;display:none" id="image3"></div>
                    <div data-image="image4" class="box m-1 box4"><img src="#" style="width:100%;height: 150px;display:none" id="image4"></div>
                    <div data-image="image5" class="box m-1 box5"><img src="#" style="width:100%;height: 150px;display:none" id="image5"></div>
                    <div data-image="image6" class="box m-1 box6"><img src="#" style="width:100%;height: 150px;display:none" id="image6"></div>
                    <div data-image="image7" class="box m-1 box7"><img src="#" style="width:100%;height: 150px;display:none" id="image7"></div>
                    <div data-image="image8" class="box m-1 box8"><img src="#" style="width:100%;height: 150px;display:none" id="image8"></div>
                    <div data-image="image9" class="box m-1 box9"><img src="#" style="width:100%;height: 150px;display:none" id="image9"></div>
                    <div data-image="image10" class="box m-1 box10"><img src="#" style="width:100%;height: 150px;display:none" id="image10"></div>
                    <div data-image="image11" class="box m-1 box11"><img src="#" style="width:100%;height: 150px;display:none" id="image11"></div>
                    <div data-image="image12" class="box m-1 box12"><img src="#" style="width:100%;height: 150px;display:none" id="image12"></div>
                    <div data-image="image13" class="box m-1 box13"><img src="#" style="width:100%;height: 150px;display:none" id="image13"></div>
                    <div data-image="image14" class="box m-1 box14"><img src="#" style="width:100%;height: 150px;display:none" id="image14"></div>
                    <div data-image="image15" class="box m-1 box15"><img src="#" style="width:100%;height: 150px;display:none" id="image15"></div>

                </div>

            </div><!-- container -->
        </div>
    </div>
</div>

</div>
<style type="text/css">
    #lc_suggest_list{
        list-style: none;
        padding-left: 15px;
    }
    #lc_suggest_list li{
        cursor: pointer;
    }
    #lc_suggest_list li:hover{
        background: lightgray;
        padding: 5px; 
    }
    .lc_spinner{
        position: absolute;
        right: 11px;
        top: 42px;
        font-size: 26px;
        display: none;
    }
</style>
<div class="tab-pane" id="location">
    <div class="card">
        <div class="card-body">

            <h5>Property Address</h5>
            <div class="row">
                <div class="col-lg-12" style="position: relative;">

                </div>

            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="rowformm">
                 <!-- <div class="form-group col-md-12">
                    <label class="col-md-12 col-form-label" for="example-textarea">Property Location*</label>
                    <div class="col-md-12">
                     <input type="text" class="form-control" id="property_location" name="property_location" style="width: 310px;display: block;top: 10">

                 </div>
             </div>   -->
             <div class="form-group row" style="position: relative;">
                <label class="col-md-12 col-form-label">Select a location</label>
                <div class="col-md-12">
                    <input type="text" class="form-control" id="property_lookup" name="property_location">
                    <i class="lc_spinner fa fa-spinner fa-spin fa-3x fa-fw" id="loc-spinner"></i>
                    <div class="lc_suggest" style="position: absolute;
                    z-index: 9999999;
                    background: white;
                    border: 1px solid #ced4da;
                    border-radius: 0px;
                    max-height: 150px;
                    width: 95.6%;
                    overflow: auto;
                    display: none;
                    top: 73px;">
                    <ul id="lc_suggest_list">

                    </ul>
                </div>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-12 col-form-label">Community</label>
            <div class="col-md-12">
                <select required class="form-control custom-select required" name="community" id="community-dd">
                    <option value="{{NULL}}">Choose One</option>
                    @foreach($communities as $c)
                    <option <?php if($property->Community==$c->community) echo "selected='selected'"; ?> value="{{$c->id}}">{{$c->community}}</option>
                    @endforeach
                </select>                                            
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-12 col-form-label">Sub Community</label>
            <div class="col-md-12">
                <select required class="form-control custom-select required" name="subcommunity" id="subcommunity-dd">
                    <option value="{{NULL}}">Choose One</option>
                    @foreach($subcommunities as $c)
                    <option <?php if($property->subcommunity==$c->subcommunity) echo "selected='selected'"; ?> comm="{{$c->community}}" value="{{$c->id}}">{{$c->subcommunity}}</option>
                    @endforeach
                </select>                                            
            </div>
        </div>
        <div class="form-group row">
            <label class="col-md-12 col-form-label">Property</label>
            <div class="col-md-12">
                <select required class="form-control custom-select required" name="property_name"  id="prop-dd">
                    <option value="{{NULL}}">Choose One</option>
                    @foreach($property_locations as $c)
                    <option <?php if($property->name==$c->property) echo "selected='selected'"; ?> subc="{{$c->subcommunity}}" comm="{{$c->community}}" value="{{$c->id}}">{{$c->property}}</option>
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


         <div class="form-group row">
            <label class="col-md-12 col-form-label" for="example-textarea">Street Name</label>
            <div class="col-md-12">
               <input type="text" class="form-control" name="street_name">
           </div>
       </div>     

       <div class="form-group row">
        <label class="col-md-12 col-form-label" for="example-textarea">Street No</label>
        <div class="col-md-12">
           <input type="text" class="form-control"  name="street_no">
       </div>
   </div>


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
<div class="tab-pane" id="publishing">

    <div class="row">
        <div class="card">
            <div class="card-body">
                <div class="col-md-3">
                    <div class="col-md-12" style="text-align: center;background-color: silver;height: 100px;">
                        <img src="https://www.propertyfinder.com/images/logo/logo-en.svg" style="width: 40%;" class="mt-4">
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

                                    <input type="checkbox" name="xml_feed" value="1" checked data-plugin="switchery" data-color="#98a6ad"  data-size="small"  />
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
<div class="tab-pane" id="notes">

    <div class="card" style="width: 100%">
        <div class="card-body">
            <div class="col-xl-12 col-sm-12 col-md-12">
                <label>Notes</label>
                <input type="text" name="notes" class="form-control">
            </div>
        </div>
    </div>

</div>
<div class="tab-pane" id="documents">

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
<div class="tab-pane" id="calls"></div>
<div class="tab-pane" id="transaction"></div>                                                                                                                

</div>


</div>

<!--                             data row -->















                    

                    </div>

                </div>
            </div>
        </div>


@stop