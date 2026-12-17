
@props([
    'name',
    'label',
    'value' => '',
    'required' => false
])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="4"
        @if($required) required @endif
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <small style="color: red;">{{ $message }}</small>
    @enderror
</div>
