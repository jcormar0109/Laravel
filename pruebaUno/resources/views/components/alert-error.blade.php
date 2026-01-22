@props([
    'titulo' => 'Error'
])

<div class="alert-error" role="alert">
    <!-- Ícono de error -->
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M12 9v2m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z"/>
    </svg>

    <div class="alert-content">
        <p class="alert-title">{{ $titulo }}</p>
        <p class="alert-message">{{ $slot }}</p>
    </div>

    <!-- Botón cerrar -->
    <button type="button" onclick="this.parentElement.remove()">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>
