@extends('layouts.app')

@section('content')

    <div class="ml-64 p-6">

        <h1 class="text-3xl font-bold mb-6 text-[#48184c]">
            Products List
        </h1>

        <div class="bg-white shadow rounded-lg overflow-hidden">

            <table class="w-full text-left">

                <thead class="bg-[#48184c] text-white">
                    <tr>
                        <th class="p-3">Image</th>
                        <th class="p-3">Nom</th>
                        <th class="p-3">Prix</th>
                        <th class="p-3">Stocke</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($products as $product)
                        <tr class="border-b hover:bg-gray-100">

                            <td class="p-3">
                                <img src="{{ $product->image }}" class="w-12 h-12 rounded object-cover">
                            </td>

                            <td class="p-3 font-semibold">
                                {{ $product->name }}
                            </td>

                            <td class="p-3">
                                {{ $product->price }} TND
                            </td>

                            <td class="p-3">
                                {{ $product->stock }}
                            </td>

                            <td class="p-3 flex justify-center gap-2">

                                <a href="{{ route('products.edit', $product->id) }}"
                                    class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                    Modifier
                                </a>
                                
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?')">
                                    
                                    @csrf
                                    @method('DELETE')
                                    
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                        Supprimer
                                    </button>
                                    
                                </form>
                                
                                <a href="/dashboard"
                                    class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                    Retour
                                </a>
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endsection