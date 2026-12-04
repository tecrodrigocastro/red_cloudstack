<?php

// GERADO AUTOMATICAMENTE (listEvents) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * A command to list events.
 */
final class ListEventsResponse
{
    public const ITEMS_KEY = 'event';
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

    /** @return self[] */
    public static function fromCollection(array $items): array
    {
        return array_map(fn (array $item): self => self::fromArray($item), $items);
    }

    /**
     * Extrai "event" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * The project ID of the IP address
     */
    public function getProjectid(): ?string
    {
        $value = $this->raw['projectid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The type of the event (see event types)
     */
    public function getType(): ?string
    {
        $value = $this->raw['type'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The type of the resource
     */
    public function getResourcetype(): ?string
    {
        $value = $this->raw['resourcetype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Account name for the Account that owns the object being acted on in the event (e.g. the owner of the Instance, IP address, or security group)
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
     * The ID of the resource
     */
    public function getResourceid(): ?string
    {
        $value = $this->raw['resourceid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The project name of the address
     */
    public function getProject(): ?string
    {
        $value = $this->raw['project'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The event level (INFO, WARN, ERROR)
     */
    public function getLevel(): ?string
    {
        $value = $this->raw['level'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Whether the event is parented
     */
    public function getParentid(): ?string
    {
        $value = $this->raw['parentid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * A brief description of the event
     */
    public function getDescription(): ?string
    {
        $value = $this->raw['description'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the Account's domain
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
     * Whether the event has been archived or not
     */
    public function getArchived(): ?bool
    {
        $value = $this->raw['archived'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * The name of the resource
     */
    public function getResourcename(): ?string
    {
        $value = $this->raw['resourcename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The date the event was created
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
     * The name of the Account's domain
     */
    public function getDomain(): ?string
    {
        $value = $this->raw['domain'] ?? null;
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
     * The name of the User who performed the action (can be different from the Account if an admin is performing an action for a User, e.g. starting/stopping a User's Instance)
     */
    public function getUsername(): ?string
    {
        $value = $this->raw['username'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the event
     */
    public function getId(): ?string
    {
        $value = $this->raw['id'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * path of the Domain the account's domain belongs to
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
     * The state of the event
     */
    public function getState(): ?array
    {
        $value = $this->raw['state'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->raw;
    }
}
