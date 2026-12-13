<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Online Library Kelompok 5</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-sky-100 via-blue-50 to-sky-200 min-h-screen flex items-center justify-center p-4 antialiased">

    <!-- Container Card Login -->
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-sky-100 overflow-hidden relative p-8">
        
        <!-- Tombol Kembali ke Landing Page -->
        <a href="/" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-blue-600 transition mb-6 bg-slate-100 hover:bg-blue-50 px-3 py-1.5 rounded-full">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Beranda</span>
        </a>

        <!-- Header Modal / Sesuai Figma HELLO, DEAR -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center p-3.5 bg-blue-600 text-white rounded-2xl shadow-lg shadow-blue-500/30 mb-3">
                <i data-lucide="book-open" class="w-8 h-8"></i>
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">HELLO, DEAR</h2>
            <p class="text-slate-500 text-xs mt-1">Masuk ke akun Anda untuk mulai memesan & meminjam buku.</p>
        </div>

        <!-- Pesan Error / Status Session -->
        @if ($errors->any())
            <div class="mb-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="flex items-center gap-1.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $error }}</span>
                    </p>
                @endforeach
            </div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email / Username -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Username / Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nama@email.com" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold text-slate-700">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                            Forgot Password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span class="text-xs text-slate-600 font-medium">Ingat saya di perangkat ini</span>
                </label>
            </div>

            <!-- Tombol LOGIN -->
            <button type="submit" 
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold py-3.5 rounded-xl text-xs tracking-wider uppercase shadow-lg shadow-slate-900/20 hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 mt-2 flex items-center justify-center gap-2">
                <i data-lucide="log-in" class="w-4 h-4"></i>
                <span>LOGIN</span>
            </button>
        </form>

        <!-- Ilustrasi Buku di Bawah Card (Gaya Figma) -->
        <div class="mt-6 text-center">
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=400&auto=format&fit=crop" alt="Ilustrasi Buku" class="w-36 h-20 object-cover rounded-xl mx-auto shadow-sm opacity-80">
        </div>

        <!-- Footer Card (Register Link) -->
        <div class="mt-6 pt-6 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-500">
                Belum punya akun perpustakaan? 
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">
                    Daftar Sekarang
                </a>
            </p>
        </div>

    </div>

    <!-- Initialize Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>