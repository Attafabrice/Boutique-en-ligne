<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    // Afficher le formulaire de création
    public function create()
    {
    return view('admin.users.create');
    }

    // Enregistrer le nouvel utilisateur
    public function store(Request $request)
    {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'role' => 'required|in:client,admin',
    ]);

    // Créer l'utilisateur
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => bcrypt($data['password']), // hachage du mot de passe
        'role' => $data['role'],
        'is_active' => true, // actif par défaut
    ]);

    return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès !');
    }

    /**
     * Mettre à jour le rôle d'un utilisateur (admin / client).
     */
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|string|in:admin,client',
        ]);

        $user->role = $data['role'];
        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Rôle de l’utilisateur mis à jour.');
    }
    public function toggleStatus(User $user)
{
    if ($user->id === auth()->id()) {
        return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
    }

    $user->is_active = !$user->is_active;
    $user->save();

    return back()->with('success', 'Statut mis à jour.');
}
}

