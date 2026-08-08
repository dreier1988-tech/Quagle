<header class="sticky top-0 z-50 bg-slate-950/90 backdrop-blur border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-24">

            <!-- Logo -->
            <a href="/" class="flex items-center gap-4">

                <img
                    src="{{ asset('images/quagle-logo.png') }}"
                    class="w-16 h-16 object-contain"
                    alt="Quagle">

                <div>
                    <h1 class="text-3xl font-black tracking-wide">
                        QUAGLE
                    </h1>

                    <p class="text-slate-400 text-sm">
                        Your Trading Card Universe
                    </p>
                </div>

            </a>

            <!-- Navigation -->
            <nav class="hidden lg:flex items-center gap-10">

                <a href="/" class="hover:text-blue-400 transition">
                    Home
                </a>

                <a href="#" class="hover:text-blue-400 transition">
                    Shop
                </a>

                <a href="#" class="hover:text-blue-400 transition">
                    Pokémon
                </a>

                <a href="#" class="hover:text-blue-400 transition">
                    One Piece
                </a>

                <a href="#" class="hover:text-blue-400 transition">
                    Yu-Gi-Oh!
                </a>

                <a href="#" class="hover:text-blue-400 transition">
                    Magic
                </a>

                <a href="#" class="hover:text-blue-400 transition">
                    Lorcana
                </a>

            </nav>

            <!-- Icons -->
            <div class="flex items-center gap-6 text-2xl">

                <button class="hover:text-blue-400 transition">
                    🔍
                </button>

                <button class="hover:text-pink-500 transition">
                    ❤️
                </button>

                <button class="hover:text-blue-400 transition">
                    👤
                </button>

                <a href="{{ route('cart.index') }}"
                   class="relative hover:text-blue-400 transition">

                    🛒

                    @php
                        $count = count(session('cart', []));
                    @endphp

                    @if($count > 0)
                        <span
                            class="absolute -top-2 -right-3 bg-blue-600 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center">
                            {{ $count }}
                        </span>
                    @endif

                </a>

            </div>

        </div>

    </div>
</header>