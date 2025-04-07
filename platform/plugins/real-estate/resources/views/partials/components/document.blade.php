<div class="list-photo-hover-overlay">
    <ul class="photo-overlay-actions">
        <li>
            <a class="mr10 btn-trigger-edit-object-image" data-toggle="tooltip" data-placement="bottom" data-original-title="">
                <i class="fa fa-edit"></i>
            </a>
        </li>
        <li>
            <a class="mr10 btn-trigger-remove-object-image" data-toggle="tooltip" data-placement="bottom" data-original-title="">
                <i class="fa fa-trash"></i>
            </a>
        </li>
    </ul>
</div>
<div class="custom-image-box image-box">
    <input data-val="hello" type="hidden" name="{{ $name }}" value="{{ $value }}" class="image-data">
    <input data-val="hello" type="text" disabled value="{{ $value }}" class="image-data label">
    <i class="far fa-file-alt" style="font-size: 50px;"></i>
    <div class="image-box-actions">
        <a class="btn-images" data-result="{{ $name }}" data-action="{{ $attributes['action'] ?? 'select-image' }}">
            {{ trans('core/base::forms.choose_image') }}
        </a> |
        <a class="btn_remove_image">
            <span></span>
        </a>
    </div>
</div>
