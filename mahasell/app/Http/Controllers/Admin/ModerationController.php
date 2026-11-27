<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModerationController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'stores' => Store::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
        ];

        // 1. Query Laporan Sengketa & Penipuan
        $reportsQuery = Report::with(['reporter', 'reportedUser', 'order'])->latest();
        if ($request->filled('report_status')) {
            $reportsQuery->where('status', $request->report_status);
        }
        $reports = $reportsQuery->get();

        // 2. Query Moderasi Produk (Dengan Filter Produk, Toko, & Status)
        $productsQuery = Product::with(['store', 'category'])->latest();
        if ($request->filled('prod_q')) {
            $q = $request->prod_q;
            $productsQuery->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhereHas('store', fn($s) => $s->where('name', 'like', "%{$q}%"));
            });
        }
        if ($request->filled('prod_status')) {
            $productsQuery->where('status', $request->prod_status);
        }
        if ($request->filled('store_id')) {
            $productsQuery->where('store_id', $request->store_id);
        }
        $products = $productsQuery->get();

        $stores = Store::orderBy('name')->get();

        // 3. Query Daftar Pengguna (Dengan Filter Nama/Email & Status)
        $usersQuery = User::with('store')->where('role', 'user')->latest();
        if ($request->filled('user_q')) {
            $uq = $request->user_q;
            $usersQuery->where(function ($sub) use ($uq) {
                $sub->where('name', 'like', "%{$uq}%")
                    ->orWhere('email', 'like', "%{$uq}%");
            });
        }
        if ($request->filled('user_status')) {
            $usersQuery->where('status', $request->user_status);
        }
        $users = $usersQuery->get();

        return view('admin.dashboard', compact('stats', 'reports', 'products', 'stores', 'users'));
    }

    // ==========================================
    // CRUD & MODERASI PRODUK
    // ==========================================
    public function showProduct(Product $product)
    {
        $product->load(['store.user', 'category']);
        return view('admin.product_show', compact('product'));
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        return view('admin.product_edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:500',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:baru,bekas,preorder',
            'status' => 'required|in:active,sold_out,archived,rejected',
            'description' => 'required|string|max:2000',
        ]);

        $product->update($validated);
        $this->logAction('update_product', Product::class, $product->id, "Admin mengubah data produk: {$product->name}");

        return redirect()->route('admin.dashboard')->with('success', 'Data produk berhasil diperbarui oleh Admin.');
    }

    public function destroyProduct(Product $product)
    {
        $name = $product->name;
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        $this->logAction('delete_product', Product::class, $product->id, "Admin menghapus produk: {$name}");

        return back()->with('success', "Produk '{$name}' berhasil dihapus permanen.");
    }

    public function toggleProduct(Product $product)
    {
        $product->status = ($product->status === 'rejected') ? 'active' : 'rejected';
        $product->save();
        $this->logAction('suspend_product', Product::class, $product->id, "Status produk {$product->name} diubah menjadi {$product->status}");

        return back()->with('success', "Status moderasi produk '{$product->name}' diubah menjadi: {$product->status}");
    }

    // ==========================================
    // CRUD & MANAJEMEN PENGGUNA
    // ==========================================
    public function showUser(User $user)
    {
        $user->load(['store.products', 'orders']);
        return view('admin.user_show', compact('user'));
    }

    public function editUser(User $user)
    {
        return view('admin.user_edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,suspended',
        ]);

        $user->update($validated);
        $this->logAction('update_user', User::class, $user->id, "Admin memperbarui profil pengguna: {$user->name}");

        return redirect()->route('admin.dashboard')->with('success', "Data pengguna '{$user->name}' berhasil diperbarui.");
    }

    public function destroyUser(User $user)
    {
        if (in_array($user->role, ['admin', 'super_admin'])) {
            return back()->with('error', 'Akun admin tidak dapat dihapus dari sini.');
        }

        $name = $user->name;
        $user->delete();
        $this->logAction('delete_user', User::class, $user->id, "Admin menghapus pengguna: {$name}");

        return back()->with('success', "Pengguna '{$name}' berhasil dihapus permanen.");
    }

    public function toggleUserStatus(User $user)
    {
        if (in_array($user->role, ['admin', 'super_admin'])) {
            return back()->with('error', 'Tidak dapat menangguhkan akun sesama admin.');
        }

        $user->status = ($user->status === 'active') ? 'suspended' : 'active';
        $user->save();
        $this->logAction('suspend_user', User::class, $user->id, "Status akun {$user->name} diubah menjadi {$user->status}");

        return back()->with('success', "Status akun '{$user->name}' diubah menjadi: {$user->status}");
    }

    // ==========================================
    // PENANGANAN LAPORAN PENIPUAN / SENGKETA
    // ==========================================
    public function resolveReport(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:resolved,dismissed',
            'admin_note' => 'required|string|max:500',
        ]);

        $report->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        $this->logAction('resolve_report', Report::class, $report->id, "Laporan #{$report->id} ditandai {$request->status}");

        return back()->with('success', 'Laporan sengketa telah ditindaklanjuti.');
    }

    private function logAction(string $action, string $type, int $targetId, string $details): void
    {
        AdminLog::create([
            'admin_id' => auth()->id(),
            'action' => $action,
            'target_type' => $type,
            'target_id' => $targetId,
            'details' => $details,
        ]);
    }
}