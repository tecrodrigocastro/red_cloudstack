<?php

// GERADO AUTOMATICAMENTE (listZones) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * Lists zones
 */
final class ListZonesRequest implements RequestInterface
{
    private ?int $page = null;
    private ?int $pagesize = null;
    private ?bool $showcapacities = null;
    private ?string $name = null;
    private ?array $ids = null;
    private ?array $tags = null;
    private ?string $storageaccessgroup = null;
    private ?string $keyword = null;
    private ?string $domainid = null;
    private ?string $id = null;
    private ?bool $showicon = null;
    private ?string $networktype = null;
    private ?bool $available = null;

    public function __construct() {}

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

        return $clone;
    }

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

        return $clone;
    }

    /**
     * Flag to display the capacity of the zones
     */
    public function withShowcapacities(bool $showcapacities): static
    {
        $clone = clone $this;
        $clone->showcapacities = $showcapacities;

        return $clone;
    }

    /**
     * The name of the zone
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    /**
     * the IDs of the zones, mutually exclusive with id
     */
    public function withIds(array $ids): static
    {
        $clone = clone $this;
        $clone->ids = $ids;

        return $clone;
    }

    /**
     * List zones by resource tags (key/value pairs)
     */
    public function withTags(array $tags): static
    {
        $clone = clone $this;
        $clone->tags = $tags;

        return $clone;
    }

    /**
     * the name of the storage access group
     */
    public function withStorageaccessgroup(string $storageaccessgroup): static
    {
        $clone = clone $this;
        $clone->storageaccessgroup = $storageaccessgroup;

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
     * The ID of the domain associated with the zone
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    /**
     * The ID of the zone
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }

    /**
     * Flag to display the resource image for the zones
     */
    public function withShowicon(bool $showicon): static
    {
        $clone = clone $this;
        $clone->showicon = $showicon;

        return $clone;
    }

    /**
     * The Network type of the zone that the Instance belongs to
     */
    public function withNetworktype(string $networktype): static
    {
        $clone = clone $this;
        $clone->networktype = $networktype;

        return $clone;
    }

    /**
     * True if you want to retrieve all available Zones. False if you only want to return the Zones from which you have at least one Instance. Default is false.
     */
    public function withAvailable(bool $available): static
    {
        $clone = clone $this;
        $clone->available = $available;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listZones';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->showcapacities !== null) {
            $params['showcapacities'] = ($this->showcapacities ? 'true' : 'false');
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->ids !== null) {
            $params['ids'] = implode(',', $this->ids);
        }
        if ($this->tags !== null) {
            foreach (MapParameter::flatten('tags', $this->tags) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->storageaccessgroup !== null) {
            $params['storageaccessgroup'] = $this->storageaccessgroup;
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->showicon !== null) {
            $params['showicon'] = ($this->showicon ? 'true' : 'false');
        }
        if ($this->networktype !== null) {
            $params['networktype'] = $this->networktype;
        }
        if ($this->available !== null) {
            $params['available'] = ($this->available ? 'true' : 'false');
        }

        return $params;
    }
}
