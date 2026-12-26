@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-red-500 text-start text-base font-medium text-white bg-[#292929] focus:outline-none focus:text-orange-400 focus:bg-[#333333] focus:border-orange-500 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-300 hover:text-orange-400 hover:bg-[#292929] hover:border-orange-500 focus:outline-none focus:text-orange-400 focus:bg-[#292929] focus:border-orange-500 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
