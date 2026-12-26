
<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-[#292929] border border-[#383838] rounded-md font-semibold text-xs text-white uppercase tracking-widest shadow-sm hover:bg-[#383838] focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
