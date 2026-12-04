<?php

// GERADO AUTOMATICAMENTE (listCapabilities) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Lists capabilities
 */
final class ListCapabilitiesRequest implements RequestInterface
{
    private ?string $domainid = null;

    public function __construct() {}

    /**
     * the domain for listing capabilities.
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listCapabilities';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }

        return $params;
    }
}
