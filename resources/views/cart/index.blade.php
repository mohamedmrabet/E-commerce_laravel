@extends('layouts.app')

@section('content')

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const cart = @json($cart);
            cart.forEach(item => {
                console.log("Product ID:", item.product?.id);
            });
        });
    </script>

    <div class="max-w-6xl mx-auto px-4 py-10">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-5">

                @php $total = 0; @endphp

                @foreach($cart as $item)

                    @php
                        $product = $item->product;
                    @endphp

                    @if($product)

                        @php
                            $subtotal = $product->price * $item->quantity;
                            $total += $subtotal;
                        @endphp

                        <div class="flex items-center justify-between bg-white shadow-sm border rounded-xl p-5">

                            <div class="flex items-center gap-5">

                                <img src="{{ $product->image }}" class="w-24 h-24 object-cover rounded-lg border">

                                <div>
                                    <h2 class="text-lg font-bold uppercase text-gray-800">
                                        {{ $product->name }}
                                    </h2>

                                    <p class="text-gray-600">
                                        {{ $product->price }} DT
                                    </p>

                                    <div class="flex items-center mt-3 border rounded-lg overflow-hidden w-fit">

                                        <form method="POST" action="{{ route('cart.decrease', $product->id) }}">
                                            @csrf
                                            <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200">-</button>
                                        </form>

                                        <span class="px-4 font-semibold">
                                            {{ $item->quantity }}
                                        </span>

                                        <form method="POST" action="{{ route('cart.increase', $product->id) }}">
                                            @csrf
                                            <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200">+</button>
                                        </form>

                                    </div>
                                </div>
                            </div>

                            <div class="text-right">
                                <form method="POST" action="{{ route('cart.destroy', $product->id) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">🗑</button>
                                </form>
                                <p class="mt-10 font-bold text-gray-800">
                                    {{ $subtotal }} DT
                                </p>

                            </div>
                        </div>

                    @else

                        <!-- PRODUCT NULL -->
                        <div class="bg-red-100 text-red-600 p-4 rounded-lg">
                            Produit supprimé ❌ (ID: {{ $item->product_id }})
                        </div>

                    @endif

                @endforeach

            </div>

            <!-- RIGHT SIDE -->
            <div class="bg-white border rounded-xl p-6 h-fit shadow-sm">

                <h2 class="text-lg font-bold mb-4">Résumé du panier</h2>

                <div class="flex justify-between mb-3 text-gray-600">
                    <span>Articles</span>
                    <span>{{ $total }} DT</span>
                </div>

                <div class="flex justify-between mb-3 text-gray-600">
                    <span>Livraison</span>
                    <span class="text-green-600 font-semibold">Gratuite</span>
                </div>

                <hr class="my-4">

                <div class="flex justify-between text-xl font-bold mb-6">
                    <span>Total</span>
                    <span>{{ $total }} DT</span>
                </div>

                <button class="w-full bg-black text-white py-3 rounded-lg hover:bg-gray-800">
                    Commander
                </button>

                <a href="{{ route('home') }}"
                    class="block text-center w-full border py-3 rounded-lg hover:bg-gray-100 mt-3">
                    Continuer vos achats
                </a>

            </div>

        </div>

    </div>

@endsection