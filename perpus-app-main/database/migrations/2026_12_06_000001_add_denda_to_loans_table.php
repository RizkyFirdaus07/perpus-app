<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom tanggal_kembali dan status sudah tersedia pada proyek ini.
        // Migration ini hanya menambahkan denda agar tidak terjadi duplikasi.
        if (! Schema::hasColumn('loans', 'denda')) {
            Schema::table('loans', function (Blueprint $table) {
                $table->unsignedInteger('denda')->default(0)->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('loans', 'denda')) {
            Schema::table('loans', function (Blueprint $table) {
                $table->dropColumn('denda');
            });
        }
    }
};
