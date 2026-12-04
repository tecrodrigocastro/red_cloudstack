<?php

// GERADO AUTOMATICAMENTE (listSnapshots) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * Lists all available snapshots for the account.
 */
final class ListSnapshotsRequest implements RequestInterface
{
    private ?bool $isrecursive = null;
    private ?string $domainid = null;
    private ?bool $listall = null;
    private ?string $zoneid = null;
    private ?string $locationtype = null;
    private ?string $intervaltype = null;
    private ?string $id = null;
    private ?string $account = null;
    private ?string $keyword = null;
    private ?string $storageid = null;
    private ?int $page = null;
    private ?array $tags = null;
    private ?string $volumeid = null;
    private ?string $name = null;
    private ?array $ids = null;
    private ?string $snapshottype = null;
    private ?int $pagesize = null;
    private ?string $imagestoreid = null;
    private ?bool $showunique = null;
    private ?string $projectid = null;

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
     * List only resources belonging to the domain specified
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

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
     * List Snapshots by zone id
     */
    public function withZoneid(string $zoneid): static
    {
        $clone = clone $this;
        $clone->zoneid = $zoneid;

        return $clone;
    }

    /**
     * list snapshots by location type. Used only when showunique=false. Valid location types: 'primary', 'secondary'. Default is empty
     */
    public function withLocationtype(string $locationtype): static
    {
        $clone = clone $this;
        $clone->locationtype = $locationtype;

        return $clone;
    }

    /**
     * Valid values are HOURLY, DAILY, WEEKLY, and MONTHLY.
     */
    public function withIntervaltype(string $intervaltype): static
    {
        $clone = clone $this;
        $clone->intervaltype = $intervaltype;

        return $clone;
    }

    /**
     * Lists Snapshot by Snapshot ID
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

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
     * List by keyword
     */
    public function withKeyword(string $keyword): static
    {
        $clone = clone $this;
        $clone->keyword = $keyword;

        return $clone;
    }

    /**
     * ID of the storage pool
     */
    public function withStorageid(string $storageid): static
    {
        $clone = clone $this;
        $clone->storageid = $storageid;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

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
     * The ID of the disk volume
     */
    public function withVolumeid(string $volumeid): static
    {
        $clone = clone $this;
        $clone->volumeid = $volumeid;

        return $clone;
    }

    /**
     * Lists Snapshot by Snapshot name
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    /**
     * The IDs of the Snapshots, mutually exclusive with id
     */
    public function withIds(array $ids): static
    {
        $clone = clone $this;
        $clone->ids = $ids;

        return $clone;
    }

    /**
     * Valid values are MANUAL or RECURRING.
     */
    public function withSnapshottype(string $snapshottype): static
    {
        $clone = clone $this;
        $clone->snapshottype = $snapshottype;

        return $clone;
    }

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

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
     * If set to false, list templates across zones and their storages
     */
    public function withShowunique(bool $showunique): static
    {
        $clone = clone $this;
        $clone->showunique = $showunique;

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

    public function getCommand(): string
    {
        return 'listSnapshots';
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
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->locationtype !== null) {
            $params['locationtype'] = $this->locationtype;
        }
        if ($this->intervaltype !== null) {
            $params['intervaltype'] = $this->intervaltype;
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->storageid !== null) {
            $params['storageid'] = $this->storageid;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->tags !== null) {
            foreach (MapParameter::flatten('tags', $this->tags) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->volumeid !== null) {
            $params['volumeid'] = $this->volumeid;
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->ids !== null) {
            $params['ids'] = implode(',', $this->ids);
        }
        if ($this->snapshottype !== null) {
            $params['snapshottype'] = $this->snapshottype;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->imagestoreid !== null) {
            $params['imagestoreid'] = $this->imagestoreid;
        }
        if ($this->showunique !== null) {
            $params['showunique'] = ($this->showunique ? 'true' : 'false');
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }

        return $params;
    }
}
