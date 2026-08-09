<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="font-sans antialiased bg-background text-text-primary">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-accent/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-accent/5 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-md w-full relative z-10">
            <div class="bg-white rounded-2xl border border-border shadow-lg shadow-gray-200/50 p-8 md:p-10">
                <div class="text-center mb-10">
                    <a href="{{ route('home') }}" class="inline-block mb-2">
                        <span class="font-serif text-3xl font-bold text-primary">Artha Store</span>
                    </a>
                    <h2 class="text-2xl font-serif font-bold text-text-primary mt-4">Panel Admin</h2>
                    <p class="mt-2 text-sm text-text-secondary">Masuk untuk mengelola toko</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-start">
                        <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-text-primary mb-2">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            value="{{ old('email') }}" 
                            required
                            autofocus
                            class="input-field"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-text-primary mb-2">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            required
                            class="input-field"
                        >
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                id="remember" 
                                class="h-4 w-4 text-accent border-border rounded focus:ring-accent"
                            >
                            <label for="remember" class="ml-2 block text-sm text-text-secondary">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="w-full btn-primary !py-3">
                        Masuk
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-border text-center">
                    <p class="text-sm text-text-secondary">
                        <a href="{{ route('home') }}" class="text-accent hover:text-accent-dark font-medium transition-colors duration-200">&larr; Kembali ke Website</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
