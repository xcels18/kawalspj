<?php

namespace Tests\Feature;

use App\Http\Controllers\Report\ReportController;
use App\Models\User;
use App\Services\SpjProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReviewPrintTest extends TestCase
{
    public function test_preview_and_full_exports(): void
    {
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement('CREATE TABLE opds (id INTEGER PRIMARY KEY, nama_opd TEXT)');
        DB::statement("INSERT INTO opds VALUES (1,'Dinas Pendidikan'),(2,'Dinas B')");
        $user = new class extends User {
            public function hasRole($roles, ?string $guard = null): bool
            {
                return false;
            }
        };
        $user->opd_id = 1;
        $user->name = 'Operator';
        $this->actingAs($user);
        $this->mock(SpjProgressService::class)->shouldReceive('availableYears')->andReturn(collect([2026]));
        DB::statement('CREATE TABLE sp2d (id INTEGER PRIMARY KEY, opd_id INTEGER, nomor_sp2d TEXT, tanggal TEXT, tahun INTEGER, triwulan INTEGER, jumlah_total INTEGER)');
        DB::statement('CREATE TABLE sp2d_budget_codes (id INTEGER PRIMARY KEY, sp2d_id INTEGER, kode_belanja TEXT, uraian TEXT, jumlah INTEGER)');
        DB::statement('CREATE TABLE spj (id INTEGER PRIMARY KEY, sp2d_id INTEGER)');
        DB::statement('CREATE TABLE spj_documents (id INTEGER PRIMARY KEY, spj_id INTEGER, document_type TEXT, sp2d_budget_code_id INTEGER)');
        DB::statement('CREATE TABLE spj_findings (id INTEGER PRIMARY KEY, spj_id INTEGER, sp2d_budget_code_id INTEGER, status_bukti TEXT, description TEXT)');
        foreach (range(1, 22) as $id) {
            DB::table('sp2d')->insert(['id'=>$id, 'opd_id'=>1, 'nomor_sp2d'=>'SP2D-'.$id, 'tanggal'=>'2026-01-01', 'tahun'=>2026, 'triwulan'=>$id === 22 ? 2 : 1, 'jumlah_total'=>1000]);
        }
        DB::statement("INSERT INTO sp2d_budget_codes VALUES (1,1,'5.1','Transportasi',600),(2,1,'5.2','Perjalanan dinas',400),(3,2,'5.3','Alat tulis',1000)");
        DB::statement("INSERT INTO spj VALUES (1,1)");
        DB::statement("INSERT INTO spj_documents VALUES (1,1,'bukti_belanja',1),(2,1,'bukti_belanja',2)");
        DB::statement("INSERT INTO spj_findings VALUES (1,1,2,'tidak_lengkap','Mohon lengkapi bukti pembayaran')");
        $controller = app(ReportController::class);
        $query = ['opd_id'=>1, 'tahun'=>'2026', 'triwulan'=>'1'];
        $run = fn ($params) => $controller->cetakLaporan(Request::create('/', 'GET', $params + $query));
        $data = $run([])->getData();
        $this->assertCount(20, $data['groups']);
        $this->assertCount(1, $run(['page'=>2])->getData()['groups']);
        $this->assertCount(0, $run(['tahun'=>'2025'])->getData()['groups']);
        $this->assertEquals(3, $data['meta']['total_akun']);
        $this->assertEquals(21000, $data['meta']['nilai_sp2d']);
        $this->assertEquals(2000, $data['meta']['nilai_akun']);
        $this->assertStringStartsWith('%PDF', $run(['export'=>'pdf'])->getContent());
        $file = $run(['export'=>'excel'])->getFile();
        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname())->getActiveSheet();
        $rows = $sheet->toArray(null, false, false);
        $this->assertContains('SP2D-21', array_column($rows, 1));
        $this->assertNotContains('SP2D-22', array_column($rows, 1));
        foreach (['Belum Dinilai','Perlu Perbaikan','Belum Ada Bukti'] as $label) {
            $this->assertContains($label, array_column($rows, 6));
        }
        $this->assertSame('landscape', $sheet->getPageSetup()->getOrientation());
        $this->assertNotNull($sheet->getFreezePane());
        $first = array_search('SP2D-1', array_column($rows, 1), true) + 1;
        foreach (['A', 'B', 'C', 'D'] as $column) {
            $this->assertContains($column.$first.':'.$column.($first + 1), $sheet->getMergeCells());
        }
        $this->assertSame('Perjalanan dinas', substr($rows[$first][4], 6));
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        $run(['opd_id'=>2, 'export'=>'pdf']);
    }
}
