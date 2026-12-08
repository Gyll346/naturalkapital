<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:superadmin,editor,finance',
            'status' => 'required|in:active,inactive',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create($validated);
        $this->logActivity($request, 'CREATE_USER', $user->id, "Menambahkan akun {$user->name} ({$user->role})");

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => 'required|in:superadmin,editor,finance',
            'status' => 'required|in:active,inactive',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($user->id === Auth::id() && ($validated['role'] !== 'superadmin' || $validated['status'] !== 'active')) {
            return back()->withInput()->with('error', 'Tidak dapat menurunkan role atau menonaktifkan akun yang sedang login.');
        }

        if ($this->isLastActiveSuperadmin($user) && ($validated['role'] !== 'superadmin' || $validated['status'] !== 'active')) {
            return back()->withInput()->with('error', 'Sistem wajib menyisakan minimal 1 Superadmin aktif.');
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);
        $this->logActivity($request, 'UPDATE_USER', $user->id, "Memperbarui akun {$user->name} ({$user->role}, {$user->status})");

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang login.');
        }

        if ($this->isLastActiveSuperadmin($user)) {
            return back()->with('error', 'Sistem wajib menyisakan minimal 1 Superadmin aktif.');
        }

        if ($user->articles()->exists()) {
            return back()->with('error', 'User masih tercatat sebagai penulis artikel. Nonaktifkan status akun sebagai gantinya agar artikel tidak terhapus.');
        }

        $name = $user->name;
        $id = $user->id;
        $user->delete();

        $this->logActivity($request, 'DELETE_USER', $id, "Menghapus akun {$name}");

        return redirect()->route('admin.users.index')->with('success', "User {$name} berhasil dihapus.");
    }

    private function isLastActiveSuperadmin(User $user): bool
    {
        if ($user->role !== 'superadmin' || $user->status !== 'active') {
            return false;
        }

        return User::where('role', 'superadmin')
            ->where('status', 'active')
            ->where('id', '!=', $user->id)
            ->doesntExist();
    }

    private function logActivity(Request $request, string $action, int $recordId, string $details): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'module' => 'USERS',
            'record_id' => $recordId,
            'details' => $details,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
