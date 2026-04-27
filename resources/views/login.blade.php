@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-linear-to-br from-purple-900 via-purple-800 to-black">
    
    <div class="w-full max-w-sm p-8 rounded-2xl backdrop-blur-md bg-white/10 border border-white/20 shadow-xl">
        
        <h1 class="text-3xl font-bold text-center text-white mb-6">
            Connectez-vous
        </h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-5" id="loginForm">
            @csrf


            <input 
                type="email" 
                name="email" 
                placeholder="Email"
                class="w-full px-4 py-3 bg-white/20 text-white placeholder-gray-300 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-white"
                id="email"
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Password"
                class="w-full px-4 py-3 bg-white/20 text-white placeholder-gray-300 border border-white/30 rounded-lg focus:outline-none focus:ring-2 focus:ring-white"
            >

         
            <button 
                type="submit"
                class="w-full bg-white text-purple-900 py-3 rounded-lg font-semibold hover:bg-gray-200 transition duration-200"
            >
                Connexion
            </button>

            <a 
                href="/signup"
                class="block text-center w-full bg-transparent border border-white text-white py-3 rounded-lg hover:bg-white hover:text-purple-900 transition duration-200"
            >
                S'inscrire
            </a>

        </form>

    </div>

</div>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const nameInput = document.getElementById("name");
    const rememberMe = document.getElementById("rememberMe");
    const form = document.getElementById("loginForm");

    // Load saved name
    const savedName = localStorage.getItem("user_name");

    if (savedName) {
        nameInput.value = savedName;
        rememberMe.checked = true;
    }

    // Save on submit
    form.addEventListener("submit", function () {

        if (rememberMe.checked) {
            localStorage.setItem("user_name", nameInput.value);
        } else {
            localStorage.removeItem("user_name");
        }

    });

});
</script>

@endsection