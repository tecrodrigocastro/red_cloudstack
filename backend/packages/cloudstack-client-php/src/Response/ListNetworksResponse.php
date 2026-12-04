<?php

// GERADO AUTOMATICAMENTE (listNetworks) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists all available networks.
 */
final class ListNetworksResponse
{
    public const ITEMS_KEY = 'network';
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
     * Extrai "network" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * ACL name associated with the VPC Network
     */
    public function getAclname(): ?string
    {
        $value = $this->raw['aclname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * UUID of AS NUMBER
     */
    public function getAsnumberid(): ?string
    {
        $value = $this->raw['asnumberid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if Network is default, false otherwise
     */
    public function getIsdefault(): ?bool
    {
        $value = $this->raw['isdefault'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * DNS zone associated to the network
     */
    public function getDnszone(): ?string
    {
        $value = $this->raw['dnszone'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * The Network's IP range not to be used by CloudStack guest Instances and can be used for non CloudStack purposes
     */
    public function getReservediprange(): ?string
    {
        $value = $this->raw['reservediprange'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * List Networks that are persistent
     */
    public function getIspersistent(): ?bool
    {
        $value = $this->raw['ispersistent'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The internet protocol of Network offering
     */
    public function getInternetprotocol(): ?string
    {
        $value = $this->raw['internetprotocol'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * If a Network is enabled for 'stretched L2 subnet' then represents zones on which Network currently spans
     */
    public function getZonesnetworkspans(): ?array
    {
        $value = $this->raw['zonesnetworkspans'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The routes for the network to ease adding route in upstream router
     */
    public function getIp4routes(): ?array
    {
        $value = $this->raw['ip4routes'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The name of the Network associated with this private gateway
     */
    public function getAssociatednetwork(): ?string
    {
        $value = $this->raw['associatednetwork'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * ACL type - access type to the Network
     */
    public function getAcltype(): ?string
    {
        $value = $this->raw['acltype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Name of the VPC to which this Network belongs
     */
    public function getVpcname(): ?string
    {
        $value = $this->raw['vpcname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if network supports specifying vlan, false otherwise
     */
    public function getSpecifyvlan(): ?bool
    {
        $value = $this->raw['specifyvlan'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The name of the Network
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
     * The ID of the Network associated with this private gateway
     */
    public function getAssociatednetworkid(): ?string
    {
        $value = $this->raw['associatednetworkid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if Network supports specifying IP ranges, false otherwise
     */
    public function getSpecifyipranges(): ?bool
    {
        $value = $this->raw['specifyipranges'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The first IPv4 DNS for the Network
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
     * The domain ID of the Network owner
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
     * An optional field, whether to the display the Network to the end user or not.
     */
    public function getDisplaynetwork(): ?bool
    {
        $value = $this->raw['displaynetwork'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The second IPv6 DNS for the network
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
     * The external ID of the Network
     */
    public function getExternalid(): ?string
    {
        $value = $this->raw['externalid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Indicates whether to use the same MAC address for the public NIC of VRs on the same network. If "true", when creating redundant routers or recreating a VR, CloudStack will use the same MAC address for the public NIC of all VRs. Otherwise, if "false", new public NICs will always have  a new MAC address.
     */
    public function getKeepmacaddressonpublicnic(): ?bool
    {
        $value = $this->raw['keepmacaddressonpublicnic'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The ID of the Network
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
     * True if users from subdomains can access the domain level Network
     */
    public function getSubdomainaccess(): ?bool
    {
        $value = $this->raw['subdomainaccess'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The owner of the Network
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
     * The details of the Network
     */
    public function getDetails(): ?array
    {
        $value = $this->raw['details'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The Network's gateway
     */
    public function getGateway(): ?string
    {
        $value = $this->raw['gateway'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Related to what other Network configuration
     */
    public function getRelated(): ?string
    {
        $value = $this->raw['related'] ?? null;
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
     * The name of the zone the Network belongs to
     */
    public function getZonename(): ?string
    {
        $value = $this->raw['zonename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The type of the Network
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
     * The total number of Network traffic bytes received
     */
    public function getReceivedbytes(): ?int
    {
        $value = $this->raw['receivedbytes'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Broadcast URI of the Network. This parameter is visible to ROOT admins only
     */
    public function getBroadcasturi(): ?string
    {
        $value = $this->raw['broadcasturi'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * If the Network has redundant routers enabled
     */
    public function getRedundantrouter(): ?bool
    {
        $value = $this->raw['redundantrouter'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Network offering ID the Network is created from
     */
    public function getNetworkofferingid(): ?string
    {
        $value = $this->raw['networkofferingid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The IPv4 routing type of network
     */
    public function getIp4routing(): ?string
    {
        $value = $this->raw['ip4routing'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Zone ID of the Network
     */
    public function getZoneid(): ?string
    {
        $value = $this->raw['zoneid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * State of the Network
     */
    public function getState(): ?string
    {
        $value = $this->raw['state'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if guest Network default egress policy is allow; false if default egress policy is deny
     */
    public function getEgressdefaultpolicy(): ?bool
    {
        $value = $this->raw['egressdefaultpolicy'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Path of the Domain the network belongs to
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
     * ACL ID associated with the VPC Network
     */
    public function getAclid(): ?string
    {
        $value = $this->raw['aclid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Tungsten-Fabric virtual router the Network belongs to
     */
    public function getTungstenvirtualrouteruuid(): ?string
    {
        $value = $this->raw['tungstenvirtualrouteruuid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The BGP peers for the network
     */
    public function getBgppeers(): ?array
    {
        $value = $this->raw['bgppeers'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The first IPv6 DNS for the network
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
     * The Network's netmask
     */
    public function getNetmask(): ?string
    {
        $value = $this->raw['netmask'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The traffic type of the Network
     */
    public function getTraffictype(): ?string
    {
        $value = $this->raw['traffictype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * The second IPv4 DNS for the Network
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
     * AS NUMBER
     */
    public function getAsnumber(): ?int
    {
        $value = $this->raw['asnumber'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Name of the Network offering the Network is created from
     */
    public function getNetworkofferingname(): ?string
    {
        $value = $this->raw['networkofferingname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The total number of Network traffic bytes sent
     */
    public function getSentbytes(): ?int
    {
        $value = $this->raw['sentbytes'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * True if Network offering is IP conserve mode enabled
     */
    public function getNetworkofferingconservemode(): ?bool
    {
        $value = $this->raw['networkofferingconservemode'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The Network domain
     */
    public function getNetworkdomain(): ?string
    {
        $value = $this->raw['networkdomain'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * List Networks available for Instance deployment
     */
    public function getCanusefordeploy(): ?bool
    {
        $value = $this->raw['canusefordeploy'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if Network is system, false otherwise
     */
    public function getIssystem(): ?bool
    {
        $value = $this->raw['issystem'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * MTU configured on the Network VR's public facing interfaces
     */
    public function getPublicmtu(): ?int
    {
        $value = $this->raw['publicmtu'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Display text of the Network offering the Network is created from
     */
    public function getNetworkofferingdisplaytext(): ?string
    {
        $value = $this->raw['networkofferingdisplaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * DNS subdomain associated to the network
     */
    public function getDnssubdomain(): ?string
    {
        $value = $this->raw['dnssubdomain'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The displaytext of the Network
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
     * The VLAN of the Network. This parameter is visible to ROOT admins only
     */
    public function getVlan(): ?string
    {
        $value = $this->raw['vlan'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Broadcast domain type of the Network
     */
    public function getBroadcastdomaintype(): ?string
    {
        $value = $this->raw['broadcastdomaintype'] ?? null;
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
     * Availability of the Network offering the Network is created from
     */
    public function getNetworkofferingavailability(): ?string
    {
        $value = $this->raw['networkofferingavailability'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if Network requires restart
     */
    public function getRestartrequired(): ?bool
    {
        $value = $this->raw['restartrequired'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The list of services
     */
    public function getService(): ?array
    {
        $value = $this->raw['service'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The list of resource tags associated with Network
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
     * True if Network can span multiple zones
     */
    public function getStrechedl2subnet(): ?bool
    {
        $value = $this->raw['strechedl2subnet'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The date this Network was created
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
     * CloudStack managed address space, all CloudStack managed Instances get IP address from CIDR
     */
    public function getCidr(): ?string
    {
        $value = $this->raw['cidr'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The domain name of the Network owner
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
     * VPC the Network belongs to
     */
    public function getVpcid(): ?string
    {
        $value = $this->raw['vpcid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Network CIDR of the guest Network configured with IP reservation. It is the summation of CIDR and RESERVED_IP_RANGE
     */
    public function getNetworkcidr(): ?string
    {
        $value = $this->raw['networkcidr'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The gateway of IPv6 Network
     */
    public function getIp6gateway(): ?string
    {
        $value = $this->raw['ip6gateway'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * If Network offering supports Instance autoscaling feature
     */
    public function getSupportsvmautoscaling(): ?bool
    {
        $value = $this->raw['supportsvmautoscaling'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The physical Network id
     */
    public function getPhysicalnetworkid(): ?string
    {
        $value = $this->raw['physicalnetworkid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The CIDR of IPv6 Network
     */
    public function getIp6cidr(): ?string
    {
        $value = $this->raw['ip6cidr'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The routes for the Network to ease adding route in upstream router
     */
    public function getIp6routes(): ?array
    {
        $value = $this->raw['ip6routes'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The IPv6 routing type of network offering
     */
    public function getIp6routing(): ?string
    {
        $value = $this->raw['ip6routing'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * MTU configured on the network VR's private interfaces
     */
    public function getPrivatemtu(): ?int
    {
        $value = $this->raw['privatemtu'] ?? null;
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
