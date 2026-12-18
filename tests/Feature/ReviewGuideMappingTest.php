<?php

namespace Tests\Feature;

use App\Models\ReviewGuide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReviewGuideMappingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guides_follow_account_code_and_review_permissions(): void
    {
        $this->seed();
        $admin = User::role('admin')->firstOrFail();
        $irban = User::role('irban')->firstOrFail();
        $opd = DB::table('auditor_opd_assignments')->where('user_id', $irban->id)->value('opd_id');
        $sp2d = DB::table('sp2d')->where('opd_id', $opd)->first();
        $code = DB::table('sp2d_budget_codes')->where('sp2d_id', $sp2d->id)->value('kode_belanja');
        $guide = ReviewGuide::where('kode_rekening', $code)->firstOrFail();
        $url = route('spj.upload', ['opd_id' => $opd]);
        $this->actingAs($admin)->get(route('review-guides.create'))->assertOk();
        $input = [
            'kode_rekening' => $code, 'nama_belanja' => 'Panduan contoh',
            'required_documents' => "Kwitansi, Kontrak\nKontrak\nBAST", 'notes' => 'Catatan internal uji',
            'is_active' => 1,
        ];
        $this->put(route('review-guides.update', $guide), $input)->assertSessionHasNoErrors();
        $this->assertSame(['Kwitansi', 'Kontrak', 'BAST'], $guide->fresh()->required_documents);
        $this->actingAs($irban)->get($url)->assertOk()->assertSee('Catatan internal uji')
            ->assertViewHas('reviewGuides', fn ($items) => $items->has($code));
        $this->get(route('review-guides.index'))->assertForbidden();
        $this->actingAs(User::role('opd_admin')->firstOrFail())
            ->get(route('spj.upload'))->assertOk()->assertDontSee('Catatan internal uji');
        $input['is_active'] = 0;
        $this->actingAs($admin)->put(route('review-guides.update', $guide), $input)->assertSessionHasNoErrors();
        $this->actingAs($irban)->get($url)->assertOk()->assertDontSee('Catatan internal uji')
            ->assertViewHas('reviewGuides', fn ($items) => ! $items->has($code));
    }
}
