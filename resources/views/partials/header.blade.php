<nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-primary tracking-tight cursor-pointer hover:opacity-80 transition-opacity font-serif flex items-center gap-2">
                    <i class="ri-restaurant-2-line text-yellow-600"></i>
                    Rasa Nusantara
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary transition-colors font-medium">Beranda</a>
                <a href="{{ route('home') }}#jelajahi" class="text-gray-700 hover:text-primary transition-colors font-medium">Resep</a>
                <a href="{{ route('home', ['category' => 'review-makanan']) }}#jelajahi" class="text-gray-700 hover:text-primary transition-colors font-medium">Review</a>
                <a href="#footer" class="text-gray-700 hover:text-primary transition-colors font-medium">Kontak</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="bg-yellow-600 text-white px-5 py-2.5 rounded-full font-medium hover:bg-yellow-700 transition-colors flex items-center gap-2 shadow-sm">
                        <i class="ri-dashboard-line"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="border-2 border-primary text-primary px-5 py-2 rounded-full font-medium hover:bg-primary hover:text-white transition-colors flex items-center gap-2">
                        <i class="ri-user-line"></i> Masuk
                    </a>
                @endauth
            </div>

            <div class="flex items-center md:hidden">
                <button type="button" class="text-gray-500 hover:text-gray-700 focus:outline-none p-2">
                    <i class="ri-menu-line text-2xl"></i>
                </button>
            </div>
        </div>
    </div>
</nav>