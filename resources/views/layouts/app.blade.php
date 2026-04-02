<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Application' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-black">
    <div class="mx-auto max-w-6xl px-4 py-6">
        <div class="mb-6 flex flex-col gap-4 rounded bg-white p-4 text-black shadow-sm md:flex-row md:items-center md:justify-between">
            <div>
                <a href="{{ route('dashboard') }}" class="text-2xl font-bold">Gestion Etudiants</a>
            </div>

            @auth
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-sm">Dashboard</a>
                    <a href="{{ route('students.index') }}" class="btn btn-sm">Etudiants</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm bg-gray-200 text-black">Deconnexion</button>
                    </form>
                </div>
            @endauth
        </div>

        @if (session('success'))
            <div class="mb-4 rounded bg-green-100 p-3 text-green-900">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
