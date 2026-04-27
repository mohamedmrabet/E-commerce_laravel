<div class="flex">


    <aside class="w-64 h-screen bg-[#48184c] text-white fixed left-0 top-0 p-5">

        <h1 class="text-2xl font-bold mb-10">
            Glas_ses
        </h1>

        <nav class="space-y-3">

            <a href="/dashboard" 
               class="block px-3 py-2 rounded hover:bg-purple-900 transition">
                Tableau de board
            </a>

            <a href="/client" 
               class="block px-3 py-2 rounded hover:bg-purple-900 transition">
                Clients
            </a>
            <a href="/products" 
               class="block px-3 py-2 rounded hover:bg-purple-900 transition">
                Produits
            </a>

            <a href="/products/create" 
               class="block px-3 py-2 rounded hover:bg-purple-900 transition">
                + Ajouter Produit
            </a>

        </nav>


        <div class="absolute bottom-5 left-5 text-sm text-gray-300">
          <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500 hover:underline">
                    Déconnexion
                </button>
            </form>
        </div>

    </aside>
  

</div>