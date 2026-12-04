<?php

// GERADO AUTOMATICAMENTE (listAlerts) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists all alerts.
 */
final class ListAlertsResponse
{
    public const ITEMS_KEY = 'alert';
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
     * Extrai "alert" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * One of the following alert types: MEMORY = 0, CPU = 1, STORAGE = 2, STORAGE_ALLOCATED = 3, PUBLIC_IP = 4, PRIVATE_IP = 5, SECONDARY_STORAGE = 6, HOST = 7, USERVM = 8, DOMAIN_ROUTER = 9, CONSOLE_PROXY = 10, ROUTING = 11: lost connection to default route (to the gateway), STORAGE_MISC = 12, USAGE_SERVER = 13, MANAGMENT_NODE = 14, DOMAIN_ROUTER_MIGRATE = 15, CONSOLE_PROXY_MIGRATE = 16, USERVM_MIGRATE = 17, VLAN = 18, SSVM = 19, USAGE_SERVER_RESULT = 20, STORAGE_DELETE = 21, UPDATE_RESOURCE_COUNT = 22, USAGE_SANITY_RESULT = 23, DIRECT_ATTACHED_PUBLIC_IP = 24, LOCAL_STORAGE = 25, RESOURCE_LIMIT_EXCEEDED = 26, SYNC = 27, UPLOAD_FAILED = 28, OOBM_AUTH_ERROR = 29
     */
    public function getType(): ?int
    {
        $value = $this->raw['type'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Description of the alert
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
     * The ID of the alert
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
     * The date and time the alert was sent
     */
    public function getSent(): ?string
    {
        $value = $this->raw['sent'] ?? null;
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
     * The name of the alert
     */
    public function getName(): ?string
    {
        $value = $this->raw['name'] ?? null;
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
