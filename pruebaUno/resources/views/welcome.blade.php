<x-app-layout>
    {{-- ALERTA DE ÉXITO --}}
    @if (session('success'))
        <div class="alert-success">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
            </svg>
            <div>
                <p>¡Éxito!</p>
                <p>{{ session('success') }}</p>
            </div>
            <button onclick="this.parentElement.remove()">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    @endif

    <main class="flex-1 flex flex-col items-center justify-center px-4 py-8">
        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center">
            <h1 class="text-2xl font-bold mb-6">
                Elige una opción:
            </h1>

            <div class="space-y-4">
                <a href="{{ route('productos.index') }}">Ver los productos</a>
                <a href="{{ route('productos.create') }}">Crear un producto</a>
            </div>
        </div>
    </main>
</x-app-layout>
