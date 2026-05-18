<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-red-600 hover:bg-red-500 text-white font-extrabold text-xs uppercase tracking-widest rounded-xl shadow-lg shadow-red-600/20 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>

