<?php

namespace Tests\Feature;

use App\Services\IrbanPerformance;
use App\Services\SpjProgressService;
use Tests\TestCase;

class IrbanPerformanceTest extends TestCase
{
    public function test_amount_and_count_have_equal_weight_across_opds(): void
    {
        $base = (new SpjProgressService)->emptyOpdStats();
        $result = IrbanPerformance::calculate([
            ['akun_lengkap'=>10, 'akun_belum_dibelanjakan'=>1, 'anggaran_lengkap'=>100,
                'anggaran_belum_dibelanjakan'=>5000] + $base,
            ['akun_belum_ada_bukti'=>1, 'anggaran_belum_ada_bukti'=>900] + $base,
        ]);
        $this->assertSame(10, $result->accounts);
        $this->assertEquals(1000, $result->amount);
        $this->assertEquals(90, $result->countScore);
        $this->assertEquals(10, $result->amountScore);
        $this->assertEquals(50, $result->score);
        $this->assertSame('Sangat Kurang', $result->grade);
    }

    public function test_pending_and_correction_are_separate_and_not_counted_twice(): void
    {
        $stats = ['akun_lengkap'=>1, 'akun_tidak_lengkap'=>1, 'akun_belum_dinilai'=>1, 'akun_belum_ada_bukti'=>1,
            'anggaran_lengkap'=>100, 'anggaran_tidak_lengkap'=>200, 'anggaran_perlu_perbaikan'=>100,
            'anggaran_belum_dinilai'=>100, 'anggaran_belum_ada_bukti'=>100];
        $result = IrbanPerformance::calculate([$stats]);
        $this->assertEquals(400, $result->amount);
        $this->assertSame(43.75, $result->score);
        $row = (object) ['performance'=>$result, 'label'=>'Irban I', 'nama'=>'Contoh', 'total_opd'=>1,
            'total_sp2d'=>1, 'total_anggaran'=>400, 'akun_dengan_bukti'=>3, 'total_akun'=>4,
            'persentase'=>75, 'rata_opd'=>75, 'id'=>7];
        $this->view('dashboard.irban-performance', ['irbanSummaries'=>collect([$row])])
            ->assertSee('43,75')->assertSee('Sangat Kurang')->assertSee('irban_id=7');
    }

    public function test_unscored_regions_and_zero_budget_fallback(): void
    {
        $this->assertNull(IrbanPerformance::calculate([])->score);
        $this->assertNull(IrbanPerformance::calculate([['akun_lengkap'=>1,'akun_belum_dibelanjakan'=>1]])->score);
        foreach ([90=>'Sangat Baik',80=>'Baik',70=>'Cukup',60=>'Kurang',0=>'Sangat Kurang'] as $value=>$grade) {
            $result = IrbanPerformance::calculate([['akun_lengkap'=>$value,'akun_belum_ada_bukti'=>100-$value]]);
            $this->assertNull($result->amountScore);
            $this->assertEquals($value, $result->score);
            $this->assertSame($grade, $result->grade);
        }
    }
}
