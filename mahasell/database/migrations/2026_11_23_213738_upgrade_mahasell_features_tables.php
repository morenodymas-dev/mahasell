<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah No HP langsung di tabel users agar mudah diakses & diupdate
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('email');
            }
        });

        // 2. Tambah pengaturan pembayaran penjual di tabel stores
        Schema::table('stores', function (Blueprint $table) {
            if (!Schema::hasColumn('stores', 'payment_method_type')) {
                // 1: prepaid_only (bayar di muka/escrow), 2: cod_only (tunai saat COD), 3: flexible (bisa keduanya)
                $table->enum('payment_method_type', ['prepaid_only', 'cod_only', 'flexible'])->default('flexible')->after('status');
                $table->string('bank_name')->nullable()->after('payment_method_type');
                $table->string('bank_account_number')->nullable()->after('bank_name');
                $table->string('bank_account_name')->nullable()->after('bank_account_number');
                $table->string('qris_image')->nullable()->after('bank_account_name');
            }
        });

        // 3. Tambah kolom pembayaran escrow, bukti bayar, & bukti serah terima di tabel orders
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'selected_payment_method')) {
                $table->enum('selected_payment_method', ['prepaid_escrow', 'cod_cash'])->default('cod_cash')->after('total_price');
                $table->enum('payment_status', ['unpaid', 'pending_verification', 'held_in_escrow', 'released_to_seller', 'paid_cod'])->default('unpaid')->after('selected_payment_method');
                $table->string('payment_proof')->nullable()->after('payment_status'); // Bukti transfer/QRIS pembeli
                $table->string('handover_proof_buyer')->nullable()->after('payment_proof'); // Tanda bukti barang diterima pembeli
                $table->string('handover_proof_seller')->nullable()->after('handover_proof_buyer'); // Tanda bukti barang diserahkan penjual
            }
        });

        // 4. Tabel Conversations (Untuk Chat Pra-Order di halaman Detail Produk maupun Chat Order)
        if (!Schema::hasTable('conversations')) {
            Schema::create('conversations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('store_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
                $table->timestamps();
            });
        }

        // 5. Update tabel messages agar mendukung conversation_id (pra-order) selain order_id
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'conversation_id')) {
                $table->foreignId('conversation_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            }
        });
        // Ubah order_id menjadi nullable agar chat sebelum order bisa tersimpan
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE messages MODIFY order_id BIGINT UNSIGNED NULL');

        // 6. Tabel Favorites (Produk Favorit User)
        if (!Schema::hasTable('favorites')) {
            Schema::create('favorites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'product_id']);
            });
        }

        // 7. Tabel Order Status Histories (Riwayat perubahan status transaksi)
        if (!Schema::hasTable('order_status_histories')) {
            Schema::create('order_status_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('changed_by')->constrained('users')->cascadeOnDelete();
                $table->string('old_status')->nullable();
                $table->string('new_status');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 8. Tabel Admin Logs (Catatan aktivitas moderasi admin)
        if (!Schema::hasTable('admin_logs')) {
            Schema::create('admin_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
                $table->string('action');
                $table->string('target_type');
                $table->unsignedBigInteger('target_id');
                $table->text('details')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_logs');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('conversations');
    }
};