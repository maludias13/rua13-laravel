<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user->load('addresses');

        $addressesJson = $user->addresses->map(fn ($a) => [
            'cep' => $a->cep,
            'street' => $a->street,
            'number' => $a->number,
            'neighborhood' => $a->neighborhood,
            'city' => $a->city,
            'state' => $a->state,
            'complement' => $a->complement,
        ])->values()->toJson();

        return view('addresses.index', [
            'user' => $user,
            'addressesJson' => $addressesJson,
        ]);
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

        return redirect()->route('profile.perfil')->with('status', 'Endereços atualizados com sucesso!');
    }
}