<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingRecommendation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const MIN_ELIGIBILITY_PERCENT = 80.0;
    public const SETTING_KEY_MIN_PERCENT = 'billing_recommendation_min_percent';

    public const ALLOWED_TARGET_TRIWULAN = [2, 3, 4];

    protected $fillable = [
        'opd_id',
        'tahun',
        'target_triwulan',
        'status',
        'nomor_surat',
        'total_sp2d',
        'total_anggaran',
        'total_akun',
        'akun_dengan_bukti',
        'akun_lengkap',
        'akun_perlu_perbaikan',
        'akun_belum_dinilai',
        'akun_tidak_ada_bukti',
        'persentase_capaian',
        'min_eligibility_percent',
        'proposed_by',
        'proposed_at',
        'catatan_irban',
        'reviewed_by',
        'reviewed_at',
        'catatan_inspektur',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'target_triwulan' => 'integer',
            'total_sp2d' => 'integer',
            'total_anggaran' => 'float',
            'total_akun' => 'integer',
            'akun_dengan_bukti' => 'integer',
            'akun_lengkap' => 'integer',
            'akun_perlu_perbaikan' => 'integer',
            'akun_belum_dinilai' => 'integer',
            'akun_tidak_ada_bukti' => 'integer',
            'persentase_capaian' => 'float',
            'min_eligibility_percent' => 'float',
            'proposed_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public static function currentMinEligibilityPercent(): float
    {
        return AppSetting::getFloat(self::SETTING_KEY_MIN_PERCENT, self::MIN_ELIGIBILITY_PERCENT);
    }

    public static function formatThreshold(float $percent): string
    {
        return fmod($percent, 1.0) == 0.0
            ? (string) (int) round($percent)
            : number_format($percent, 1, '.', '');
    }

    public function effectiveMinEligibilityPercent(): float
    {
        return $this->min_eligibility_percent !== null
            ? (float) $this->min_eligibility_percent
            : self::MIN_ELIGIBILITY_PERCENT;
    }

    public static function evaluateCompletion(array $stats, float $minimum): array
    {
        // Rekap umum juga memasukkan akun belum dibelanjakan ke akun_lengkap.
        $complete = $stats['akun_lengkap'] - $stats['akun_belum_dibelanjakan'];
        $total = $stats['total_akun'];
        $stats['akun_lengkap'] = $complete;
        $stats['persentase'] = $total > 0 ? round(100 * $complete / $total, 1) : 0.0;
        // Bandingkan dalam persepuluh persen sebelum pembulatan tampilan.
        $stats['is_eligible'] = $stats['total_sp2d'] > 0 && $total > 0
            && 1000 * $complete >= $total * (int) round($minimum * 10);

        return $stats;
    }

    public function isDiscretion(): bool
    {
        return $this->catatan_irban === 'Diterbitkan langsung atas kewenangan diskresi Inspektur Daerah.'
            || (float) $this->persentase_capaian < $this->effectiveMinEligibilityPercent();
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Batas triwulan SPJ kumulatif yang dievaluasi untuk periode rekomendasi ini.
     * Awal Trw 2 -> Trw 1; Awal Trw 3 -> Trw 1 s.d. 2; Awal Trw 4 -> Trw 1 s.d. 3.
     */
    public function evaluatedMaxTriwulan(): int
    {
        return max(1, $this->target_triwulan - 1);
    }

    public function periodeLabel(): string
    {
        return self::labelForTargetTriwulan($this->target_triwulan);
    }

    public function cakupanLabel(): string
    {
        return self::cakupanForTargetTriwulan($this->target_triwulan);
    }

    public static function labelForTargetTriwulan(int $targetTriwulan): string
    {
        return match ($targetTriwulan) {
            2 => 'Awal Triwulan II',
            3 => 'Awal Triwulan III',
            4 => 'Awal Triwulan IV',
            default => 'Triwulan ' . $targetTriwulan,
        };
    }

    public static function cakupanForTargetTriwulan(int $targetTriwulan): string
    {
        return match ($targetTriwulan) {
            2 => 'Capaian SPJ Triwulan I',
            3 => 'Capaian Kumulatif SPJ Triwulan I s.d. II',
            4 => 'Capaian Kumulatif SPJ Triwulan I s.d. III',
            default => 'Capaian SPJ',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Rekomendasi Telah Terbit',
            self::STATUS_REJECTED => 'Tidak Layak / Ditolak',
            default => 'Menunggu Telaah Inspektur',
        };
    }

    /**
     * Hash kriptografis HMAC-SHA256 berbasis APP_KEY server.
     * Tidak dapat dipalsukan atau ditiru tanpa kunci rahasia server.
     */
    public function signatureHash(): string
    {
        $payload = implode('|', [
            'KAWALSPJ-REK-V1',
            $this->id,
            $this->opd_id,
            $this->tahun,
            $this->target_triwulan,
            (string) $this->nomor_surat,
            $this->reviewed_at?->format('Y-m-d H:i:s') ?? '',
            number_format((float) $this->persentase_capaian, 1, '.', ''),
        ]);

        return hash_hmac('sha256', $payload, (string) config('app.key'));
    }

    /**
     * Kode verifikasi elektronik ringkas yang dicetak pada blok tanda tangan.
     */
    public function signatureCode(): string
    {
        $upper = strtoupper(substr($this->signatureHash(), 0, 20));
        return 'KWL-' . implode('-', str_split($upper, 4));
    }
}
