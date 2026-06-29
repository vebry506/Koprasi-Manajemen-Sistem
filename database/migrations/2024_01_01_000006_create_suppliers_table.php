<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_supplier', 150);
            $table->string('nama_kontak', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20);
            $table->string('email', 100)->nullable();
            $table->enum('jenis', ['konsinyasi', 'reguler'])->default('reguler');
            $table->decimal('komisi_persen', 5, 2)->default(0)->comment('% komisi untuk konsinyasi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // Tambah kolom supplier_id ke tabel products untuk produk konsinyasi
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete()->after('category_id');
            $table->boolean('is_konsinyasi')->default(false)->after('supplier_id');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn(['supplier_id', 'is_konsinyasi']);
        });

        Schema::dropIfExists('suppliers');
    }
};
