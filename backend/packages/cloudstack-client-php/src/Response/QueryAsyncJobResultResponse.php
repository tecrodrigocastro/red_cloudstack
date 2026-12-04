<?php

// GERADO AUTOMATICAMENTE (queryAsyncJobResult) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Retrieves the current status of asynchronous job.
 */
final class QueryAsyncJobResultResponse
{
    /** @var array<string, mixed> */
    private array $raw;

    private function __construct(array $raw)
    {
        $this->raw = $raw;
    }

    public static function fromArray(array $raw): self
    {
        return new self($raw);
    }

    /**
     * The unique ID of the Instance/entity object related to the job
     */
    public function getJobinstanceid(): ?string
    {
        $value = $this->raw['jobinstanceid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The UUID of the latest async job acting on this object
     */
    public function getJobid(): ?string
    {
        $value = $this->raw['jobid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The created date of the job
     */
    public function getCreated(): ?string
    {
        $value = $this->raw['created'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The current status of the latest async job acting on this object
     */
    public function getJobstatus(): ?int
    {
        $value = $this->raw['jobstatus'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The result reason
     */
    public function getJobresult(): ?array
    {
        $value = $this->raw['jobresult'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The User that executed the async command
     */
    public function getUserid(): ?string
    {
        $value = $this->raw['userid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The MSID of the management server on which the job is running
     */
    public function getManagementserverid(): ?string
    {
        $value = $this->raw['managementserverid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Instance/entity object related to the job
     */
    public function getJobinstancetype(): ?string
    {
        $value = $this->raw['jobinstancetype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Account ID that executed the async command
     */
    public function getAccountid(): ?string
    {
        $value = $this->raw['accountid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The async command executed
     */
    public function getCmd(): ?string
    {
        $value = $this->raw['cmd'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The result type
     */
    public function getJobresulttype(): ?string
    {
        $value = $this->raw['jobresulttype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The domain ID that executed the async command
     */
    public function getDomainid(): ?string
    {
        $value = $this->raw['domainid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Account that executed the async command
     */
    public function getAccount(): ?string
    {
        $value = $this->raw['account'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The progress information of the PENDING job
     */
    public function getJobprocstatus(): ?int
    {
        $value = $this->raw['jobprocstatus'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The result code for the job
     */
    public function getJobresultcode(): ?int
    {
        $value = $this->raw['jobresultcode'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The domain that executed the async command
     */
    public function getDomainpath(): ?string
    {
        $value = $this->raw['domainpath'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the management server name of the host
     */
    public function getManagementservername(): ?string
    {
        $value = $this->raw['managementservername'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The completed date of the job
     */
    public function getCompleted(): ?string
    {
        $value = $this->raw['completed'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->raw;
    }
}
