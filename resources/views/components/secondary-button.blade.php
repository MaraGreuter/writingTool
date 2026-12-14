<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-[#84A98C] border  rounded-md font-semibold text-xs text-gray-700  uppercase tracking-widest shadow-sm hover:bg-[#52796F]  disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
