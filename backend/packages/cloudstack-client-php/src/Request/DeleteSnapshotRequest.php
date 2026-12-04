<?php

// GERADO AUTOMATICAMENTE (deleteSnapshot) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Deletes a Snapshot of a disk volume.
 */
final class DeleteSnapshotRequest implements RequestInterface
{
    private ?string $zoneid = null;

    public function __construct(
        private readonly string $id
    ) {}

    /**
     * The ID of the zone for the snapshot
     */
    public function withZoneid(string $zoneid): static
    {
        $clone = clone $this;
        $clone->zoneid = $zoneid;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'deleteSnapshot';
    }

    public function isAsync(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        $params = [];
        $params['id'] = $this->id;
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }

        return $params;
    }
}
