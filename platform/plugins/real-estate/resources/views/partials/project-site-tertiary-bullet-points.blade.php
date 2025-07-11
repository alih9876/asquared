<style type="text/css">
.custom-icon-input-tertiary {
    position: relative;
    overflow: hidden;
}
.custom-icon-input-tertiary input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-icon-preview-tertiary {
    width: 40px;
    height: 40px;
    border: 1px solid #ccc;
    display: inline-block;
    vertical-align: middle;
    margin-right: 10px;
    object-fit: cover;
}
</style>

<div class="tertiary-bullets-wrapper">
    @php
        $bullets = old('tertiary_bullet_points', isset($object) ? json_decode($object->tertiary_bullet_points,true) : null);
    @endphp
    <div id="tertiary-bullets-container">
        @if(is_array($bullets['title'] ?? null) && count($bullets['title']) > 0)
            @foreach($bullets['title'] as $index => $title)
                <div class="form-row tertiary-row" id="tertiary-row-{{ $index+1 }}">
                    <div class="col-md-2 custom-icon-input-tertiary">
                        <img src="{{ asset('tertiary_bullets_icons/' . ($bullets['icon'][$index] ?? 'placeholder-icon.jpg')) }}" class="custom-icon-preview-tertiary" id="icon-preview-tertiary-{{ $index+1 }}">
                        <input type="file" name="tertiary_bullet_points[icon][]" onchange="previewIconTertiary(this, {{ $index+1 }})">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="tertiary_bullet_points[title][]" placeholder="Title" value="{{ $title }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="tertiary_bullet_points[subtitle][]" placeholder="Sub-Title" value="{{ $bullets['subtitle'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-tertiary" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-tertiary" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row tertiary-row" id="tertiary-row-1">
                <div class="col-md-2 custom-icon-input-tertiary">
                    <img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview-tertiary" id="icon-preview-tertiary-1">
                    <input type="file" name="tertiary_bullet_points[icon][]" onchange="previewIconTertiary(this, 1)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="tertiary_bullet_points[title][]" placeholder="Title">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="tertiary_bullet_points[subtitle][]" placeholder="Sub-Title">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-tertiary" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    function previewIconTertiary(input, index) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('icon-preview-tertiary-' + index).src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }

    $(document).ready(function() {
        $(document).on('click', '.add-tertiary', function() {
            var rows = $('.tertiary-row').length;
            var next = rows + 1;
            var html = '<div class="form-row tertiary-row" id="tertiary-row-' + next + '">';
            html += '<div class="col-md-2 custom-icon-input-tertiary">';
            html += '<img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview-tertiary" id="icon-preview-tertiary-' + next + '">';
            html += '<input type="file" name="tertiary_bullet_points[icon][]" onchange="previewIconTertiary(this,' + next + ')">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="tertiary_bullet_points[title][]" placeholder="Title">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="tertiary_bullet_points[subtitle][]" placeholder="Sub-Title">';
            html += '</div>';
            html += '<div class="col-md-2 text-right">';
            html += '<button type="button" class="btn btn-sm btn-danger remove-tertiary" data-row="' + next + '">-</button>';
            html += '</div>';
            html += '</div>';
            $('#tertiary-bullets-container').append(html);
        });

        $(document).on('click', '.remove-tertiary', function() {
            var row = $(this).data('row');
            $('#tertiary-row-' + row).remove();
        });
    });
</script>
