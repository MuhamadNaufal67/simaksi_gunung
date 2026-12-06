<?php

namespace App\Support;

use Carbon\Carbon;

/** Indonesian date labels for climbing schedules. */
class Tanggal
{
    /** "13 Des 2026" */
    public static function pendek($date): string
    {
        return $date ? Carbon::parse($date)->locale('id')->translatedFormat('j M Y') : '-';
    }

    /** "13–15 Des 2026", "30 Nov – 2 Des 2026", "31 Des 2026 – 1 Jan 2027"; one date when there is no end date. */
    public static function rentang($naik, $turun): string
    {
        if (! $naik) {
            return '-';
        }
        $a = Carbon::parse($naik)->locale('id');
        if (! $turun || Carbon::parse($turun)->isSameDay($a)) {
            return self::pendek($a);
        }
        $b = Carbon::parse($turun)->locale('id');
        if ($a->year !== $b->year) {
            return self::pendek($a).' – '.self::pendek($b);
        }
        if ($a->month !== $b->month) {
            return $a->translatedFormat('j M').' – '.$b->translatedFormat('j M Y');
        }

        return $a->format('j').'–'.$b->translatedFormat('j M Y');
    }
}
