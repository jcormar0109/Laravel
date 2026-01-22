<x-app-layout>
    <main class="flex-1 flex items-center justify-center">
        <p>La fruta: {{$id}} ha sido eliminada</p>
        <a href="{{ route('index') }}"
           class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
            Volver
        </a>
    </main>
</x-app-layout>
