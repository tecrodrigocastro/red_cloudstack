<?php

declare(strict_types=1);

namespace Cloudstack\Client;

/**
 * Serializa parametros do tipo "map" da API do CloudStack.
 *
 * O CloudStack espera o formato `nome[0].chave=valor&nome[1].chave=valor`.
 * Para o caso comum de mapas chave/valor simples (ex.: filtro de tags),
 * aceita tambem um array associativo direto (`['env' => 'prod']`) e
 * converte sozinho pro formato indexado.
 */
final class MapParameter
{
    /**
     * @param  array<int, array<string, scalar>>|array<string, scalar>  $map
     * @return array<string, scalar>
     */
    public static function flatten(string $name, array $map): array
    {
        $groups = self::isList($map) ? $map : self::fromAssociative($map);

        $flattened = [];
        foreach (array_values($groups) as $index => $group) {
            foreach ($group as $key => $value) {
                $flattened["{$name}[{$index}].{$key}"] = $value;
            }
        }

        return $flattened;
    }

    /**
     * @param  array<string, scalar>  $map
     * @return array<int, array<string, scalar>>
     */
    private static function fromAssociative(array $map): array
    {
        $groups = [];
        foreach ($map as $key => $value) {
            $groups[] = ['key' => $key, 'value' => $value];
        }

        return $groups;
    }

    private static function isList(array $array): bool
    {
        return array_is_list($array);
    }
}
