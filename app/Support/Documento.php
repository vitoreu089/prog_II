<?php
namespace App\Support;

class Documento
{
    public static function normalizar(string $valor): string
    {
        return strtoupper(preg_replace('/[.\/\-\s]/', '', $valor));
    }

    public static function valido(string $tipo, string $valor): bool
    {
        $doc = self::normalizar($valor);
        if ($tipo === 'PF') {
            if (!preg_match('/^[0-9]{11}$/D', $doc) || preg_match('/^(.)\1{10}$/D', $doc)) return false;
            $base = substr($doc, 0, 9);
            $base .= self::digito($base, range(10, 2));
            $base .= self::digito($base, range(11, 2));
            return $base === $doc;
        }
        if ($tipo !== 'PJ' || !preg_match('/^[A-Z0-9]{12}[0-9]{2}$/D', $doc) || preg_match('/^(.)\1{13}$/D', $doc)) return false;
        $base = substr($doc, 0, 12);
        $base .= self::digito($base, [5,4,3,2,9,8,7,6,5,4,3,2]);
        $base .= self::digito($base, [6,5,4,3,2,9,8,7,6,5,4,3,2]);
        return $base === $doc;
    }

    private static function digito(string $base, array $pesos): int
    {
        $soma = 0;
        foreach ($pesos as $i => $peso) {
            $soma += (ord($base[$i]) - 48) * $peso;
        }
        $resto = $soma % 11;
        return $resto < 2 ? 0 : 11 - $resto;
    }
}
