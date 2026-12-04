<?php

// GERADO AUTOMATICAMENTE (createSnapshot) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * Creates an instant Snapshot of a volume.
 */
final class CreateSnapshotRequest implements RequestInterface
{
    private ?bool $asyncbackup = null;
    private ?string $locationtype = null;
    private ?array $storageids = null;
    private ?bool $usestoragereplication = null;
    private ?bool $quiescevm = null;
    private ?string $policyid = null;
    private ?string $account = null;
    private ?string $domainid = null;
    private ?string $name = null;
    private ?array $zoneids = null;
    private ?array $tags = null;

    public function __construct(
        private readonly string $volumeid
    ) {}

    /**
     * Asynchronous backup if true
     */
    public function withAsyncbackup(bool $asyncbackup): static
    {
        $clone = clone $this;
        $clone->asyncbackup = $asyncbackup;

        return $clone;
    }

    /**
     * Currently applicable only for managed storage. Valid location types: 'primary', 'secondary'. Default = 'primary'.
     */
    public function withLocationtype(string $locationtype): static
    {
        $clone = clone $this;
        $clone->locationtype = $locationtype;

        return $clone;
    }

    /**
     * A comma-separated list of IDs of the storage pools in other zones in which the snapshot will be made available. The snapshot will always be made available in the zone in which the volume is present.
     */
    public function withStorageids(array $storageids): static
    {
        $clone = clone $this;
        $clone->storageids = $storageids;

        return $clone;
    }

    /**
     * Enables the snapshot to be copied to the supported primary storages when the config 'use.storage.replication' is set to true for the storage or globally. This is supported only for StorPool storage for now.
     */
    public function withUsestoragereplication(bool $usestoragereplication): static
    {
        $clone = clone $this;
        $clone->usestoragereplication = $usestoragereplication;

        return $clone;
    }

    /**
     * Quiesce Instance if true
     */
    public function withQuiescevm(bool $quiescevm): static
    {
        $clone = clone $this;
        $clone->quiescevm = $quiescevm;

        return $clone;
    }

    /**
     * Policy ID of the Snapshot, if this is null, then use MANUAL_POLICY.
     */
    public function withPolicyid(string $policyid): static
    {
        $clone = clone $this;
        $clone->policyid = $policyid;

        return $clone;
    }

    /**
     * The Account of the Snapshot. The Account parameter must be used with the domainId parameter.
     */
    public function withAccount(string $account): static
    {
        $clone = clone $this;
        $clone->account = $account;

        return $clone;
    }

    /**
     * The domain ID of the Snapshot. If used with the Account parameter, specifies a domain for the Account associated with the disk volume. If Account is NOT provided then snapshot will be assigned to the caller Account and domain.
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    /**
     * The name of the Snapshot
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    /**
     * A comma-separated list of IDs of the zones in which the snapshot will be made available. The snapshot will always be made available in the zone in which the volume is present.
     */
    public function withZoneids(array $zoneids): static
    {
        $clone = clone $this;
        $clone->zoneids = $zoneids;

        return $clone;
    }

    /**
     * Map of tags (key/value pairs)
     */
    public function withTags(array $tags): static
    {
        $clone = clone $this;
        $clone->tags = $tags;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'createSnapshot';
    }

    public function isAsync(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        $params = [];
        $params['volumeid'] = $this->volumeid;
        if ($this->asyncbackup !== null) {
            $params['asyncbackup'] = ($this->asyncbackup ? 'true' : 'false');
        }
        if ($this->locationtype !== null) {
            $params['locationtype'] = $this->locationtype;
        }
        if ($this->storageids !== null) {
            $params['storageids'] = implode(',', $this->storageids);
        }
        if ($this->usestoragereplication !== null) {
            $params['usestoragereplication'] = ($this->usestoragereplication ? 'true' : 'false');
        }
        if ($this->quiescevm !== null) {
            $params['quiescevm'] = ($this->quiescevm ? 'true' : 'false');
        }
        if ($this->policyid !== null) {
            $params['policyid'] = $this->policyid;
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->zoneids !== null) {
            $params['zoneids'] = implode(',', $this->zoneids);
        }
        if ($this->tags !== null) {
            foreach (MapParameter::flatten('tags', $this->tags) as $k => $v) {
                $params[$k] = $v;
            }
        }

        return $params;
    }
}
