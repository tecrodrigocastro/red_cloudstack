<?php

declare(strict_types=1);

namespace Cloudstack\Client;

/**
 * Assinatura HMAC-SHA1 da API do CloudStack.
 *
 * Mesmo algoritmo implementado em scripts/cs_call.py no repo de dev
 * (red_cloudstack), documentado em docs/02-api-e-autenticacao.md:
 *   1. ordena os parametros pelo nome, em minusculas;
 *   2. monta a query com os valores url-encoded (%20 para espaco);
 *   3. converte a query inteira para minusculas;
 *   4. HMAC-SHA1 com a secret key, em base64.
 */
final class Signature
{
    /**
     * @param  array<string, scalar>  $params  Parametros sem a propria "signature".
     */
    public static function sign(array $params, string $secretKey): string
    {
        ksort($params, SORT_STRING | SORT_FLAG_CASE);

        $pairs = [];
        foreach ($params as $key => $value) {
            $pairs[] = mb_strtolower($key).'='.rawurlencode((string) $value);
        }
        $query = mb_strtolower(implode('&', $pairs));

        $digest = hash_hmac('sha1', $query, $secretKey, binary: true);

        return base64_encode($digest);
    }
}
