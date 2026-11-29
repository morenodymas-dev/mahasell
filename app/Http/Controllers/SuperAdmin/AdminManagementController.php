<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->latest()->get();
        $logs = AdminLog::with('admin')->latest()->take(20)->get();

        return view('admin.superadmin', compact('admins', 'logs'));
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'status' => 'active',
        ]);

        return back()->with('success', 'Akun Admin baru berhasil dibuat!');
    }

    public function showAdmin(User $user)
    {
        abort_if($user->role !== 'admin', 404);
        $logs = AdminLog::where('admin_id', $user->id)->latest()->take(15)->get();

        return view('admin.admin_show', compact('user', 'logs'));
    }

    public function editAdmin(User $user)
    {
        abort_if($user->role !== 'admin', 404);
        return view('admin.admin_edit', compact('user'));
    }

    public function updateAdmin(Request $request, User $user)
    {
        abort_if($user->role !== 'admin', 404);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,suspended',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('superadmin.index')->with('success', "Data Admin '{$user->name}' berhasil diperbarui.");
    }

    public function toggleAdminStatus(User $user)
    {
        abort_if($user->role !== 'admin', 404);

        $user->status = ($user->status === 'active') ? 'suspended' : 'active';
        $user->save();

        return back()->with('success', "Status akun Admin '{$user->name}' diubah menjadi: {$user->status}");
    }

    public function destroyAdmin(User $user)
    {
        abort_if($user->role !== 'admin', 404);

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Akun Admin '{$name}' berhasil dihapus permanen.");
    }
}