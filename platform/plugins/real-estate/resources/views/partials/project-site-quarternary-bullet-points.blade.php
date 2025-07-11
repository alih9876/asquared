<style type="text/css">
.custom-icon-input-quarternary {
    position: relative;
    overflow: hidden;
}
.custom-icon-input-quarternary input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-icon-preview-quarternary {
    width: 40px;
    height: 40px;
    border: 1px solid #ccc;
    display: inline-block;
    vertical-align: middle;
    margin-right: 10px;
    object-fit: cover;
}
</style>

<div class="quarternary-bullets-wrapper">
    @php
        $bullets = old('quarternary_bullet_points', isset($object) ? json_decode($object->quarternary_bullet_points,true) : null);
    @endphp
    <div id="quarternary-bullets-container">
        @if(is_array($bullets['title'] ?? null) && count($bullets['title']) > 0)
            @foreach($bullets['title'] as $index => $title)
                <div class="form-row quarternary-row" id="quarternary-row-{{ $index+1 }}">
                    <div class="col-md-2 custom-icon-input-quarternary">
                        <img src="{{ asset('quarternary_bullets_icons/' . ($bullets['icon'][$index] ?? 'placeholder-icon.jpg')) }}" class="custom-icon-preview-quarternary" id="icon-preview-quarternary-{{ $index+1 }}">
                        <input type="file" name="quarternary_bullet_points[icon][]" onchange="previewIconquarternary(this, {{ $index+1 }})">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="quarternary_bullet_points[title][]" placeholder="Title" value="{{ $title }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="quarternary_bullet_points[subtitle][]" placeholder="Sub-Title" value="{{ $bullets['subtitle'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-quarternary" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-quarternary" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row quarternary-row" id="quarternary-row-1">
                <div class="col-md-2 custom-icon-input-quarternary">
                    <img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview-quarternary" id="icon-preview-quarternary-1">
                    <input type="file" name="quarternary_bullet_points[icon][]" onchange="previewIconquarternary(this, 1)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="quarternary_bullet_points[title][]" placeholder="Title">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="quarternary_bullet_points[subtitle][]" placeholder="Sub-Title">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-quarternary" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    function previewIconquarternary(input, index) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('icon-preview-quarternary-' + index).src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }

    $(document).ready(function() {
        $(document).on('click', '.add-quarternary', function() {
            var rows = $('.quarternary-row').length;
            var next = rows + 1;
            var html = '<div class="form-row quarternary-row" id="quarternary-row-' + next + '">';
            html += '<div class="col-md-2 custom-icon-input-quarternary">';
            html += '<img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview-quarternary" id="icon-preview-quarternary-' + next + '">';
            html += '<input type="file" name="quarternary_bullet_points[icon][]" onchange="previewIconquarternary(this,' + next + ')">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="quarternary_bullet_points[title][]" placeholder="Title">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="quarternary_bullet_points[subtitle][]" placeholder="Sub-Title">';
            html += '</div>';
            html += '<div class="col-md-2 text-right">';
            html += '<button type="button" class="btn btn-sm btn-danger remove-quarternary" data-row="' + next + '">-</button>';
            html += '</div>';
            html += '</div>';
            $('#quarternary-bullets-container').append(html);
        });

        $(document).on('click', '.remove-quarternary', function() {
            var row = $(this).data('row');
            $('#quarternary-row-' + row).remove();
        });
    });
</script>
