<?php

// GERADO AUTOMATICAMENTE (createVolume) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Creates a disk volume from a disk offering. This disk volume must still be attached to  an Instance to make use of it.
 */
final class CreateVolumeRequest implements RequestInterface
{
    private ?string $zoneid = null;
    private ?string $virtualmachineid = null;
    private ?string $customid = null;
    private ?string $snapshotid = null;
    private ?string $projectid = null;
    private ?bool $displayvolume = null;
    private ?string $name = null;
    private ?int $maxiops = null;
    private ?string $kmskeyid = null;
    private ?int $miniops = null;
    private ?string $diskofferingid = null;
    private ?string $storageid = null;
    private ?int $size = null;
    private ?string $account = null;
    private ?string $domainid = null;

    public function __construct() {}

    /**
     * The ID of the availability zone
     */
    public function withZoneid(string $zoneid): static
    {
        $clone = clone $this;
        $clone->zoneid = $zoneid;

        return $clone;
    }

    /**
     * The ID of the Instance; to be used with snapshot Id, Instance to which the volume gets attached after creation
     */
    public function withVirtualmachineid(string $virtualmachineid): static
    {
        $clone = clone $this;
        $clone->virtualmachineid = $virtualmachineid;

        return $clone;
    }

    /**
     * An optional field, in case you want to set a custom id to the resource. Allowed to Root Admins only
     */
    public function withCustomid(string $customid): static
    {
        $clone = clone $this;
        $clone->customid = $customid;

        return $clone;
    }

    /**
     * The Snapshot ID for the disk volume. Either diskOfferingId or snapshotId must be passed in.
     */
    public function withSnapshotid(string $snapshotid): static
    {
        $clone = clone $this;
        $clone->snapshotid = $snapshotid;

        return $clone;
    }

    /**
     * The project associated with the volume. Mutually exclusive with Account parameter
     */
    public function withProjectid(string $projectid): static
    {
        $clone = clone $this;
        $clone->projectid = $projectid;

        return $clone;
    }

    /**
     * An optional field, whether to display the volume to the end User or not.
     */
    public function withDisplayvolume(bool $displayvolume): static
    {
        $clone = clone $this;
        $clone->displayvolume = $displayvolume;

        return $clone;
    }

    /**
     * The name of the disk volume
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    /**
     * Max IOPS
     */
    public function withMaxiops(int $maxiops): static
    {
        $clone = clone $this;
        $clone->maxiops = $maxiops;

        return $clone;
    }

    /**
     * ID of the KMS Key for volume encryption (required if encryption enabled for zone)
     */
    public function withKmskeyid(string $kmskeyid): static
    {
        $clone = clone $this;
        $clone->kmskeyid = $kmskeyid;

        return $clone;
    }

    /**
     * Min IOPS
     */
    public function withMiniops(int $miniops): static
    {
        $clone = clone $this;
        $clone->miniops = $miniops;

        return $clone;
    }

    /**
     * The ID of the disk offering. Either diskOfferingId or snapshotId must be passed in.
     */
    public function withDiskofferingid(string $diskofferingid): static
    {
        $clone = clone $this;
        $clone->diskofferingid = $diskofferingid;

        return $clone;
    }

    /**
     * Storage pool ID to create the volume in. Cannot be used with the snapshotid parameter.
     */
    public function withStorageid(string $storageid): static
    {
        $clone = clone $this;
        $clone->storageid = $storageid;

        return $clone;
    }

    /**
     * Arbitrary volume size
     */
    public function withSize(int $size): static
    {
        $clone = clone $this;
        $clone->size = $size;

        return $clone;
    }

    /**
     * The Account associated with the disk volume. Must be used with the domainId parameter.
     */
    public function withAccount(string $account): static
    {
        $clone = clone $this;
        $clone->account = $account;

        return $clone;
    }

    /**
     * The domain ID associated with the disk offering. If used with the Account parameter returns the disk volume associated with the Account for the specified domain.If account is NOT provided then the volume will be assigned to the caller Account and domain.
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'createVolume';
    }

    public function isAsync(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->virtualmachineid !== null) {
            $params['virtualmachineid'] = $this->virtualmachineid;
        }
        if ($this->customid !== null) {
            $params['customid'] = $this->customid;
        }
        if ($this->snapshotid !== null) {
            $params['snapshotid'] = $this->snapshotid;
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->displayvolume !== null) {
            $params['displayvolume'] = ($this->displayvolume ? 'true' : 'false');
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->maxiops !== null) {
            $params['maxiops'] = $this->maxiops;
        }
        if ($this->kmskeyid !== null) {
            $params['kmskeyid'] = $this->kmskeyid;
        }
        if ($this->miniops !== null) {
            $params['miniops'] = $this->miniops;
        }
        if ($this->diskofferingid !== null) {
            $params['diskofferingid'] = $this->diskofferingid;
        }
        if ($this->storageid !== null) {
            $params['storageid'] = $this->storageid;
        }
        if ($this->size !== null) {
            $params['size'] = $this->size;
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }

        return $params;
    }
}
