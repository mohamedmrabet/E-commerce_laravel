


<div class="min-h-screen bg-gray-50 flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-lg p-8">

       
        <h1 class="text-3xl font-bold text-[#48184c] mb-8 text-center">
            Modifier le produit
        </h1>



        <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nom</label>
                <input type="text" name="name" value="{{ $product->name }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#48184c] focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#48184c]">{{ $product->description }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Prix (DT)</label>
                    <input type="number" name="price" value="{{ $product->price }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#48184c]">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Stocke</label>
                    <input type="number" name="stock" value="{{ $product->stock }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#48184c]">
                </div>
            </div>


            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Image</label>

                <div class="flex items-center gap-4 mb-3">
                    <img src="{{ $product->image }}"
                        class="w-24 h-24 object-cover rounded-xl border shadow-sm">
                </div>

                <input type="text" name="image" value="{{ $product->image }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#48184c]">
            </div>

            <div class="flex gap-4 pt-4">

                <button type="submit"
                    class="flex-1 bg-[#48184c] text-white py-3 rounded-xl font-semibold hover:opacity-90 transition">
                    Mettre à jour
                </button>

                <a href="{{ route('products.index') }}"
                    class="flex-1 text-center border border-gray-300 py-3 rounded-xl hover:bg-gray-100 transition">
                    Annuler
                </a>

            </div>

        </form>

    </div>
</div>
