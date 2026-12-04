<?php

// GERADO AUTOMATICAMENTE (listCapabilities) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists capabilities
 */
final class ListCapabilitiesResponse
{
    public const ITEMS_KEY = 'capabilitie';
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
     * Extrai "capabilitie" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * The path of the extensions directory
     */
    public function getExtensionspath(): ?string
    {
        $value = $this->raw['extensionspath'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if experimental features for Kubernetes cluster such as Docker private registry are enabled, false otherwise
     */
    public function getKubernetesclusterexperimentalfeaturesenabled(): ?bool
    {
        $value = $this->raw['kubernetesclusterexperimentalfeaturesenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * the min Ram size for the service offering used by the shared filesystem instance
     */
    public function getSharedfsvmminramsize(): ?int
    {
        $value = $this->raw['sharedfsvmminramsize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Excluded and obsolete VPN customer gateway cryptographic parameters
     */
    public function getVpncustomergatewayparameters(): ?array
    {
        $value = $this->raw['vpncustomergatewayparameters'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * True if the User can recover and expunge volumes, false otherwise
     */
    public function getAllowuserexpungerecovervolume(): ?bool
    {
        $value = $this->raw['allowuserexpungerecovervolume'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * true if instance lease feature is enabled
     */
    public function getInstanceleaseenabled(): ?bool
    {
        $value = $this->raw['instanceleaseenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * If invitation confirmation is required when add Account to project
     */
    public function getProjectinviterequired(): ?bool
    {
        $value = $this->raw['projectinviterequired'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if Snapshot is supported for KVM host, false otherwise
     */
    public function getKvmsnapshotenabled(): ?bool
    {
        $value = $this->raw['kvmsnapshotenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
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
     * Max allowed number of api requests within the specified interval
     */
    public function getApilimitmax(): ?int
    {
        $value = $this->raw['apilimitmax'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * True if Users can see all Accounts within the same domain, false otherwise
     */
    public function getAllowuserviewalldomainaccounts(): ?bool
    {
        $value = $this->raw['allowuserviewalldomainaccounts'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Minimum size that can be specified when create disk from disk offering with custom size
     */
    public function getCustomdiskofferingminsize(): ?int
    {
        $value = $this->raw['customdiskofferingminsize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The retention time for Instances disks stats
     */
    public function getInstancesdisksstatsretentiontime(): ?int
    {
        $value = $this->raw['instancesdisksstatsretentiontime'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * true if additional configurations or extraconfig can be passed to Instances
     */
    public function getAdditionalconfigenabled(): ?bool
    {
        $value = $this->raw['additionalconfigenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Maximum size that can be specified when create disk from disk offering with custom size
     */
    public function getCustomdiskofferingmaxsize(): ?int
    {
        $value = $this->raw['customdiskofferingmaxsize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Time interval (in seconds) to reset api count
     */
    public function getApilimitinterval(): ?int
    {
        $value = $this->raw['apilimitinterval'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * True if Kubernetes Service plugin is enabled, false otherwise
     */
    public function getKubernetesserviceenabled(): ?bool
    {
        $value = $this->raw['kubernetesserviceenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True to show the parent and chain size (sum of physical size of snapshot and all its parents) for incremental snapshots
     */
    public function getSnapshotshowchainsize(): ?bool
    {
        $value = $this->raw['snapshotshowchainsize'] ?? null;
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
     * True if dynamic role-based api checker is enabled, false otherwise
     */
    public function getDynamicrolesenabled(): ?bool
    {
        $value = $this->raw['dynamicrolesenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * true if dynamically scaling for instances is enabled
     */
    public function getDynamicscalingenabled(): ?bool
    {
        $value = $this->raw['dynamicscalingenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if stats are collected only for User Instances, false if System VM stats are also collected
     */
    public function getInstancesstatsuseronly(): ?bool
    {
        $value = $this->raw['instancesstatsuseronly'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The retention time for Instances stats
     */
    public function getInstancesstatsretentiontime(): ?int
    {
        $value = $this->raw['instancesstatsretentiontime'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Default page size in the UI for various views, value set in the configurations
     */
    public function getDefaultuipagesize(): ?int
    {
        $value = $this->raw['defaultuipagesize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * True if the User can recover and expunge Instances, false otherwise
     */
    public function getAllowuserexpungerecovervm(): ?bool
    {
        $value = $this->raw['allowuserexpungerecovervm'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if region supports elastic Load balancer on basic zones
     */
    public function getSupportelb(): ?string
    {
        $value = $this->raw['supportELB'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if user and domain admins can set Templates to be shared, false otherwise
     */
    public function getUserpublictemplateenabled(): ?bool
    {
        $value = $this->raw['userpublictemplateenabled'] ?? null;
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
     * True if regular User is allowed to create projects
     */
    public function getAllowusercreateprojects(): ?bool
    {
        $value = $this->raw['allowusercreateprojects'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if stats are retained for Instance disks otherwise false
     */
    public function getInstancesdisksstatsretentionenabled(): ?bool
    {
        $value = $this->raw['instancesdisksstatsretentionenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * the min CPU count for the service offering used by the shared filesystem instance
     */
    public function getSharedfsvmmincpucount(): ?int
    {
        $value = $this->raw['sharedfsvmmincpucount'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * true if users are allowed to force stop a vm, false otherwise
     */
    public function getAllowuserforcestopvm(): ?bool
    {
        $value = $this->raw['allowuserforcestopvm'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Display name for custom hypervisor
     */
    public function getCustomhypervisordisplayname(): ?string
    {
        $value = $this->raw['customhypervisordisplayname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if the User is allowed to view the destroyed Instances, false otherwise
     */
    public function getAllowuserviewdestroyedvm(): ?bool
    {
        $value = $this->raw['allowuserviewdestroyedvm'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Version of the CloudStack
     */
    public function getCloudstackversion(): ?string
    {
        $value = $this->raw['cloudstackversion'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if region wide secondary is enabled, false otherwise
     */
    public function getRegionsecondaryenabled(): ?bool
    {
        $value = $this->raw['regionsecondaryenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->raw;
    }
}
