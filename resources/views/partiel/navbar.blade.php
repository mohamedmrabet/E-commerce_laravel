<nav class="bg-white shadow-md px-6 py-3 flex items-center justify-between">

    <div class="text-2xl font-bold text-[#48184c]">
        Glas_ses
    </div>

    <div class="flex items-center gap-6">

        <!-- CART ICON -->
        <a href="{{ route('cart.index') }}" class="relative">
            <!-- Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-7 w-7 black" 
                 fill="none" 
                 viewBox="0 0 24 24" 
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-6-9v9"/>
            </svg>

            <!-- Badge (optional dynamic count) -->
            @if(session('cart'))
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full">
                    {{ count(session('cart')) }}
                </span>
            @endif
        </a>

        @auth
            <span class="text-gray-700 font-medium">
                Bienvenue, {{ Auth::user()->name }}
            </span>

            <div class="w-9 h-9 rounded-full bg-[#48184c] text-white flex items-center justify-center font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-500 hover:underline">
                    Deconnexion
                </button>
            </form>
        @endauth

        @guest
            <a href="/login" class="text-[#48184c] font-medium hover:underline">
                Se connecter
            </a>

            <a href="/signup" class="bg-[#48184c] text-white px-4 py-2 rounded-lg hover:opacity-90">
                S'inscrire
            </a>
        @endguest

    </div>

</nav>