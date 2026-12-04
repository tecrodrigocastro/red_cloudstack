<?php

// GERADO AUTOMATICAMENTE (listVolumes) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists all volumes.
 */
final class ListVolumesResponse
{
    public const ITEMS_KEY = 'volume';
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
     * Extrai "volume" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * Name of the Instance
     */
    public function getVmname(): ?string
    {
        $value = $this->raw['vmname'] ?? null;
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
     * Volume UUID that is given by virtualisation provider (only for VMware)
     */
    public function getExternaluuid(): ?string
    {
        $value = $this->raw['externaluuid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Shared or local storage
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
     * The path of the volume
     */
    public function getPath(): ?string
    {
        $value = $this->raw['path'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the format of the disk encryption if applicable
     */
    public function getEncryptformat(): ?string
    {
        $value = $this->raw['encryptformat'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * An alternate display text of the Template for the Instance
     */
    public function getTemplatedisplaytext(): ?string
    {
        $value = $this->raw['templatedisplaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The chain info of the volume
     */
    public function getChaininfo(): ?string
    {
        $value = $this->raw['chaininfo'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * KMS key name of the volume
     */
    public function getKmskey(): ?string
    {
        $value = $this->raw['kmskey'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the device on User Instance the volume is attached to. This tag is not returned when the volume is detached.
     */
    public function getDeviceid(): ?int
    {
        $value = $this->raw['deviceid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The Instance's disk read in KiB
     */
    public function getDiskkbsread(): ?int
    {
        $value = $this->raw['diskkbsread'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * IO requests write rate of the disk volume per the disk offering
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
     * The bytes actually consumed on disk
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
     * IO requests read rate of the disk volume per the disk offering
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
     * true if volume has delete protection.
     */
    public function getDeleteprotection(): ?bool
    {
        $value = $this->raw['deleteprotection'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * An optional field whether to the display the volume to the end User or not.
     */
    public function getDisplayvolume(): ?bool
    {
        $value = $this->raw['displayvolume'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Max IOPS of the disk volume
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
     * Pod name of the volume
     */
    public function getPodname(): ?string
    {
        $value = $this->raw['podname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the Template for the Instance. A -1 is returned if the Instance was created from an ISO file.
     */
    public function getTemplateid(): ?string
    {
        $value = $this->raw['templateid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The project id of the VPN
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
     * details for the volume repair result, they may vary for different hypervisors
     */
    public function getVolumerepairresult(): ?array
    {
        $value = $this->raw['volumerepairresult'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * Need quiesce Instance or not when taking Snapshot
     */
    public function getQuiescevm(): ?bool
    {
        $value = $this->raw['quiescevm'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The domain associated with the disk volume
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
     * State of the Instance
     */
    public function getVmstate(): ?string
    {
        $value = $this->raw['vmstate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Account associated with the disk volume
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
     * The write (IO) of disk on the Instance
     */
    public function getDiskiowrite(): ?int
    {
        $value = $this->raw['diskiowrite'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Pod id of the volume
     */
    public function getPodid(): ?string
    {
        $value = $this->raw['podid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * ID of the disk volume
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
     * Name of the disk volume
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
     * Type of the disk volume (ROOT or DATADISK)
     */
    public function getType(): ?string
    {
        $value = $this->raw['type'] ?? null;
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
     * ID of the Instance
     */
    public function getVirtualmachineid(): ?string
    {
        $value = $this->raw['virtualmachineid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the ISO attached to the Instance
     */
    public function getIsoid(): ?string
    {
        $value = $this->raw['isoid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * ID of the disk offering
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
     * Size of the disk volume
     */
    public function getSize(): ?int
    {
        $value = $this->raw['size'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The state of the disk volume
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
     * Name of the availability zone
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
     * ID of the service offering for root disk
     */
    public function getServiceofferingid(): ?string
    {
        $value = $this->raw['serviceofferingid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The project name of the VPN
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
     * Cluster name where the volume is allocated
     */
    public function getClustername(): ?string
    {
        $value = $this->raw['clustername'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * path of the Domain the disk volume belongs to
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
     * The ID of the domain associated with the disk volume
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
     * The date the volume was attached to an Instance
     */
    public function getAttached(): ?string
    {
        $value = $this->raw['attached'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Min IOPS of the disk volume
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
     * Type of the Instance
     */
    public function getVmtype(): ?string
    {
        $value = $this->raw['vmtype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Display name of the Instance
     */
    public function getVmdisplayname(): ?string
    {
        $value = $this->raw['vmdisplayname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of the ISO attached to the Instance
     */
    public function getIsoname(): ?string
    {
        $value = $this->raw['isoname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Hypervisor the volume belongs to
     */
    public function getHypervisor(): ?string
    {
        $value = $this->raw['hypervisor'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The boolean state of whether the volume is destroyed or not
     */
    public function getDestroyed(): ?bool
    {
        $value = $this->raw['destroyed'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Name of the service offering for root disk
     */
    public function getServiceofferingname(): ?string
    {
        $value = $this->raw['serviceofferingname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * ID of the primary storage hosting the disk volume; returned to admin User only
     */
    public function getStorageid(): ?string
    {
        $value = $this->raw['storageid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Version number of the KMS key used for disk encryption if applicable
     */
    public function getKmskeyversion(): ?int
    {
        $value = $this->raw['kmskeyversion'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The Instance's disk write in KiB
     */
    public function getDiskkbswrite(): ?int
    {
        $value = $this->raw['diskkbswrite'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * True if the volume is extractable, false otherwise
     */
    public function getIsextractable(): ?bool
    {
        $value = $this->raw['isextractable'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * details for the volume check result, they may vary for different hypervisors
     */
    public function getVolumecheckresult(): ?array
    {
        $value = $this->raw['volumecheckresult'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The display text of the service offering for root disk
     */
    public function getServiceofferingdisplaytext(): ?string
    {
        $value = $this->raw['serviceofferingdisplaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * An alternate display text of the ISO attached to the Instance
     */
    public function getIsodisplaytext(): ?string
    {
        $value = $this->raw['isodisplaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The bytes allocated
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
     * The status of the volume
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
     * Cluster id of the volume
     */
    public function getClusterid(): ?string
    {
        $value = $this->raw['clusterid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * Name of the primary storage hosting the disk volume
     */
    public function getStorage(): ?string
    {
        $value = $this->raw['storage'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The read (IO) of disk on the Instance
     */
    public function getDiskioread(): ?int
    {
        $value = $this->raw['diskioread'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * KMS key id of the volume
     */
    public function getKmskeyid(): ?string
    {
        $value = $this->raw['kmskeyid'] ?? null;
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
     * ID of the Snapshot from which this volume was created
     */
    public function getSnapshotid(): ?string
    {
        $value = $this->raw['snapshotid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if storage Snapshot is supported for the volume, false otherwise
     */
    public function getSupportsstoragesnapshot(): ?bool
    {
        $value = $this->raw['supportsstoragesnapshot'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The date the disk volume was created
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
     * Bytes write rate of the disk volume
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
     * The name of the Template for the Instance
     */
    public function getTemplatename(): ?string
    {
        $value = $this->raw['templatename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The disk utilization
     */
    public function getUtilization(): ?string
    {
        $value = $this->raw['utilization'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Bytes read rate of the disk volume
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
     * Provisioning type used to create volumes.
     */
    public function getProvisioningtype(): ?string
    {
        $value = $this->raw['provisioningtype'] ?? null;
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
