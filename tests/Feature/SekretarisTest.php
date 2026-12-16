<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SekretarisTest extends TestCase
{
    public function test_read_only_access(): void
    {
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        (require database_path('migrations/2026_04_17_122643_create_permission_tables.php'))->up();
        (require database_path('migrations/2026_12_17_000001_add_sekretaris_role.php'))->up();
        DB::statement('CREATE TABLE users (id INTEGER PRIMARY KEY, last_seen_at TEXT)');
        $user = new User();
        $user->id = 10;
        $user->exists = true;
        $user->assignRole('sekretaris');
        $this->actingAs($user);
        $this->app['url']->forceRootUrl('http://localhost');
        $this->assertTrue($user->canViewAllOpds());
        $this->assertTrue($user->can('view_reports'));
        foreach (['upload_spj', 'review_spj', 'manage_spj', 'propose_billing_recommendation', 'review_billing_recommendation', 'manage_users'] as $permission) {
            $this->assertFalse($user->can($permission));
        }

        $this->assertTrue($user->can('export_reports'));
        $this->post('/spj')->assertForbidden();
        $this->post('/dashboard/excluded-opds')->assertForbidden();
        $this->post('/rekomendasi-tagihan')->assertForbidden();
        $this->post('/rekomendasi-tagihan/settings/threshold')->assertForbidden();
        $this->post('/rekomendasi-tagihan/direct-approve')->assertForbidden();
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\SubstituteBindings::class);
        $this->post('/rekomendasi-tagihan/1/decide')->assertForbidden();
        $this->delete('/rekomendasi-tagihan/1')->assertForbidden();
        $billing = $this->mock(\App\Http\Controllers\BillingRecommendation\BillingRecommendationController::class);
        foreach (['index' => '', 'show' => '/1', 'cetakPdf' => '/1/pdf'] as $method => $suffix) {
            $billing->shouldReceive($method)->once()->andReturn(response('OK'));
            $this->get('/rekomendasi-tagihan'.$suffix)->assertOk();
        }
        $this->post('/spj/1/review')->assertForbidden();
        $this->post('/spj/1/documents')->assertForbidden();
        $this->delete('/spj/documents/1')->assertForbidden();
        $reports = $this->mock(\App\Http\Controllers\Report\ReportController::class);
        $reports->shouldReceive('cetakLaporan')->twice()->andReturn(response('OK'));
        $reports->shouldReceive('rekapCapaian')->twice()->andReturn(response('OK'));
        foreach (['/reports/cetak', '/reports/rekap-capaian'] as $path) {
            $this->get($path.'?export=pdf')->assertOk();
            $this->get($path.'?export=excel')->assertOk();
        }

        $this->mock(\App\Http\Controllers\Spj\SpjController::class)
            ->shouldReceive('upload')->once()->andReturn(response('OK'));
        $this->get('/spj/upload')->assertOk();
    }
}
