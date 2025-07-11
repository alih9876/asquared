<style type="text/css">
.custom-feature-icon-input {
    position: relative;
    overflow: hidden;
}
.custom-feature-icon-input input[type=file] {
    opacity: 0;
    width: 100%;
    height: 100%;
    position: absolute;
    left: 0;
    top: 0;
    cursor: pointer;
}
.custom-feature-icon-preview {
    width: 30px;
    height: 30px;
    border: 1px solid #ccc;
    display: inline-block;
    vertical-align: middle;
    margin-right: 10px;
    object-fit: cover;
}
.custom-feature-dropdown {
    position: relative;
}
.custom-subtitle-input {
    width: 100%;
}
</style>

<div class="community-features-wrapper">
    @php
        $features = old('community_features', isset($object) ? json_decode($object->community_features,true) : []);
        $available_features = \Botble\RealEstate\Models\Feature::all();
    @endphp
    <div id="features-container">
        @if(is_array($features['feature_id'] ?? null) && count($features['feature_id']) > 0)
            @foreach($features['feature_id'] as $index => $feature_id)
                <div class="form-row feature-row" id="feature-row-{{ $index+1 }}">
                    <div class="col-md-2 custom-feature-icon-input">
                        <img src="{{ asset('community_feature_icons/' . ($features['icon'][$index] ?? 'placeholder-icon.jpg')) }}" class="custom-feature-icon-preview" id="feature-icon-preview-{{ $index+1 }}">
                        <input type="file" name="community_features[icon][]" onchange="previewFeatureIcon(this, {{ $index+1 }})">
                    </div>
                    <div class="col-md-4 custom-feature-dropdown">
                        <select class="form-control" name="community_features[feature_id][]">
                            <option value="">Select Feature</option>
                            @foreach($available_features as $feat)
                                <option value="{{ $feat->id }}" {{ $feat->id == $feature_id ? 'selected' : '' }}>{{ $feat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="community_features[subtitle][]" placeholder="Sub-Title" value="{{ $features['subtitle'][$index] ?? '' }}">
                    </div>
                    <div class="col-md-2 text-right">
                        @if($index == 0)
                            <button type="button" class="btn btn-sm btn-primary add-feature" data-row="1">+</button>
                        @else
                            <button type="button" class="btn btn-sm btn-danger remove-feature" data-row="{{ $index+1 }}">-</button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="form-row feature-row" id="feature-row-1">
                <div class="col-md-2 custom-feature-icon-input">
                    <img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-feature-icon-preview" id="feature-icon-preview-1">
                    <input type="file" name="community_features[icon][]" onchange="previewFeatureIcon(this, 1)">
                </div>
                <div class="col-md-4 custom-feature-dropdown">
                    <select class="form-control" name="community_features[feature_id][]">
                        <option value="">Select Feature</option>
                        @foreach($available_features as $feat)
                            <option value="{{ $feat->id }}">{{ $feat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="community_features[subtitle][]" placeholder="Sub-Title">
                </div>
                <div class="col-md-2 text-right">
                    <button type="button" class="btn btn-sm btn-primary add-feature" data-row="1">+</button>
                </div>
            </div>
        @endif
    </div>
</div>





@once
<script>
     // Function to extract storage path from full URL
    function extractStoragePath(fullUrl) {
        if (!fullUrl) return '';
        try {
            const url = new URL(fullUrl);
            const path = url.pathname;
            if (path.startsWith('/storage/')) {
                return path.substring('/storage/'.length);
            }
            return path.startsWith('/') ? path.substring(1) : path;
        } catch (e) {
            return '';
        }
    }


     // Function to find feature ID by title
    function findFeatureIdByTitle(title, availableFeatures) {
        const feature = availableFeatures.find(f => f.name === title);
        return feature ? feature.id : '';
    }


     function updateCommunityFeatures(features) {
        const container = $('#features-container');
        container.empty();
        
        // Get available features as JS array
        const availableFeatures = @json($available_features);
        
        let optionsHtml = '<option value="">Select Feature</option>';
        availableFeatures.forEach(feature => {
            optionsHtml += '<option value="' + feature.id + '">' + feature.name + '</option>';
        });

        features.forEach((feature, index) => {
            const rowId = index + 1;
            const storagePath = extractStoragePath(feature.icon);
            const previewUrl = feature.icon || "{{ asset('images/placeholder-icon.jpg') }}";
            const featureId = findFeatureIdByTitle(feature.title, availableFeatures);

            const html = '<div class="form-row feature-row" id="feature-row-' + rowId + '">' +
                '<div class="col-md-2 custom-feature-icon-input">' +
                '<img src="' + previewUrl + '" class="custom-feature-icon-preview" id="feature-icon-preview-' + rowId + '">' +
                '<input type="file" name="community_features[icon][]" onchange="previewFeatureIcon(this, ' + rowId + ')">' +
                '<input type="hidden" name="community_features[existing_icon][]" value="' + storagePath + '">' +
                '</div>' +
                '<div class="col-md-4 custom-feature-dropdown">' +
                '<select class="form-control" name="community_features[feature_id][]">' +
                optionsHtml +
                '</select>' +
                '</div>' +
                '<div class="col-md-4">' +
                '<input type="text" class="form-control" name="community_features[subtitle][]" placeholder="Sub-Title" value="' + (feature.sub_title || '') + '">' +
                '</div>' +
                '<div class="col-md-2 text-right">' +
                (index === 0 ? 
                    '<button type="button" class="btn btn-sm btn-primary add-feature" data-row="' + rowId + '">+</button>' :
                    '<button type="button" class="btn btn-sm btn-danger remove-feature" data-row="' + rowId + '">-</button>') +
                '</div>' +
                '</div>';
            
            container.append(html);
            
            // Set selected option - FIXED LINE
            const select = container.find('#feature-row-' + rowId + ' select');
            select.val(featureId);
        });

        if (features.length === 0) {
            container.append(
                '<div class="form-row feature-row" id="feature-row-1">' +
                '<div class="col-md-2 custom-feature-icon-input">' +
                '<img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-feature-icon-preview" id="feature-icon-preview-1">' +
                '<input type="file" name="community_features[icon][]" onchange="previewFeatureIcon(this, 1)">' +
                '<input type="hidden" name="community_features[existing_icon][]" value="">' +
                '</div>' +
                '<div class="col-md-4 custom-feature-dropdown">' +
                '<select class="form-control" name="community_features[feature_id][]">' +
                optionsHtml +
                '</select>' +
                '</div>' +
                '<div class="col-md-4">' +
                '<input type="text" class="form-control" name="community_features[subtitle][]" placeholder="Sub-Title">' +
                '</div>' +
                '<div class="col-md-2 text-right">' +
                '<button type="button" class="btn btn-sm btn-primary add-feature" data-row="1">+</button>' +
                '</div>' +
                '</div>'
            );
        }
    }

    
    function previewFeatureIcon(input, index) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('feature-icon-preview-' + index).src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }

    $(document).off('click', '.add-feature').on('click', '.add-feature', function(e) {
        e.preventDefault();
        var rows = $('.feature-row').length;
        var next = rows + 1;
        var options = `@foreach($available_features as $feat)<option value=\"{{ $feat->id }}\">{{ $feat->name }}</option>@endforeach`;
        var html = '<div class="form-row feature-row" id="feature-row-' + next + '">';
        html += '<div class="col-md-2 custom-feature-icon-input">';
        html += '<img src="{{ asset('images/placeholder-icon.jpg') }}" class="custom-feature-icon-preview" id="feature-icon-preview-' + next + '">';
        html += '<input type="file" name="community_features[icon][]" onchange="previewFeatureIcon(this,' + next + ')">';
        html += '</div>';
        html += '<div class="col-md-4 custom-feature-dropdown">';
        html += '<select class="form-control" name="community_features[feature_id][]">';
        html += '<option value="">Select Feature</option>' + options;
        html += '</select>';
        html += '</div>';
        html += '<div class="col-md-4">';
        html += '<input type="text" class="form-control" name="community_features[subtitle][]" placeholder="Sub-Title">';
        html += '</div>';
        html += '<div class="col-md-2 text-right">';
        html += '<button type="button" class="btn btn-sm btn-danger remove-feature" data-row="' + next + '">-</button>';
        html += '</div>';
        html += '</div>';
        $('#features-container').append(html);
    });

    $(document).off('click', '.remove-feature').on('click', '.remove-feature', function(e) {
        e.preventDefault();
        var row = $(this).data('row');
        $('#feature-row-' + row).remove();
    });

     // Make function available globally
    window.updateCommunityFeatures = updateCommunityFeatures;

    
</script>
@endonce





