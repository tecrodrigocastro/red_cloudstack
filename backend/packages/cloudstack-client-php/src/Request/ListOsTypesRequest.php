<?php

// GERADO AUTOMATICAMENTE (listOsTypes) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Lists all supported OS types for this cloud.
 */
final class ListOsTypesRequest implements RequestInterface
{
    private ?string $description = null;
    private ?bool $fordisplay = null;
    private ?string $id = null;
    private ?string $oscategoryid = null;
    private ?array $ids = null;
    private ?string $keyword = null;
    private ?int $pagesize = null;
    private ?int $page = null;

    public function __construct() {}

    /**
     * List OS by description
     */
    public function withDescription(string $description): static
    {
        $clone = clone $this;
        $clone->description = $description;

        return $clone;
    }

    /**
     * list resources by display flag; only ROOT admin is eligible to pass this parameter
     */
    public function withFordisplay(bool $fordisplay): static
    {
        $clone = clone $this;
        $clone->fordisplay = $fordisplay;

        return $clone;
    }

    /**
     * List by OS type ID
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }

    /**
     * List by OS Category ID
     */
    public function withOscategoryid(string $oscategoryid): static
    {
        $clone = clone $this;
        $clone->oscategoryid = $oscategoryid;

        return $clone;
    }

    /**
     * Comma separated list of OS types
     */
    public function withIds(array $ids): static
    {
        $clone = clone $this;
        $clone->ids = $ids;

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

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listOsTypes';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->description !== null) {
            $params['description'] = $this->description;
        }
        if ($this->fordisplay !== null) {
            $params['fordisplay'] = ($this->fordisplay ? 'true' : 'false');
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->oscategoryid !== null) {
            $params['oscategoryid'] = $this->oscategoryid;
        }
        if ($this->ids !== null) {
            $params['ids'] = implode(',', $this->ids);
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }

        return $params;
    }
}
