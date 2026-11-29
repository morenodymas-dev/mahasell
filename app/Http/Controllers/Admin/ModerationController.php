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
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ModerationController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'admins' => User::where('role', 'super_admin')->count(),
            'stores' => Store::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
        ];

        $reportsQuery = Report::with(['reporter', 'reportedUser', 'order'])->latest();
        if ($request->filled('report_status')) {
            $reportsQuery->where('status', $request->report_status);
        }
        $reports = $reportsQuery->get();

        $admins = User::with('store')->where('role', 'super_admin')->latest()->get();
        $users = User::with('store')->where('role', 'user')->latest()->get();
        $stores = Store::with(['user', 'products'])->latest()->get();
        $products = Product::with(['store', 'category'])->latest()->get();
        $categories = Category::orderBy('name')->get();
        $logs = AdminLog::with('admin')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'stats', 'reports', 'admins', 'users', 'stores', 'products', 'categories', 'logs'
        ));
    }

    // ==========================================
    // BULK ACTION PENGGUNA / ADMIN
    // ==========================================
    public function bulkUsers(Request $request)
    {
        $ids = $request->input('ids', []);
        $action = $request->input('action');

        if (empty($ids)) {
            return back()->with('error', 'Pilih minimal 1 akun terlebih dahulu.');
        }

        $users = User::with('store')->whereIn('id', $ids)->get();

        if ($action === 'delete') {
            $count = 0;
            foreach ($users as $u) {
                if ($u->id === auth()->id()) continue;
                if ($u->avatar) Storage::disk('public')->delete($u->avatar);
                if ($u->cover) Storage::disk('public')->delete($u->cover);
                $u->delete();
                $count++;
            }
            $this->logAction('bulk_delete_users', User::class, 0, "Super Admin menghapus {$count} akun terpilih.");
            return back()->with('success', "{$count} akun terpilih berhasil dihapus permanen.");
        }

        if ($action === 'excel') {
            $filename = 'Data-Akun-Mahasell-' . date('Y-m-d') . '.xls';
            return response()->streamDownload(function () use ($users) {
                echo '<table border="1">';
                echo '<tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>No HP</th><th>Nama Lapak</th><th>Status</th><th>Tgl Daftar</th></tr>';
                foreach ($users as $u) {
                    echo "<tr>
                        <td>{$u->id}</td>
                        <td>{$u->name}</td>
                        <td>{$u->email}</td>
                        <td>" . strtoupper($u->role) . "</td>
                        <td>" . ($u->phone ?? '-') . "</td>
                        <td>" . ($u->store?->name ?? '-') . "</td>
                        <td>" . strtoupper($u->status ?? 'active') . "</td>
                        <td>{$u->created_at->format('d/m/Y')}</td>
                    </tr>";
                }
                echo '</table>';
            }, $filename, ['Content-Type' => 'application/vnd.ms-excel']);
        }

        if ($action === 'pdf') {
            $html = '<h2 style="font-family:sans-serif;">Laporan Data Akun Terpilih - Mahasell</h2>
            <p style="font-family:sans-serif;font-size:12px;">Dicetak pada: ' . now()->format('d M Y H:i') . '</p>
            <table border="1" cellspacing="0" cellpadding="6" width="100%" style="font-family:sans-serif;font-size:11px;border-collapse:collapse;">
                <thead><tr style="background:#f1f5f9;"><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>WhatsApp</th><th>Lapak</th><th>Status</th></tr></thead><tbody>';
            foreach ($users as $idx => $u) {
                $html .= '<tr><td>' . ($idx + 1) . '</td><td>' . e($u->name) . '</td><td>' . e($u->email) . '</td><td>' . strtoupper($u->role) . '</td><td>' . e($u->phone ?? '-') . '</td><td>' . e($u->store?->name ?? '-') . '</td><td>' . strtoupper($u->status ?? 'active') . '</td></tr>';
            }
            $html .= '</tbody></table>';

            return Pdf::loadHTML($html)->download('Data-Akun-Mahasell-' . date('Y-m-d') . '.pdf');
        }

        return back();
    }

    // ==========================================
    // BULK ACTION LAPAK / TOKO
    // ==========================================
    public function bulkStores(Request $request)
    {
        $ids = $request->input('ids', []);
        $action = $request->input('action');

        if (empty($ids)) {
            return back()->with('error', 'Pilih minimal 1 lapak terlebih dahulu.');
        }

        $stores = Store::with(['user', 'products'])->whereIn('id', $ids)->get();

        if ($action === 'delete') {
            $count = 0;
            foreach ($stores as $s) {
                if ($s->logo) Storage::disk('public')->delete($s->logo);
                $s->delete();
                $count++;
            }
            $this->logAction('bulk_delete_stores', Store::class, 0, "Super Admin menghapus {$count} lapak terpilih.");
            return back()->with('success', "{$count} lapak terpilih berhasil dihapus permanen.");
        }

        if ($action === 'excel') {
            $filename = 'Data-Lapak-Mahasell-' . date('Y-m-d') . '.xls';
            return response()->streamDownload(function () use ($stores) {
                echo '<table border="1">';
                echo '<tr><th>ID</th><th>Nama Lapak</th><th>Pemilik</th><th>Area Kampus</th><th>Jenis</th><th>Status</th><th>Jumlah Produk</th></tr>';
                foreach ($stores as $s) {
                    echo "<tr>
                        <td>{$s->id}</td>
                        <td>{$s->name}</td>
                        <td>" . ($s->user?->name ?? '-') . "</td>
                        <td>{$s->area_name}</td>
                        <td>" . ($s->is_danusan ? 'Danusan' : 'Reguler') . "</td>
                        <td>" . strtoupper($s->status ?? 'active') . "</td>
                        <td>{$s->products->count()}</td>
                    </tr>";
                }
                echo '</table>';
            }, $filename, ['Content-Type' => 'application/vnd.ms-excel']);
        }

        if ($action === 'pdf') {
            $html = '<h2 style="font-family:sans-serif;">Laporan Data Lapak Terpilih - Mahasell</h2>
            <p style="font-family:sans-serif;font-size:12px;">Dicetak pada: ' . now()->format('d M Y H:i') . '</p>
            <table border="1" cellspacing="0" cellpadding="6" width="100%" style="font-family:sans-serif;font-size:11px;border-collapse:collapse;">
                <thead><tr style="background:#f1f5f9;"><th>No</th><th>Nama Lapak</th><th>Pemilik</th><th>Area</th><th>Jenis</th><th>Status</th><th>Produk</th></tr></thead><tbody>';
            foreach ($stores as $idx => $s) {
                $html .= '<tr><td>' . ($idx + 1) . '</td><td>' . e($s->name) . '</td><td>' . e($s->user?->name ?? '-') . '</td><td>' . e($s->area_name) . '</td><td>' . ($s->is_danusan ? 'Danusan' : 'Reguler') . '</td><td>' . strtoupper($s->status ?? 'active') . '</td><td>' . $s->products->count() . '</td></tr>';
            }
            $html .= '</tbody></table>';

            return Pdf::loadHTML($html)->download('Data-Lapak-Mahasell-' . date('Y-m-d') . '.pdf');
        }

        return back();
    }

    // ==========================================
    // BULK ACTION PRODUK
    // ==========================================
    public function bulkProducts(Request $request)
    {
        $ids = $request->input('ids', []);
        $action = $request->input('action');

        if (empty($ids)) {
            return back()->with('error', 'Pilih minimal 1 produk terlebih dahulu.');
        }

        $products = Product::with(['store', 'category'])->whereIn('id', $ids)->get();

        if ($action === 'delete') {
            $count = 0;
            foreach ($products as $p) {
                if ($p->image) Storage::disk('public')->delete($p->image);
                $p->delete();
                $count++;
            }
            $this->logAction('bulk_delete_products', Product::class, 0, "Super Admin menghapus {$count} produk terpilih.");
            return back()->with('success', "{$count} produk terpilih berhasil dihapus permanen.");
        }

        if ($action === 'excel') {
            $filename = 'Data-Produk-Mahasell-' . date('Y-m-d') . '.xls';
            return response()->streamDownload(function () use ($products) {
                echo '<table border="1">';
                echo '<tr><th>ID</th><th>Nama Produk</th><th>Kategori</th><th>Lapak</th><th>Harga</th><th>Stok</th><th>Kondisi</th><th>Status</th></tr>';
                foreach ($products as $p) {
                    echo "<tr>
                        <td>{$p->id}</td>
                        <td>{$p->name}</td>
                        <td>" . ($p->category?->name ?? '-') . "</td>
                        <td>" . ($p->store?->name ?? '-') . "</td>
                        <td>{$p->price}</td>
                        <td>{$p->stock}</td>
                        <td>" . ucfirst($p->condition) . "</td>
                        <td>" . strtoupper($p->status) . "</td>
                    </tr>";
                }
                echo '</table>';
            }, $filename, ['Content-Type' => 'application/vnd.ms-excel']);
        }

        if ($action === 'pdf') {
            $html = '<h2 style="font-family:sans-serif;">Laporan Data Produk Terpilih - Mahasell</h2>
            <p style="font-family:sans-serif;font-size:12px;">Dicetak pada: ' . now()->format('d M Y H:i') . '</p>
            <table border="1" cellspacing="0" cellpadding="6" width="100%" style="font-family:sans-serif;font-size:11px;border-collapse:collapse;">
                <thead><tr style="background:#f1f5f9;"><th>No</th><th>Produk</th><th>Kategori</th><th>Lapak</th><th>Harga</th><th>Stok</th><th>Status</th></tr></thead><tbody>';
            foreach ($products as $idx => $p) {
                $html .= '<tr><td>' . ($idx + 1) . '</td><td>' . e($p->name) . '</td><td>' . e($p->category?->name ?? '-') . '</td><td>' . e($p->store?->name ?? '-') . '</td><td>Rp ' . number_format($p->price, 0, ',', '.') . '</td><td>' . $p->stock . '</td><td>' . strtoupper($p->status) . '</td></tr>';
            }
            $html .= '</tbody></table>';

            return Pdf::loadHTML($html)->download('Data-Produk-Mahasell-' . date('Y-m-d') . '.pdf');
        }

        return back();
    }

    // ==========================================
    // CRUD AKUN PENGGUNA & SUPER ADMIN
    // ==========================================
    public function createUser(Request $request)
    {
        $defaultRole = $request->query('role', 'user');
        return view('admin.user_create', compact('defaultRole'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:user,super_admin',
            'status' => 'required|in:active,suspended',
            'password' => 'required|string|min:6',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['email_verified_at'] = now();

        $user = User::create($validated);
        $this->logAction('create_user', User::class, $user->id, "Super Admin membuat akun baru ({$user->role}): {$user->name}");

        return redirect()->route('admin.dashboard')->with('success', "Akun '{$user->name}' berhasil dibuat!");
    }

    public function showUser(User $user)
    {
        $user->load(['store.products', 'orders']);
        return view('admin.user_show', compact('user'));
    }

    public function editUser(User $user)
    {
        $user->load(['store.products', 'orders']);
        return view('admin.user_edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:user,super_admin',
            'status' => 'required|in:active,suspended',
            'password' => 'nullable|string|min:6',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->role = $validated['role'];
        $user->status = $validated['status'];

        if ($request->boolean('remove_avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
        } elseif ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->boolean('remove_cover')) {
            if ($user->cover) Storage::disk('public')->delete($user->cover);
            $user->cover = null;
        } elseif ($request->hasFile('cover')) {
            if ($user->cover) Storage::disk('public')->delete($user->cover);
            $user->cover = $request->file('cover')->store('covers', 'public');
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        $this->logAction('update_user', User::class, $user->id, "Super Admin memperbarui profil akun: {$user->name} (Status: {$user->status})");

        return redirect()->route('admin.dashboard')->with('success', "Data akun '{$user->name}' berhasil diperbarui (Status: " . strtoupper($user->status) . ").");
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang Anda gunakan.');
        }

        $name = $user->name;
        if ($user->avatar) Storage::disk('public')->delete($user->avatar);
        if ($user->cover) Storage::disk('public')->delete($user->cover);
        $user->delete();
        $this->logAction('delete_user', User::class, $user->id, "Super Admin menghapus akun: {$name}");

        return back()->with('success', "Akun '{$name}' berhasil dihapus permanen.");
    }

    // ==========================================
    // CRUD LAPAK / TOKO (TERMASUK SUSPEND LAPAK)
    // ==========================================
    public function editStore(Store $store)
    {
        $store->load(['user', 'products']);
        return view('admin.store_edit', compact('store'));
    }

    public function updateStore(Request $request, Store $store)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stores,name,' . $store->id,
            'area_name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,suspended',
            'is_danusan' => 'nullable|boolean',
            'danusan_purpose' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->boolean('remove_logo')) {
            if ($store->logo) Storage::disk('public')->delete($store->logo);
            $store->logo = null;
        } elseif ($request->hasFile('logo')) {
            if ($store->logo) Storage::disk('public')->delete($store->logo);
            $store->logo = $request->file('logo')->store('store-logos', 'public');
        }

        $store->name = $validated['name'];
        $store->area_name = $validated['area_name'];
        $store->description = $validated['description'] ?? null;
        $store->status = $validated['status'];
        $store->is_danusan = $request->has('is_danusan');
        $store->danusan_purpose = $request->has('is_danusan') ? $request->danusan_purpose : null;
        $store->save();

        $this->logAction('update_store', Store::class, $store->id, "Super Admin memperbarui lapak: {$store->name} (Status: {$store->status})");

        return redirect()->route('admin.dashboard')->with('success', "Lapak '{$store->name}' berhasil diperbarui (Status: " . strtoupper($store->status) . ").");
    }

    public function destroyStore(Store $store)
    {
        $name = $store->name;
        if ($store->logo) Storage::disk('public')->delete($store->logo);
        $store->delete();
        $this->logAction('delete_store', Store::class, $store->id, "Super Admin menghapus lapak: {$name}");

        return back()->with('success', "Lapak '{$name}' berhasil dihapus permanen.");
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
        $product->load(['store.user', 'category']);
        $categories = Category::all();
        return view('admin.product_edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|in:baru,bekas,preorder',
            'status' => 'required|in:active,sold_out,rejected',
            'description' => 'required|string|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->boolean('remove_image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($validated['image']);
        }

        $product->update($validated);
        $this->logAction('update_product', Product::class, $product->id, "Super Admin mengubah data produk: {$product->name}");

        return redirect()->route('admin.dashboard')->with('success', 'Data produk berhasil diperbarui oleh Super Admin.');
    }

    public function destroyProduct(Product $product)
    {
        $name = $product->name;
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        $this->logAction('delete_product', Product::class, $product->id, "Super Admin menghapus produk: {$name}");

        return back()->with('success', "Produk '{$name}' berhasil dihapus permanen.");
    }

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