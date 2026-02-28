<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $sort = request('sort', 'id');
        $dir = request('dir', 'desc');
        $allowedSorts = ['id', 'name', 'email', 'role', 'created_at'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }
        if (!in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'desc';
        }

        $users = User::query()
            ->orderBy($sort, $dir)
            ->paginate(20)
            ->appends(['sort' => $sort, 'dir' => $dir]);

        return view('admin.users.index', compact('users', 'sort', 'dir'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'in:trader,admin,superadmin,capital_provider'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'admin',
        ]);

        AdminAuditLog::create([
            'actor_id' => $request->user()->id,
            'target_user_id' => null,
            'action' => 'create_admin',
            'details' => ['email' => $validated['email'], 'role' => $validated['role'] ?? 'admin'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Admin user created.');
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:trader,admin,superadmin,capital_provider'],
        ]);

        if ($request->user()->id === $user->id && $validated['role'] !== 'superadmin') {
            return redirect()
                ->route('admin.users.index')
                ->with('status', 'You cannot demote your own superadmin role.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);

        AdminAuditLog::create([
            'actor_id' => $request->user()->id,
            'target_user_id' => $user->id,
            'action' => 'update_role',
            'details' => ['from' => $oldRole, 'to' => $validated['role']],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "User role updated to {$validated['role']}.");
    }
}
