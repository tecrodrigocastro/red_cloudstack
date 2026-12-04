<?php

// GERADO AUTOMATICAMENTE (destroyVirtualMachine) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Destroys  an Instance. Once destroyed, only the administrator can recover it.
 */
final class DestroyVirtualMachineRequest implements RequestInterface
{
    private ?bool $forced = null;
    private ?bool $expunge = null;
    private ?array $volumeids = null;

    public function __construct(
        private readonly string $id
    ) {}

    /**
     * Force destroy the Instance
     */
    public function withForced(bool $forced): static
    {
        $clone = clone $this;
        $clone->forced = $forced;

        return $clone;
    }

    /**
     * If true is passed, the Instance is expunged immediately. False by default.
     */
    public function withExpunge(bool $expunge): static
    {
        $clone = clone $this;
        $clone->expunge = $expunge;

        return $clone;
    }

    /**
     * Comma separated list of UUIDs for volumes that will be deleted
     */
    public function withVolumeids(array $volumeids): static
    {
        $clone = clone $this;
        $clone->volumeids = $volumeids;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'destroyVirtualMachine';
    }

    public function isAsync(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        $params = [];
        $params['id'] = $this->id;
        if ($this->forced !== null) {
            $params['forced'] = ($this->forced ? 'true' : 'false');
        }
        if ($this->expunge !== null) {
            $params['expunge'] = ($this->expunge ? 'true' : 'false');
        }
        if ($this->volumeids !== null) {
            $params['volumeids'] = implode(',', $this->volumeids);
        }

        return $params;
    }
}
