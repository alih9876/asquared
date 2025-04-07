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
            <form id="property-import-form" method="post" action="{{route('admin-import-properties')}}"
            enctype="multipart/form-data">
            {{csrf_field()}}
            <!--                             data row -->
            <div class="row">


                <div class="col-lg-12">
                    <div class="tab-pane active" id="property_details">

                     <div class="row">
                        <div class="col-12 mt-3">
                            <div class="card">
                                <div class="card-body">
                                    <!-- start  -->
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="header-title text-primary mb-3"><span><i
                                                class="fab fa-accusoft"></i></span>&nbsp;Import Properties
                                            </h4>

                                        </div>
                                    </div>
                                    <!-- end row -->
                                    <div class="row">
                                        <div class="col-12">
                                            <!-- <div class="col-lg-12">
                                                <div class="form-group row">
                                                    <label class="col-md-12 col-form-label">Properties to Import
                                                        <span style="color: red"> * </span></label>
                                                        <div class="col-md-12">
                                                            <select name="property_type">
                                                                <option value="completed_property">Ready</option>
                                                                <option value="off_plan">Offplan</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <div class="col-lg-12">
                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label">Excel File (.xlsx format only) <!-- <span
                                                            style="color: red"> * </span> --></label>
                                                           <div class="col-md-4">
                                                                    <input accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" type="file" id="ex_file" name="ex_file" style="display: none;">
                                                                    <button type="button" class="btn btn-primary" id="sel_file">Select File</button>
                                                                </div>
                                                                 <div class="col-md-4">
                                                                <input disabled type="text" id="filename" value="" style="display:none;" 
                                                                class="form-control"></div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group row">
                                                        <label class="col-md-12 col-form-label">Publish Status<!-- <span
                                                            style="color: red"> * </span> --></label>
                                                             <div class="col-md-12">
                                                            <select disabled name="Publish Status">
                                                                <option value="published">Published</option>
                                                                <option value="pending" selected>Draft</option>
                                                            </select>
                                                        </div>

                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <button class="btn btn-success" type="submit">Import</button>
                                                    </div>
                       
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>


    </div>

</div>


</div>

<!--                             data row -->
</div>



</form>

</div>
<!-- end container-fluid -->





<!-- Footer Start -->
<footer class="footer"  style="border-top:none !important;">

                    </footer>
                    <!-- end Footer -->

                </div>
                <!-- end content -->

            </div>
            <!-- END content-page -->

            @stop


            @section('jsOutside')


            
            <script type="text/javascript">
                function checkform() {

                    var numFiles = $('#ex_file').get(0).files.length;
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


        $("body").on("click","#sel_file",function(e){
            e.preventDefault();
            $("#ex_file").trigger("click");
        });
        $("body").on("change", "#ex_file", function(){
            $("#filename").hide();
            if($("#ex_file").get(0).files.length == 1){
                $("#filename").val($("#ex_file").get(0).files[0].name);
                $("#filename").show();
            }

            else
                 $("#filename").val("");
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
</script>
@endsection
