<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ClientController extends Controller
{
    // Show all clients
    public function getUsers()
    {
        $clients = User::all();
        return view('getclient.getclient', compact('clients'));
    }

    // Create page
    public function create()
    {
        return view('client.create');
    }

    // Store client
    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password), // 🔥 important
            'image' => $request->image,
        ]);

        return redirect('/clients');
    }

    // Edit page
    public function edit($id)
    {
        $client = User::findOrFail($id);
        return view('client.edit', compact('client'));
    }

    // Update client
    public function update(Request $request, $id)
    {
        $client = User::findOrFail($id);

        $client->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password 
                ? bcrypt($request->password) 
                : $client->password,
            'image' => $request->image,
        ]);

        return redirect('/clients');
    }

    // Delete client
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect('/clients');
    }
}