<?php

// GERADO AUTOMATICAMENTE (listServiceOfferings) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Lists all available service offerings.
 */
final class ListServiceOfferingsRequest implements RequestInterface
{
    private ?string $id = null;
    private ?string $storagetype = null;
    private ?bool $encryptroot = null;
    private ?string $domainid = null;
    private ?string $state = null;
    private ?string $templateid = null;
    private ?bool $issystem = null;
    private ?int $page = null;
    private ?string $virtualmachineid = null;
    private ?string $projectid = null;
    private ?bool $isrecursive = null;
    private ?string $name = null;
    private ?string $zoneid = null;
    private ?string $systemvmtype = null;
    private ?bool $gpuenabled = null;
    private ?bool $listall = null;
    private ?int $memory = null;
    private ?int $cpunumber = null;
    private ?int $pagesize = null;
    private ?string $account = null;
    private ?int $cpuspeed = null;
    private ?string $keyword = null;
    private ?string $vgpuprofileid = null;

    public function __construct() {}

    /**
     * ID of the service offering
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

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
     * Listed offerings support root disk encryption
     */
    public function withEncryptroot(bool $encryptroot): static
    {
        $clone = clone $this;
        $clone->encryptroot = $encryptroot;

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
     * Filter by state of the service offering. Defaults to 'Active'. If set to 'all' shows both Active & Inactive offerings.
     */
    public function withState(string $state): static
    {
        $clone = clone $this;
        $clone->state = $state;

        return $clone;
    }

    /**
     * The ID of the template that listed offerings must support
     */
    public function withTemplateid(string $templateid): static
    {
        $clone = clone $this;
        $clone->templateid = $templateid;

        return $clone;
    }

    /**
     * Is this a System VM offering
     */
    public function withIssystem(bool $issystem): static
    {
        $clone = clone $this;
        $clone->issystem = $issystem;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

        return $clone;
    }

    /**
     * The ID of the Instance. Pass this in if you want to see the available service offering that an Instance can be changed to.
     */
    public function withVirtualmachineid(string $virtualmachineid): static
    {
        $clone = clone $this;
        $clone->virtualmachineid = $virtualmachineid;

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
     * Defaults to false, but if true, lists all resources from the parent specified by the domainId till leaves.
     */
    public function withIsrecursive(bool $isrecursive): static
    {
        $clone = clone $this;
        $clone->isrecursive = $isrecursive;

        return $clone;
    }

    /**
     * Name of the service offering
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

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
     * The system Instance type. Possible types are "consoleproxy", "secondarystoragevm" or "domainrouter".
     */
    public function withSystemvmtype(string $systemvmtype): static
    {
        $clone = clone $this;
        $clone->systemvmtype = $systemvmtype;

        return $clone;
    }

    /**
     * Flag to indicate if the service offering supports GPU. If set to true, only service offerings that support GPU will be returned.
     */
    public function withGpuenabled(bool $gpuenabled): static
    {
        $clone = clone $this;
        $clone->gpuenabled = $gpuenabled;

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
     * The RAM memory that listed offering must support
     */
    public function withMemory(int $memory): static
    {
        $clone = clone $this;
        $clone->memory = $memory;

        return $clone;
    }

    /**
     * The CPU number that listed offerings must support
     */
    public function withCpunumber(int $cpunumber): static
    {
        $clone = clone $this;
        $clone->cpunumber = $cpunumber;

        return $clone;
    }

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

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
     * The CPU speed that listed offerings must support
     */
    public function withCpuspeed(int $cpuspeed): static
    {
        $clone = clone $this;
        $clone->cpuspeed = $cpuspeed;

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
     * The ID of the vGPU profile that listed offerings must support
     */
    public function withVgpuprofileid(string $vgpuprofileid): static
    {
        $clone = clone $this;
        $clone->vgpuprofileid = $vgpuprofileid;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listServiceOfferings';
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
        if ($this->storagetype !== null) {
            $params['storagetype'] = $this->storagetype;
        }
        if ($this->encryptroot !== null) {
            $params['encryptroot'] = ($this->encryptroot ? 'true' : 'false');
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->state !== null) {
            $params['state'] = $this->state;
        }
        if ($this->templateid !== null) {
            $params['templateid'] = $this->templateid;
        }
        if ($this->issystem !== null) {
            $params['issystem'] = ($this->issystem ? 'true' : 'false');
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->virtualmachineid !== null) {
            $params['virtualmachineid'] = $this->virtualmachineid;
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->isrecursive !== null) {
            $params['isrecursive'] = ($this->isrecursive ? 'true' : 'false');
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->systemvmtype !== null) {
            $params['systemvmtype'] = $this->systemvmtype;
        }
        if ($this->gpuenabled !== null) {
            $params['gpuenabled'] = ($this->gpuenabled ? 'true' : 'false');
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->memory !== null) {
            $params['memory'] = $this->memory;
        }
        if ($this->cpunumber !== null) {
            $params['cpunumber'] = $this->cpunumber;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->cpuspeed !== null) {
            $params['cpuspeed'] = $this->cpuspeed;
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->vgpuprofileid !== null) {
            $params['vgpuprofileid'] = $this->vgpuprofileid;
        }

        return $params;
    }
}
