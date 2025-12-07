@props(['label' => null, 'name', 'type' => 'text', 'placeholder' => '', 'required' => false])

<div>
    @if($label)
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
            {{ $label }}
        </label>
    @endif
    <input type="{{ $type }}"
           name="{{ $name }}"
           {{ $required ? 'required' : '' }}
           placeholder="{{ $placeholder }}"
           class="w-full border-gray-300 rounded shadow-sm mt-1"
           value="{{ old($name) }}">
</div>
