<x-app-layout>
    <div class="text-2xl text-red-500">Índice de articulos</div>
    <ul>
        @if (session('success'))
            <x-alert-success>
                {{ session('success') }}
            </x-alert-success>
        @endif

    </ul>
</x-app-layout>
