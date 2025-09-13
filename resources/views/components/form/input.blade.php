@props([
    'type' =>'text', 'name', 'value' => '','label' => ''
])

<div>
    <label>
        {{ $label }}
    </label>
</div>

<input
    type="{{ $type }}"
    name="{{ $name }}"

    {{ $attributes->class([
         'form-control' ,
          'is-invalid'=> $errors->has($name)
        ]) }}
        value= "{{ old($name, $value)}}"
>


@error($name)
<div class="invalid-feedback">
    {{ $message }}
</div>
@enderror
