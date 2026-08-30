<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        if (! auth()->user()->is_admin) {
            abort(403, 'Apenas administradores podem acessar esta página.');
        }
        $search = $request->query('search');

        $users = User::query()
            ->where('is_admin', false)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(5);

        return view('usuarios.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (! auth()->user()->is_admin) {
            abort(403, 'Apenas administradores podem acessar esta página.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'cpf' => 'nullable|string|max:14',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'cpf' => $request->cpf,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
        ]);

        return redirect()->route('usuarios.index')->with('status', 'Usuário criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        if (! auth()->user()->is_admin) {
            abort(403, 'Apenas administradores podem acessar esta página.');
        }

        $user->load('addresses');

        return view('usuarios.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            if (! auth()->user()->is_admin) {
        abort(403, 'Apenas administradores podem acessar esta página.');
    }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'cpf' => 'nullable|string|max:14',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            
        ]);

        $user->update($request->only(['name', 'email', 'cpf', 'phone', 'birth_date']));

            $user->addresses()->delete();

        foreach ($request->input('addresses', []) as $endereco) {
            if (! empty($endereco['cep'])) {
                $user->addresses()->create($endereco);
            }
        }

        return redirect()->route('usuarios.index')->with('status', 'Usuário atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
