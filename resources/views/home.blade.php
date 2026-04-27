@extends('layouts.app')

@include('partiel.navbar')

@section('content')

<div class="max-w p-3.5 mx-auto px-4">

    <img 
        src="https://www.easylunettes.fr/image2/en/images/banners/5fc33f1fd911da3e55d93547e20f1b2d.png?q=90" 
        alt="publicite" 
        class="w-full rounded-xl shadow mb-8"
    />

    <h1 class="text-3xl font-bold mb-6 text-center text-[#48184c]">
        Liste des Produits
    </h1>

    {{-- SEARCH --}}
    <div class="flex justify-center mb-10">
        <input 
            type="text" 
            id="searchInput"
            placeholder="Rechercher un produit..."
            class="w-full md:w-1/2 px-4 py-2 border rounded-full shadow focus:outline-none focus:ring-2 focus:ring-[#48184c]"
            onkeyup="searchProducts()"
        >
    </div>

    {{-- PRODUCTS --}}
    <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

        @foreach($products as $product)
            <div class="product-card bg-white p-5 rounded-2xl shadow-md hover:shadow-xl transition duration-300 text-center">

                <img 
                    src="{{ $product->image }}" 
                    alt="Product Image" 
                    class="w-50 h-40 object-fill mx-auto rounded-lg mb-4"
                >

                <h2 class="text-lg font-bold text-[#48184c] product-name">
                    {{ $product->name }}
                </h2>

                <p class="text-gray-500 mt-2 text-sm line-clamp-2">
                    {{ $product->description }}
                </p>

                <p class="mt-3 font-semibold text-black">
                    {{ $product->price }} TND
                </p>

                <a 
                    href="{{ route('products.show', $product->id) }}"
                    class="inline-block mt-4 px-4 py-2 bg-[#48184c] text-white rounded-lg hover:bg-purple-900 transition"
                >
                    Plus de détails
                </a>

            </div>
        @endforeach

    </div>
</div>

{{-- 🔥 DEBUG SCRIPT --}}
<script>
    // PRODUCTS DEBUG
    const products = @json($products);

    products.forEach(p => {
        console.log("Product ID:", p.id);
        console.log("Product Name:", p.name);
    });

    // USER DEBUG
    @if(auth()->check())
        const userId = {{ auth()->id() }};
        console.log("User ID:", userId);
    @else
        console.log("User not logged in");
    @endif

    // SEARCH FUNCTION
    function searchProducts() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            let name = card.querySelector('.product-name').textContent.toLowerCase();

            if (name.includes(input)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    }
</script>

@endsection