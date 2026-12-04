<?php

// GERADO AUTOMATICAMENTE (rebootVirtualMachine) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Reboots  an Instance.
 */
final class RebootVirtualMachineRequest implements RequestInterface
{
    private ?bool $forced = null;
    private ?bool $bootintosetup = null;

    public function __construct(
        private readonly string $id
    ) {}

    /**
     * Force reboot the Instance (It is Stopped and then Started)
     */
    public function withForced(bool $forced): static
    {
        $clone = clone $this;
        $clone->forced = $forced;

        return $clone;
    }

    /**
     * Boot into hardware setup menu or not
     */
    public function withBootintosetup(bool $bootintosetup): static
    {
        $clone = clone $this;
        $clone->bootintosetup = $bootintosetup;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'rebootVirtualMachine';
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
        if ($this->bootintosetup !== null) {
            $params['bootintosetup'] = ($this->bootintosetup ? 'true' : 'false');
        }

        return $params;
    }
}
