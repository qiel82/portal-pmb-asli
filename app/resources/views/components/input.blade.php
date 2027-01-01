@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'placeholder' => '',
    'hint' => null,
    'id' => null,
])

@php
    $fieldId = $id ?? 'field-' . $name;
    $hasError = $errors->has($name);
    $inputClasses = 'w-full rounded-md border px-3.5 py-2.5 bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-biru-tua/25 '
        . ($hasError ? 'border-light-error focus:border-light-error' : 'border-light-outline-variant focus:border-biru-tua');
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $fieldId }}" class="font-label text-label-md text-light-on-surface">
        {{ $label }}@if ($required) <span class="text-light-error">*</span>@endif
    </label>
    <input
        id="{{ $fieldId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" aria-describedby="err-{{ $fieldId }}" @endif
        {{ $attributes->merge(['class' => $inputClasses]) }}
    >
    @if ($hint && ! $hasError)
        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="err-{{ $fieldId }}" role="alert" class="flex items-center gap-1.5 font-label text-body-sm text-light-error">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
