<style type="text/css">
    .clear-amenities{
            position: absolute;
    right: 20px;
    top: 6px;
    cursor: pointer;
    }
</style>
<div class="col-12 pl-0 pb-2" style="position: relative;">
    <input type="text"  placeholder="Search Amenities" name="search-amenity" id="search-amenity" class="w-100 form-input">
    <i class="fa fa-times clear-amenities" ></i>
</div>
<div class="row" style="max-height: 300px;overflow: auto;"
id="amenities_div">
@foreach ($features as $feature)
<div class="col-md-6 amenities_check_box_div">
    <label class="checkbox-inline">
        <input class="amenities_check_box" data-name="{{$feature->name}}" name="features[]" type="checkbox" value="{{ $feature->id }}" @if (in_array($feature->id, $selectedFeatures)) checked @endif>{{ $feature->name }}
    </label>&nbsp;
</div>
@endforeach
</div>
<script type="text/javascript">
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
</script>