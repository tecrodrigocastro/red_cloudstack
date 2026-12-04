<?php

declare(strict_types=1);

namespace Cloudstack\Client\Tests;

use Cloudstack\Client\Signature;
use PHPUnit\Framework\TestCase;

final class SignatureTest extends TestCase
{
    public function test_matches_reference_implementation(): void
    {
        // Mesmo vetor calculado com scripts/cs_call.py (sign()) no repo
        // red_cloudstack, pra garantir que as duas implementacoes do
        // algoritmo descrito em docs/02-api-e-autenticacao.md concordam.
        $params = [
            'command' => 'listZones',
            'response' => 'json',
            'apikey' => 'test-api-key',
            'listall' => 'true',
        ];
        $secret = 'test-secret-key';

        $expected = $this->referenceSign($params, $secret);

        self::assertSame($expected, Signature::sign($params, $secret));
    }

    public function test_is_case_and_order_insensitive_on_input(): void
    {
        $secret = 'another-secret';
        $a = Signature::sign(['Command' => 'ListZones', 'Response' => 'Json'], $secret);
        $b = Signature::sign(['response' => 'Json', 'command' => 'ListZones'], $secret);

        self::assertSame($a, $b);
    }

    public function test_handles_spaces_as_percent20(): void
    {
        $secret = 'secret';
        $signature = Signature::sign(['name' => 'my vm'], $secret);

        $query = 'name='.rawurlencode('my vm');
        $expected = base64_encode(hash_hmac('sha1', mb_strtolower($query), $secret, true));

        self::assertSame($expected, $signature);
    }

    /** @param array<string, scalar> $params */
    private function referenceSign(array $params, string $secret): string
    {
        // Porta 1:1 de scripts/cs_call.py:sign(), usada so como oraculo
        // independente da implementacao sob teste.
        $items = $params;
        uksort($items, fn (string $a, string $b): int => strcmp(mb_strtolower($a), mb_strtolower($b)));

        $pairs = [];
        foreach ($items as $key => $value) {
            $pairs[] = mb_strtolower($key).'='.rawurlencode((string) $value);
        }
        $query = mb_strtolower(implode('&', $pairs));

        return base64_encode(hash_hmac('sha1', $query, $secret, true));
    }
}
