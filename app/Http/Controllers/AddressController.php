<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user->load('addresses');

        return view('addresses.index', ['user' => $user]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $user->addresses()->delete();

        foreach ($request->input('addresses', []) as $endereco) {
            if (! empty($endereco['cep'])) {
                $user->addresses()->create($endereco);
            }
        }

        return redirect()->route('profile.show')->with('status', 'Endereços atualizados com sucesso!');
    }
}