<?php

// GERADO AUTOMATICAMENTE (listServiceOfferings) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists all available service offerings.
 */
final class ListServiceOfferingsResponse
{
    public const ITEMS_KEY = 'serviceoffering';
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
     * Extrai "serviceoffering" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * The date this service offering was created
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
     * True/False to indicate the strictness of the disk offering association with the compute offering. When set to true, override of disk offering is not allowed when Instance is deployed and change disk offering is not allowed for the ROOT disk after the Instance is deployed
     */
    public function getDiskofferingstrictness(): ?bool
    {
        $value = $this->raw['diskofferingstrictness'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * The host tag for the service offering
     */
    public function getHosttags(): ?string
    {
        $value = $this->raw['hosttags'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * Data transfer rate in megabits per second allowed.
     */
    public function getNetworkrate(): ?int
    {
        $value = $this->raw['networkrate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * the count of GPUs to attach
     */
    public function getGpucount(): ?int
    {
        $value = $this->raw['gpucount'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The cache mode to use for this disk offering. none, writeback, writethrough or hypervisor default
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
     * State of the service offering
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
     * Is this a default System VM offering
     */
    public function getDefaultuse(): ?bool
    {
        $value = $this->raw['defaultuse'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The number of CPU
     */
    public function getCpunumber(): ?int
    {
        $value = $this->raw['cpunumber'] ?? null;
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
     * The tags for the service offering
     */
    public function getStoragetags(): ?string
    {
        $value = $this->raw['storagetags'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The clock rate CPU speed in Mhz
     */
    public function getCpuspeed(): ?int
    {
        $value = $this->raw['cpuspeed'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Name of the disk offering
     */
    public function getDiskofferingname(): ?string
    {
        $value = $this->raw['diskofferingname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Bytes read rate of the service offering
     */
    public function getDiskbytesreadrate(): ?int
    {
        $value = $this->raw['diskBytesReadRate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The vsphere storage policy tagged to the service offering in case of VMware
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
     * An alternate display text of the service offering.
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
     * The name of the service offering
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
     * the ID of the vgpu profile to which service offering is linked
     */
    public function getVgpuprofileid(): ?string
    {
        $value = $this->raw['vgpuprofileid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the name of the vgpu profile to which service offering is linked
     */
    public function getVgpuprofilename(): ?string
    {
        $value = $this->raw['vgpuprofilename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * Is true if the offering is customized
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
     * the maximum X resolution
     */
    public function getMaxresolutionx(): ?int
    {
        $value = $this->raw['maxresolutionx'] ?? null;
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
     * Instance lease duration (in days) for service offering
     */
    public function getLeaseduration(): ?int
    {
        $value = $this->raw['leaseduration'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Deployment strategy used to deploy Instance.
     */
    public function getDeploymentplanner(): ?string
    {
        $value = $this->raw['deploymentplanner'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the name of the gpu card to which service offering is linked
     */
    public function getGpucardname(): ?string
    {
        $value = $this->raw['gpucardname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * I/O requests read rate of the service offering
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
     * Is this a the System VM type for System VM offering
     */
    public function getSystemvmtype(): ?string
    {
        $value = $this->raw['systemvmtype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Burst I/O requests write rate of the disk offering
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
     * The HA support in the service offering
     */
    public function getOfferha(): ?bool
    {
        $value = $this->raw['offerha'] ?? null;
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
     * the ID of the gpu card to which service offering is linked
     */
    public function getGpucardid(): ?string
    {
        $value = $this->raw['gpucardid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Root disk size in GB
     */
    public function getRootdisksize(): ?int
    {
        $value = $this->raw['rootdisksize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * the video RAM size in MB
     */
    public function getVideoram(): ?int
    {
        $value = $this->raw['videoram'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The display text of the disk offering
     */
    public function getDiskofferingdisplaytext(): ?string
    {
        $value = $this->raw['diskofferingdisplaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * Additional key/value details tied with this service offering
     */
    public function getServiceofferingdetails(): ?array
    {
        $value = $this->raw['serviceofferingdetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The ID of the disk offering to which service offering is linked
     */
    public function getDiskofferingid(): ?string
    {
        $value = $this->raw['diskofferingid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * True if Instance needs to be dynamically scalable of CPU or memory
     */
    public function getDynamicscalingenabled(): ?bool
    {
        $value = $this->raw['dynamicscalingenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * Restrict the CPU usage to committed service offering
     */
    public function getLimitcpuuse(): ?bool
    {
        $value = $this->raw['limitcpuuse'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The ID of the service offering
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
     * Whether to cleanup VM and its associated resource upon expunge
     */
    public function getPurgeresources(): ?bool
    {
        $value = $this->raw['purgeresources'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * the maximum Y resolution
     */
    public function getMaxresolutiony(): ?int
    {
        $value = $this->raw['maxresolutiony'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * True if the Instance needs to be volatile, i.e., on every reboot of Instance from API root disk is discarded and creates a new root disk
     */
    public function getIsvolatile(): ?bool
    {
        $value = $this->raw['isvolatile'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * Action to be taken once lease is over
     */
    public function getLeaseexpiryaction(): ?string
    {
        $value = $this->raw['leaseexpiryaction'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * True if Instance root disk will be encrypted on storage
     */
    public function getEncryptroot(): ?bool
    {
        $value = $this->raw['encryptroot'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * whether GPU device is used for display or not
     */
    public function getGpudisplay(): ?bool
    {
        $value = $this->raw['gpudisplay'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * I/O requests write rate of the service offering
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
     * Is this a System VM offering
     */
    public function getIssystem(): ?bool
    {
        $value = $this->raw['issystem'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The storage type for this service offering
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
     * the maximum number of display heads
     */
    public function getMaxheads(): ?int
    {
        $value = $this->raw['maxheads'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The memory in MB
     */
    public function getMemory(): ?int
    {
        $value = $this->raw['memory'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Bytes write rate of the service offering
     */
    public function getDiskbyteswriterate(): ?int
    {
        $value = $this->raw['diskBytesWriteRate'] ?? null;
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
