@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default'])
@php($id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name)))
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @error($name, $bag) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror {{ $attributes->except(['class', 'id'])->merge(['class' => 'field-input', 'rows' => 4]) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password' && $type !== 'file') value="{{ old($name, $value) }}" @endif @error($name, $bag) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror {{ $attributes->except(['class', 'id'])->merge(['class' => 'field-input']) }}>
    @endif
    @if ($hint)
        <p class="mt-1.5 text-[12px] text-muted">{{ $hint }}</p>
    @endif
    @error($name, $bag)
        <p id="{{ $id }}-error" class="field-error">{{ $message }}</p>
    @enderror
</div>
