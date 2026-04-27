@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-linear-to-br from-purple-900 via-purple-800 to-black">

    <div class="w-full max-w-sm p-8 rounded-2xl backdrop-blur-md bg-white/10 border border-white/20 shadow-xl">

        <h1 class="text-3xl font-bold text-center text-white mb-6">
            Inscriez_vous
        </h1>

        <form method="POST" action="{{ route('signup') }}" class="space-y-5">
            @csrf

            <input 
                type="text"
                name="name" 
                placeholder="Enter ton nom..."
                class="w-full px-4 py-3 bg-white/20 text-white placeholder-gray-300 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-white"
            >
            <input 
                type="email" 
                name="email" 
                placeholder="Entrer l'email..."
                class="w-full px-4 py-3 bg-white/20 text-white placeholder-gray-300 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-white"
            >


            <input 
                type="password" 
                name="password" 
                placeholder="Mot de Passe"
                class="w-full px-4 py-3 bg-white/20 text-white placeholder-gray-300 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-white"
            >

            <button 
                type="submit"
                class="w-full bg-white text-purple-900 py-3 rounded-lg font-semibold hover:bg-gray-200 transition duration-200"
            >
                Crée un Compte
            </button>
        </form>

        <p class="text-center text-sm text-gray-200 mt-5">
            Avez_vous un compte déja? 
            <a href="/login" class="text-white font-semibold hover:underline">
                S'inscrire
            </a>
        </p>

    </div>

</div>
@endsection