<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Workout Tracker</title>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-3xl mx-auto px-6 py-4">
            <h1 class="text-xl font-semibold text-gray-900">💪 Workout Tracker</h1>
        </div>
    </header>

    @if(session('success'))
    <div class="max-w-3xl mx-auto px-6 pt-4">
        <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg flex justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700">×</button>
        </div>
    </div>
    @endif

    <main class="max-w-3xl mx-auto px-6 py-8">
        @yield('content')
    </main>

</body>
</html>