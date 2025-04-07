@foreach ($viewings as $viewing => $vw)
    <label class="checkbox-inline">
        <input name="viewings[]" type="checkbox" value="{{ $viewing }}" @if (in_array($viewing, $selectedViewings)) checked @endif>{{ $vw }}
    </label>&nbsp;
@endforeach
