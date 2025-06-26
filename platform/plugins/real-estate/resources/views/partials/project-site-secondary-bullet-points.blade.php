<style type="text/css">
.custom-icon-input {
    position: relative;
    overflow: hidden;
}
.custom-icon-input input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-icon-preview {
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
        $bullets = old('secondary_bullets', isset($object) ? $object->secondary_bullets : null);
    @endphp
    <div id="bullets-container">
        @if(is_array($bullets['title'] ?? null) && count($bullets['title']) > 0)
            @foreach($bullets['title'] as $index => $title)
                <div class="form-row bullet-row" id="bullet-row-{{ $index+1 }}">
                    <div class="col-md-2 custom-icon-input">
                        <img src="{{ asset('storage/' . ($bullets['icon'][$index] ?? 'placeholder-icon.jpg')) }}" class="custom-icon-preview" id="icon-preview-{{ $index+1 }}">
                        <input type="file" name="secondary_bullets[icon][]" onchange="previewIcon(this, {{ $index+1 }})">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="secondary_bullets[title][]" placeholder="Title" value="{{ $title }}">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="secondary_bullets[subtitle][]" placeholder="Sub-Title" value="{{ $bullets['subtitle'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-bullet" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-bullet" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row bullet-row" id="bullet-row-1">
                <div class="col-md-2 custom-icon-input">
                    <img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview" id="icon-preview-1">
                    <input type="file" name="secondary_bullets[icon][]" onchange="previewIcon(this, 1)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="secondary_bullets[title][]" placeholder="Title">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="secondary_bullets[subtitle][]" placeholder="Sub-Title">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-bullet" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    function previewIcon(input, index) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('icon-preview-' + index).src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }

    $(document).ready(function() {
        $(document).on('click', '.add-bullet', function() {
            var rows = $('.bullet-row').length;
            var next = rows + 1;
            var html = '<div class="form-row bullet-row" id="bullet-row-' + next + '">';
            html += '<div class="col-md-2 custom-icon-input">';
            html += '<img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-icon-preview" id="icon-preview-' + next + '">';
            html += '<input type="file" name="secondary_bullets[icon][]" onchange="previewIcon(this,' + next + ')">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="secondary_bullets[title][]" placeholder="Title">';
            html += '</div>';
            html += '<div class="col-md-4">';
            html += '<input type="text" class="form-control" name="secondary_bullets[subtitle][]" placeholder="Sub-Title">';
            html += '</div>';
            html += '<div class="col-md-2 text-right">';
            html += '<button type="button" class="btn btn-sm btn-danger remove-bullet" data-row="' + next + '">-</button>';
            html += '</div>';
            html += '</div>';
            $('#bullets-container').append(html);
        });

        $(document).on('click', '.remove-bullet', function() {
            var row = $(this).data('row');
            $('#bullet-row-' + row).remove();
        });
    });
</script>
