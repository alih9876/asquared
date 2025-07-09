<div class="form-group col-md-6">
<div id="logo_image_container">
<div class="object-images-wrapper">
    <a href="#" class="add-new-object-image js-btn-trigger-add-image"
       data-name="logo_image">Add Image
    </a>
    @php $object_images = old('logo_image', !empty($object) ? $object->logo_image : null); @endphp
    <div class="images-wrapper">
        <div data-name="logo_image" class="text-center cursor-pointer js-btn-trigger-add-image default-placeholder-object-image @if ( !empty($object_images)) hidden @endif">
            <img src="{{ url('vendor/core/images/placeholder.png') }}" alt="{{ __('Image') }}" width="120">
            <br>
            <p style="color:#c3cfd8"> <strong></strong></p>
        </div>
        <ul class="list-unstyled list-gallery-media-images clearfix @if (empty($object_images)) hidden @endif" style="padding-top: 20px;">
            @if (!empty($object_images))
                    <li class="object-image-item-handler">
                        @include('plugins/real-estate::partials.components.image', [
                            'name' => 'logo_image',
                            'value' => $object_images
                        ])
                    </li>
            @endif
        </ul>
    </div>
</div>
</div>
</div>
<script id="object_select_image_template" type="text/x-custom-template">
    @include('plugins/real-estate::partials.components.image', [
        'name' => '__name__',
        'value' => null
    ])
</script>
