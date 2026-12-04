<?php

// GERADO AUTOMATICAMENTE (listVolumes) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * Lists all volumes.
 */
final class ListVolumesRequest implements RequestInterface
{
    private ?bool $isrecursive = null;
    private ?string $account = null;
    private ?bool $displayvolume = null;
    private ?string $name = null;
    private ?bool $isencrypted = null;
    private ?string $keyword = null;
    private ?string $serviceofferingid = null;
    private ?string $projectid = null;
    private ?bool $listall = null;
    private ?string $virtualmachineid = null;
    private ?string $podid = null;
    private ?int $page = null;
    private ?bool $retrieveonlyresourcecount = null;
    private ?bool $listsystemvms = null;
    private ?string $clusterid = null;
    private ?string $type = null;
    private ?string $state = null;
    private ?int $pagesize = null;
    private ?string $kmskeyid = null;
    private ?array $ids = null;
    private ?array $tags = null;
    private ?string $zoneid = null;
    private ?string $diskofferingid = null;
    private ?string $domainid = null;
    private ?string $storageid = null;
    private ?string $hostid = null;
    private ?string $id = null;

    public function __construct() {}

    /**
     * Defaults to false, but if true, lists all resources from the parent specified by the domainId till leaves.
     */
    public function withIsrecursive(bool $isrecursive): static
    {
        $clone = clone $this;
        $clone->isrecursive = $isrecursive;

        return $clone;
    }

    /**
     * List resources by Account. Must be used with the domainId parameter.
     */
    public function withAccount(string $account): static
    {
        $clone = clone $this;
        $clone->account = $account;

        return $clone;
    }

    /**
     * List resources by display flag; only ROOT admin is eligible to pass this parameter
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
     * list only volumes that are encrypted
     */
    public function withIsencrypted(bool $isencrypted): static
    {
        $clone = clone $this;
        $clone->isencrypted = $isencrypted;

        return $clone;
    }

    /**
     * List by keyword
     */
    public function withKeyword(string $keyword): static
    {
        $clone = clone $this;
        $clone->keyword = $keyword;

        return $clone;
    }

    /**
     * List volumes by disk offering of a service offering. If both service offering and disk offering are passed, service offering is ignored
     */
    public function withServiceofferingid(string $serviceofferingid): static
    {
        $clone = clone $this;
        $clone->serviceofferingid = $serviceofferingid;

        return $clone;
    }

    /**
     * List objects by project; if projectid=-1 lists All Instances
     */
    public function withProjectid(string $projectid): static
    {
        $clone = clone $this;
        $clone->projectid = $projectid;

        return $clone;
    }

    /**
     * If set to false, list only resources belonging to the command's caller; if set to true - list resources that the caller is authorized to see. Default value is false. Resources dedicated to a project are listed only if using the projectid parameter.
     */
    public function withListall(bool $listall): static
    {
        $clone = clone $this;
        $clone->listall = $listall;

        return $clone;
    }

    /**
     * The ID of the Instance
     */
    public function withVirtualmachineid(string $virtualmachineid): static
    {
        $clone = clone $this;
        $clone->virtualmachineid = $virtualmachineid;

        return $clone;
    }

    /**
     * The pod ID the disk volume belongs to
     */
    public function withPodid(string $podid): static
    {
        $clone = clone $this;
        $clone->podid = $podid;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

        return $clone;
    }

    /**
     * Makes the API's response contains only the resource count
     */
    public function withRetrieveonlyresourcecount(bool $retrieveonlyresourcecount): static
    {
        $clone = clone $this;
        $clone->retrieveonlyresourcecount = $retrieveonlyresourcecount;

        return $clone;
    }

    /**
     * List system VMs; only ROOT admin is eligible to pass this parameter
     */
    public function withListsystemvms(bool $listsystemvms): static
    {
        $clone = clone $this;
        $clone->listsystemvms = $listsystemvms;

        return $clone;
    }

    /**
     * The cluster ID the disk volume belongs to
     */
    public function withClusterid(string $clusterid): static
    {
        $clone = clone $this;
        $clone->clusterid = $clusterid;

        return $clone;
    }

    /**
     * The type of disk volume
     */
    public function withType(string $type): static
    {
        $clone = clone $this;
        $clone->type = $type;

        return $clone;
    }

    /**
     * State of the volume. Possible values are: Ready, Allocated, Destroy, Expunging, Expunged.
     */
    public function withState(string $state): static
    {
        $clone = clone $this;
        $clone->state = $state;

        return $clone;
    }

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

        return $clone;
    }

    /**
     * List volumes by KMS Key
     */
    public function withKmskeyid(string $kmskeyid): static
    {
        $clone = clone $this;
        $clone->kmskeyid = $kmskeyid;

        return $clone;
    }

    /**
     * The IDs of the volumes, mutually exclusive with id
     */
    public function withIds(array $ids): static
    {
        $clone = clone $this;
        $clone->ids = $ids;

        return $clone;
    }

    /**
     * List resources by tags (key/value pairs)
     */
    public function withTags(array $tags): static
    {
        $clone = clone $this;
        $clone->tags = $tags;

        return $clone;
    }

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
     * List volumes by disk offering
     */
    public function withDiskofferingid(string $diskofferingid): static
    {
        $clone = clone $this;
        $clone->diskofferingid = $diskofferingid;

        return $clone;
    }

    /**
     * List only resources belonging to the domain specified
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    /**
     * The ID of the storage pool, available to ROOT admin only
     */
    public function withStorageid(string $storageid): static
    {
        $clone = clone $this;
        $clone->storageid = $storageid;

        return $clone;
    }

    /**
     * List volumes on specified host
     */
    public function withHostid(string $hostid): static
    {
        $clone = clone $this;
        $clone->hostid = $hostid;

        return $clone;
    }

    /**
     * The ID of the disk volume
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listVolumes';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->isrecursive !== null) {
            $params['isrecursive'] = ($this->isrecursive ? 'true' : 'false');
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->displayvolume !== null) {
            $params['displayvolume'] = ($this->displayvolume ? 'true' : 'false');
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->isencrypted !== null) {
            $params['isencrypted'] = ($this->isencrypted ? 'true' : 'false');
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->serviceofferingid !== null) {
            $params['serviceofferingid'] = $this->serviceofferingid;
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->virtualmachineid !== null) {
            $params['virtualmachineid'] = $this->virtualmachineid;
        }
        if ($this->podid !== null) {
            $params['podid'] = $this->podid;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->retrieveonlyresourcecount !== null) {
            $params['retrieveonlyresourcecount'] = ($this->retrieveonlyresourcecount ? 'true' : 'false');
        }
        if ($this->listsystemvms !== null) {
            $params['listsystemvms'] = ($this->listsystemvms ? 'true' : 'false');
        }
        if ($this->clusterid !== null) {
            $params['clusterid'] = $this->clusterid;
        }
        if ($this->type !== null) {
            $params['type'] = $this->type;
        }
        if ($this->state !== null) {
            $params['state'] = $this->state;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->kmskeyid !== null) {
            $params['kmskeyid'] = $this->kmskeyid;
        }
        if ($this->ids !== null) {
            $params['ids'] = implode(',', $this->ids);
        }
        if ($this->tags !== null) {
            foreach (MapParameter::flatten('tags', $this->tags) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->diskofferingid !== null) {
            $params['diskofferingid'] = $this->diskofferingid;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->storageid !== null) {
            $params['storageid'] = $this->storageid;
        }
        if ($this->hostid !== null) {
            $params['hostid'] = $this->hostid;
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }

        return $params;
    }
}
