<style type="text/css">
.custom-icon-input-location {
    position: relative;
    overflow: hidden;
}
.custom-icon-input-location input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-icon-preview-location {
    width: 40px;
    height: 40px;
    border: 1px solid #ccc;
    display: inline-block;
    vertical-align: middle;
    margin-right: 10px;
    object-fit: cover;
}
</style>

<div class="location-bullets-wrapper">
    @php
        $bullets = old('location_section_bullets', isset($object) ? json_decode($object->location_section_bullets,true) : null);
    @endphp
    <div id="location-bullets-container">
    
         
        @if(is_array($bullets['title'] ?? null) && count($bullets['title']) > 0)
      
            @foreach($bullets['title'] as $index => $title)
                <div class="form-row location-row" id="location-row-{{ $index+1 }}">
                  
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="location_section_bullets[title][]" placeholder="Title" value="{{ $title }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="location_section_bullets[subtitle][]" placeholder="Sub-Title" value="{{ $bullets['subtitle'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-location" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-location" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row location-row" id="location-row-1">
                
                <div class="col-md-4">
                    <input type="text" class="form-control" name="location_section_bullets[title][]" placeholder="Title">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="location_section_bullets[subtitle][]" placeholder="Sub-Title">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-location" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
  

    $(document).ready(function() {
        $(document).on('click', '.add-location', function() {
            var rows = $('.location-row').length;
            var next = rows + 1;
            var html = '<div class="form-row location-row" id="location-row-' + next + '">';
        
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="location_section_bullets[title][]" placeholder="Title">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="location_section_bullets[subtitle][]" placeholder="Sub-Title">';
            html += '</div>';
            html += '<div class="col-md-2 text-right">';
            html += '<button type="button" class="btn btn-sm btn-danger remove-location" data-row="' + next + '">-</button>';
            html += '</div>';
            html += '</div>';
            $('#location-bullets-container').append(html);
        });

        $(document).on('click', '.remove-location', function() {
            var row = $(this).data('row');
            $('#location-row-' + row).remove();
        });
    });
</script>
