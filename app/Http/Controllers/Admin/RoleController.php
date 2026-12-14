<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('permissions')
            ->withCount('users')
            ->where('guard_name', 'web')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->groupBy(function ($permission) {
                return explode('.', $permission->name)[0];
            });

        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('roles', 'name')->where('guard_name', 'web'),
                Rule::notIn(['superadmin']),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')->where('guard_name', 'web'),
            ],
        ]);

        $user = auth()->user();

        $permissions = $validated['permissions'] ?? [];

        // Superadmin ছাড়া অন্য কেউ নিজের permission-এর বাইরে permission দিতে পারবে না
        if (!$user->hasRole('superadmin')) {
            $allowedPermissions = $user->getAllPermissions()
                ->pluck('name')
                ->toArray();

            $permissions = array_intersect($permissions, $allowedPermissions);
        }

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        abort_if($role->guard_name !== 'web', 404);

        // Superadmin role edit শুধু Superadmin করতে পারবে
        if (
            $role->name === 'superadmin' &&
            !auth()->user()->hasRole('superadmin')
        ) {
            abort(403, 'You are not authorized to edit the Superadmin role.');
        }

        $permissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->groupBy(function ($permission) {
                return explode('.', $permission->name)[0];
            });

        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact(
            'role',
            'permissions',
            'rolePermissions'
        ));
    }

    public function update(Request $request, Role $role)
    {
        abort_if($role->guard_name !== 'web', 404);

        $isSuperadmin = auth()->user()->hasRole('superadmin');

        // Superadmin Role শুধু Superadmin পরিবর্তন করতে পারবে
        if ($role->name === 'superadmin' && !$isSuperadmin) {
            abort(403, 'You are not authorized to modify Superadmin.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role->id),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        // Superadmin Role-এর নাম পরিবর্তন করা যাবে না
        if ($role->name === 'superadmin') {
            $validated['name'] = 'superadmin';
        }

        $permissions = $validated['permissions'] ?? [];

        // অন্য Role-এ নিজের অনুমোদিত permission-এর বাইরে permission দেওয়া যাবে না
        if (!$isSuperadmin) {
            $allowedPermissions = auth()->user()
                ->getAllPermissions()
                ->pluck('name')
                ->toArray();

            $permissions = array_intersect($permissions, $allowedPermissions);
        }

        $role->update([
            'name' => $validated['name'],
        ]);

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        abort_if($role->guard_name !== 'web', 404);

        // Superadmin role কখনো delete করা যাবে না
        if ($role->name === 'superadmin') {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Superadmin role cannot be deleted.');
        }

        // যেসব Role ব্যবহারকারীর সাথে যুক্ত আছে, সেগুলো delete করা যাবে না
        if ($role->users()->exists()) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'This role is assigned to users. Remove the role from users before deleting it.');
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
