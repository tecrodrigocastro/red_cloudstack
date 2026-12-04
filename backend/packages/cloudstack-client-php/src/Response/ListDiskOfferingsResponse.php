<?php

// GERADO AUTOMATICAMENTE (listDiskOfferings) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists all available disk offerings.
 */
final class ListDiskOfferingsResponse
{
    public const ITEMS_KEY = 'diskoffering';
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
     * Extrai "diskoffering" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * Bytes write rate of the disk offering
     */
    public function getDiskbyteswriterate(): ?int
    {
        $value = $this->raw['diskBytesWriteRate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Whether disks using this offering will be encrypted on primary storage
     */
    public function getEncrypt(): ?bool
    {
        $value = $this->raw['encrypt'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Returns true if the disk offering is suitable for the given virtual machine for disk creation otherwise false
     */
    public function getSuitableforvirtualmachine(): ?bool
    {
        $value = $this->raw['suitableforvirtualmachine'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * Burst bytes read rate of the disk offering
     */
    public function getDiskbytesreadratemax(): ?int
    {
        $value = $this->raw['diskBytesReadRateMax'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Length (in seconds) of the burst
     */
    public function getDiskbytesreadratemaxlength(): ?int
    {
        $value = $this->raw['diskBytesReadRateMaxLength'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The name of the disk offering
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
     * The size of the disk offering in GB
     */
    public function getDisksize(): ?int
    {
        $value = $this->raw['disksize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * state of the disk offering
     */
    public function getState(): ?string
    {
        $value = $this->raw['state'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The vsphere storage policy tagged to the disk offering in case of VMware
     */
    public function getVspherestoragepolicy(): ?string
    {
        $value = $this->raw['vspherestoragepolicy'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Length (in second) of the burst
     */
    public function getDiskiopsreadratemaxlength(): ?int
    {
        $value = $this->raw['diskIopsReadRateMaxLength'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Length (in seconds) of the burst
     */
    public function getDiskbyteswriteratemaxlength(): ?int
    {
        $value = $this->raw['diskBytesWriteRateMaxLength'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The domain name(s) this disk offering belongs to. Ignore this information as it is not currently applicable.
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
     * The min IOPS of the disk offering
     */
    public function getMiniops(): ?int
    {
        $value = $this->raw['miniops'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * To allow or disallow the resize operation on the disks created from this disk offering, if the flag is true then resize is not allowed
     */
    public function getDisksizestrictness(): ?bool
    {
        $value = $this->raw['disksizestrictness'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * I/O requests read rate of the disk offering
     */
    public function getDiskiopsreadrate(): ?int
    {
        $value = $this->raw['diskIopsReadRate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Burst io requests write rate of the disk offering
     */
    public function getDiskiopswriteratemax(): ?int
    {
        $value = $this->raw['diskIopsWriteRateMax'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Length (in seconds) of the burst
     */
    public function getDiskiopswriteratemaxlength(): ?int
    {
        $value = $this->raw['diskIopsWriteRateMaxLength'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The zone name(s) this disk offering belongs to. Ignore this information as it is not currently applicable.
     */
    public function getZone(): ?string
    {
        $value = $this->raw['zone'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if disk offering uses custom size, false otherwise
     */
    public function getIscustomized(): ?bool
    {
        $value = $this->raw['iscustomized'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * Provisioning type used to create volumes. Valid values are thin, sparse, fat.
     */
    public function getProvisioningtype(): ?string
    {
        $value = $this->raw['provisioningtype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * An alternate display text of the disk offering.
     */
    public function getDisplaytext(): ?string
    {
        $value = $this->raw['displaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The storage type for this disk offering
     */
    public function getStoragetype(): ?string
    {
        $value = $this->raw['storagetype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * I/O requests write rate of the disk offering
     */
    public function getDiskiopswriterate(): ?int
    {
        $value = $this->raw['diskIopsWriteRate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Unique ID of the disk offering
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
     * The date this disk offering was created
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
     * Additional key/value details tied with this disk offering
     */
    public function getDetails(): ?array
    {
        $value = $this->raw['details'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The zone ID(s) this disk offering belongs to. Ignore this information as it is not currently applicable.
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
     * The cache mode to use for this disk offering. none, writeback or writethrough
     */
    public function getCachemode(): ?string
    {
        $value = $this->raw['cacheMode'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if disk offering uses custom IOPS, false otherwise
     */
    public function getIscustomizediops(): ?bool
    {
        $value = $this->raw['iscustomizediops'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The max IOPS of the disk offering
     */
    public function getMaxiops(): ?int
    {
        $value = $this->raw['maxiops'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Hypervisor Snapshot reserve space as a percent of a volume (for managed storage using Xen or VMware)
     */
    public function getHypervisorsnapshotreserve(): ?int
    {
        $value = $this->raw['hypervisorsnapshotreserve'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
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
     * Burst bytes write rate of the disk offering
     */
    public function getDiskbyteswriteratemax(): ?int
    {
        $value = $this->raw['diskBytesWriteRateMax'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Whether to display the offering to the end user or not.
     */
    public function getDisplayoffering(): ?bool
    {
        $value = $this->raw['displayoffering'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The tags for the disk offering
     */
    public function getTags(): ?string
    {
        $value = $this->raw['tags'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Burst io requests read rate of the disk offering
     */
    public function getDiskiopsreadratemax(): ?int
    {
        $value = $this->raw['diskIopsReadRateMax'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The domain ID(s) this disk offering belongs to. Ignore this information as it is not currently applicable.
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
     * Bytes read rate of the disk offering
     */
    public function getDiskbytesreadrate(): ?int
    {
        $value = $this->raw['diskBytesReadRate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->raw;
    }
}
