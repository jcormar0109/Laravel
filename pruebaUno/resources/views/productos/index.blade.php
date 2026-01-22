<x-app-layout>
    <main class="flex-1 flex items-center justify-center">
        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center">
            <h1 class="text-2xl font-bold">
                Lista de productos:
            </h1>

            <article>
                <p>Manzana</p>
                <p>20€</p>
                <a href="{{ route('productos.edit',['id' => "Manzana"]) }}"
                   class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                    Editar
                </a>
                <a href="{{ route('productos.destroy',['id' => "Manzana"]) }}"
                   class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                    Borrar
                </a>
            </article>
            <article>
                <p>Pera</p>
                <p>10€</p>
                <a href="{{ route('productos.edit',['id' => "Pera"]) }}"
                   class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                    Editar
                </a>
                <a href="{{ route('productos.destroy',['id' => "Pera"]) }}"
                   class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                    Borrar
                </a>
            </article>
            <article>
                <p>Platano</p>
                <p>15€</p>
                <a href="{{ route('productos.edit', ['id' => "Platano"]) }}"
                   class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                    Editar
                </a>
                <a href="{{ route('productos.destroy',['id' => "Platano"]) }}"
                   class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                    Borrar
                </a>
            </article>
        </div>
        <br>
        <a href="{{ route('index') }}"
           class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
           Volver
        </a>
    </main>
</x-app-layout>
