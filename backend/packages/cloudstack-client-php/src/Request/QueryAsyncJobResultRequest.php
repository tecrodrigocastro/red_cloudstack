<?php

// GERADO AUTOMATICAMENTE (queryAsyncJobResult) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Retrieves the current status of asynchronous job.
 */
final class QueryAsyncJobResultRequest implements RequestInterface
{
    private ?string $jobid = null;
    private ?string $resourceid = null;
    private ?string $resourcetype = null;

    public function __construct() {}

    /**
     * The ID of the asynchronous job
     */
    public function withJobid(string $jobid): static
    {
        $clone = clone $this;
        $clone->jobid = $jobid;

        return $clone;
    }

    /**
     * the ID of the resource associated with the job
     */
    public function withResourceid(string $resourceid): static
    {
        $clone = clone $this;
        $clone->resourceid = $resourceid;

        return $clone;
    }

    /**
     * the type of the resource associated with the job
     */
    public function withResourcetype(string $resourcetype): static
    {
        $clone = clone $this;
        $clone->resourcetype = $resourcetype;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'queryAsyncJobResult';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->jobid !== null) {
            $params['jobid'] = $this->jobid;
        }
        if ($this->resourceid !== null) {
            $params['resourceid'] = $this->resourceid;
        }
        if ($this->resourcetype !== null) {
            $params['resourcetype'] = $this->resourcetype;
        }

        return $params;
    }
}
