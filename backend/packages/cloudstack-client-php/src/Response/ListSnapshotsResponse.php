<?php

// GERADO AUTOMATICAMENTE (listSnapshots) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists all available snapshots for the account.
 */
final class ListSnapshotsResponse
{
    public const ITEMS_KEY = 'snapshot';
    /** @var array<string, mixed> */
    private array $raw;

    private function __construct(array $raw)
    {
        $this->raw = $raw;
    }

    public static function fromArray(array $raw): self
    {
        return new self($raw);
    }

    /** @return self[] */
    public static function fromCollection(array $items): array
    {
        return array_map(fn (array $item): self => self::fromArray($item), $items);
    }

    /**
     * Extrai "snapshot" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * ID of the datastore for the snapshot entry
     */
    public function getDatastoreid(): ?string
    {
        $value = $this->raw['datastoreid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The date the Snapshot was created
     */
    public function getCreated(): ?string
    {
        $value = $this->raw['created'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * state of the disk volume
     */
    public function getVolumestate(): ?string
    {
        $value = $this->raw['volumestate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The list of resource tags associated
     */
    public function getTags(): ?array
    {
        $value = $this->raw['tags'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The Account associated with the Snapshot
     */
    public function getAccount(): ?string
    {
        $value = $this->raw['account'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The domain ID of the Snapshot's Account
     */
    public function getDomainid(): ?string
    {
        $value = $this->raw['domainid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * state of the snapshot on the datastore
     */
    public function getDatastorestate(): ?string
    {
        $value = $this->raw['datastorestate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The type of the Snapshot
     */
    public function getSnapshottype(): ?string
    {
        $value = $this->raw['snapshottype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Name of the disk volume
     */
    public function getVolumename(): ?string
    {
        $value = $this->raw['volumename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The parent ID of the Snapshot
     */
    public function getParent(): ?string
    {
        $value = $this->raw['parent'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if the entity/resource has annotations
     */
    public function getHasannotations(): ?bool
    {
        $value = $this->raw['hasannotations'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Virtual size of backedup Snapshot on image store
     */
    public function getVirtualsize(): ?int
    {
        $value = $this->raw['virtualsize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The current status of the latest async job acting on this object
     */
    public function getJobstatus(): ?int
    {
        $value = $this->raw['jobstatus'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * ID of the Snapshot
     */
    public function getId(): ?string
    {
        $value = $this->raw['id'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The project id of the Snapshot
     */
    public function getProjectid(): ?string
    {
        $value = $this->raw['projectid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * type of the datastore for the snapshot entry
     */
    public function getDatastoretype(): ?string
    {
        $value = $this->raw['datastoretype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * ID of the disk volume
     */
    public function getVolumeid(): ?string
    {
        $value = $this->raw['volumeid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * chain size of snapshot including all parent snapshots. Shown only for incremental snapshots if snapshot.show.chain.size setting is set to true
     */
    public function getChainsize(): ?int
    {
        $value = $this->raw['chainsize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Name of the Snapshot
     */
    public function getName(): ?string
    {
        $value = $this->raw['name'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The parent name of the Snapshot
     */
    public function getParentname(): ?string
    {
        $value = $this->raw['parentname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Type of the disk volume
     */
    public function getVolumetype(): ?string
    {
        $value = $this->raw['volumetype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The state of the Snapshot. BackedUp means that Snapshot is ready to be used; Creating - the Snapshot is being allocated on the primary storage; BackingUp - the Snapshot is being backed up on secondary storage
     */
    public function getState(): ?array
    {
        $value = $this->raw['state'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * download progress of a snapshot
     */
    public function getDownloaddetails(): ?array
    {
        $value = $this->raw['downloaddetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * ID of the availability zone
     */
    public function getZoneid(): ?string
    {
        $value = $this->raw['zoneid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The domain name of the Snapshot's Account
     */
    public function getDomain(): ?string
    {
        $value = $this->raw['domain'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * path of the Domain the snapshot's account belongs to
     */
    public function getDomainpath(): ?string
    {
        $value = $this->raw['domainpath'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * name of the availability zone
     */
    public function getZonename(): ?string
    {
        $value = $this->raw['zonename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Display name of the os on volume
     */
    public function getOsdisplayname(): ?string
    {
        $value = $this->raw['osdisplayname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The UUID of the latest async job acting on this object
     */
    public function getJobid(): ?string
    {
        $value = $this->raw['jobid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Valid location types are primary and secondary.
     */
    public function getLocationtype(): ?string
    {
        $value = $this->raw['locationtype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Physical size of backed up Snapshot on image store
     */
    public function getPhysicalsize(): ?int
    {
        $value = $this->raw['physicalsize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * name of the datastore for the snapshot entry
     */
    public function getDatastorename(): ?string
    {
        $value = $this->raw['datastorename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the status of the template
     */
    public function getStatus(): ?string
    {
        $value = $this->raw['status'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Indicates whether the underlying storage supports reverting the volume to this Snapshot
     */
    public function getRevertable(): ?bool
    {
        $value = $this->raw['revertable'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The project name of the Snapshot
     */
    public function getProject(): ?string
    {
        $value = $this->raw['project'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * ID of the os on volume
     */
    public function getOstypeid(): ?string
    {
        $value = $this->raw['ostypeid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Valid types are hourly, daily, weekly, monthy, Template, and none.
     */
    public function getIntervaltype(): ?string
    {
        $value = $this->raw['intervaltype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->raw;
    }
}
