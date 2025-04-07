@foreach ($p_types as $p_type => $pt)
    <label class="checkbox-inline">
        <input name="p_type[]" type="checkbox" value="{{ $p_type }}" @if (in_array($p_type, $selectedPts)) checked @endif>{{ $pt }}
    </label>&nbsp;
@endforeach
