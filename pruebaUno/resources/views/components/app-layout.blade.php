<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
    <title>{{ config('app.name', 'Prueba1') }}</title>
</head>
<body class="bg-gray-100 text-gray-800">
<div class="min-h-screen flex flex-col">
    {{ $slot }}
</div>
</body>
</html>
