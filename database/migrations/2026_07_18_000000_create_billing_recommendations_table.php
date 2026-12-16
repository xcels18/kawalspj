<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opd_id')->constrained('opds')->onDelete('cascade');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('target_triwulan'); // 2 = Awal Trw 2, 3 = Awal Trw 3, 4 = Awal Trw 4
            $table->string('status', 20)->default('pending'); // pending, approved, rejected
            $table->string('nomor_surat', 120)->nullable();

            // Snapshot capaian kumulatif saat pengajuan (untuk auditabilitas keputusan)
            $table->unsignedInteger('total_sp2d')->default(0);
            $table->decimal('total_anggaran', 18, 2)->default(0);
            $table->unsignedInteger('total_akun')->default(0);
            $table->unsignedInteger('akun_dengan_bukti')->default(0);
            $table->unsignedInteger('akun_lengkap')->default(0);
            $table->unsignedInteger('akun_perlu_perbaikan')->default(0);
            $table->unsignedInteger('akun_belum_dinilai')->default(0);
            $table->unsignedInteger('akun_tidak_ada_bukti')->default(0);
            $table->decimal('persentase_capaian', 5, 1)->default(0);

            $table->foreignId('proposed_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('proposed_at');
            $table->text('catatan_irban')->nullable();

            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('catatan_inspektur')->nullable();

            $table->timestamps();

            $table->index(['tahun', 'target_triwulan', 'status'], 'idx_br_period_status');
            $table->index(['opd_id', 'tahun', 'target_triwulan'], 'idx_br_opd_period');
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $proposePerm = Permission::firstOrCreate(['name' => 'propose_billing_recommendation', 'guard_name' => 'web']);
        $reviewPerm = Permission::firstOrCreate(['name' => 'review_billing_recommendation', 'guard_name' => 'web']);

        if ($admin = Role::where('name', 'admin')->first()) {
            $admin->givePermissionTo([$proposePerm, $reviewPerm]);
        }
        if ($inspektur = Role::where('name', 'inspektur')->first()) {
            $inspektur->givePermissionTo($reviewPerm);
        }
        if ($irban = Role::where('name', 'irban')->first()) {
            $irban->givePermissionTo($proposePerm);
        }
        if ($operatorIrban = Role::where('name', 'operator_irban')->first()) {
            $operatorIrban->givePermissionTo($proposePerm);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_recommendations');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::whereIn('name', ['propose_billing_recommendation', 'review_billing_recommendation'])->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
