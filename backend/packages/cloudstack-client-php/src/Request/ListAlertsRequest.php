<?php

// GERADO AUTOMATICAMENTE (listAlerts) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Lists all alerts.
 */
final class ListAlertsRequest implements RequestInterface
{
    private ?string $id = null;
    private ?string $keyword = null;
    private ?int $pagesize = null;
    private ?int $page = null;
    private ?string $type = null;
    private ?string $name = null;

    public function __construct() {}

    /**
     * The ID of the alert
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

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

    /**
     * List by alert type
     */
    public function withType(string $type): static
    {
        $clone = clone $this;
        $clone->type = $type;

        return $clone;
    }

    /**
     * List by alert name
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listAlerts';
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
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->type !== null) {
            $params['type'] = $this->type;
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }

        return $params;
    }
}
