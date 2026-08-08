@extends('layouts.app')

@section('title', 'QUAGLE – Your Trading Card Universe')

@section('content')

<section class="relative min-h-[85vh] flex items-center overflow-hidden">

    <!-- Hintergrund -->

    <img
        src="{{ asset('images/hero/hero-bg.jpg') }}"
        class="absolute inset-0 w-full h-full object-cover"
        alt="Hero">

    <!-- Dunkler Overlay -->

    <div class="absolute inset-0 bg-slate-950/75"></div>

    <!-- Verlauf -->

    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/70 to-transparent"></div>

    <!-- Inhalt -->

    <div class="relative max-w-7xl mx-auto px-6 w-full">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <!-- LINKS -->

            <div>

                <span class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-violet-500/20 border border-violet-400/40 text-violet-300 mb-8">

                    ✨ Willkommen bei Quagle

                </span>

                <h1 class="text-6xl lg:text-7xl font-black leading-none mb-8">

                    YOUR TRADING CARD

                    <span class="block bg-gradient-to-r from-violet-400 to-cyan-400 bg-clip-text text-transparent">

                        UNIVERSE

                    </span>

                </h1>

                <p class="text-2xl text-slate-300 mb-6">

                    Booster • Displays • Singles • Zubehör

                </p>

                <p class="text-lg text-slate-400 max-w-xl mb-12">

                    Entdecke Pokémon, One Piece, Yu-Gi-Oh!, Magic,
                    Lorcana, Digimon und viele weitere Trading Card Games.

                </p>

                <div class="flex gap-5">

                    <a href="#"

                       class="px-10 py-5 rounded-2xl bg-violet-600 hover:bg-violet-500 transition shadow-xl shadow-violet-600/40 font-bold">

                        Jetzt shoppen →

                    </a>

                    <a href="#"

                       class="px-10 py-5 rounded-2xl border border-slate-600 hover:border-violet-500 transition">

                        Neuheiten

                    </a>

                </div>

            </div>

            <!-- RECHTS -->

            <div class="hidden lg:flex justify-center">

                <div class="relative">

                    <div class="absolute -inset-6 bg-violet-500 blur-3xl opacity-30 rounded-full"></div>

                    <div class="relative bg-slate-900/70 backdrop-blur-xl rounded-[32px] border border-slate-700 p-10 shadow-2xl">

                        <img

                            src="{{ asset('images/quagle-logo.png') }}"

                            class="w-56 mx-auto mb-8"

                            alt="Quagle">

                        <h2 class="text-center text-4xl font-black">

                            QUAGLE

                        </h2>

                        <p class="text-center text-slate-400 mt-3">

                            Buy • Collect • Trade • Play

                        </p>

                        <button

                            class="mt-8 w-full py-4 rounded-xl bg-violet-600 hover:bg-violet-500 transition font-bold">

                            Jetzt entdecken

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
<section class="py-10">

    <div class="max-w-7xl mx-auto px-6">

        <div class="h-px bg-gradient-to-r from-transparent via-slate-700 to-transparent"></div>

    </div>

</section>
<!-- ================= KATEGORIEN ================= -->

<section class="max-w-7xl mx-auto px-6 py-20">

    <h2 class="text-4xl font-bold mb-12">
        🔥 Beliebte Kategorien
    </h2>

    @php

        $categories = [

            ['pokemon','Pokémon'],

            ['onepiece','One Piece'],

            ['yugioh','Yu-Gi-Oh!'],

            ['magic','Magic'],

            ['lorcana','Lorcana'],

            ['digimon','Digimon'],

            ['unionarena','Union Arena'],

            ['zubehoer','Zubehör']

        ];

    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

        @foreach($categories as $category)

        <a href="#"
           class="group bg-slate-800 rounded-3xl overflow-hidden shadow-xl hover:-translate-y-2 hover:shadow-blue-500/30 transition duration-300">

            <img
                src="{{ asset('images/categories/'.$category[0].'.jpg') }}"
                alt="{{ $category[1] }}"
                class="w-full h-72 object-cover group-hover:scale-110 transition duration-500">

            <div class="p-6">

                <h3 class="text-2xl font-bold">
                    {{ $category[1] }}
                </h3>

                <p class="text-slate-400 mt-2">
                    Jetzt entdecken →
                </p>

            </div>

        </a>

        @endforeach

    </div>

</section>


<!-- ================= BESTSELLER ================= -->

<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="flex justify-between items-center mb-12">

        <h2 class="text-4xl font-bold">
            ⭐ Bestseller
        </h2>

        <a href="#" class="text-blue-400 hover:text-blue-300">
            Alle Produkte →
        </a>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

        @foreach($featuredProducts as $product)

       
 <a
    href="{{ route('product.show',$product->slug) }}"
    class="bg-slate-800 rounded-3xl overflow-hidden shadow-xl hover:shadow-blue-500/30 hover:-translate-y-2 transition-all duration-300 group block">

    <div class="relative overflow-hidden">

        <img
            src="{{ asset('images/products/'.$product->image) }}"
            alt="{{ $product->name }}"
            class="h-72 w-full object-cover group-hover:scale-110 transition duration-500">

        <span class="absolute top-4 left-4 bg-blue-600 text-white text-xs px-3 py-1 rounded-full font-semibold">
            🔥 Bestseller
        </span>

        <button class="absolute top-4 right-4 bg-slate-900/70 hover:bg-red-500 transition p-2 rounded-full">
            ❤️
        </button>

    </div>

    <div class="p-6">

        <h3 class="font-bold text-2xl mb-2">
            {{ $product->name }}
        </h3>

        <p class="text-slate-400 mb-3">
            {{ $product->description }}
        </p>

        <div class="flex items-center gap-1 text-yellow-400 text-sm mb-3">
            ⭐⭐⭐⭐⭐
            <span class="text-slate-500 ml-2">(128)</span>
        </div>

        <p class="text-green-400 text-sm mb-5">
            ● Auf Lager
        </p>

        <div class="flex justify-between items-center">

            <span class="text-3xl font-bold text-blue-400">
                {{ number_format($product->price,2,',','.') }} €
            </span>

            <form action="{{ route('cart.add', $product) }}" method="POST">
             @csrf

                <button
                     type="submit"
                     class="bg-blue-600 hover:bg-blue-700 w-14 h-14 rounded-2xl text-xl transition">
                     🛒
                </button>
            </form>

        </div>

    </div>

</a>

@endforeach

    </div>

</section>

@endsection
