<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'in:client,admin'],
            'admin_code' => ['nullable', 'string'],
        ]);

        $role = 'client';

        if ($data['role'] === 'admin') {
            $expectedCode = (string) env('ADMIN_REGISTER_CODE', '');
            $providedCode = (string) ($data['admin_code'] ?? '');

            if ($expectedCode === '' || !hash_equals($expectedCode, $providedCode)) {
                return back()
                    ->withErrors(['admin_code' => 'Code admin invalide.'])
                    ->withInput();
            }

            $role = 'admin';
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('products.index')->with('success', 'Compte créé avec succès.');
    }
}

