@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

    <h2 class="text-2xl font-bold mb-6 text-[#48184c]">
        Ajouter Produit
    </h2>

    <form action="/products" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Name"
            class="w-full border p-2 rounded" required>

        <textarea name="description" placeholder="Description"
            class="w-full border p-2 rounded" required></textarea>

        <input type="number" name="price" placeholder="Price"
            class="w-full border p-2 rounded" required>

        <input type="number" name="stock" placeholder="Stock"
            class="w-full border p-2 rounded" required>

        <input type="text" name="image" placeholder="Image URL"
            class="w-full border p-2 rounded" required>

        <button
            class="w-full bg-[#48184c] text-white py-3 rounded-lg hover:bg-purple-900">
            Enregister Produit
        </button>
    </form>

</div>

@endsection