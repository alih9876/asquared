<style type="text/css">
.custom-amenity-icon-input {
    position: relative;
    overflow: hidden;
}
.custom-amenity-icon-input input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-amenity-icon-preview {
    width: 30px;
    height: 30px;
    border: 1px solid #ccc;
    display: inline-block;
    vertical-align: middle;
    margin-right: 10px;
    object-fit: cover;
}
</style>

<div class="amenities-wrapper">
    @php
        $amenities = old('amenities', isset($object) ? json_decode($object->amenities,true) : []);
        $available_amenities = \Botble\RealEstate\Models\Feature::all();
    @endphp
    <div id="amenities-container">
        @if(is_array($amenities['amenity_id'] ?? null) && count($amenities['amenity_id']) > 0)
            @foreach($amenities['amenity_id'] as $index => $amenity_id)
                <div class="form-row amenity-row" id="amenity-row-{{ $index+1 }}">
                    <div class="col-md-2 custom-amenity-icon-input">
                        <img src="{{ asset('amenities_icons/' . ($amenities['icon'][$index] ?? 'placeholder-icon.jpg')) }}" class="custom-amenity-icon-preview" id="amenity-icon-preview-{{ $index+1 }}">
                        <input type="file" name="amenities[icon][]" onchange="previewAmenityIcon(this, {{ $index+1 }})">
                    </div>
                    <div class="col-md-4 custom-amenity-dropdown">
                        <select class="form-control" name="amenities[amenity_id][]">
                            <option value="">Select Amenity</option>
                            @foreach($available_amenities as $amenity)
                                <option value="{{ $amenity->id }}" {{ $amenity->id == $amenity_id ? 'selected' : '' }}>{{ $amenity->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="amenities[subtitle][]" placeholder="Sub-Title" value="{{ $amenities['subtitle'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-amenity" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-amenity" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row amenity-row" id="amenity-row-1">
                <div class="col-md-2 custom-amenity-icon-input">
                    <img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-amenity-icon-preview" id="amenity-icon-preview-1">
                    <input type="file" name="amenities[icon][]" onchange="previewAmenityIcon(this, 1)">
                </div>
                <div class="col-md-4 custom-amenity-dropdown">
                    <select class="form-control" name="amenities[amenity_id][]">
                        <option value="">Select Amenity</option>
                        @foreach($available_amenities as $amenity)
                            <option value="{{ $amenity->id }}">{{ $amenity->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="amenities[subtitle][]" placeholder="Sub-Title">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-amenity" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>

@once
<script>
    function previewAmenityIcon(input, index) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('amenity-icon-preview-' + index).src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }

    $(document).off('click', '.add-amenity').on('click', '.add-amenity', function(e) {
        e.preventDefault();
        var rows = $('.amenity-row').length;
        var next = rows + 1;
        var options = `@foreach($available_amenities as $amenity)<option value=\"{{ $amenity->id }}\">{{ $amenity->name }}</option>@endforeach`;
        var html = '<div class="form-row amenity-row" id="amenity-row-' + next + '">';
        html += '<div class="col-md-2 custom-amenity-icon-input">';
        html += '<img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-amenity-icon-preview" id="amenity-icon-preview-' + next + '">';
        html += '<input type="file" name="amenities[icon][]" onchange="previewAmenityIcon(this,' + next + ')">';
        html += '</div>';
        html += '<div class="col-md-4 custom-amenity-dropdown">';
        html += '<select class="form-control" name="amenities[amenity_id][]">';
        html += '<option value="">Select Amenity</option>' + options;
        html += '</select>';
        html += '</div>';
        html += '<div class="col-md-4">';
        html += '<input type="text" class="form-control" name="amenities[subtitle][]" placeholder="Sub-Title">';
        html += '</div>';
        html += '<div class="col-md-2 text-right">';
        html += '<button type="button" class="btn btn-sm btn-danger remove-amenity" data-row="' + next + '">-</button>';
        html += '</div>';
        html += '</div>';
        $('#amenities-container').append(html);
    });

    $(document).off('click', '.remove-amenity').on('click', '.remove-amenity', function(e) {
        e.preventDefault();
        var row = $(this).data('row');
        $('#amenity-row-' + row).remove();
    });
</script>
@endonce





