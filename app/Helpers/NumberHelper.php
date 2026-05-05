<?php
namespace app\Helpers;

class NumberHelper {
    public static function montoEnLetras($amount) {
        $amount = number_format($amount, 2, '.', '');
        $parts = explode('.', $amount);
        $integer = (int)$parts[0];
        $decimals = $parts[1];

        $words = self::convertir($integer);

        return "SON: " . mb_strtoupper($words) . " CON " . $decimals . "/100 SOLES";
    }

    private static function convertir($n) {
        $unidades = ['', 'un', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve'];
        $decenas = ['', 'diez', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
        $especiales = [
            11 => 'once', 12 => 'doce', 13 => 'trece', 14 => 'catorce', 15 => 'quince',
            16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve',
            21 => 'veintiuno', 22 => 'veintidós', 23 => 'veintitrés', 24 => 'veinticuatro',
            25 => 'veinticinco', 26 => 'veintiséis', 27 => 'veintidós', 28 => 'veintiocho', 29 => 'veintinueve'
        ];
        $centenas = ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];

        if ($n == 0) return 'cero';
        if ($n == 100) return 'cien';

        $res = '';

        if ($n >= 1000000) {
            $millones = floor($n / 1000000);
            $res .= ($millones == 1 ? 'un millón ' : self::convertir($millones) . ' millones ');
            $n %= 1000000;
        }

        if ($n >= 1000) {
            $miles = floor($n / 1000);
            $res .= ($miles == 1 ? 'mil ' : self::convertir($miles) . ' mil ');
            $n %= 1000;
        }

        if ($n >= 100) {
            $res .= $centenas[floor($n / 100)] . ' ';
            $n %= 100;
        }

        if ($n >= 11 && $n <= 29) {
            $res .= $especiales[$n] . ' ';
        } else {
            if ($n >= 10) {
                $res .= $decenas[floor($n / 10)] . ' ';
                $n %= 10;
                if ($n > 0) $res .= 'y ' . $unidades[$n] . ' ';
            } else if ($n > 0) {
                $res .= $unidades[$n] . ' ';
            }
        }

        return trim($res);
    }
}
