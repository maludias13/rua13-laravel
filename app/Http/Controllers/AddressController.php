<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses;

        return view('profile.perfil', ['addresses' => $addresses]);
    }

    public function create()
    {
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->rules());

        $request->user()->addresses()->create($request->all());

        return redirect()->route('profile.perfil')->with('status', 'Endereço adicionado com sucesso!');
    }

    public function edit(Address $address)
    {
        if (! auth()->user()->is_admin) {
        abort(403, 'Apenas administradores podem acessar esta página.');
        }
        $this->autorizar($address);

        return view('addresses.edit', ['address' => $address]);
    }

    public function update(Request $request, Address $address)
    {
        if (! auth()->user()->is_admin) {
        abort(403, 'Apenas administradores podem acessar esta página.');
        }
        $this->autorizar($address);

        $request->validate($this->rules());

        $address->update($request->all());

        return redirect()->route('profile.perfil')->with('status', 'Endereço atualizado com sucesso!');
    }

    public function destroy(Address $address)
    {
        if (! auth()->user()->is_admin) {
        abort(403, 'Apenas administradores podem acessar esta página.');
        }
        $this->autorizar($address);

        $address->delete();

        return redirect()->route('profile.perfil')->with('status', 'Endereço removido com sucesso!');
    }

    private function autorizar(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403, 'Você não tem permissão para gerenciar este endereço.');
        }
    }

    private function rules(): array
    {
        return [
            'label' => 'nullable|string|max:255',
            'cep' => 'required|string|max:9',
            'street' => 'nullable|string|max:255',
            'number' => 'nullable|string|max:20',
            'neighborhood' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:2',
            'complement' => 'nullable|string|max:255',
        ];
    }
}