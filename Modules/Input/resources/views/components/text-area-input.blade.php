<div>

@if($label)
    <label @if($id) for="{{ $id }}" @endif>
        {{ $label }}
    </label>
@endif
<textarea @if($id) id="{{ $id }}" @endif
rows="{{$rows}}"
{{ $attributes->merge(['class' => 'form-input']) }}
>
</textarea>
</div>
