@props(['name', 'label', 'options', 'required' => false, 'placeholder' => '-- Pilih Salah Satu --'])

<div class="mb-4">
    <label for="{{ $name }}" class="block font-medium text-sm text-gray-700">
        {{ $label }} 
        @if($required) <span class="text-red-500">*</span> @endif
    </label>

    <select 
        id="{{ $name }}" 
        name="{{ $name }}" 
        @if($required) required @endif
        {{ $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full']) }}>

        <option value="">{{ $placeholder }}</option>

        @foreach($options as $key => $value)
            {{-- $key adalah value (misal: 'aktif'), $value adalah label (misal: 'Arsip Aktif') --}}
            <option value="{{ $key }}" {{ old($name) == $key ? 'selected' : '' }}>
                {{ $value }}
            </option>
        @endforeach
    </select>

    @error($name) 
        <span class="text-sm text-red-600">{{ $message }}</span> 
    @enderror
</div>