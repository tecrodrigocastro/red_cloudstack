<?php

// GERADO AUTOMATICAMENTE (listEvents) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * A command to list events.
 */
final class ListEventsRequest implements RequestInterface
{
    private ?string $projectid = null;
    private ?string $type = null;
    private ?string $startid = null;
    private ?int $page = null;
    private ?int $entrytime = null;
    private ?string $id = null;
    private ?bool $isrecursive = null;
    private ?string $state = null;
    private ?int $duration = null;
    private ?bool $archived = null;
    private ?string $level = null;
    private ?string $startdate = null;
    private ?string $keyword = null;
    private ?int $pagesize = null;
    private ?string $domainid = null;
    private ?string $resourceid = null;
    private ?string $enddate = null;
    private ?bool $listall = null;
    private ?string $account = null;
    private ?string $resourcetype = null;

    public function __construct() {}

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
     * The event type (see event types)
     */
    public function withType(string $type): static
    {
        $clone = clone $this;
        $clone->type = $type;

        return $clone;
    }

    /**
     * The parent/start ID of the event, when provided this will list all the events with the start/parent ID including the parent event
     */
    public function withStartid(string $startid): static
    {
        $clone = clone $this;
        $clone->startid = $startid;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

        return $clone;
    }

    /**
     * The time the event was entered
     */
    public function withEntrytime(int $entrytime): static
    {
        $clone = clone $this;
        $clone->entrytime = $entrytime;

        return $clone;
    }

    /**
     * The ID of the event
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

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
     * The state of the events
     */
    public function withState(string $state): static
    {
        $clone = clone $this;
        $clone->state = $state;

        return $clone;
    }

    /**
     * The duration of the event
     */
    public function withDuration(int $duration): static
    {
        $clone = clone $this;
        $clone->duration = $duration;

        return $clone;
    }

    /**
     * True to list archived events otherwise false
     */
    public function withArchived(bool $archived): static
    {
        $clone = clone $this;
        $clone->archived = $archived;

        return $clone;
    }

    /**
     * The event level (INFO, WARN, ERROR)
     */
    public function withLevel(string $level): static
    {
        $clone = clone $this;
        $clone->level = $level;

        return $clone;
    }

    /**
     * The start date range of the list you want to retrieve (use format "yyyy-MM-dd" or the new format "yyyy-MM-dd HH:mm:ss")
     */
    public function withStartdate(string $startdate): static
    {
        $clone = clone $this;
        $clone->startdate = $startdate;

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

    /**
     * The ID of the resource associated with the event
     */
    public function withResourceid(string $resourceid): static
    {
        $clone = clone $this;
        $clone->resourceid = $resourceid;

        return $clone;
    }

    /**
     * The end date range of the list you want to retrieve (use format "yyyy-MM-dd" or the new format "yyyy-MM-dd HH:mm:ss")
     */
    public function withEnddate(string $enddate): static
    {
        $clone = clone $this;
        $clone->enddate = $enddate;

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

    /**
     * The type of the resource associated with the event
     */
    public function withResourcetype(string $resourcetype): static
    {
        $clone = clone $this;
        $clone->resourcetype = $resourcetype;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listEvents';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->type !== null) {
            $params['type'] = $this->type;
        }
        if ($this->startid !== null) {
            $params['startid'] = $this->startid;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->entrytime !== null) {
            $params['entrytime'] = $this->entrytime;
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->isrecursive !== null) {
            $params['isrecursive'] = ($this->isrecursive ? 'true' : 'false');
        }
        if ($this->state !== null) {
            $params['state'] = $this->state;
        }
        if ($this->duration !== null) {
            $params['duration'] = $this->duration;
        }
        if ($this->archived !== null) {
            $params['archived'] = ($this->archived ? 'true' : 'false');
        }
        if ($this->level !== null) {
            $params['level'] = $this->level;
        }
        if ($this->startdate !== null) {
            $params['startdate'] = $this->startdate;
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->resourceid !== null) {
            $params['resourceid'] = $this->resourceid;
        }
        if ($this->enddate !== null) {
            $params['enddate'] = $this->enddate;
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->resourcetype !== null) {
            $params['resourcetype'] = $this->resourcetype;
        }

        return $params;
    }
}
