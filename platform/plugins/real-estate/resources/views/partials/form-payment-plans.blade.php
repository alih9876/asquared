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
       data-name="payment_plan[]">{{ trans('plugins/real-estate::project.form.button_add_payment_plan') }}
    </a>
    @php $object_images = old('payment_plan', !empty($object) ? $object->payment_plan : null); @endphp
    <div class="images-wrapper">
        <div data-name="payment_plan[]" class="text-center cursor-pointer js-btn-trigger-add-image default-placeholder-object-image @if (is_array($object_images) && !empty($object_images)) hidden @endif">
            <i class="far fa-file-alt"  style="font-size: 30px; opacity: 0.5;"></i>
            <br>
        </div>
        <ul class="list-unstyled list-gallery-media-images clearfix @if (!is_array($object_images) || empty($object_images)) hidden @endif" style="padding-top: 20px;">
            @if (is_array($object_images) && !empty($object_images))
                @foreach($object_images as $payment_plan)
                    <li class="object-image-item-handler">
                        @include('plugins/real-estate::partials.components.document', [
                            'name' => 'payment_plan[]',
                            'value' => $payment_plan
                        ])
                    </li>
                @endforeach
            @endif
        </ul>
    </div>
</div>

<script id="object_select_image_template" type="text/x-custom-template">
    @include('plugins/real-estate::partials.components.document', [
        'name' => '__name__',
        'value' => null
    ])
</script>
