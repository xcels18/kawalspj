<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan opsi status "belum_dibelanjakan" pada status_bukti akun
     * belanja. Berbeda dari "tidak_lengkap" (bukti seharusnya ada tapi belum
     * diupload), status ini untuk akun belanja yang dananya memang belum
     * dibelanjakan sehingga tidak ada bukti yang perlu/bisa diupload.
     *
     * Memakai raw SQL (bukan Schema::table->change()) karena mengubah opsi
     * enum tidak memerlukan doctrine/dbal dan lebih eksplisit untuk MySQL.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE spj_findings MODIFY status_bukti ENUM('lengkap', 'tidak_lengkap', 'belum_dibelanjakan') NULL");
    }

    public function down(): void
    {
        DB::table('spj_findings')->where('status_bukti', 'belum_dibelanjakan')->update(['status_bukti' => null]);
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE spj_findings MODIFY status_bukti ENUM('lengkap', 'tidak_lengkap') NULL");
    }
};
