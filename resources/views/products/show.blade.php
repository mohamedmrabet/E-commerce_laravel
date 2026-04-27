@extends('layouts.app')

@section('content')



    <div x-data="{
                open: @json(session('success') ?? false),
                productId: {{ $product->id }},
                userId: {{ auth()->id() ?? 'null' }}
            }" x-init="
                console.log('Modal open:', open);
                console.log('Product ID:', productId);
                console.log('User ID:', userId);
             " class="max-w-7xl mx-auto px-6 py-10">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <div class="bg-gray-100 flex items-center justify-center p-10 rounded-lg">
                <img src="{{ $product->image }}" class="max-h-[350px] object-contain">
            </div>

            <div class="space-y-4">

                <h1 class="text-2xl font-bold">{{ $product->name }}</h1>

                <p class="text-gray-600 text-sm">
                    {{ $product->description }}
                </p>

                <p class="text-gray-400 text-xs">
                    Référence: {{ $product->reference }}
                </p>

                <div class="flex items-center gap-3">
                    <span class="text-xl font-semibold">
                        {{ $product->price }} DT
                    </span>
                </div>

                <div class="space-y-2 text-sm border-t pt-4">
                    <div class="text-green-600">
                        🚚 Livraison GRATUITE
                    </div>

                    @if($product->stock == 0)
                        <div class="text-red-500">
                            ✖ En rupture
                        </div>
                    @endif
                </div>

                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <button type="submit" onclick="console.log('Product ID:', {{ $product->id }})"
                        class="w-full bg-gray-700 text-white py-3 rounded-md hover:bg-gray-800">
                        AJOUTER AU PANIER
                    </button>
                </form>

                <p class="text-sm text-gray-600">
                    Besoin d'aide ?
                    <span class="underline">Messenger</span>
                    <span class="font-semibold">70284274</span>
                </p>
            </div>
        </div>

        <!-- MODAL -->
        <div x-show="open" x-cloak x-transition
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

            <div class="bg-white w-full max-w-md p-6 rounded-lg relative text-center">

                <!-- CLOSE -->
                <button @click="open = false" class="absolute top-3 right-3 text-gray-500 text-xl">
                    ✕
                </button>

                <!-- MESSAGE -->
                <h2 class="text-lg font-semibold mb-4">
                    Produit ajouté au panier 🎉
                </h2>

                <!-- PRODUCT -->
                <div class="flex flex-col items-center gap-3 mb-6">
                    <img src="{{ $product->image }}" class="w-28 h-28 object-contain">

                    <p class="font-medium">{{ $product->name }}</p>
                    <p class="text-gray-600">{{ $product->price }} DT</p>
                </div>

                <!-- BUTTONS -->
                <div class="flex flex-col gap-3">

                    <a href="{{ route('cart.index') }}" class="bg-black text-white py-2 rounded-md hover:bg-gray-800">
                        Commander
                    </a>

                    <button @click="open = false" class="border border-black py-2 rounded-md">
                        Continuer vos achats
                    </button>

                </div>

            </div>
        </div>

    </div>

@endsection