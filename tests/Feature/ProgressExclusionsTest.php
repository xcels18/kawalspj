<?php

namespace Tests\Feature;

use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\Spj\SpjController;
use App\Models\AppSetting;
use App\Models\Opd;
use App\Models\User;
use App\Services\SpjProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProgressExclusionsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement('CREATE TABLE opds (id INTEGER PRIMARY KEY, nama_opd TEXT)');
        DB::statement('CREATE TABLE app_settings (id INTEGER PRIMARY KEY, key TEXT, value TEXT)');
        DB::table('opds')->insert([
            ['id' => 1, 'nama_opd' => 'Dinas A'],
            ['id' => 2, 'nama_opd' => 'Dinas B'],
            ['id' => 3, 'nama_opd' => 'Dinas C'],
        ]);
        DB::table('app_settings')->insert(['key' => AppSetting::SETTING_KEY_EXCLUDED_OPDS, 'value' => '[2]']);

        $user = new class extends User {
            public function hasRole($roles, ?string $guard = null): bool
            {
                return $roles === 'inspektur';
            }
        };
        $user->name = 'Pemeriksa';
        $this->actingAs($user);

        $stats = new SpjProgressService;
        $this->mock(SpjProgressService::class)->shouldReceive('aggregateByOpd')
            ->andReturnUsing(function (array $ids) use ($stats) {
                $result = [];
                foreach ($ids as $id) {
                    $result[$id] = array_replace($stats->emptyOpdStats(1, 100), [
                        'anggaran_lengkap' => $id === 1 ? 200 : 3000,
                        'anggaran_belum_dibelanjakan' => $id === 1 ? 50 : 0,
                        'anggaran_perlu_perbaikan' => $id === 1 ? 100 : 0,
                        'anggaran_belum_dinilai' => $id === 1 ? 50 : 0,
                        'anggaran_belum_ada_bukti' => $id === 1 ? 600 : 0,
                        'total_akun' => $id === 1 ? 9 : 1,
                        'akun_dengan_bukti' => $id === 1 ? 9 : 0,
                    ]);
                }

                return $result;
            });
    }

    public function test_summary_report_and_exports_use_the_same_opds(): void
    {
        $controller = app(ReportController::class);
        $report = $controller->rekapCapaian(Request::create('/'))->getData();
        $upload = app(SpjController::class)->upload(Request::create('/'))->getData();
        foreach ([$report, $upload] as $view) {
            $this->assertSame([1, 3], $view['opdSummaries']->pluck('opd.id')->all());
            $this->assertSame(2, $view['totalSp2dSemua']);
            $this->assertEquals(50, $view['rataPersentase']);
        }
        $this->assertEquals(90, $report['capaianAktual']);
        $this->assertEquals(90, $report['totals']->capaian_aktual);
        $this->assertSame(10, $report['totals']->total_akun);
        $this->assertTrue(Opd::whereKey(2)->exists());

        $pdf = $controller->rekapCapaian(Request::create('/', 'GET', ['export' => 'pdf']));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $excel = $controller->rekapCapaian(Request::create('/', 'GET', ['export' => 'excel']));
        $book = \PhpOffice\PhpSpreadsheet\IOFactory::load($excel->getFile()->getPathname());
        $cells = json_encode($book->getActiveSheet()->toArray());
        $this->assertStringContainsString('90% (9 dari 10 akun)', $cells);
        $this->assertStringNotContainsString('Dinas B', $cells);
        $this->assertStringContainsString('Dinas C', $cells);
    }

    public function test_budget_exports_weight_amounts_and_sort_by_coverage(): void
    {
        $controller = app(ReportController::class);
        $query = ['basis' => 'anggaran'];
        $pdf = $controller->rekapCapaian(Request::create('/', 'GET', $query + ['export' => 'pdf']));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        foreach (['' => 0.85, 'Dinas A' => 0.4, 'Dinas B' => 0] as $search => $expected) {
            $excel = $controller->rekapCapaian(Request::create('/', 'GET', $query + ['export' => 'excel', 'search' => $search]));
            $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($excel->getFile()->getPathname())->getActiveSheet();
            $rows = $sheet->toArray(null, false, false);
            $total = array_search('TOTAL', array_column($rows, 0), true);
            $this->assertNotFalse($total);
            $this->assertEquals($expected, $rows[$total][7]);
            if ($search === '') {
                $this->assertSame('Dinas C', $rows[$total - 2][1]);
                $this->assertSame('Dinas A', $rows[$total - 1][1]);
                $this->assertSame(4000, $rows[$total][2]);
                $this->assertSame('H', $sheet->getHighestDataColumn());
                $this->assertStringNotContainsString('tercakup', strtolower(json_encode($rows)));
                $this->assertSame('0.0%', $sheet->getStyle('H'.($total + 1))->getNumberFormat()->getFormatCode());
            }
        }
    }

    public function test_search_all_excluded_and_reset(): void
    {
        $report = app(ReportController::class);
        $spj = app(SpjController::class);
        foreach ([
            ['[2]', 'Dinas B', []],
            ['[1,2,3]', '', []],
            ['[]', '', [1, 2, 3]],
        ] as [$setting, $search, $expected]) {
            DB::table('app_settings')->update(['value' => $setting]);
            $request = Request::create('/', 'GET', ['search' => $search, 'sort_kelengkapan' => 'nama']);
            $data = $report->rekapCapaian($request)->getData();
            $this->assertSame($expected, $data['opdSummaries']->pluck('opd.id')->all());
            $this->assertSame($expected, $spj->upload($request)->getData()['opdSummaries']->pluck('opd.id')->all());
            if (!$expected) {
                $this->assertEquals(0, $data['capaianAktual']);
            }
        }
    }
}
