{{-- <div class="object-images-wrapper">
    <a href="#" class="add-new-object-image js-btn-trigger-add-image"
       data-name="header_banner_image">Add Image
    </a>
    @php $object_images = old('header_banner_image', !empty($object) ? $object->header_banner_image : null); @endphp
    <div class="images-wrapper">
        <div data-name="header_banner_image" class="text-center cursor-pointer js-btn-trigger-add-image default-placeholder-object-image @if ( !empty($object_images)) hidden @endif">
            <img src="{{ url('vendor/core/images/placeholder.png') }}" alt="{{ __('Image') }}" width="120">
            <br>
            <p style="color:#c3cfd8"> <strong></strong></p>
        </div>
        <ul class="list-unstyled list-gallery-media-images clearfix @if (empty($object_images)) hidden @endif" style="padding-top: 20px;">
            @if (!empty($object_images))
                    <li class="object-image-item-handler">
                        @include('plugins/real-estate::partials.components.image', [
                            'name' => 'header_banner_image',
                            'value' => $object_images
                        ])
                    </li>
            @endif
        </ul>
    </div>
</div> --}}






<div id="header_banner_image" class="object-images-wrapper">
    <a href="#" class="add-new-object-image js-btn-trigger-add-image" data-name="header_banner_image">Add Image</a>
    <div class="images-wrapper">
        <!-- Placeholder shown when no image is selected -->
        <div data-name="header_banner_image" class="js-btn-trigger-add-image default-placeholder-object-image hidden">
            <img src="{{ url('vendor/core/images/placeholder.png') }}" alt="Image" width="120">
        </div>

        <!-- Actual image list (hidden initially) -->
        <ul class="list-unstyled list-gallery-media-images clearfix hidden">
            <li class="object-image-item-handler">
                @include('plugins/real-estate::partials.components.image', [
                    'name' => 'header_banner_image',
                    'value' => null
                ])
            </li>
        </ul>
    </div>
</div>






<script>
    // Define the placeholder image URL in a global variable
    window.PLACEHOLDER_IMAGE_URL = "{{ url('vendor/core/images/placeholder.png') }}";
</script>

<script id="object_select_image_template" type="text/x-custom-template">
    
    @include('plugins/real-estate::partials.components.image', [
        'name' => '__name__',
        'value' => null
    ])
</script>
