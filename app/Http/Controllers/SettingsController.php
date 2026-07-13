<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function usersIndex()
    {
        $users = User::with('roles')->latest()->paginate(10);
        $roles = Role::all();
        return view('settings.users.index', compact('users', 'roles'));
    }

    public function usersCreate()
    {
        $roles = Role::all();
        return view('settings.users.create', compact('roles'));
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('settings.users.index')
            ->with('success', __('User disimpan'));
    }

    public function usersEdit(User $user)
    {
        $roles = Role::all();
        $user->load('roles');
        return view('settings.users.edit', compact('user', 'roles'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|exists:roles,name',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($validated['password']) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        $user->syncRoles([$validated['role']]);

        return redirect()->route('settings.users.index')
            ->with('success', __('User diperbarui'));
    }

    public function usersDestroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', __('Terjadi kesalahan'));
        }

        $user->delete();

        return redirect()->route('settings.users.index')
            ->with('success', __('User dihapus'));
    }

    public function rolesIndex()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy(function ($p) {
            return explode('.', $p->name)[0];
        });
        return view('settings.roles.index', compact('roles', 'permissions'));
    }

    public function rolesUpdate(Request $request, Role $role)
    {
        $permissions = $request->input('permissions', []);
        $role->syncPermissions($permissions);

        return redirect()->route('settings.roles.index')
            ->with('success', __('Permission diperbarui'));
    }
}
