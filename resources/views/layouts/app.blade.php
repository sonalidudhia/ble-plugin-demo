<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Tracker Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
    @stack('styles')
</head>

<body>
    {{ $slot }}
    @livewireScripts
</body>

</html>