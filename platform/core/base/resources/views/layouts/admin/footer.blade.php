
<!-- Vendor js -->
<script src="{{asset('themes/new_theme/assets/js/vendor.min.js')}}"></script>


<script src="{{asset('themes/new_theme/assets/libs/switchery/switchery.min.js')}}"></script>

<!-- Init js-->
<script src="{{asset('themes/new_theme/assets/js/pages/form-advanced.init.js')}}"></script>


<!-- App js -->
<script src="{{asset('themes/new_theme/assets/js/app.min.js')}}"></script>
<script src="{{asset('themes/new_theme/assets/js/jquery.number.js')}}"></script>

<script src="{{asset('themes/new_theme/assets/libs/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('themes/new_theme/assets/libs/datatables/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('themes/new_theme/assets/libs/datatables/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('themes/new_theme/assets/libs/datatables/responsive.bootstrap4.min.js')}}"></script>




<!-- Datatables init -->
<script src="{{asset('themes/new_theme/assets/js/pages/datatables.init.js')}}"></script>

<script src="{{asset('themes/new_theme/assets/js/jquery-validation/jquery.validate.min.js')}}"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>


<script type="text/javascript">


  $(document).ready(function() {

    /*Zepto('.sortable').dragswap({
      dropAnimation: false,
      dropComplete: function() {
        var sortArray = $('.funcs').dragswap('toArray');
        $('#arrayResults').html('['+sortArray.join(',')+']');
        var sortJSON = $('.funcs').dragswap('toJSON');
        $('#jsonResults').html(sortJSON);
      }
    });*/
    Zepto('.sortable').dragswap({
    element: 'div', // the child element you are targeting
    overClass: 'over', // class when element goes over another element
    moveClass: 'moving', // class when element is moving
    dropClass: 'drop', // the class to add when the element is dropped
    dropAnimation: false, // do you want to detect animation end?
    exclude: '.disabled',  // excluded elements selector, here we can add array of excluded classes ['.exclude', '.exclude2']
    dropComplete: function(){
      var i = 0;
      $(".img-sf").each(function(){
        $(this).children(".radio-def").hide();
        var children = $(this).children();
        var cChild = $(children[2]).children();
        // var
        var radio = $(cChild[0]).val();
        $(cChild[0]).val(i++);
        console.log($(cChild[0]).val());
      });
    } // what to do when the drop is complete
  });


    $('#property-form select').select2();
    $("#price").on('keyup', function(){
      var val = $('#aprice').val($('#price').val());
    });

    $("#starting_price").on('keyup', function(){
      var val = $('#sprice').val($('#starting_price').val());
    });

    $("#per_sqft").on('keyup', function(){
      var val = $('#asqprice').val($('#per_sqft').val());
    });

    $("#yearly_price").on('keyup', function(){
      var val = $('#ayearly_price').val($('#yearly_price').val());
    });

    $("#monthly_price").on('keyup', function(){
      var val = $('#amonthly_price').val($('#monthly_price').val());
    });

    $("#weekly_price").on('keyup', function(){
      var val = $('#aweekly_price').val($('#weekly_price').val());
    });


    $("#atotal_plot_size").on('keyup', function(){
      var val = $('#total_plot_size').val($('#atotal_plot_size').val());
    });
    $('#example').dataTable({
      "pageLength": 4,
      "lengthChange": false,
      "bInfo" : false,

    });

    var src;  
    var box = $(".box");
    var mainCanvas = $(".main-canvas");

    /*box.draggable( {
      containment: mainCanvas,
      helper: "clone",

      start: function () {
        $(this).css({
          opacity: 0
        });

        $(".box").css("z-index", "0");
      },

      stop: function (ui) {
        $(this).css({
          opacity: 1
        }); 
        src = $(this).attr('data-image');
        $('#swap1').val($(this).attr('data-image'));
      }

    });*/

  /*  box.droppable({
      accept: box,

      drop: function (event, ui) {

        var draggable = ui.draggable;
        var droppable = $(this);
        var dragPos = draggable.position();
        var dropPos = droppable.position();

        $('#swap1').val($(draggable).attr('data-image'));
        $('#swap2').val($(this).attr('data-image'));            
        draggable.css({
          left: dropPos.left + "px",
          top: dropPos.top + "px",
          "z-index": 20
        });

        droppable.css("z-index", 10).animate({
          left: dragPos.left,
          top: dragPos.top
        });


        swap1 = $('#swap1').val(); 
        swap2 = $('#swap2').val();   
        var temp1 = $('#'+swap1).attr('src');  
        var temp2 = $('#'+swap2).attr('src');   */   

/* $('#'+swap1).attr('src',temp2);
$('#'+swap2).attr('src',temp1);*/

/*    $('#'+swap1).toggleClass('selected_media');
$('#'+swap2).toggleClass('selected_media');   */

/*    $('#swap1').val(''); 

$('#swap2').val('');  
*/
/*arr = [];
arr[0] = swap1;
arr[1] = swap2;
var form_data = new FormData();
form_data.append("data[]", arr);
var csrf_js_var = "{{ csrf_token() }}"; //I have used this way
form_data.append('_token',csrf_js_var);
$.ajax({
  url:'{{route("swap-images-property")}}',
  method:"POST",
  data:form_data,
  contentType:false,
  cache:false,
  processData:false,

  success:function(data)
  {

  }
});






}
});*/

$("#price").number(true);
$("#starting_price").number(true);
$("#per_sqft").number(true);
$(".price_input").number(true);
$("#atotal_plot_size").number(true);
jQuery.validator.setDefaults({
  debug: true,
  success: "valid"
});
$("#property-form").validate({ 
  submitHandler: function(form) {  
    console.log(form);
    // if ($(form).valid()) 
     // form.submit(); 
                           return false; // prevent normal form posting
                         }
                       });


} );

</script>



<script>
  function chooseFile() {


    $("#fileInput").click();

  }
</script>



<script type="text/javascript">

  $.ajaxSetup({
    headers:
    { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  });    

  var images = [];
  $(function() {

    var imagesPreview = function(input, placeToInsertImagePreview) {
      if (input.files) {
        var filesAmount = input.files.length;
        var files = $('#fileInput')[0].files;
        var form_data = new FormData();


        var html=``;
        var alength = $(".img-sf").length;
        for (i = 0; i < filesAmount; i++) {

          console.log("Index-No:"+i);

          var reader = new FileReader();

          // $('#image'+(i+1)).show();
          $('#image'+(i+1)).attr('src', URL.createObjectURL(input.files[i]));
          images.push(URL.createObjectURL(input.files[i]));
          html+=
          `
          <div class="col-2 img-sf card draggable" >
          <img class="card-img-top" src=`+URL.createObjectURL(input.files[i])+` alt="Card image cap"  style="height:100px;overflow:hidden;">
          <div class="card-body"  style="padding:0.5rem  !important;">
          <input  type="radio" name="default"  value="`+alength+`">
          Default
          <i  class="fa fa-trash  text-danger ml-3 deleteImg"></i>
          </div>
          </div>
          `;
          alength++;
          form_data.append("images[]", input.files[i]);
        }

        $("#tableLocation").append(html);
        //$('.draggable').draggable();
        // $("#tableLocation").sortable();
        $("#img-count").html($(".img-sf").length);

        for(var count = 0; count<files.length; count++)
        {
          var name = files[count].name;
          var extension = name.split('.').pop().toLowerCase();

          if(jQuery.inArray(extension, ['gif','png','jpg','jpeg']) == -1)
          {
            error += "Invalid " + count + " Image File"
          }
          else
          {
            form_data.append("files[]", files[count]);
          }
        }


    var csrf_js_var = "{{ csrf_token() }}" //I have used this way
    form_data.append('_token',csrf_js_var);
    form_data.append('form_key',$('#form_key').val());

    $.ajax({
      url:'{{route("upload-temp-image")}}',
      method:"POST",
      data:form_data,
      contentType:false,
      cache:false,
      processData:false,

      success:function(data)
      {

      }
    });


  }

};

$('#fileInput').on('change', function() {
  imagesPreview(this, 'div.gallery');
  Zepto('.sortable').dragswap({
    element: 'div', // the child element you are targeting
    overClass: 'over', // class when element goes over another element
    moveClass: 'moving', // class when element is moving
    dropClass: 'drop', // the class to add when the element is dropped
    dropAnimation: false, // do you want to detect animation end?
    exclude: '.disabled',  // excluded elements selector, here we can add array of excluded classes ['.exclude', '.exclude2']
    dropComplete: function(){
      var i = 0;
      $(".img-sf").each(function(){
        $(this).children(".radio-def").hide();
        var children = $(this).children();
        var cChild = $(children[2]).children();
        // var
        var radio = $(cChild[0]).val();
        $(cChild[0]).val(i++);
        console.log($(cChild[0]).val());
      });
    } // what to do when the drop is complete
  });
});
$(document).on('keyup', '#search-amenity', function(){
  if($(this).val() != null && $(this).val() != ''){
    $(".clear-amenities").show();
    var aval = $(this).val();
    $('.amenities_check_box_div').hide();
    $('.amenities_check_box').each(function(){
      console.log($(this).data('name'));
      var dname = $(this).data('name').toString().toLowerCase();
      aval = aval.toString().toLowerCase();
      console.log(dname);
      console.log(aval);

      if(dname.indexOf(aval) >= 0){
        console.log('inside');
        // $(this).show();
        $(this).closest('.amenities_check_box_div').show();
      }
    });
  }else if ($(this).val() == '' || $(this).val() == null){
    $('.amenities_check_box_div').show();
    $(".clear-amenities").hide();
  }
});
$(document).on("click", '.clear-amenities', function(){
  $(this).hide();
  $("#search-amenity").val('');
  $("#search-amenity").trigger('keyup');

});




});
$('.price_input').keyup(function function_name() {

  type = $(this).attr('id');

  price = $(this).val();
  if(type=='yearly_price'){

    monthly = price / 12;
    weekly = price / 52;
    dayly = price / 365;
    $('#monthly_price').val(Math.round(monthly));
    $('#weekly_price').val(Math.round(weekly));
    $('#daily_price').val(Math.round(dayly));

  }else if(type=='monthly_price'){

    yearly = price * 12;
    weekly = yearly / 52;
    dayly = yearly / 365;
    $('#yearly_price').val(Math.round(yearly));
    $('#weekly_price').val(Math.round(weekly));
    $('#daily_price').val(Math.round(dayly));

  }
  else if(type=='weekly_price'){

    yearly = price * 52;
    monthly = yearly / 12;
    dayly = yearly / 365;
    $('#yearly_price').val(Math.round(yearly));
    $('#monthly_price').val(Math.round(monthly));
    $('#daily_price').val(Math.round(dayly));
  }
  else if(type=='daily_price'){
   yearly = price * 365;
   monthly = yearly / 12;
   weekly = yearly / 52;
   $('#yearly_price').val(Math.round(yearly));
   $('#monthly_price').val(Math.round(monthly));
   $('#weekly_price').val(Math.round(weekly));
 }

});


$("body").on("change",".default-img",function(){


});




</script>




<script type="text/javascript">


  $('.image-media').click(function(){

/*    $(this).toggleClass('selected_media');
var id = $(this).attr('id');
val = $('#swap1').val();    

if(val==''){
$('#swap1').val(id);                    
}else{
$('#swap2').val(id);                            
}


*/});


  function swap(){

    swap1 = $('#swap1').val(); 
    swap2 = $('#swap2').val();   

    var temp1 = $('#'+swap1).attr('src');  
    var temp2 = $('#'+swap2).attr('src');      

    $('#'+swap1).attr('src',temp2);
    $('#'+swap2).attr('src',temp1);

    $('#'+swap1).toggleClass('selected_media');
    $('#'+swap2).toggleClass('selected_media');   

    $('#swap1').val(''); 

    $('#swap2').val('');  

    arr = [];
    arr[0] = swap1;
    arr[1] = swap2;
    var form_data = new FormData();
    form_data.append("data[]", arr);
var csrf_js_var = "{{ csrf_token() }}"; //I have used this way
form_data.append('_token',csrf_js_var);
$.ajax({
  url:'{{route("swap-images-property")}}',
  method:"POST",
  data:form_data,
  contentType:false,
  cache:false,
  processData:false,

  success:function(data)
  {

  }
});


}


</script>



<script>
  /*$( function() {
    $( "#draggable" ).draggable();
  } );*/
</script>

<script>
  var map;
  var clickmarker;
  function myMap() {

    //alert('Hiiiii-My-Map');

    map = new google.maps.Map(document.getElementById('googleMap'), {
      center: {
        lat: 25.276987,
        lng: 55.296249
      },
      zoom: 11
    });


    clickmarker = new google.maps.Marker({
      draggable: false
    });

    map = new google.maps.Map(document.getElementById("googleMap"),map);

    google.maps.event.addListener(map, 'click', function( event ){

      lat = event.latLng.lat();
      long = event.latLng.lng();

      var latlng = new google.maps.LatLng(lat, long);

      clickmarker.setPosition(event.latLng);
      clickmarker.setMap(map);
      clickmarker.setAnimation(google.maps.Animation.DROP);
      var lat = clickmarker.getPosition().lat();
      var lng = clickmarker.getPosition().lng();


      $('#latitude').val(lat);
      $('#longitude').val(lng);

    });
  }

  $('#latitude').keyup(function(){

/*    map = new google.maps.Map(document.getElementById("googleMap"),map);

latitude = $(this).val();
longitude = $('#longitude').val();

var latlng = new google.maps.LatLng(latitude, longitude);

var marker = new google.maps.Marker({
position: latlng,
title: 'Location',
draggable: true,
map: map
});
map.setCenter(marker.getPosition())

$('#latitude').val(latitude);
$('#longitude').val(longitude);*/

});




  function addmarker(latilongi) {
    var marker = new google.maps.Marker({
      position: latilongi,
      title: 'Location',
      draggable: true,
      map: map
    });
    map.setCenter(marker.getPosition());
  }


  function initAutocomplete() {
   // alert('init-Auto-Complete');
   const map = new google.maps.Map(document.getElementById("googleMap"), {
    center: { lat: 25.276987, lng: 55.296249 },
    zoom: 13,
  });
// Create the search box and link it to the UI element.
const input = document.getElementById("property_location");
const searchBox = new google.maps.places.SearchBox(input);
map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);
// Bias the SearchBox results towards current map's viewport.
map.addListener("bounds_changed", () => {
  searchBox.setBounds(map.getBounds());
});
let markers = [];
// Listen for the event fired when the user selects a prediction and retrieve
// more details for that place.
searchBox.addListener("places_changed", () => {
  const places = searchBox.getPlaces();

  if (places.length == 0) {
    return;
  }
// Clear out the old markers.
markers.forEach((marker) => {
  marker.setMap(null);
});
markers = [];
// For each place, get the icon, name and location.
const bounds = new google.maps.LatLngBounds();
places.forEach((place) => {
  if (!place.geometry) {
    console.log("Returned place contains no geometry");
    return;
  }
  const icon = {
    url: place.icon,
    size: new google.maps.Size(71, 71),
    origin: new google.maps.Point(0, 0),
    anchor: new google.maps.Point(17, 34),
    scaledSize: new google.maps.Size(25, 25),
  };
// Create a marker for each place.
markers.push(
  new google.maps.Marker({
    map,
    icon,
    title: place.name,
    position: place.geometry.location,
  })
  );

var xlatlng = place.geometry.location;

lat = xlatlng.lat();
long = xlatlng.lng();

$('#latitude').val(lat);
$('#longitude').val(long);

$('#property_location_text').val(($('#property_location').val()));

if (place.geometry.viewport) {
// Only geocodes have viewport.
bounds.union(place.geometry.viewport);
} else {
  bounds.extend(place.geometry.location);
}
});
map.fitBounds(bounds);
});
}
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBTxwe1s2OdU4ODG5LICaMgRiwam6dKHrs&callback=myMap&callback=initAutocomplete&libraries=places&v=weekly"></script>

<script type="text/javascript">
  $(document).on('keyup', '#property_lookup', function(){
    $(".lc_suggest").hide();
    if($(this).val().length >= 2){
      $("#loc-spinner").show();
      $.ajax(
      {
        data: 'query='+$(this).val(),
        dataType:'json',
        url: "{{ route('admin.ajax.locations') }}", 
        success: function(result)
        {
          var li = "";
          if(result.length > 0){
            for (let i = 0; i < result.length; ++i) {
             li += '<li data-id="'+result[i][2]+'" data-value="'+result[i][0]+'" data-type="'+result[i][1]+'" >'+result[i][0]+'</li>';
           }
         }
         $("#lc_suggest_list").html('');
         $("#lc_suggest_list").append(li);
         $("#lc_suggest_list").show();
         $(".lc_suggest").show();
         $("#loc-spinner").hide();
       }
     });
    }
  });
  $(document).on('click', '#lc_suggest_list li', function(){
    // alert("hello");
    $('.reset-prop').show();
    $("#community-dd, #subcommunity-dd, #property-dd").attr("disabled", true);
    var type = $(this).data('type');
    var type_id = $(this).data('id');
    $("#property_lookup").val($(this).text());

    if(type == 'community'){
    // Select this community in communit dropdown
    $("#community-dd").val(type_id);
    $('#community-dd').val($(this).text());
    $("#comm-div").show();
    $('#community-dd').select2();

    var com = $(this).text();

    var data={id:type_id,title:com,type:"community"};
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:'POST',
      dataType: 'JSON',
      url:'/admin/get/subChilds',
      data:data,
      success:function(data) {

        var html = '';
        if(data.sub_communites)
        {
          html = `<option   value="">Select</option>`;
          $.each(data.sub_communites,function(index,item){

            if(item.subcommunity!="")
            {
              html+=`<option   value="`+item.subcommunity+`">`+item.subcommunity+`</option>`;
            }

          });
          console.log(html);
          $("#subcommunity-dd").html(html);
          $("#scomm-div").show();



        }else{
          $("#scomm-div").hide();
        }
        if(data.properties)
        {
          html = `<option   value="">Select</option>`;

          $.each(data.properties,function(index,item){

            if(item.property!="")
            {
              html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
            }

          });
          $("#property-dd").html(html);
          $("#prop-div").show();




        }else{
          $("#prop-div").hide();
        }

        //showMap

        $("input[name='lat']").val(data.lat);
        $("input[name='long']").val(data.longitude);



      }
    });

  }else if(type == 'subcommunity'){
    /*$("#community-dd").val(type_id);
    $('#community-dd').val($(this).text());*/

    var com = $(this).text();

    var data={id:type_id,title:com,type:"subcommunity"};
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:'POST',
      dataType: 'JSON',
      url:'/admin/get/subChilds',
      data:data,
      success:function(data) {
        var html = '';
        if(data.comm_name){
          $("#community-dd").val(data.comm_name);
          $("#comm-div").show();
          $('#community-dd').select2();
        }
        if(data.sub_communites)
        {
          html = `<option   value="">Select</option>`;
          $.each(data.sub_communites,function(index,item){

            if(item.subcommunity!="")
            {
              html+=`<option   value="`+item.subcommunity+`">`+item.subcommunity+`</option>`;
            }

          });
          $("#subcommunity-dd").html(html);
          $("#scomm-div").show();
          $("#subcommunity-dd").val(com);
          $('#subcommunity-dd').select2();
        }else{
          $("#scomm-div").hide();
          //
        }
        if(data.properties)
        {
          html = `<option   value="">Select</option>`;

          /*$.each(data.properties,function(index,item){

            if(item.property!="")
            {
              html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
            }

          });
          $("#property-dd").html(html);
          $("#prop-div").show();*/

          var  isRequired=false;
          $.each(data.properties,function(index,item){

            if(item.property!="")
            {
              isRequired=true;
              html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
            }

          });

          

          //alert(isRequired);

          if(!isRequired)
          {
          //remove-false
          $("#property-dd").removeAttr('required');
          $("#property-dd").removeClass('required');

          //show-location-on-map
          console.log('calling');
         // alert('lating-loting');
         var lat=data.lat;
         var long=data.longitude;


         showLocationOnMap(lat,long);



       }else{
        //$("#property-dd").attr('required','required');
        $("#property-dd").addClass('required');



        $("input[name='lat']").val(data.lat);
        $("input[name='long']").val(data.longitude);

        
      }

    }else{
      $("#property-div").hide();
          // $("#property-dd"). 
        }


        $("input[name='lat']").val(data.lat);
        $("input[name='long']").val(data.longitude);
      }
    });

  }
  else if(type == 'property'){
    var com = $(this).text();

    var data={id:type_id,title:com,type:"property"};
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:'POST',
      dataType: 'JSON',
      url:'/admin/get/subChilds',
      data:data,
      success:function(data) {
        var html = '';
        if(data.comm_name){
          $("#community-dd").val(data.comm_name);
          $("#comm-div").show();
          $('#community-dd').select2();
        }
        if(data.sub_communites)
        {
          html = `<option   value="">Select</option>`;
          $.each(data.sub_communites,function(index,item){

            if(item.subcommunity!="")
            {
              html+=`<option   value="`+item.subcommunity+`">`+item.subcommunity+`</option>`;
            }

          });
          $("#subcommunity-dd").html(html);
          $("#scomm-div").show();
          $("#subcommunity-dd").val(data.sub_community_name);
          $('#subcommunity-dd').select2();
        }else{
          $("#scomm-div").hide();
        }
        if(data.properties)
        {
          html = `<option   value="">Select</option>`;

          $.each(data.properties,function(index,item){

            if(item.property!="")
            {
              html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
            }

          });
          $("#property-dd").html(html);
          $("#prop-div").show();
          $("#property-dd").val(com); 
          $("#property-dd option:contains(" + com + ")").attr('selected', 'selected');
          var lat=data.lat;
          var long=data.longitude;

          

          $("input[name='long']").val(data.longitude);
          showLocationOnMap(lat,long);
          // console.log(com+"asd");
          $('#property-dd').select2();

        }else{
          $("#prop-div").hide();
        }
      }
    });

    var prop_name = $(this).text();

    if(prop_name.length > 0){
      // Load Property on Map with Property Name
      var request = {
        query: prop_name,
        fields: ['name', 'geometry'],
      };
      var map;
      var service;
      var infowindow;
      map = new google.maps.Map(document.getElementById('googleMap'), {
        center: {
          lat: 25.276987,
          lng: 55.296249
        },
        zoom: 11
      });

      var service = new google.maps.places.PlacesService(map);


      service.findPlaceFromQuery(request, function(results, status) {
        if (status === google.maps.places.PlacesServiceStatus.OK) {
          console.log(results);
          /*for (var i = 0; i < results.length; i++) {
            createMarker(results[i]);
          }*/
          map.setCenter(results[0].geometry.location);
        }
      });

    }else{
      // Blank out Map
    }


  }
  $("#lc_suggest_list").hide();
  $("#community-dd, #subcommunity-dd, #property-dd").removeAttr("disabled");
});

$(document).on('change', '#community-dd', function(){




  var com = $("#community-dd option:selected").text();
  var id = $("#community-dd option:selected").val();

  $("#property_lookup").val(com);
  $("#community-dd, #subcommunity-dd, #property-dd").attr("disabled", true);
  var data={id:id,title:com,type:"community"};
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:'POST',
    dataType: 'JSON',
    url:'/admin/get/subChilds',
    data:data,
    success:function(data) {
      var html = '';


      if(data.sub_communites)
      {
        html = `<option   value="">Select</option>`;
        $.each(data.sub_communites,function(index,item){

          if(item.subcommunity!="")
          {
            html+=`<option   value="`+item.subcommunity+`">`+item.subcommunity+`</option>`;
          }

        });

        console.log(html);

            //check-for-required-
            if(data.sub_communites.length==0)
            {
          //remove-false
          $("#subcommunity-dd").removeAttr('required');

        }else{
          // $("#subcommunity-dd").attr('required','required');
        }

        $("#subcommunity-dd").html(html);
        $("#scomm-div").show();

      }else{
        $("#scomm-div").hide();
        $("#property-dd").prop("required", false);
        $("#subcommunity-dd").prop("required", false);
       
      }
      if(data.properties)
      {
        html = `<option   value="">Select</option>`;

           //check-for-required-
           var isRequired=false;

           $.each(data.properties,function(index,item){

            if(item.property!="")
            {
              isRequired=true;
              html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
            }

          });
           if(!isRequired)
           {
          //remove-false
          $("#property-dd").removeAttr('required');
          $("#property-div").hide();

        }else{
          //$("#property-dd").attr('required','required');

          //latlong

          $("input[name='lat']").val(data.lat);
          $("input[name='long']").val(data.longitude);
        }
        $("#property-dd").html(html);
        $("#prop-div").show();

      }else{
        $("#property-div").hide();
        //$("#property-dd").attr("required", 'required');
        //$("#subcommunity-dd").attr("required", 'required');
      }
    }
  });

    /*$("#subcommunity-dd option").hide();
    $("#subcommunity-dd option[comm='"+com+"']").show();

    if($("#prop-dd option[comm='"+com+"']").length > 0)
    {
      $("#prop-dd").show();
      $("#prop-dd").prop('required', true);
      $("#prop-dd option").hide();
      $("#prop-dd option[comm='"+com+"']").show();
    }else{
      $("#prop-dd").prop('required', false);
      $("#prop-dd").hide();
    }
    console.log($("#prop-dd option[comm='"+com+"']").length);

    $("#subcommunity-dd").val('');
    $("#prop-dd").val('');*/

    $("#community-dd, #subcommunity-dd, #property-dd").removeAttr("disabled");
  });


$(document).on('change', '#subcommunity-dd', function(){

  var com = $("#subcommunity-dd option:selected").text();
  var id = $("#subcommunity-dd  option:selected").val();

  $("#property_lookup").val(com);
  $("#community-dd, #subcommunity-dd, #property-dd").attr("disabled", true);

  console.log('subcommunity-change');


  var data={id:id,title:com,type:"subcommunity"};
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:'POST',
    dataType: 'JSON',
    url:'/admin/get/subChilds',
    data:data,
    success:function(data) {
      var html = '';
      if(data.comm_name){
        $("#community-dd").val(data.comm_name);
        $("#comm-div").show();
        $('#community-dd').select2();
      }
        /*if(data.sub_communites)
        {
          html = `<option   value="">Select</option>`;
          $.each(data.sub_communites,function(index,item){

            if(item.subcommunity!="")
            {
              html+=`<option   value="`+item.subcommunity+`">`+item.subcommunity+`</option>`;
            }

          });
          $("#subcommunity-dd").html(html);
          $("#scomm-div").show();
          $("#subcommunity-dd").val($(this).val());
        }else{
          $("#scomm-div").hide();
        }*/
        if(data.properties)
        {
          html = `<option   value="">Select</option>`;

          var  isRequired=false;
          $.each(data.properties,function(index,item){

            if(item.property!="")
            {
              isRequired=true;
              html+=`<option   value="`+item.id+`">`+item.property+`</option>`;
            }

          });

          

          //alert(isRequired);

          if(!isRequired)
          {
          //remove-false
          // $("#property-dd").removeAttr('required');
          // $("#property-dd").removeClass('required');

          //show-location-on-map
          console.log('calling');
         // alert('lating-loting');
         var lat=data.lat;
         var long=data.longitude;
         showLocationOnMap(lat,long);



       }else{
        //$("#property-dd").attr('required','required');
        // $("#property-dd").addClass('required');




        $("input[name='lat']").val(data.lat);
        $("input[name='long']").val(data.longitude);
      }

      $("#property-dd").html(html);
      $("#prop-div").show();

    }else{
      $("#prop-div").hide();
    }
  }
});

  $("#community-dd, #subcommunity-dd, #property-dd").removeAttr("disabled");
});


function  showLocationOnMap(lat,long)
{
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
  map.setZoom(18);
  // alert("yes");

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
}


$(document).on('change', '#property-dd', function(){
  var prop_name = $("#property-dd option:selected").text();

  var id = $("#property-dd option:selected").val();

  console.log(id);


    var com = prop_name;//$(this).text();
    $("#property_lookup").val(com);
    $("#community-dd, #subcommunity-dd, #property-dd").attr("disabled", true);

    var data={id:id,title:com,type:"property"};
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:'POST',
      dataType: 'JSON',
      url:'/admin/get/subChilds',
      data:data,
      success:function(data) {
        var html = '';
        if(data.comm_name){
          $("#community-dd").val(data.comm_name);
          $("#comm-div").show();
          $('#community-dd').select2();
        }
        if(data.sub_communites)
        {
          html = `<option value="">Select</option>`;

          var isRequired=false;
          $.each(data.sub_communites,function(index,item){

            if(item.subcommunity!="")
            {

              isRequired=true;

              html+=`<option   value="`+item.subcommunity+`">`+item.subcommunity+`</option>`;
            }

          });

          if(!isRequired)
          {
          //remove-false
          $("#subcommunity-dd").removeAttr('required');
          $("#subcommunity-dd").removeClass('required');

        }else{
          // $("#subcommunity-dd").attr('required','required');
          // $("#subcommunity-dd").addClass('required');
        }




        $("#subcommunity-dd").html(html);
        $("#scomm-div").show();
        $("#subcommunity-dd").val(data.sub_community_name);
        $('#subcommunity-dd').select2();
      }else{
        $("#scomm-div").hide();
      }


      $("#lat").val(data.lat);
      $("#long").val(data.longitude);
        /*if(data.properties)
        {
          html = `<option   value="">Select</option>`;

          $.each(data.properties,function(index,item){

            if(item.property!="")
            {
              html+=`<option   value="`+item.property+`">`+item.property+`</option>`;
            }

          });
          $("#property-dd").html(html);
          $("#prop-div").show();
          $("#property-dd").val(com);
        }else{
          $("#prop-div").hide();
        }*/

        //show-location-on-map
        console.log('calling');
        var lat=data.lat;
        var long=data.longitude;
        showLocationOnMap(lat,long);



      }
    });
    
    $("#community-dd, #subcommunity-dd, #property-dd").removeAttr("disabled");
    /*if(prop_name.length > 0){
      // Load Property on Map with Property Name
      var request = {
        query: prop_name,
        fields: ['name', 'geometry'],
      };
      var map;
      var service;
      var infowindow;
      map = new google.maps.Map(document.getElementById('googleMap'), {
        center: {
          lat: 25.276987,
          lng: 55.296249
        },
        zoom: 11
      });

      var service = new google.maps.places.PlacesService(map);


      service.findPlaceFromQuery(request, function(results, status) {
        if (status === google.maps.places.PlacesServiceStatus.OK) {
          console.log(results);*/
          /*for (var i = 0; i < results.length; i++) {
            createMarker(results[i]);
          }*/
          /*map.setCenter(results[0].geometry.location);
        }
      });

    }else{
      // Blank out Map
    }*/
  });

$(document).on('change', '#p_type', function(){

});

</script>


<script type="text/javascript">

  $('#rent_check').click(function(){
    if($(this).prop('checked') == true){

      $("#cheques").prop('required', true);
      $("#cheques-div").show();

      $('#price-r').show();
      $('#price-s').hide();
      $("#completion_status").prop('required', false);
      $("#comp-status").hide();
      $("input[name=price]").prop('required', false);
    }


  });


  $('#sale_check').click(function(){


    $("#cheques").prop('required', false);
    $("#cheques-div").hide();
    $('#price-r').hide();
    $('#price-s').show();

    $("#completion_status").prop('required', true);
    $("#comp-status").show();
    $("input[name=price]").prop('required', true);


  });


  $('#add_amenity').click(function(){


    x ='<div class="col-md-6 new_amenities">'+
    '<input type="text" name="new_amenities[]" class="form-control mt-1">'+
    '</div>';
    $('#amenities').append(x);
    $('#remove_new_amenity').show();

  });


  $('#remove_new_amenity').click(function(){


    $('.new_amenities').last().remove();


  });

  $('.amenities_check_box').click(function(){

    var all = [];
    var i = 0;
    $('.amenities_check_box').each(function(){


      if($(this).prop('checked') == true){

        var x = '<li class="amenesti_li m-1">'+$(this).attr('data-name')+'</li>';
        if(i==0){
          $('#amenities_list').html(x);
        }else{
          $('#amenities_list').append(x);
        }        
        all.push($(this).attr('data-name'));
        i++;
      }


    });

  });


</script>

<script type="text/javascript">

</script>
<?php 
if(!empty($property)){
 if(isset($property)){ ?>
   <script type="text/javascript">
    var price_type = '{{$property->period}}';
    var price = '{{$property->price}}';
    
    if(price_type=='year'){

      monthly = price / 12;
      weekly = price / 52;
      dayly = price / 365;

      $('#yearly_price').val(price);
      $('#monthly_price').val(Math.round(monthly));
      $('#weekly_price').val(Math.round(weekly));
      $('#daily_price').val(Math.round(dayly));

    }else if(price_type=='month'){

      yearly = price * 12;
      weekly = yearly / 52;
      dayly = yearly / 365;

      $('#monthly_price').val(price);      
      $('#yearly_price').val(Math.round(yearly));
      $('#weekly_price').val(Math.round(weekly));
      $('#daily_price').val(Math.round(dayly));
    }
    else if(price_type=='week'){

      yearly = price * 52;
      monthly = yearly / 12;
      dayly = yearly / 365;
      $('#weekly_price').val(price);      
      $('#yearly_price').val(Math.round(yearly));
      $('#monthly_price').val(Math.round(monthly));
      $('#daily_price').val(Math.round(dayly));
    }
    else if(price_type=='day'){
     yearly = price * 365;
     monthly = yearly / 12;
     weekly = yearly / 52;
     $('#daily_price').val(price);      
     $('#yearly_price').val(Math.round(yearly));
     $('#monthly_price').val(Math.round(monthly));
     $('#weekly_price').val(Math.round(weekly));
   }

 </script>          
<?php }} ?>

<script type="text/javascript">
  $(document).ready(function(){
    if($("#aprice").val() > 0){
      //$("#sale_check").trigger('click');
    }
  });

  $("#publish-property").on("click", function(){
    $("#status_type").val('approved');
    // alert( "Valid: " + $("#property-form")  .valid() );
    if($('#property-form').valid())
      $("#property-form")[0].submit();

  });
  $("#draft-property").on("click", function(){
    $("#status_type").val('pending');
    if($('#property-form').valid())
      $("#property-form")[0].submit();
    // if($(this).valid())
      // $("#property-form")[0].submit();
    });
    /*$('#property-form').submit(function (event) {
      event.preventDefault();
        if($(this).valid()) {
            $("#property-form")[0].submit();
        }
      });*/
    </script>


    <script type="text/javascript">

      function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
      }


      $('.default_images').click(function(){


        $(this).toggleClass('selected_media');


      });


      $('input[name=living_type]').click(function(){

        val = $(this).val();  

        if($('input[name=property_type]').prop("checked") == true){

          ptype = $('input[name=property_type]:checked').val();

        }else{
          ptype = '{{NULL}}';
        }


        $.ajax({
          type:'POST',
          url:'{{route("get-property-features")}}',
          data:{_token: "{{ csrf_token() }}",type:val,property_type:ptype
        },
        success: function( msg ) {
          y = '';  
          for(i=0;i<msg.length;i++){
            var checked = '';
            var f = amenities_list.includes(msg[i].id.toString());
            if(f){
              checked = 'checked';
            }
            y = y + '<div class="col-md-6 amenities_check_box_div">'+
            '<label>'+
            '<input ' + checked + ' type="checkbox" class="amenities_check_box" name="amenities[]" value="'+msg[i].id+'" data-name="'+msg[i].name+'"> '+msg[i].name+'</label>'+
            '</div>';
          }

          $('#amenities_div').html(y);
        }
      });


        $.ajax({
          type:'POST',
          url:'{{route("get-property-type")}}',
          data:{_token: "{{ csrf_token() }}",type:val,property_type:ptype
        },
        success: function( msg ) {
          x = '<option value="{{NULL}}">Choose One</option>';  
          for(i=0;i<msg.length;i++){
           x = x + '<option value="'+msg[i].id+'">'+msg[i].name+'</option>';
         }

         $('#p_type').html(x);
         $("#p_type").val($('#ap_type').val());
       }
     });


      });



      $('input[name=property_type]').click(function(){


        val = $(this).val();

        living_type = $('input[name="living_type"]:checked').val();  

        $.ajax({
          type:'POST',
          url:'{{route("get-property-type")}}',
          data:{_token: "{{ csrf_token() }}",type:living_type,property_type:val
        },
        success: function( msg ) {
          x = '<option value="{{NULL}}">Choose One</option>';  
          for(i=0;i<msg.length;i++){
           x = x + '<option value="'+msg[i].id+'">'+msg[i].name+'</option>';
         }

         $('#p_type').html(x);
         $("#p_type").val($('#ap_type').val());
       }
     });


        $.ajax({
          type:'POST',
          url:'{{route("get-property-features")}}',
          data:{_token: "{{ csrf_token() }}",type:living_type,property_type:val
        },
        success: function( msg ) {
          y = '';  
          console.log(amenities_list);
          for(i=0;i<msg.length;i++){
            var checked = '';
            var f = amenities_list.includes(msg[i].id.toString());
            if(f){
              checked = 'checked';
            }
            y = y + '<div class="col-md-6 amenities_check_box_div">'+
            '<label>'+
            '<input type="checkbox" ' + checked + ' class="amenities_check_box" name="amenities[]" value="'+msg[i].id+'" data-name="'+msg[i].name+'"> '+msg[i].name+'</label>'+
            '</div>';
          }

          $('#amenities_div').html(y);
        }
      });





      });


      $('#p_type').change(function () {

        val = $(this).val();
        text = $(this).find("option:selected").text();
        if(text=='Full Floor' || text=='Half Floor' || text=='Whole Building' || text=='Land' || text=='Bulk Sale Unit' || text=='Office Space' || text=='Retail' || text=='Warehouse' || text=='Shop' /*|| text=='Villa'*/ || text=='Show Room' || text=='Labor Camp' || text=='Staff Accommodation' || text=='Business Centre' || text=='Co-working space' || text=='Farm'){
          $('#no_of_bedrooms').attr('disabled','disabled');
        }else{
         $('#no_of_bedrooms').removeAttr('disabled');
       }
       // $("#property-dd").prop("required", true);
       // $("#subcommunity-dd").prop("required", true);
       if(text=='Land'){
        $('#no_of_bathrooms').attr('disabled','disabled');
        $("#property-dd").prop("required", false);
        $("#subcommunity-dd").prop("required", false);
        console.log('falsed');
      }else{
       $('#no_of_bathrooms').removeAttr('disabled');
     }

   });

      $('.image-box').click(function() {

        $('.image-box').removeClass('selected_media');
        $(this).toggleClass('selected_media');
        value = $(this).attr('data-image');
        val = $('#default_image').val();
        if(val==value){
          $('#default_image_btn').removeClass('btn-info');
          $('#default_image_btn').addClass('btn btn-success');
          $('#default_image_btn').html('Default');
        }else{
          $('#default_image_btn').removeClass('btn-success');
          $('#default_image_btn').addClass('btn btn-info');    
          $('#default_image_btn').html('Set As Default');
        }


      });


      $('#default_image_btn').click(function(){

        $('.image-box').each(function(){

          if($(this).hasClass('selected_media')){
            value = $(this).attr('data-image');
            $('#default_image').val(value);
          }
        })
        $('#default_image_btn').removeClass('btn-info');
        $('#default_image_btn').addClass('btn btn-success');
        $('#default_image_btn').html('Default');


      });


      $('#list_category').change(function(){


        val = $(this).val();
        $.ajax({
          type:'POST',
          url:'{{route("get-property-type-list")}}',
          data:{_token: "{{ csrf_token() }}",type:val
        },
        success: function( msg ) {
          x = '<option></option>';  
          for(i=0;i<msg.length;i++){
           x = x + '<option value="'+msg[i].id+'">'+msg[i].name+'</option>';
         }

         $('#list_type').html(x);
       }
     });

      });

/*$('.filter-input').keyup(function(){


    val = $(this).val();
    type = $(this).attr('data-type');
    var url = '{{url("get-property-list-search")}}?'+type+'='+val;
    $('.filter-input').each(function(){

        dtype = $(this).attr('data-type');
        dval = $(this).val();

        if(dtype!=type){
           var param = '&'dtype+'='+dval; 
           url = url + param;
        }

    });

    window.location.href = url;

  });*/

  $('.showhover').hover(function(){


    id=$(this).attr('data-div');
    tr=$(this).attr('data-tr'); 
    $('#'+tr).css('height','375px');
    $('#'+id).show();


  });



  $('.showhover').mouseleave(function(){


    id=$(this).attr('data-div');
    $('#'+id).hide();
    tr=$(this).attr('data-tr'); 
    $('#'+tr).css('height','130px');

  });

  $(document).on('click', '.delete-property', function(){
    var url  = $(this).attr("data-href");
    // alert(url);
    location.href = url;
  });


  $(document).on('click', '.unpublish-property', function(){

    $('.table-responsive').addClass('loaderdiv');
    $('.loader').show();
    url = $(this).attr('data-url');

    $.ajax({
      type:'GET',
      url:url,
      data:{_token: "{{ csrf_token() }}"
    },
    success: function( msg ) {
      var url = '{{url("get-property-list-search")}}?';
      $('.filter-input').each(function(){

        dtype = $(this).attr('data-type');
        dval = $(this).val();

                        // if(dtype!=type){
                         var param = '&'+dtype+'='+dval; 
                         url = url + param;
                       // }

                     });
      // var url_r = '{{url("get-property-list-search")}}';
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

    }
  });


  });
  $(document).on('click', '.reset-prop', function(){
    $('#prop-div').hide();
    $("#property-dd").val('');
    $('#scomm-div').hide();
    $("#subcommunity-dd").val('');
    $('#comm-div').hide();
    $("#community-dd").val('');
    $("#property-dd").select2();
    $("#subcommunity-dd").select2();
    $("#community-dd").select2();
    $("#property_lookup").val('');
    $(this).hide();

  });
  $(document).on('click', '.reject-property', function(){

    $('.table-responsive').addClass('loaderdiv');
    $('.loader').show();
    url = $(this).attr('data-url');

    $.ajax({
      type:'GET',
      url:url,
      data:{_token: "{{ csrf_token() }}"
    },
    success: function( msg ) {
      var url = '{{url("get-property-list-search")}}?';
      $('.filter-input').each(function(){

        dtype = $(this).attr('data-type');
        dval = $(this).val();

                        // if(dtype!=type){
                         var param = '&'+dtype+'='+dval; 
                         url = url + param;
                       // }

                     });
      // var url_r = '{{url("get-property-list-search")}}';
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

    }
  });


  });


  $("body").delegate(".unpublish-property-html", "click", function (){
    $('.table-responsive').addClass('loaderdiv');
    $('.loader').show();
    url = $(this).attr('data-url');

    $.ajax({
      type:'GET',
      url:url,
      data:{_token: "{{ csrf_token() }}"
    },
    success: function( msg ) {



      var url_r = '{{url("get-property-list-search")}}';
      $.ajax({
        type:'GET',
        url:url_r,
        data:{_token: "{{ csrf_token() }}"
      },
      success: function( msg ) {
        $('#tbody').html(msg);
        $('.table-responsive').removeClass('loaderdiv');   
        $('.loader').hide();                                     
      }
    });



    }
  });


  });



  $('#community-dd').change(function(){


    val = $(this).val();
    $.ajax({
      type:'POST',
      url:"{{route('get_sub_communities')}}",
      data:{_token: "{{ csrf_token() }}",value:val
    },
    success: function( msg ) {

      x = '<option>Choose One</option>';  
      for(i=0;i<msg.length;i++){
       x = x + '<option value="'+msg[i].id+'">'+msg[i].subcommunity+'</option>';
     }

     $('#subcommunity-ddnew').html(x);    

   }
 });



  });


  $('#subcommunity-ddnew').change(function(){

    //alert('hiii');


    val = $(this).val();
    $.ajax({
      type:'POST',
      url:"{{route('get_sub_properties')}}",
      data:{_token: "{{ csrf_token() }}",value:val
    },
    success: function( msg ) {

      x = '<option>Choose One</option>';  
      for(i=0;i<msg.length;i++){
       x = x + '<option value="'+msg[i].id+'">'+msg[i].property+'</option>';
     }

     $('#prop-ddnew').html(x);    

   }
 });



  });
</script>
</body> 
</html>
