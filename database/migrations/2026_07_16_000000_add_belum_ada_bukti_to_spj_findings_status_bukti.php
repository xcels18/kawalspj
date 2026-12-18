<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan opsi status "belum_ada_bukti" pada status_bukti akun belanja.
     * Sebelumnya status ini hanya berupa nilai turunan (tersirat saat
     * status_bukti masih NULL dan belum ada bukti terupload). Sekarang
     * dijadikan pilihan eksplisit di form Reviu agar pemeriksa wajib
     * menegaskan status akun belanja yang belum ada buktinya (lihat aturan
     * wajib pilih status sebelum menyimpan reviu).
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE spj_findings MODIFY status_bukti ENUM('lengkap', 'tidak_lengkap', 'belum_dibelanjakan', 'belum_ada_bukti') NULL");
    }

    public function down(): void
    {
        DB::table('spj_findings')->where('status_bukti', 'belum_ada_bukti')->update(['status_bukti' => null]);
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE spj_findings MODIFY status_bukti ENUM('lengkap', 'tidak_lengkap', 'belum_dibelanjakan') NULL");
    }
};
