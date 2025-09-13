@props([
'name', 'options' => [], 'selected' => null, 'label' => ''
])
<div>
    <label>
        {{ $label }}
    </label>
</div>

<select
    name="{{ $name }}"
    {{ $attributes->class([
        'form-select',
        'form-select',
        'is-invalid' => $errors->has($name)
    ]) }}
>

{{--    @foreach($options as $value => $text)--}}
{{--        <option value="{{ $value }}" @selected(old($name, $selected) == $value)>--}}
{{--            {{ $text }}--}}
{{--        </option>--}}
{{--    @endforeach--}}

    @foreach($options as $value => $text)
        <option value="{{ $value }}" @selected($value == $selected)>
            {{ $text }}
        </option>
    @endforeach
</select>

{{--<x-form.validation-feeedback :name="$name" />--}}
@error($name)
<div class="invalid-feedback">
    {{ $message }}
</div>
@enderror
