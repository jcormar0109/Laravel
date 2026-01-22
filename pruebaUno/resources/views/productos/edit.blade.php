<x-app-layout>
    <main class="flex-1 flex items-center justify-center">
        <form method="post" action="{{route('productos.update', compact('id'))}}">
            @csrf
            @method('put')
            <label>Nombre:</label>
            <input value="{{$id}}" name="nombre" id="nombre">
            <br>
            @error('nombre')
            <div class="text-red-400">{{$message}}</div>
            @enderror
            <label>Precio:</label>
            <input value="{{$precio}}" name="precio" id="precio">
            <br>
            @error('precio')
            <div class="text-red-400">{{$message}}</div>
            @enderror
            <button type="submit">Actualizar</button>
        </form>
        <a href="{{ route('index') }}"
           class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
            Volver
        </a>
    </main>
</x-app-layout>
