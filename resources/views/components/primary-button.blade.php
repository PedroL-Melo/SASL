<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-green-800 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-green-900 active:bg-green-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-800 focus-visible:ring-offset-2 transition-colors duration-150']) }}>
  {{ $slot }}
</button>
