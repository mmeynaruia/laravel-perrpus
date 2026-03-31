<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->integer('jumlah')->default(1)->after('book_id');
            $table->date('tanggal_pinjam')->nullable()->change();
        });
        
        DB::statement("ALTER TABLE `loans` MODIFY `status` ENUM('pending', 'dipinjam', 'dikembalikan', 'ditolak') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `loans` MODIFY `status` ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
        
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('jumlah');
            $table->date('tanggal_pinjam')->nullable(false)->change();
        });
    }
};
