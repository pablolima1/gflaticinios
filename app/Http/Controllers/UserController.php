<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct(private User $user)
    {
    }

    public function index()
    {
        $usuarios = $this->user->paginate(10);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('pages.auth.signup', ['title' => 'Cadastrar Usuário']);
    }

    public function store(Request $request, CreateNewUser $createNewUser)
    {
        $usuario = $createNewUser->create($request->only('name', 'email', 'password', 'password_confirmation'));

        return redirect()->route('signup')->with('success', "Usuário {$usuario->name} criado com sucesso!");
    }

    public function update(Request $request, User $usuario)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($usuario->id)],
        ]);

        $usuario->update($validatedData);

        return redirect()->route('usuarios.index')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuário removido com sucesso!');
    }
}
