<?php

// GERADO AUTOMATICAMENTE (listZones) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists zones
 */
final class ListZonesResponse
{
    public const ITEMS_KEY = 'zone';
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
     * Extrai "zone" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * The first DNS for the Zone
     */
    public function getDns1(): ?string
    {
        $value = $this->raw['dns1'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The second internal DNS for the Zone
     */
    public function getInternaldns2(): ?string
    {
        $value = $this->raw['internaldns2'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The guest CIDR address for the Zone
     */
    public function getGuestcidraddress(): ?string
    {
        $value = $this->raw['guestcidraddress'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The display text of the zone
     */
    public function getDisplaytext(): ?string
    {
        $value = $this->raw['displaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of the containing domain, null for public zones
     */
    public function getDomainname(): ?string
    {
        $value = $this->raw['domainname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The first IPv6 DNS for the Zone
     */
    public function getIp6dns1(): ?string
    {
        $value = $this->raw['ip6dns1'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The DHCP Provider for the Zone
     */
    public function getDhcpprovider(): ?string
    {
        $value = $this->raw['dhcpprovider'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Base64 string representation of the resource icon
     */
    public function getIcon(): ?array
    {
        $value = $this->raw['icon'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The UUID of the containing domain, null for public zones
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
     * The capacity of the Zone
     */
    public function getCapacity(): ?array
    {
        $value = $this->raw['capacity'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * Used GPUs in the Zone
     */
    public function getGpuused(): ?int
    {
        $value = $this->raw['gpuused'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * External network provider if any
     */
    public function getProvider(): ?string
    {
        $value = $this->raw['provider'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Zone name
     */
    public function getName(): ?string
    {
        $value = $this->raw['name'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True, if zone contains clusters and hosts from different CPU architectures
     */
    public function getIsmultiarch(): ?bool
    {
        $value = $this->raw['ismultiarch'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Zone description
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
     * Allow end users to specify VR MTU
     */
    public function getAllowuserspecifyvrmtu(): ?bool
    {
        $value = $this->raw['allowuserspecifyvrmtu'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if the entity/resource has annotations
     */
    public function getHasannotations(): ?bool
    {
        $value = $this->raw['hasannotations'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if local storage offering enabled, false otherwise
     */
    public function getLocalstorageenabled(): ?bool
    {
        $value = $this->raw['localstorageenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Meta data associated with the zone (key/value pairs)
     */
    public function getResourcedetails(): ?array
    {
        $value = $this->raw['resourcedetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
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
     * The type of the zone - core or edge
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
     * The Network type of the zone; can be Basic or Advanced
     */
    public function getNetworktype(): ?string
    {
        $value = $this->raw['networktype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Network domain name for the Networks in the zone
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
     * True, if zone is NSX enabled
     */
    public function getIsnsxenabled(): ?bool
    {
        $value = $this->raw['isnsxenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if security groups support is enabled, false otherwise
     */
    public function getSecuritygroupsenabled(): ?bool
    {
        $value = $this->raw['securitygroupsenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True, if routed Network/VPC is enabled
     */
    public function getRoutedmodeenabled(): ?bool
    {
        $value = $this->raw['routedmodeenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * comma-separated list of storage access groups for the zone
     */
    public function getStorageaccessgroups(): ?string
    {
        $value = $this->raw['storageaccessgroups'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * AS Number Range
     */
    public function getAsnrange(): ?string
    {
        $value = $this->raw['asnrange'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The first internal DNS for the Zone
     */
    public function getInternaldns1(): ?string
    {
        $value = $this->raw['internaldns1'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Total GPUs in the Zone
     */
    public function getGputotal(): ?int
    {
        $value = $this->raw['gputotal'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The list of resource tags associated with zone.
     */
    public function getTags(): ?array
    {
        $value = $this->raw['tags'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The second IPv6 DNS for the Zone
     */
    public function getIp6dns2(): ?string
    {
        $value = $this->raw['ip6dns2'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The allocation state of the cluster
     */
    public function getAllocationstate(): ?string
    {
        $value = $this->raw['allocationstate'] ?? null;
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
     * Zone id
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
     * The maximum value the MTU can have on the VR's private interfaces
     */
    public function getRouterprivateinterfacemaxmtu(): ?int
    {
        $value = $this->raw['routerprivateinterfacemaxmtu'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The second DNS for the Zone
     */
    public function getDns2(): ?string
    {
        $value = $this->raw['dns2'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Zone Token
     */
    public function getZonetoken(): ?string
    {
        $value = $this->raw['zonetoken'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The maximum value the MTU can have on the VR's public interfaces
     */
    public function getRouterpublicinterfacemaxmtu(): ?int
    {
        $value = $this->raw['routerpublicinterfacemaxmtu'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->raw;
    }
}
