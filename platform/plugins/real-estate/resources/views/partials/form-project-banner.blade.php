<style type="text/css">
.custom-image-box input.label{
    position: absolute;
    top: 38px;
    border: none;
    background: none;
}
</style>


<div class="object-images-wrapper">
    <a href="#" class="add-new-object-image js-btn-trigger-add-image"
    data-name="banner_image[]">{{ trans('plugins/real-estate::project.form.button_add_banner_image') }}
</a>
@php $object_imag = old('banner_image', !empty($object) ? $object->banner: null); @endphp
<div class="images-wrapper">
    <div data-name="banner_image[]" class="text-center cursor-pointer js-btn-trigger-add-image default-placeholder-object-image @if (!empty($object_imag)) hidden @endif">
        <img src="{{ url('vendor/core/images/placeholder.png') }}" alt="{{ __('Image') }}" width="120">
        <br>
    </div>
    <ul class="list-unstyled list-gallery-media-images clearfix @if (empty($object_imag)) hidden @endif" style="padding-top: 20px;">
        @if (!empty($object_imag))
        <li class="object-image-item-handler">
            @include('plugins/real-estate::partials.components.image', [
            'name' => 'banner_image[]',
            'value' => $object_imag
            ])
        </li>
        @endif
    </ul>
</div>
</div>

<script id="object_select_image_template" type="text/x-custom-template">
    @include('plugins/real-estate::partials.components.image', [
    'name' => '__name__',
    'value' => null
    ])
</script>
