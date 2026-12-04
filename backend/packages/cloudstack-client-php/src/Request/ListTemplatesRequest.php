<?php

// GERADO AUTOMATICAMENTE (listTemplates) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * List all public, private, and privileged Templates.
 */
final class ListTemplatesRequest implements RequestInterface
{
    private ?string $storageid = null;
    private ?string $parenttemplateid = null;
    private ?bool $forcks = null;
    private ?bool $showicon = null;
    private ?bool $showunique = null;
    private ?string $zoneid = null;
    private ?string $extensionid = null;
    private ?bool $showremoved = null;
    private ?string $oscategoryid = null;
    private ?string $hypervisor = null;
    private ?string $projectid = null;
    private ?string $templatetype = null;
    private ?array $details = null;
    private ?bool $isready = null;
    private ?bool $isvnf = null;
    private ?array $ids = null;
    private ?array $tags = null;
    private ?string $imagestoreid = null;
    private ?bool $isrecursive = null;
    private ?string $keyword = null;
    private ?string $name = null;
    private ?int $page = null;
    private ?string $id = null;
    private ?string $arch = null;
    private ?bool $listall = null;
    private ?string $account = null;
    private ?int $pagesize = null;
    private ?string $domainid = null;

    public function __construct(
        private readonly string $templatefilter
    ) {}

    /**
     * ID of the storage pool
     */
    public function withStorageid(string $storageid): static
    {
        $clone = clone $this;
        $clone->storageid = $storageid;

        return $clone;
    }

    /**
     * List datadisk Templates by parent Template id
     */
    public function withParenttemplateid(string $parenttemplateid): static
    {
        $clone = clone $this;
        $clone->parenttemplateid = $parenttemplateid;

        return $clone;
    }

    /**
     * list templates that can be used to deploy CKS clusters
     */
    public function withForcks(bool $forcks): static
    {
        $clone = clone $this;
        $clone->forcks = $forcks;

        return $clone;
    }

    /**
     * Flag to display the resource image for the Templates
     */
    public function withShowicon(bool $showicon): static
    {
        $clone = clone $this;
        $clone->showicon = $showicon;

        return $clone;
    }

    /**
     * If set to true, list only unique Templates across zones
     */
    public function withShowunique(bool $showunique): static
    {
        $clone = clone $this;
        $clone->showunique = $showunique;

        return $clone;
    }

    /**
     * List Templates by zoneId
     */
    public function withZoneid(string $zoneid): static
    {
        $clone = clone $this;
        $clone->zoneid = $zoneid;

        return $clone;
    }

    /**
     * ID of the extension for the template
     */
    public function withExtensionid(string $extensionid): static
    {
        $clone = clone $this;
        $clone->extensionid = $extensionid;

        return $clone;
    }

    /**
     * Show removed Templates as well
     */
    public function withShowremoved(bool $showremoved): static
    {
        $clone = clone $this;
        $clone->showremoved = $showremoved;

        return $clone;
    }

    /**
     * the ID of the OS category for the template
     */
    public function withOscategoryid(string $oscategoryid): static
    {
        $clone = clone $this;
        $clone->oscategoryid = $oscategoryid;

        return $clone;
    }

    /**
     * The hypervisor for which to restrict the search
     */
    public function withHypervisor(string $hypervisor): static
    {
        $clone = clone $this;
        $clone->hypervisor = $hypervisor;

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
     * the type of the template
     */
    public function withTemplatetype(string $templatetype): static
    {
        $clone = clone $this;
        $clone->templatetype = $templatetype;

        return $clone;
    }

    /**
     * Comma separated list of Template details requested, value can be a list of [all, min]
     */
    public function withDetails(array $details): static
    {
        $clone = clone $this;
        $clone->details = $details;

        return $clone;
    }

    /**
     * list templates that are ready to be deployed
     */
    public function withIsready(bool $isready): static
    {
        $clone = clone $this;
        $clone->isready = $isready;

        return $clone;
    }

    /**
     * flag to list VNF templates or not; true if need to list VNF templates, false otherwise.
     */
    public function withIsvnf(bool $isvnf): static
    {
        $clone = clone $this;
        $clone->isvnf = $isvnf;

        return $clone;
    }

    /**
     * The IDs of the Templates, mutually exclusive with id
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
     * ID of the image or image cache store
     */
    public function withImagestoreid(string $imagestoreid): static
    {
        $clone = clone $this;
        $clone->imagestoreid = $imagestoreid;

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
     * List by keyword
     */
    public function withKeyword(string $keyword): static
    {
        $clone = clone $this;
        $clone->keyword = $keyword;

        return $clone;
    }

    /**
     * The Template name
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

        return $clone;
    }

    /**
     * The Template ID
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }

    /**
     * the CPU arch of the template. Valid options are: x86_64, aarch64, s390x
     */
    public function withArch(string $arch): static
    {
        $clone = clone $this;
        $clone->arch = $arch;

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
     * List resources by Account. Must be used with the domainId parameter.
     */
    public function withAccount(string $account): static
    {
        $clone = clone $this;
        $clone->account = $account;

        return $clone;
    }

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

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
        return 'listTemplates';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        $params['templatefilter'] = $this->templatefilter;
        if ($this->storageid !== null) {
            $params['storageid'] = $this->storageid;
        }
        if ($this->parenttemplateid !== null) {
            $params['parenttemplateid'] = $this->parenttemplateid;
        }
        if ($this->forcks !== null) {
            $params['forcks'] = ($this->forcks ? 'true' : 'false');
        }
        if ($this->showicon !== null) {
            $params['showicon'] = ($this->showicon ? 'true' : 'false');
        }
        if ($this->showunique !== null) {
            $params['showunique'] = ($this->showunique ? 'true' : 'false');
        }
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->extensionid !== null) {
            $params['extensionid'] = $this->extensionid;
        }
        if ($this->showremoved !== null) {
            $params['showremoved'] = ($this->showremoved ? 'true' : 'false');
        }
        if ($this->oscategoryid !== null) {
            $params['oscategoryid'] = $this->oscategoryid;
        }
        if ($this->hypervisor !== null) {
            $params['hypervisor'] = $this->hypervisor;
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->templatetype !== null) {
            $params['templatetype'] = $this->templatetype;
        }
        if ($this->details !== null) {
            $params['details'] = implode(',', $this->details);
        }
        if ($this->isready !== null) {
            $params['isready'] = ($this->isready ? 'true' : 'false');
        }
        if ($this->isvnf !== null) {
            $params['isvnf'] = ($this->isvnf ? 'true' : 'false');
        }
        if ($this->ids !== null) {
            $params['ids'] = implode(',', $this->ids);
        }
        if ($this->tags !== null) {
            foreach (MapParameter::flatten('tags', $this->tags) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->imagestoreid !== null) {
            $params['imagestoreid'] = $this->imagestoreid;
        }
        if ($this->isrecursive !== null) {
            $params['isrecursive'] = ($this->isrecursive ? 'true' : 'false');
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->arch !== null) {
            $params['arch'] = $this->arch;
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }

        return $params;
    }
}
