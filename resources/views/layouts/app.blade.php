<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'OrbitCRM')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
    <div class="mx-auto max-w-7xl px-6 py-8">
        <header class="mb-8 flex items-center justify-between gap-6">
            <div>
                <p class="text-sm uppercase tracking-[0.4em] text-cyan-400">OrbitCRM</p>
                <h1 class="text-3xl font-semibold">@yield('page_title', 'Customer Relationship Control Center')</h1>
            </div>
            <nav class="flex gap-4 text-sm">
                <a href="{{ route('contacts.index') }}" class="text-slate-300 hover:text-white">Contacts</a>
            </nav>
        </header>

        @yield('content')
    </div>
</body>
</html>
