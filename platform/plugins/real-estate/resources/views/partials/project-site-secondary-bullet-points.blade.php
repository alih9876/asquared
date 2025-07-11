



















































<style type="text/css">
.custom-icon-input-secondary {
    position: relative;
    overflow: hidden;
}
.custom-icon-input-secondary input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-icon-preview-secondary {
    width: 40px;
    height: 40px;
    border: 1px solid #ccc;
    display: inline-block;
    vertical-align: middle;
    margin-right: 10px;
    object-fit: cover;
}
</style>

<div class="secondary-bullets-wrapper">
    @php
        $bullets = old('secondary_bullet_points', isset($object) ? json_decode($object->secondary_bullet_points,true) : null);
    @endphp
    <div id="secondary-bullets-container">
        @if(is_array($bullets['title'] ?? null) && count($bullets['title']) > 0)
            @foreach($bullets['title'] as $index => $title)
                <div class="form-row secondary-row" id="secondary-row-{{ $index+1 }}">
                    <div class="col-md-2 custom-icon-input-secondary">
                        <img src="{{ asset('secondary_bullets_icons/' . ($bullets['icon'][$index] ?? 'placeholder-icon.jpg')) }}" class="custom-icon-preview-secondary" id="icon-preview-secondary-{{ $index+1 }}">
                        <input type="file" name="secondary_bullet_points[icon][]" onchange="previewIconSecondary(this, {{ $index+1 }})">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="secondary_bullet_points[title][]" placeholder="Title" value="{{ $title }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="secondary_bullet_points[subtitle][]" placeholder="Sub-Title" value="{{ $bullets['subtitle'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-secondary" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-secondary" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row secondary-row" id="secondary-row-1">
                <div class="col-md-2 custom-icon-input-secondary">
                    <img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview-secondary" id="icon-preview-secondary-1">
                    <input type="file" name="secondary_bullet_points[icon][]" onchange="previewIconSecondary(this, 1)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="secondary_bullet_points[title][]" placeholder="Title">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="secondary_bullet_points[subtitle][]" placeholder="Sub-Title">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-secondary" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    function previewIconSecondary(input, index) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('icon-preview-secondary-' + index).src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }

    $(document).ready(function() {
        $(document).on('click', '.add-secondary', function() {
            var rows = $('.secondary-row').length;
            var next = rows + 1;
            var html = '<div class="form-row secondary-row" id="secondary-row-' + next + '">';
            html += '<div class="col-md-2 custom-icon-input-secondary">';
            html += '<img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview-secondary" id="icon-preview-secondary-' + next + '">';
            html += '<input type="file" name="secondary_bullet_points[icon][]" onchange="previewIconSecondary(this,' + next + ')">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="secondary_bullet_points[title][]" placeholder="Title">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="secondary_bullet_points[subtitle][]" placeholder="Sub-Title">';
            html += '</div>';
            html += '<div class="col-md-2 text-right">';
            html += '<button type="button" class="btn btn-sm btn-danger remove-secondary" data-row="' + next + '">-</button>';
            html += '</div>';
            html += '</div>';
            $('#secondary-bullets-container').append(html);
        });

        $(document).on('click', '.remove-secondary', function() {
            var row = $(this).data('row');
            $('#secondary-row-' + row).remove();
        });
    });
</script>

