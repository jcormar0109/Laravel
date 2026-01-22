<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded-2xl shadow-lg">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Crear Artículo</h1>

        <form method="POST" action="{{ route('articulos.store') }}" class="space-y-6">
            @csrf

            {{-- Título --}}
            <div>
                <label for="title" class="block text-gray-700 font-semibold mb-2">
                    Título
                </label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title') }}"
                    placeholder="Ingresa el título del artículo"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-indigo-500
                           focus:border-indigo-500 transition"
                >

                @error('title')
                <x-alert-error titulo="Error">
                    {{ $message }}
                </x-alert-error>
                @enderror
            </div>

            {{-- Contenido --}}
            <div>
                <label for="content" class="block text-gray-700 font-semibold mb-2">
                    Contenido
                </label>

                <textarea
                    name="content"
                    id="content"
                    rows="6"
                    placeholder="Escribe el contenido aquí..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg
                           focus:outline-none focus:ring-2 focus:ring-indigo-500
                           focus:border-indigo-500 transition resize-none"
                >{{ old('content') }}</textarea>

                @error('content')
                <x-alert-error titulo="Error">
                    {{ $message }}
                </x-alert-error>
                @enderror
            </div>

            {{-- Botón --}}
            <button
                type="submit"
                class="w-full bg-indigo-600 text-white font-semibold py-3
                       rounded-lg shadow-md hover:bg-indigo-700 transition"
            >
                Enviar
            </button>
        </form>
    </div>
</x-app-layout>
