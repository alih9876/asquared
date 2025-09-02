{{-- @php 
    $prefix = apply_filters(FILTER_SLUG_PREFIX, $prefix); 
    $isProjects = $prefix === 'projects';
    
    // Generate base URL based on prefix
    if ($isProjects) {
        $baseUrl = env('FRONTEND_LINK_PROJECT') . $value;
        $sampleUrl = env('FRONTEND_LINK_PROJECT') . '--slug--';
    } else {
        $pattern = config('packages.slug.general.pattern');
        $baseUrl = str_replace('--slug--', $value, url($prefix) . '/' . $pattern) . $ending_url;
        $sampleUrl = str_replace('--slug--', '', url($prefix) . '/' . $pattern) . $ending_url;
    }
@endphp

<div id="edit-slug-box" @if (empty($value) && !$errors->has($name)) class="hidden" @endif>
    <label class="control-label required" for="current-slug">{{ trans('core/base::forms.permalink') }}:</label>
    <span id="sample-permalink">
        <a class="permalink" target="_blank" href="{{ str_replace('--slug--', $value, url($prefix) . '/' . config('packages.slug.general.pattern')) }}{{ $ending_url }}@if (Auth::user() && $preview)?preview=true @endif">
            <span class="default-slug">
                {{ url($prefix) }}/<span id="editable-post-name">{{ $value }}</span>{{ $ending_url }}
            </span>
        </a>
    </span>
    ‎<span id="edit-slug-buttons">
        <button type="button" class="btn btn-secondary" id="change_slug">{{ trans('core/base::forms.edit') }}</button>
        <button type="button" class="save btn btn-secondary" id="btn-ok">{{ trans('core/base::forms.ok') }}</button>
        <button type="button" class="cancel button-link">{{ trans('core/base::forms.cancel') }}</button>
        @if (Auth::user() && $preview)
            <a class="btn btn-info btn-preview" target="_blank" href="{{ str_replace('--slug--', $value, url($prefix) . '/' . config('packages.slug.general.pattern')) }}{{ $ending_url }}?preview=true">{{ __('Preview') }}</a>
        @endif
    </span>
</div>




<input type="hidden" id="current-slug" name="{{ $name }}" value="{{ $value }}">
<div data-url="{{ route('slug.create') }}" data-view="{{ rtrim(str_replace('--slug--', '', url($prefix) . '/' . config('packages.slug.general.pattern')), '/') . '/' }}" id="slug_id" data-id="{{ $id ? $id : 0 }}"></div>
<input type="hidden" name="slug_id" value="{{ $id ? $id : 0 }}"> --}}


































{{-- @php 
    $prefix = apply_filters(FILTER_SLUG_PREFIX, $prefix);
    $isProjects = $prefix === 'projects';

    // If it's projects, use ONLY the FRONTEND_LINK_PROJECT + value
    if ($isProjects) {
        $permalinkUrl = rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' . ltrim($value, '/');
    } else {
        // Otherwise use the normal pattern
        $permalinkUrl = str_replace('--slug--', $value, url($prefix) . '/' . config('packages.slug.general.pattern')) . $ending_url;
    }

    // For preview button only (if needed)
    $previewUrl = $permalinkUrl;
    if (Auth::user() && $preview) {
        $previewUrl = $permalinkUrl . '?preview=true';
    }
@endphp

<div id="edit-slug-box" @if (empty($value) && !$errors->has($name)) class="hidden" @endif>
    <label class="control-label required" for="current-slug">{{ trans('core/base::forms.permalink') }}:</label>
    <span id="sample-permalink">
        <a class="permalink" target="_blank" href="{{ $permalinkUrl }}">
            <span class="default-slug">
                @if ($isProjects)
                    {{ rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' . $value }}
                @else
                    {{ url($prefix) }}/<span id="editable-post-name">{{ $value }}</span>{{ $ending_url }}
                @endif
            </span>
        </a>
    </span>
    <span id="edit-slug-buttons">
        <button type="button" class="btn btn-secondary" id="change_slug">{{ trans('core/base::forms.edit') }}</button>
        <button type="button" class="save btn btn-secondary" id="btn-ok">{{ trans('core/base::forms.ok') }}</button>
        <button type="button" class="cancel button-link">{{ trans('core/base::forms.cancel') }}</button>
        
        @if (Auth::user() && $preview)
            <a class="btn btn-info btn-preview" target="_blank" href="{{ $previewUrl }}">{{ __('Preview') }}</a>
        @endif
    </span>
</div>

<input type="hidden" id="current-slug" name="{{ $name }}" value="{{ $value }}">

<div 
    data-url="{{ route('slug.create') }}" 
    data-view="{{ $isProjects ? rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' : rtrim(str_replace('--slug--', '', url($prefix) . '/' . config('packages.slug.general.pattern')), '/') . '/' }}" 
    id="slug_id" 
    data-id="{{ $id ? $id : 0 }}">
</div>

<input type="hidden" name="slug_id" value="{{ $id ? $id : 0 }}"> --}}












































{{-- @php 
    $prefix = apply_filters(FILTER_SLUG_PREFIX, $prefix);

    // Set the permalink URL based on prefix
    if ($prefix === 'projects') {
        $permalinkUrl = rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' . ltrim($value, '/');
    } elseif ($prefix === 'investors') {
        $permalinkUrl = rtrim(env('FRONTEND_LINK_DEVELOPER'), '/') . '/' . ltrim($value, '/');
    } else {
        // Default internal pattern
        $pattern = config('packages.slug.general.pattern');
        $permalinkUrl = str_replace('--slug--', $value, url($prefix) . '/' . $pattern) . $ending_url;
    }

    // Preview URL (only for logged-in users with preview access)
    $previewUrl = $permalinkUrl;
    if (Auth::user() && $preview) {
        $previewUrl = $permalinkUrl . '?preview=true';
    }
@endphp

<div id="edit-slug-box" @if (empty($value) && !$errors->has($name)) class="hidden" @endif>
    <label class="control-label required" for="current-slug">{{ trans('core/base::forms.permalink') }}:</label>
    <span id="sample-permalink">
        <a class="permalink" target="_blank" href="{{ $permalinkUrl }}">
            <span class="default-slug">
                @if ($prefix === 'projects')
                    {{ rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' . $value }}
                @elseif ($prefix === 'investors')
                    {{ rtrim(env('FRONTEND_LINK_DEVELOPER'), '/') . '/' . $value }}
                @else
                    {{ url($prefix) }}/<span id="editable-post-name">{{ $value }}</span>{{ $ending_url }}
                @endif
            </span>
        </a>
    </span>
    <span id="edit-slug-buttons">
        <button type="button" class="btn btn-secondary" id="change_slug">{{ trans('core/base::forms.edit') }}</button>
        <button type="button" class="save btn btn-secondary" id="btn-ok">{{ trans('core/base::forms.ok') }}</button>
        <button type="button" class="cancel button-link">{{ trans('core/base::forms.cancel') }}</button>
        
        @if (Auth::user() && $preview)
            <a class="btn btn-info btn-preview" target="_blank" href="{{ $previewUrl }}">{{ __('Preview') }}</a>
        @endif
    </span>
</div>

<input type="hidden" id="current-slug" name="{{ $name }}" value="{{ $value }}">

<div 
    data-url="{{ route('slug.create') }}" 
    data-view="
        @if ($prefix === 'projects')
            {{ rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' }}
        @elseif ($prefix === 'investors')
            {{ rtrim(env('FRONTEND_LINK_DEVELOPER'), '/') . '/' }}
        @else
            {{ rtrim(str_replace('--slug--', '', url($prefix) . '/' . config('packages.slug.general.pattern')), '/') . '/' }}
        @endif
    " 
    id="slug_id" 
    data-id="{{ $id ? $id : 0 }}">
</div>

<input type="hidden" name="slug_id" value="{{ $id ? $id : 0 }}"> --}}
















































@php 
    $prefix = apply_filters(FILTER_SLUG_PREFIX, $prefix);

    // Set the permalink URL based on prefix
    if ($prefix === 'projects') {
        $permalinkUrl = rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' . ltrim($value, '/');
    } elseif ($prefix === 'investors') {
        $permalinkUrl = rtrim(env('FRONTEND_LINK_DEVELOPER'), '/') . '/' . ltrim($value, '/');
    } elseif ($prefix === 'dubai_locations') {
        $permalinkUrl = rtrim(env('FRONTEND_LINK_LOCATION'), '/') . '/' . ltrim($value, '/');
    } else {
        // Default internal pattern
        $pattern = config('packages.slug.general.pattern');
        $permalinkUrl = str_replace('--slug--', $value, url($prefix) . '/' . $pattern) . $ending_url;
    }

    // Preview URL (only for logged-in users with preview access)
    $previewUrl = $permalinkUrl;
    if (Auth::user() && $preview) {
        $previewUrl = $permalinkUrl . '?preview=true';
    }
@endphp

<div id="edit-slug-box" @if (empty($value) && !$errors->has($name)) class="hidden" @endif>
    <label class="control-label required" for="current-slug">{{ trans('core/base::forms.permalink') }}:</label>
    <span id="sample-permalink">
        <a class="permalink" target="_blank" href="{{ $permalinkUrl }}">
            <span class="default-slug">
                @if ($prefix === 'projects')
                    {{ rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' . $value }}
                @elseif ($prefix === 'investors')
                    {{ rtrim(env('FRONTEND_LINK_DEVELOPER'), '/') . '/' . $value }}
                @elseif ($prefix === 'dubai_locations')
                    {{ rtrim(env('FRONTEND_LINK_LOCATION'), '/') . '/' . $value }}
                @else
                    {{ url($prefix) }}/<span id="editable-post-name">{{ $value }}</span>{{ $ending_url }}
                @endif
            </span>
        </a>
    </span>
    <span id="edit-slug-buttons">
        <button type="button" class="btn btn-secondary" id="change_slug">{{ trans('core/base::forms.edit') }}</button>
        <button type="button" class="save btn btn-secondary" id="btn-ok">{{ trans('core/base::forms.ok') }}</button>
        <button type="button" class="cancel button-link">{{ trans('core/base::forms.cancel') }}</button>
        
        @if (Auth::user() && $preview)
            <a class="btn btn-info btn-preview" target="_blank" href="{{ $previewUrl }}">{{ __('Preview') }}</a>
        @endif
    </span>
</div>

<input type="hidden" id="current-slug" name="{{ $name }}" value="{{ $value }}">

<div 
    data-url="{{ route('slug.create') }}" 
    data-view="
        @if ($prefix === 'projects')
            {{ rtrim(env('FRONTEND_LINK_PROJECT'), '/') . '/' }}
        @elseif ($prefix === 'investors')
            {{ rtrim(env('FRONTEND_LINK_DEVELOPER'), '/') . '/' }}
        @elseif ($prefix === 'dubai_locations')
            {{ rtrim(env('FRONTEND_LINK_LOCATION'), '/') . '/' }}
        @else
            {{ rtrim(str_replace('--slug--', '', url($prefix) . '/' . config('packages.slug.general.pattern')), '/') . '/' }}
        @endif
    " 
    id="slug_id" 
    data-id="{{ $id ? $id : 0 }}">
</div>

<input type="hidden" name="slug_id" value="{{ $id ? $id : 0 }}">