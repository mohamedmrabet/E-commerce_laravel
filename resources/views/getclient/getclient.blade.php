@extends('layouts.app')

@section('content')

<div class="ml-64 p-6">

    <h1 class="text-3xl font-bold mb-6 text-[#48184c]">
        Users List
    </h1>

    <div class="bg-white shadow rounded-lg overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-[#48184c] text-white">
                <tr>
                    <th class="p-3">Image</th>
                    <th class="p-3">Nom</th>
                    <th class="p-3">Email</th>
                    <th class="p-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody>

                @foreach($clients as $client)
                <tr class="border-b hover:bg-gray-100">

                    <td class="p-3">
                        <img src="{{ $client->image }}"
                             class="w-10 h-10 rounded-full object-cover">
                    </td>

                    <td class="p-3 font-semibold">
                        {{ $client->name }}
                    </td>

                    <td class="p-3 text-gray-600">
                        {{ $client->email }}
                    </td>

                    <td class="p-3 text-center flex justify-center gap-2">

                        <a href="/clients/{{ $client->id }}/edit"
                           class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                           Modifier
                        </a>
                        
                        <form action="/clients/{{ $client->id }}" method="POST"
                            onsubmit="return confirm('Delete this user?')">
                            
                            @csrf
                            @method('DELETE')
                            
                            <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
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