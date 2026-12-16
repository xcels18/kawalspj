<?php

namespace Tests\Feature;

use App\Http\Controllers\Sp2d\Sp2dController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class Sp2dImportTest extends TestCase
{
    private function importRows(array $rows)
    {
        Excel::shouldReceive('toArray')->once()->andReturn([array_merge([
            ['KDUNIT', 'NMUNIT', 'KDPER', 'NMPER', 'NOSP2D', 'TGL_SP2D', 'NILAI_SP2D'],
        ], $rows)]);
        $request = Request::create('/sp2d/import', 'POST', [], [], [
            'file' => UploadedFile::fake()->create('sp2d.xlsx', 10, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'),
        ]);

        return app(Sp2dController::class)->import($request);
    }

    public function test_invalid_rows_include_excel_line_number_sp2d_and_reason(): void
    {
        $response = $this->importRows([
            [null, null, null, null, null, null, null],
            ['01', 'OPD', '5.1', 'Belanja', 'SP2D-001', 'bukan-tanggal', 'abc'],
            ['01', 'OPD', '5.1', 'Belanja', '', '', 100],
        ]);

        $issues = $response->getSession()->get('sp2d_import_issues');
        $this->assertCount(2, $issues);
        $this->assertSame([3], $issues[0]['rows']);
        $this->assertSame('SP2D-001', $issues[0]['nomor']);
        $this->assertStringContainsString('NILAI_SP2D harus berupa angka', $issues[0]['reason']);
        $this->assertStringContainsString('TGL_SP2D tidak valid', $issues[0]['reason']);
        $this->assertSame([4], $issues[1]['rows']);
        $this->assertStringContainsString('NOSP2D wajib diisi', $issues[1]['reason']);
    }

    public function test_empty_date_is_rejected_instead_of_using_today(): void
    {
        $response = $this->importRows([['01', 'OPD', '5.1', 'Belanja', 'SP2D-002', null, 100]]);
        $this->assertStringContainsString('TGL_SP2D tidak valid', $response->getSession()->get('sp2d_import_issues')[0]['reason']);
        $this->assertStringContainsString('Tidak ada SP2D yang disimpan', $response->getSession()->get('error'));
    }
}
