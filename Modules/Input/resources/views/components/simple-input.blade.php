<div>

@if($label)
    <label @if($id) for="{{ $id }}" @endif>
        {{ $label }}
    </label>
@endif

<input
    @if($id) id="{{ $id }}" @endif
    type="{{ $type }}"
    placeholder="{{ $attributes->get('placeholder') }}"
    {{ $attributes->merge(['class' => 'form-input']) }}
>
</div>
