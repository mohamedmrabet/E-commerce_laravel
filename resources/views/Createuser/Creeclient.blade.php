@extends('layouts.app')

@section('content')

<div class="ml-64 p-6">

    <h1 class="text-3xl font-bold mb-6 text-[#48184c]">
        Ajouter Client
    </h1>

    <div class="bg-white p-6 rounded-lg shadow max-w-xl">

        <form action="/clients" method="POST" class="space-y-4">
            @csrf

            <input type="text" name="name" placeholder="Name"
                class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#48184c]">

            <input type="email" name="email" placeholder="Email"
                class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#48184c]">

            <input type="password" name="password" placeholder="Password"
                class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#48184c]">

            <input type="text" name="image" placeholder="Image URL"
                class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#48184c]">

            <button class="w-full bg-[#48184c] text-white py-2 rounded hover:bg-purple-900 transition">
                Enregister Client
            </button>

        </form>

    </div>

</div>

@endsection