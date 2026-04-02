<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-white text-black">
    <form method="POST" action="{{ route('login.submit') }}" class="w-full max-w-sm space-y-4 rounded bg-white p-6 text-black shadow-sm">
        @csrf

        <h1 class="text-center text-2xl font-bold">Connexion</h1>

        @if ($errors->any())
            <div class="text-red-500">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full rounded bg-gray-100 p-2 text-black"
                required
            >
        </div>

        <div>
            <label>Mot de passe</label>
            <input
                type="password"
                name="password"
                class="w-full rounded bg-gray-100 p-2 text-black"
                required
            >
        </div>

        <div>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember">
                <span>Se souvenir de moi</span>
            </label>
        </div>

        <button type="submit" class="w-full rounded bg-black p-2 text-white">
            Connexion
        </button>
    </form>
</body>
</html>
