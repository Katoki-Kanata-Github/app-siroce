@props(['name', 'label', 'type' => 'text', 'required' => false])

<div class="mb-4">
    {{-- Label --}}
    <label for="{{ $name }}" class="block font-medium text-sm text-gray-700">
        {{ $label }} 
        @if($required) <span class="text-red-500">*</span> @endif
    </label>

    {{-- Input --}}
    <input 
        id="{{ $name }}" 
        name="{{ $name }}" 
        type="{{ $type }}" 
        value="{{ old($name) }}" 
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full']) }}>

    {{-- Error Message --}}
    @error($name) 
        <span class="text-sm text-red-600">{{ $message }}</span> 
    @enderror
</div>