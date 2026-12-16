<?php

namespace App\Services;

class IrbanPerformance
{
    // Poin usulan untuk setiap akun dan setiap rupiah dengan status yang sama.
    public const POINTS = [
        'Lengkap' => 100,
        'Tidak Lengkap' => 50,
        'Belum Dinilai' => 25,
        'Belum Ada Bukti' => 0,
    ];

    public const GRADES = [
        90 => ['Sangat Baik', 'emerald'],
        80 => ['Baik', 'blue'],
        70 => ['Cukup', 'slate'],
        60 => ['Kurang', 'amber'],
        0 => ['Sangat Kurang', 'rose'],
    ];

    public static function calculate(array $opds): object
    {
        $sum = static fn (string $key) => array_sum(array_column($opds, $key));
        $unspent = $sum('akun_belum_dibelanjakan');
        // Rekap umum memasukkan belum dibelanjakan dalam akun_lengkap,
        // tetapi anggaran_lengkap sudah terpisah dari anggaran_belum_dibelanjakan.
        $rows = [
            'Lengkap' => [$sum('akun_lengkap') - $unspent, $sum('anggaran_lengkap')],
            'Tidak Lengkap' => [$sum('akun_tidak_lengkap'), $sum('anggaran_perlu_perbaikan')],
            'Belum Dinilai' => [$sum('akun_belum_dinilai'), $sum('anggaran_belum_dinilai')],
            'Belum Ada Bukti' => [$sum('akun_belum_ada_bukti'), $sum('anggaran_belum_ada_bukti')],
        ];
        $accounts = $amount = $weightedAccounts = $weightedAmount = 0;
        foreach ($rows as $label => [$count, $value]) {
            $accounts += $count;
            $amount += $value;
            $weightedAccounts += $count * self::POINTS[$label];
            $weightedAmount += $value * self::POINTS[$label];
        }

        $countScore = $accounts > 0 ? $weightedAccounts / $accounts : null;
        $amountScore = $amount > 0 ? $weightedAmount / $amount : null;
        $score = $countScore === null ? null : round(($countScore + ($amountScore ?? $countScore)) / 2, 2);
        [$grade, $tone] = ['Belum ada data', 'slate'];
        if ($score !== null) {
            foreach (self::GRADES as $minimum => [$name, $color]) {
                if ($score >= $minimum) {
                    [$grade, $tone] = [$name, $color];
                    break;
                }
            }
        }

        $rows['Belum Dibelanjakan'] = [$unspent, $sum('anggaran_belum_dibelanjakan')];

        return (object) compact('rows', 'accounts', 'amount', 'countScore', 'amountScore', 'score', 'grade', 'tone');
    }
}
