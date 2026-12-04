<?php

// GERADO AUTOMATICAMENTE (listDiskOfferings) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Lists all available disk offerings.
 */
final class ListDiskOfferingsRequest implements RequestInterface
{
    private ?string $id = null;
    private ?string $state = null;
    private ?string $projectid = null;
    private ?string $storageid = null;
    private ?string $keyword = null;
    private ?bool $listall = null;
    private ?string $volumeid = null;
    private ?string $zoneid = null;
    private ?string $storagetype = null;
    private ?string $virtualmachineid = null;
    private ?string $name = null;
    private ?bool $encrypt = null;
    private ?int $pagesize = null;
    private ?bool $isrecursive = null;
    private ?int $page = null;
    private ?string $account = null;
    private ?string $domainid = null;

    public function __construct() {}

    /**
     * ID of the disk offering
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }

    /**
     * Filter by state of the disk offering. Defaults to 'Active'. If set to 'all' shows both Active & Inactive offerings.
     */
    public function withState(string $state): static
    {
        $clone = clone $this;
        $clone->state = $state;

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
     * The ID of the storage pool, tags of the storage pool are used to filter the offerings
     */
    public function withStorageid(string $storageid): static
    {
        $clone = clone $this;
        $clone->storageid = $storageid;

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
     * If set to false, list only resources belonging to the command's caller; if set to true - list resources that the caller is authorized to see. Default value is false. Resources dedicated to a project are listed only if using the projectid parameter.
     */
    public function withListall(bool $listall): static
    {
        $clone = clone $this;
        $clone->listall = $listall;

        return $clone;
    }

    /**
     * The ID of the volume, tags of the volume are used to filter the offerings
     */
    public function withVolumeid(string $volumeid): static
    {
        $clone = clone $this;
        $clone->volumeid = $volumeid;

        return $clone;
    }

    /**
     * ID of zone disk offering is associated with
     */
    public function withZoneid(string $zoneid): static
    {
        $clone = clone $this;
        $clone->zoneid = $zoneid;

        return $clone;
    }

    /**
     * the storage type of the service offering. Values are local and shared.
     */
    public function withStoragetype(string $storagetype): static
    {
        $clone = clone $this;
        $clone->storagetype = $storagetype;

        return $clone;
    }

    /**
     * The ID of a virtual machine. Pass this in if you want to see the suitable disk offering that can be used to create and add a disk to the virtual machine. Suitability is returned with suitableforvirtualmachine flag in the response
     */
    public function withVirtualmachineid(string $virtualmachineid): static
    {
        $clone = clone $this;
        $clone->virtualmachineid = $virtualmachineid;

        return $clone;
    }

    /**
     * Name of the disk offering
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    /**
     * Listed offerings support disk encryption
     */
    public function withEncrypt(bool $encrypt): static
    {
        $clone = clone $this;
        $clone->encrypt = $encrypt;

        return $clone;
    }

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

        return $clone;
    }

    /**
     * Defaults to false, but if true, lists all resources from the parent specified by the domainId till leaves.
     */
    public function withIsrecursive(bool $isrecursive): static
    {
        $clone = clone $this;
        $clone->isrecursive = $isrecursive;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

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
     * List only resources belonging to the domain specified
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listDiskOfferings';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->state !== null) {
            $params['state'] = $this->state;
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->storageid !== null) {
            $params['storageid'] = $this->storageid;
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->volumeid !== null) {
            $params['volumeid'] = $this->volumeid;
        }
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->storagetype !== null) {
            $params['storagetype'] = $this->storagetype;
        }
        if ($this->virtualmachineid !== null) {
            $params['virtualmachineid'] = $this->virtualmachineid;
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->encrypt !== null) {
            $params['encrypt'] = ($this->encrypt ? 'true' : 'false');
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->isrecursive !== null) {
            $params['isrecursive'] = ($this->isrecursive ? 'true' : 'false');
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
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
