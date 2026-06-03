<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de guardería - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; background-color: #fdfaf6; }
        .login-card { border: 2px solid #e7d8c9; background-color: #ffffff; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

<div class="login-card w-full max-w-[400px] rounded-2xl p-8 shadow-sm">
    <div class="text-center mb-8">
        <div class="inline-block bg-orange-50 p-3 rounded-full mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-orange-400" viewBox="0 0 20 20" fill="currentColor">                <path d="M10 2a4 4 0 100 8 4 4 0 000-8zM7 10a4 4 0 100 8 4 4 0 000-8zM13 10a4 4 0 100 8 4 4 0 000-8z" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-stone-700">Sistema de guardería</h1>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-stone-600 mb-1 ml-1">Usuario / Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                   class="w-full px-4 py-3 bg-stone-50 border-2 border-stone-100 rounded-xl outline-none focus:border-orange-200 transition-colors text-stone-700 @error('email') border-red-400 @enderror"
                   placeholder="admin@ejemplo.com">
            @error('email')
            <span class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-stone-600 mb-1 ml-1">Contraseña</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full px-4 py-3 bg-stone-50 border-2 border-stone-100 rounded-xl outline-none focus:border-orange-200 transition-colors text-stone-700 @error('password') border-red-400 @enderror"
                   placeholder="••••">
            @error('password')
            <span class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center justify-between px-1">
            <label class="flex items-center text-xs text-stone-500 cursor-pointer">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} class="mr-2 rounded border-stone-300 text-orange-400 focus:ring-orange-400">
                Recordarme
            </label>
            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-xs text-orange-400 font-bold hover:underline">¿Olvidaste la clave?</a>
            @endif
        </div>

        <button type="submit"
                class="w-full bg-[#5496a8] hover:bg-[#467d8c] text-white font-bold py-3.5 rounded-xl shadow-md transition-all active:scale-95">
            Entrar
        </button>
    </form>

    <div class="mt-8 text-center">
        <p class="text-xs text-stone-400 uppercase tracking-widest">Guardería Rayito de Sol</p>
    </div>
</div>

</body>
</html>
