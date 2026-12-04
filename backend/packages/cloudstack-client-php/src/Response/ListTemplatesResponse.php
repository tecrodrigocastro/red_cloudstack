<?php

// GERADO AUTOMATICAMENTE (listTemplates) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * List all public, private, and privileged Templates.
 */
final class ListTemplatesResponse
{
    public const ITEMS_KEY = 'template';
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
     * Extrai "template" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * Lists the download progress of a Template across all secondary storages
     */
    public function getDownloaddetails(): ?array
    {
        $value = $this->raw['downloaddetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * True if Template is sshkey enabled, false otherwise
     */
    public function getSshkeyenabled(): ?bool
    {
        $value = $this->raw['sshkeyenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The Account id to which the Template belongs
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
     * The ID of the zone for this Template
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
     * The physical size of the Template
     */
    public function getPhysicalsize(): ?int
    {
        $value = $this->raw['physicalsize'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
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
     * The project name of the Template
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
     * KVM Only: true if Template is directly downloaded to Primary Storage bypassing Secondary Storage
     */
    public function getDirectdownload(): ?bool
    {
        $value = $this->raw['directdownload'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * True if the Template is managed across all Zones, false otherwise
     */
    public function getCrosszones(): ?bool
    {
        $value = $this->raw['crossZones'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The Template ID of the parent Template if present
     */
    public function getSourcetemplateid(): ?string
    {
        $value = $this->raw['sourcetemplateid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * VMware only: additional key/value details tied with deploy-as-is Template
     */
    public function getDeployasisdetails(): ?array
    {
        $value = $this->raw['deployasisdetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The list of resource tags associated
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
     * The type of the Template
     */
    public function getTemplatetype(): ?string
    {
        $value = $this->raw['templatetype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The hypervisor on which the Template runs
     */
    public function getHypervisor(): ?string
    {
        $value = $this->raw['hypervisor'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The project ID of the Template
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
     * The Template ID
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
     * True if the Template is extractable, false otherwise
     */
    public function getIsextractable(): ?bool
    {
        $value = $this->raw['isextractable'] ?? null;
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
     * The ID of the secondary storage host for the Template
     */
    public function getHostid(): ?string
    {
        $value = $this->raw['hostid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if the ISO is bootable, false otherwise
     */
    public function getBootable(): ?bool
    {
        $value = $this->raw['bootable'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Additional key/value details tied with Template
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
     * The userdata override policy with the userdata provided while deploying Instance
     */
    public function getUserdatapolicy(): ?string
    {
        $value = $this->raw['userdatapolicy'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if this Template is a featured Template, false otherwise
     */
    public function getIsfeatured(): ?bool
    {
        $value = $this->raw['isfeatured'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Checksum of the Template
     */
    public function getChecksum(): ?string
    {
        $value = $this->raw['checksum'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The date this Template was created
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
     * The format of the Template.
     */
    public function getFormat(): ?array
    {
        $value = $this->raw['format'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * True if the Template is ready to be deployed from, false otherwise.
     */
    public function getIsready(): ?bool
    {
        $value = $this->raw['isready'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The date this Template was removed
     */
    public function getRemoved(): ?string
    {
        $value = $this->raw['removed'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * VMware only: true if Template is deployed without orchestrating disks and Networks but "as-is" defined in the Template.
     */
    public function getDeployasis(): ?bool
    {
        $value = $this->raw['deployasis'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * Path of the Domain the template belongs to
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
     * True if this Template is a public Template, false otherwise
     */
    public function getIspublic(): ?bool
    {
        $value = $this->raw['ispublic'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The name of userdata linked to this Template
     */
    public function getUserdataname(): ?string
    {
        $value = $this->raw['userdataname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * If Datadisk Template, then id of the root disk Template this Template belongs to
     */
    public function getParenttemplateid(): ?string
    {
        $value = $this->raw['parenttemplateid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Template display text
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
     * The name of the domain to which the Template belongs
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
     * The name of the OS type for this Template.
     */
    public function getOstypename(): ?string
    {
        $value = $this->raw['ostypename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of the secondary storage host for the Template
     */
    public function getHostname(): ?string
    {
        $value = $this->raw['hostname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Account name to which the Template belongs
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
     * The tag of this Template
     */
    public function getTemplatetag(): ?string
    {
        $value = $this->raw['templatetag'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of extension linked to this template
     */
    public function getExtensionid(): ?string
    {
        $value = $this->raw['extensionid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Template name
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
     * If true it indicates that the template can be used for CKS cluster deployments
     */
    public function getForcks(): ?bool
    {
        $value = $this->raw['forcks'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * If root disk Template, then IDs of the datas disk Templates this Template owns
     */
    public function getChildtemplates(): ?array
    {
        $value = $this->raw['childtemplates'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * CPU Arch of the template
     */
    public function getArch(): ?string
    {
        $value = $this->raw['arch'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of extension linked to this template
     */
    public function getExtensionname(): ?string
    {
        $value = $this->raw['extensionname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of the zone for this Template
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
     * The size of the Template
     */
    public function getSize(): ?int
    {
        $value = $this->raw['size'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The status of the Template
     */
    public function getStatus(): ?string
    {
        $value = $this->raw['status'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * List of parameters which contains the list of keys or string parameters that are needed to be passed for any variables declared in userdata
     */
    public function getUserdataparams(): ?string
    {
        $value = $this->raw['userdataparams'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if the reset password feature is enabled, false otherwise
     */
    public function getPasswordenabled(): ?bool
    {
        $value = $this->raw['passwordenabled'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The ID of the OS type for this Template.
     */
    public function getOstypeid(): ?string
    {
        $value = $this->raw['ostypeid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if Template contains XS/VMWare tools in order to support dynamic scaling of Instance CPU/memory
     */
    public function getIsdynamicallyscalable(): ?bool
    {
        $value = $this->raw['isdynamicallyscalable'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The ID of the domain to which the Template belongs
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
     * The URL which the Template/ISO is registered from
     */
    public function getUrl(): ?string
    {
        $value = $this->raw['url'] ?? null;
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
     * The id of userdata linked to this Template
     */
    public function getUserdataid(): ?string
    {
        $value = $this->raw['userdataid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The processor bit size
     */
    public function getBits(): ?int
    {
        $value = $this->raw['bits'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * True if Template requires HVM enabled, false otherwise
     */
    public function getRequireshvm(): ?bool
    {
        $value = $this->raw['requireshvm'] ?? null;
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
