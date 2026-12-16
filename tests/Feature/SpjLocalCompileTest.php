<?php

namespace Tests\Feature;

use App\Models\Sp2d;
use App\Services\SpjCompileService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SpjLocalCompileTest extends TestCase
{
    public function test_selection_includes_scan_selected_evidence_and_combined_evidence_once(): void
    {
        Schema::create('spj', function (Blueprint $table) {
            $table->id();
            $table->integer('sp2d_id');
        });
        Schema::create('sp2d_budget_codes', function (Blueprint $table) {
            $table->id();
            $table->integer('sp2d_id');
        });
        Schema::create('spj_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('spj_id');
            $table->string('document_type');
            $table->integer('sp2d_budget_code_id')->nullable();
        });
        DB::table('spj')->insert(['id' => 1, 'sp2d_id' => 10]);
        DB::table('sp2d_budget_codes')->insert([
            ['id' => 1, 'sp2d_id' => 10], ['id' => 2, 'sp2d_id' => 10],
            ['id' => 3, 'sp2d_id' => 10], ['id' => 4, 'sp2d_id' => 20],
        ]);
        DB::table('spj_documents')->insert([
            ['id' => 1, 'spj_id' => 1, 'document_type' => 'sp2d_scan', 'sp2d_budget_code_id' => null],
            ['id' => 2, 'spj_id' => 1, 'document_type' => 'bukti_belanja', 'sp2d_budget_code_id' => 1],
            ['id' => 3, 'spj_id' => 1, 'document_type' => 'bukti_belanja', 'sp2d_budget_code_id' => null],
        ]);
        $sp2d = new Sp2d;
        $sp2d->id = 10;
        $service = new SpjCompileService;
        $this->assertSame([1, 2, 3], $service->selectedDocuments($sp2d, [1, 2, 3])->pluck('id')->all());
        $this->assertSame([1, 3], $service->selectedDocuments($sp2d, [2, 3])->pluck('id')->all());
        $this->assertSame([1], $service->selectedDocuments($sp2d, [4])->pluck('id')->all());
    }

    public function test_compile_endpoints_require_login(): void
    {
        $this->postJson('/spj-compile/generate')->assertUnauthorized();
        $this->getJson('/spj-compile/documents/1')->assertUnauthorized();
    }

    public function test_archive_names_cannot_create_parent_paths(): void
    {
        $service = new SpjCompileService;
        $this->assertSame('Tanpa_Nama', $service->safeName('..'));
        $this->assertSame('-dokumen-.pdf', $service->safeName('../dokumen?.pdf'));
    }
}
