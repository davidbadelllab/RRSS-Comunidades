<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class UserManagementController extends Controller
{
    public function index()
    {
        return Inertia::render('Users/Index', [
            'users' => User::with('roles')->paginate(10),
            'roles' => Role::all()
        ]);
    }

    public function create()
{
    return Inertia::render('Users/Create', [
        'roles' => Role::all(),
        'communities' => Community::all()
    ]);
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array'],
            'community_id' => ['required', 'exists:communities,id'] // Validación para la comunidad
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'community_id' => $request->community_id,
        ]);

        foreach($request->roles as $role) {
            $user->assignRole($role);
        }

        return redirect()->route('users.index');
    }

    public function edit(User $user)
    {
        return Inertia::render('Users/Edit', [
            'user' => $user->load('roles', 'communities'),
            'roles' => Role::all(),
            'communities' => Community::all()
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'roles' => ['required', 'array'],
            'community_id' => ['required', 'exists:communities,id']
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'community_id' => $request->community_id,
        ]);

        if ($request->password) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()]
            ]);

            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        $user->roles()->sync($request->roles);

        return redirect()->route('users.index');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index');
    }

    private function extractMentions($content)
{
    preg_match_all('/@([a-zA-Z0-9_]+)/', $content, $matches);

    if (empty($matches[1])) {
        return [];
    }

    // Obtener IDs de usuarios mencionados
    return User::whereIn('username', $matches[1])
        ->pluck('id')
        ->toArray();
}
}
