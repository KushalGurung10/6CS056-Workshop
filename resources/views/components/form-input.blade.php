@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-4">

    <label
        for="{{ $name }}"
        class="block mb-1 font-medium text-gray-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200'
        ]) }}>

    @error($name)

    <p class="mt-1 text-sm text-red-600">
        {{ $message }}
    </p>

    @enderror

</div>