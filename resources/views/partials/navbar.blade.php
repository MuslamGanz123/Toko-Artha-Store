<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                <span class="font-serif text-2xl md:text-3xl font-bold text-primary tracking-tight group-hover:text-accent transition-colors duration-300">Artha Store</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium text-text-primary hover:text-accent transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full">Home</a>
                <a href="{{ route('products.index') }}" class="text-sm font-medium text-text-primary hover:text-accent transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full">Produk</a>
                <a href="#categories" class="text-sm font-medium text-text-primary hover:text-accent transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full">Kategori</a>
                <a href="#about" class="text-sm font-medium text-text-primary hover:text-accent transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full">Tentang</a>
                <a href="#contact" class="text-sm font-medium text-text-primary hover:text-accent transition-colors duration-200 relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 hover:after:w-full">Kontak</a>
            </div>

            <!-- Right Side Actions -->
            <div class="hidden md:flex items-center space-x-6">
                <!-- Search -->
                <form action="{{ route('products.index') }}" method="GET" class="relative">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari produk..." 
                        value="{{ request('search') }}" 
                        class="w-48 lg:w-64 pl-10 pr-4 py-2 bg-gray-50 border border-border rounded-full text-sm focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all duration-200"
                    >
                    <svg class="w-4 h-4 text-text-secondary absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </form>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative text-text-primary hover:text-accent transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    @php
                        $cartCount = 0;
                        foreach (session('cart', []) as $item) {
                            $cartCount += $item['quantity'];
                        }
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 bg-accent text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- User Menu -->
                @auth
                    <div class="relative group">
                        <button class="flex items-center space-x-1 text-text-primary hover:text-accent transition-colors duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            <svg class="w-3 h-3 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="hidden group-hover:block absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg border border-border py-2 z-50 animate-scale-in">
                            <a href="{{ route('account.profile') }}" class="flex items-center px-4 py-2.5 text-sm text-text-primary hover:bg-accent-light hover:text-accent-dark transition-colors duration-200">
                                <svg class="w-4 h-4 mr-3 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profil
                            </a>
                            <a href="{{ route('account.orders') }}" class="flex items-center px-4 py-2.5 text-sm text-text-primary hover:bg-accent-light hover:text-accent-dark transition-colors duration-200">
                                <svg class="w-4 h-4 mr-3 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Pesanan Saya
                            </a>
                            <div class="border-t border-border my-1"></div>
                            <form action="{{ route('account.logout') }}" method="POST" class="block">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200 flex items-center">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('account.login') }}" class="text-sm font-medium text-text-primary hover:text-accent transition-colors duration-200">Masuk</a>
                    <a href="{{ route('account.register') }}" class="btn-primary !py-2 !px-5">Daftar</a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden space-x-4">
                <a href="{{ route('cart.index') }}" class="relative text-text-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 bg-accent text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>
                <button id="mobile-menu-btn" class="text-text-primary hover:text-accent transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-6 animate-slide-up">
            <div class="flex flex-col space-y-1 pt-4">
                <a href="{{ route('home') }}" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Home</a>
                <a href="{{ route('products.index') }}" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Produk</a>
                <a href="#categories" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Kategori</a>
                <a href="#about" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Tentang</a>
                <a href="#contact" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Kontak</a>

                <div class="border-t border-border my-2"></div>

                @auth
                    <a href="{{ route('account.profile') }}" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Profil</a>
                    <a href="{{ route('account.orders') }}" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Pesanan Saya</a>
                    <form action="{{ route('account.logout') }}" method="POST" class="px-4">
                        @csrf
                        <button type="submit" class="w-full text-left py-3 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200">Logout</button>
                    </form>
                @else
                    <a href="{{ route('account.login') }}" class="px-4 py-3 text-sm font-medium text-text-primary hover:bg-accent-light hover:text-accent-dark rounded-lg transition-colors duration-200">Masuk</a>
                    <a href="{{ route('account.register') }}" class="mx-4 mt-2 btn-primary text-center">Daftar</a>
                @endauth
            </div>
        </div>
    </div>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</nav>
