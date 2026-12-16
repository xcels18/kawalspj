<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sp2d', function (Blueprint $table) {
            $table->index(['opd_id', 'tahun', 'triwulan'], 'idx_sp2d_opd_tahun_triwulan');
            $table->index(['opd_id', 'tanggal'], 'idx_sp2d_opd_tanggal');
            $table->index('tanggal', 'idx_sp2d_tanggal');
        });

        Schema::table('spj', function (Blueprint $table) {
            $table->index(['sp2d_id', 'status'], 'idx_spj_sp2d_status');
            $table->index(['opd_id', 'status'], 'idx_spj_opd_status');
        });

        Schema::table('spj_documents', function (Blueprint $table) {
            $table->index(['spj_id', 'document_type', 'sp2d_budget_code_id'], 'idx_spj_docs_lookup');
        });

        Schema::table('spj_findings', function (Blueprint $table) {
            $table->index(['spj_id', 'sp2d_budget_code_id', 'status_bukti'], 'idx_spj_findings_lookup');
        });
    }

    public function down(): void
    {
        Schema::table('sp2d', function (Blueprint $table) {
            $table->dropIndex('idx_sp2d_opd_tahun_triwulan');
            $table->dropIndex('idx_sp2d_opd_tanggal');
            $table->dropIndex('idx_sp2d_tanggal');
        });

        Schema::table('spj', function (Blueprint $table) {
            $table->dropIndex('idx_spj_sp2d_status');
            $table->dropIndex('idx_spj_opd_status');
        });

        Schema::table('spj_documents', function (Blueprint $table) {
            $table->dropIndex('idx_spj_docs_lookup');
        });

        Schema::table('spj_findings', function (Blueprint $table) {
            $table->dropIndex('idx_spj_findings_lookup');
        });
    }
};
