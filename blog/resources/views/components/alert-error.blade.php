@props([
        'titulo' => 'Mal'
    ])

<div
    role="alert"
    class="flex items-start gap-3 p-4 mb-6 rounded-xl border border-red-200 bg-red-50 text-red-800 shadow-sm"
>
    <div>
        <p class="font-semibold">{{ $titulo }}</p>
        <p class="text-sm text-red-700">{{ $slot }}</p>
    </div>
</div>
