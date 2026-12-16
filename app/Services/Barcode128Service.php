<?php

namespace App\Services;

class Barcode128Service
{
    /**
     * Pola bar/space standar ISO/IEC 15417 Code 128 (kode 0..106).
     *
     * @var array<int, string>
     */
    private const PATTERNS = [
        '212222','222122','222221','121223','121322','131222','122213','122312','132212','221213',
        '221312','231212','112232','122132','122231','113222','123122','123221','223211','221132',
        '221231','213212','223112','312131','311222','321122','321221','312212','322112','322211',
        '212123','212321','232121','111323','131123','131321','112313','132113','132311','211313',
        '231113','231311','112133','112331','132131','113123','113321','133121','313121','211331',
        '231131','213113','213311','213131','311123','311321','331121','312113','312311','332111',
        '314111','221411','431111','111224','111422','121124','121421','141122','141221','112214',
        '112412','122114','122411','142112','142211','241211','221114','413111','241112','134111',
        '111242','121142','121241','114212','124112','124211','411212','421112','421211','212141',
        '214121','412121','111143','111341','131141','114113','114311','411113','411311','113141',
        '114131','311141','411131','211412','211214','211232','2331112',
    ];

    /**
     * Hasilkan SVG Code 128B (ASCII 32..126) sebagai data URI base64 agar tajam di DomPDF.
     */
    public function toDataUriSvg(string $text, int $height = 34): string
    {
        $codes = [104]; // Start Code B
        $checksum = 104;

        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $ord = ord($text[$i]);
            if ($ord < 32 || $ord > 126) {
                continue;
            }
            $val = $ord - 32;
            $codes[] = $val;
            $checksum += $val * ($i + 1);
        }

        $codes[] = $checksum % 103;
        $codes[] = 106; // Stop Code

        $quiet = 10;
        $x = $quiet;
        $rects = '';

        foreach ($codes as $code) {
            $pattern = self::PATTERNS[$code] ?? '';
            $pLen = strlen($pattern);
            for ($j = 0; $j < $pLen; $j++) {
                $w = (int) $pattern[$j];
                if ($j % 2 === 0) {
                    $rects .= "<rect x=\"{$x}\" y=\"0\" width=\"{$w}\" height=\"{$height}\" fill=\"#000000\"/>";
                }
                $x += $w;
            }
        }

        $totalWidth = $x + $quiet;
        $svg = "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$totalWidth} {$height}\" width=\"{$totalWidth}\" height=\"{$height}\" shape-rendering=\"crispEdges\">"
            . "<rect width=\"{$totalWidth}\" height=\"{$height}\" fill=\"#ffffff\"/>"
            . $rects
            . "</svg>";

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
