<?php

// GERADO AUTOMATICAMENTE (stopVirtualMachine) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Stops  an Instance.
 */
final class StopVirtualMachineRequest implements RequestInterface
{
    private ?bool $forced = null;

    public function __construct(
        private readonly string $id
    ) {}

    /**
     * Force stop the Instance (Instance is marked as Stopped even when command fails to be send to the backend, otherwise a force poweroff is attempted). This option is to be used if the caller knows the Instance is stopped and should be marked as such.
     */
    public function withForced(bool $forced): static
    {
        $clone = clone $this;
        $clone->forced = $forced;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'stopVirtualMachine';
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

        return $params;
    }
}
