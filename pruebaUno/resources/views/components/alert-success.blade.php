<div
    role="alert"
    class="flex items-start gap-4 p-4 mb-6 rounded-lg border-l-4 border-green-500 bg-green-50 shadow-md max-w-2xl mx-auto transition-transform transform hover:scale-105"
>
    <!-- Ícono de éxito -->
    <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M5 13l4 4L19 7"></path>
    </svg>

    <div class="flex-1">
        <p class="font-semibold text-green-800 text-lg">¡Éxito!</p>
        <p class="text-green-700 mt-1 text-sm">{{ $slot }}</p>
    </div>

    <!-- Botón de cerrar -->
    <button type="button" class="text-green-500 hover:text-green-700 ml-3" onclick="this.parentElement.remove()">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>
