{{-- ===== NAVBAR ===== --}}
<nav class="sticky top-0 z-50 bg-white border-b border-slate-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-futbol text-white text-sm"></i>
                </div>
                <span class="font-bold text-lg text-slate-800">Sport<span class="text-green-600">Book</span></span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('venues.index') }}" class="text-sm font-medium text-slate-600 hover:text-green-600 transition-colors">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm sân
                </a>
                <a href="{{ route('match.index') }}" class="text-sm font-medium text-slate-600 hover:text-green-600 transition-colors">
                    <i class="fa-solid fa-people-group mr-1"></i> Tìm người chơi
                </a>
                <a href="{{ route('partner.register') }}" class="text-sm font-medium text-green-600 hover:text-green-700 transition-colors">
                    <i class="fa-solid fa-handshake mr-1"></i> Trở thành Đối tác
                </a>
                @auth
                    <a href="{{ route('chat.index') }}" class="relative text-slate-600 hover:text-green-600 transition-colors">
                        <i class="fa-solid fa-comment-dots text-lg"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">3</span>
                    </a>
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2">
                            <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->full_name).'&background=16a34a&color=fff' }}"
                                 class="w-8 h-8 rounded-full object-cover border-2 border-green-500" alt="Avatar">
                            <span class="text-sm font-semibold text-slate-700">{{ auth()->user()->full_name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                        </button>
                        <div x-show="open" @click.outside="open = false"
                             class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1 z-50">
                            <a href="{{ route('bookings.history') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-calendar-check w-4"></i> Lịch đặt sân
                            </a>
                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                                <i class="fa-solid fa-user w-4"></i> Hồ sơ cá nhân
                            </a>
                            <hr class="my-1 border-slate-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                                    <i class="fa-solid fa-right-from-bracket w-4"></i> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary text-sm py-2">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm py-2">Đăng ký</a>
                @endauth
            </div>

            {{-- Mobile menu button --}}
            <button class="md:hidden text-slate-600" id="mobile-menu-btn">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="md:hidden hidden border-t border-slate-100 bg-white px-4 py-3 space-y-2" id="mobile-menu">
        <a href="{{ route('venues.index') }}" class="block py-2 text-sm font-medium text-slate-600">
            <i class="fa-solid fa-magnifying-glass mr-2"></i>Tìm sân
        </a>
        <a href="{{ route('match.index') }}" class="block py-2 text-sm font-medium text-slate-600">
            <i class="fa-solid fa-people-group mr-2"></i>Tìm người chơi
        </a>
    </div>
</nav>
