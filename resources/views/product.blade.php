@extends('layouts.app')

@section('title', $product->name)

@section('content')

<section class="max-w-7xl mx-auto px-6 py-20">

    <a href="/" class="text-blue-400 hover:text-blue-300">
        ← Zurück zum Shop
    </a>

    <div class="grid lg:grid-cols-2 gap-16 mt-8">

        <div class="flex gap-6">

    <div class="flex flex-col gap-4">

        @for($i=0;$i<4;$i++)

            <img
                src="{{ asset('images/products/'.$product->image) }}"
                class="w-24 h-24 rounded-xl object-cover border border-slate-700 cursor-pointer hover:border-blue-500 transition">

        @endfor

    </div>

    <div class="flex-1 overflow-hidden rounded-3xl">

        <img
            src="{{ asset('images/products/'.$product->image) }}"
            alt="{{ $product->name }}"
            class="w-full rounded-3xl shadow-2xl hover:scale-110 transition duration-700 cursor-zoom-in">

    </div>

</div>

        <div>

            <span class="bg-blue-600 px-4 py-2 rounded-full text-sm">
                🔥 Bestseller
            </span>

            <h1 class="text-5xl font-black mt-6">
                {{ $product->name }}
            </h1>

            <p class="text-slate-400 text-xl mt-4">
                {{ $product->description }}
            </p>

            <div class="mt-6 flex items-center gap-2">

                <span class="text-yellow-400 text-xl">
                    ⭐⭐⭐⭐⭐
                </span>

                <span class="text-slate-500">
                    (128 Bewertungen)
                </span>

            </div>

            <p class="text-green-400 mt-6">
                ● Sofort lieferbar
            </p>

            <div class="text-5xl font-black text-blue-400 mt-10">
                {{ number_format($product->price,2,',','.') }} €
            </div>

        <form action="{{ route('cart.add', $product) }}" method="POST">
             @csrf

            <button
                 type="submit"
                 class="w-full bg-blue-600 hover:bg-blue-700 py-5 rounded-2xl text-2xl font-bold transition">
                 🛒 
            </button>
        </form>

            <div class="mt-12 border-t border-slate-700 pt-8">

                <h2 class="text-2xl font-bold mb-4">
                    Beschreibung
                </h2>

                <p class="text-slate-400 leading-8">

                    Dieses Produkt stammt aus unserem sorgfältig ausgewählten Sortiment.
                    Originalware, sicher verpackt und schnell geliefert.

                </p>

            </div>

        </div>

    </div>

</section>

@endsection