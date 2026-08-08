@extends('layouts.app')

@section('title', 'Warenkorb')

@section('content')

<section class="max-w-7xl mx-auto px-6 py-20">

    <h1 class="text-5xl font-bold mb-12">
        🛒 Dein Warenkorb
    </h1>

    @if(count($cart))

        @php
            $total = 0;
        @endphp

        <div class="space-y-6">

            @foreach($cart as $item)

                @php
                    $total += $item['price'] * $item['quantity'];
                @endphp

                <div class="bg-slate-800 rounded-3xl p-6 flex items-center justify-between">

                    <div class="flex items-center gap-6">

                        <img
                            src="{{ asset('images/products/'.$item['image']) }}"
                            class="w-32 h-32 object-cover rounded-2xl">

                        <div>

                            <h2 class="text-2xl font-bold">
                                {{ $item['name'] }}
                            </h2>

                            <p class="text-slate-400 mt-2">
                                Menge:
                                {{ $item['quantity'] }}
                            </p>

                        </div>

                    </div>

                    <div class="text-right">

                        <p class="text-3xl font-bold text-blue-400 mb-5">

                            {{ number_format($item['price'] * $item['quantity'],2,',','.') }} €

                        </p>

                        <form action="{{ route('cart.remove',$item['id']) }}" method="POST">

                            @csrf

                            <button
                                class="bg-red-600 hover:bg-red-700 px-6 py-3 rounded-xl transition">

                                Entfernen

                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="mt-12 bg-slate-800 rounded-3xl p-8 flex justify-between items-center">

            <div>

                <p class="text-slate-400">
                    Gesamtsumme
                </p>

                <h2 class="text-5xl font-bold text-blue-400">

                    {{ number_format($total,2,',','.') }} €

                </h2>

            </div>

            <button
                class="bg-blue-600 hover:bg-blue-700 px-12 py-5 rounded-2xl text-xl font-bold transition">

                Zur Kasse →

            </button>

        </div>

    @else

        <div class="bg-slate-800 rounded-3xl p-20 text-center">

            <h2 class="text-4xl font-bold mb-6">

                Dein Warenkorb ist leer.

            </h2>

            <a href="/"
               class="bg-blue-600 hover:bg-blue-700 px-10 py-4 rounded-xl inline-block mt-5">

                Jetzt shoppen

            </a>

        </div>

    @endif

</section>

@endsection