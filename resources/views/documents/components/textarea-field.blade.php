@props(['name', 'label', 'value' => '', 'required' => false, 'rows' => 3])

<div class="mb-4">
    <label for="{{ $name }}" class="block font-medium text-sm text-gray-700">
        {{ $label }} 
        @if($required) <span class="text-red-500">*</span> @endif
    </label>

    <textarea 
        id="{{ $name }}" 
        name="{{ $name }}" 
        rows="{{ $rows }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full']) }}>{{ old($name, $value) }}</textarea>

    @error($name) 
        <span class="text-sm text-red-600">{{ $message }}</span> 
    @enderror
</div>