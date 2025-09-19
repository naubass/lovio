<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lovio - Chat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    @stack('styles')
</head>
<body class="bg-white text-gray-800">

    <!-- Konten Livewire -->
    <main class="p-4">
        {{ $slot }}
    </main>
    
    @stack('scripts')

    @livewireScripts
    
</body>
</html>
