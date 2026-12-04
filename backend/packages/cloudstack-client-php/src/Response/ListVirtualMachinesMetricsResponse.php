<?php

// GERADO AUTOMATICAMENTE (listVirtualMachinesMetrics) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Response;

/**
 * Lists VM metrics
 */
final class ListVirtualMachinesMetricsResponse
{
    public const ITEMS_KEY = 'virtualmachine';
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
     * Extrai "virtualmachine" do corpo decodificado da resposta (ex.: o array
     * devolvido por Client::send() pra este comando).
     *
     * @return self[]
     */
    public static function fromResponseBody(array $body): array
    {
        return self::fromCollection((array) ($body[self::ITEMS_KEY] ?? []));
    }

    /**
     * The read (IO) of disk on the Instance
     */
    public function getDiskioread(): ?int
    {
        $value = $this->raw['diskioread'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Instance lease duration in days
     */
    public function getLeaseduration(): ?int
    {
        $value = $this->raw['leaseduration'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Network write in MiB
     */
    public function getNetworkwrite(): ?string
    {
        $value = $this->raw['networkwrite'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The type of the template for the virtual machine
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
     * The outgoing Network traffic on the host in KiB
     */
    public function getNetworkkbswrite(): ?int
    {
        $value = $this->raw['networkkbswrite'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Base64 string containing the user data
     */
    public function getUserdata(): ?string
    {
        $value = $this->raw['userdata'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Disk write in MiB
     */
    public function getDiskwrite(): ?string
    {
        $value = $this->raw['diskwrite'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if high-availability is enabled, false otherwise
     */
    public function getHaenable(): ?bool
    {
        $value = $this->raw['haenable'] ?? null;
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
     * Name of AutoScale Instance group
     */
    public function getAutoscalevmgroupname(): ?string
    {
        $value = $this->raw['autoscalevmgroupname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The target memory in Instance (KiB)
     */
    public function getMemorytargetkbs(): ?int
    {
        $value = $this->raw['memorytargetkbs'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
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
     * The date when this Instance was updated last time
     */
    public function getLastupdated(): ?string
    {
        $value = $this->raw['lastupdated'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The Account associated with the Instance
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
     * the video RAM size in MB
     */
    public function getVideoram(): ?int
    {
        $value = $this->raw['videoram'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The project ID of the Instance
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
     * The memory allocated for the Instance
     */
    public function getMemory(): ?int
    {
        $value = $this->raw['memory'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The Instance's disk write in KiB
     */
    public function getDiskkbswrite(): ?int
    {
        $value = $this->raw['diskkbswrite'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The group ID of the Instance
     */
    public function getGroupid(): ?string
    {
        $value = $this->raw['groupid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of the Instance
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
     * The vGPU type used by the Instance
     */
    public function getVgpu(): ?string
    {
        $value = $this->raw['vgpu'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * An alternate display text of the Template for the Instance
     */
    public function getTemplatedisplaytext(): ?string
    {
        $value = $this->raw['templatedisplaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the domain in which the Instance exists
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
     * An alternate display text of the ISO attached to the Instance
     */
    public function getIsodisplaytext(): ?string
    {
        $value = $this->raw['isodisplaytext'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Path of the domain in which the virtual machine exists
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
     * The ID of the Template for the Instance. A -1 is returned if the Instance was created from an ISO file.
     */
    public function getTemplateid(): ?string
    {
        $value = $this->raw['templateid'] ?? null;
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
     * the maximum X resolution
     */
    public function getMaxresolutionx(): ?int
    {
        $value = $this->raw['maxresolutionx'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * User generated name. The name of the Instance is returned if no displayname exists.
     */
    public function getDisplayname(): ?string
    {
        $value = $this->raw['displayname'] ?? null;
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
     * The speed of each vCPU
     */
    public function getCpuspeed(): ?int
    {
        $value = $this->raw['cpuspeed'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The incoming Network traffic on the Instance in KiB
     */
    public function getNetworkkbsread(): ?int
    {
        $value = $this->raw['networkkbsread'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * Guest Instance Boot Type
     */
    public function getBoottype(): ?string
    {
        $value = $this->raw['boottype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * CPU arch of the VM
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
     * the ID of the gpu card to which service offering is linked
     */
    public function getGpucardid(): ?string
    {
        $value = $this->raw['gpucardid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if Instance contains XS/VMWare tools in order to support dynamic scaling of Instance CPU/memory.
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
     * The Instance's disk read in KiB
     */
    public function getDiskkbsread(): ?int
    {
        $value = $this->raw['diskkbsread'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The ID of the host for the Instance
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
     * List of Affinity groups associated with the Instance
     */
    public function getAffinitygroup(): ?array
    {
        $value = $this->raw['affinitygroup'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The name of the service offering of the Instance
     */
    public function getServiceofferingname(): ?string
    {
        $value = $this->raw['serviceofferingname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * ID of AutoScale Instance group
     */
    public function getAutoscalevmgroupid(): ?string
    {
        $value = $this->raw['autoscalevmgroupid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The total disk iops
     */
    public function getDiskiopstotal(): ?int
    {
        $value = $this->raw['diskiopstotal'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The name of the availability zone for the Instance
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
     * OS name of the Instance
     */
    public function getOsdisplayname(): ?string
    {
        $value = $this->raw['osdisplayname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * NICs of the VNF appliance
     */
    public function getVnfnics(): ?array
    {
        $value = $this->raw['vnfnics'] ?? null;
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
     * The number of vCPUs this Instance is using
     */
    public function getCpunumber(): ?int
    {
        $value = $this->raw['cpunumber'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The ID of the ISO attached to the Instance
     */
    public function getIsoid(): ?string
    {
        $value = $this->raw['isoid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The memory used by the Instance in KiB
     */
    public function getMemorykbs(): ?int
    {
        $value = $this->raw['memorykbs'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The ID of userdata used for the Instance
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
     * The name of the disk offering of the Instance. This parameter should not be used for retrieving disk offering details of DATA volumes. Use listVolumes API instead
     */
    public function getDiskofferingname(): ?string
    {
        $value = $this->raw['diskofferingname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * List of security groups associated with the Instance
     */
    public function getSecuritygroup(): ?array
    {
        $value = $this->raw['securitygroup'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The name of the backup provider of the offering attached to the Instance
     */
    public function getBackupprovider(): ?string
    {
        $value = $this->raw['backupprovider'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * True if the password rest feature is enabled, false otherwise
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
     * Instance details in key/value pairs.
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
     * The name of the ISO attached to the Instance
     */
    public function getIsoname(): ?string
    {
        $value = $this->raw['isoname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the count of GPUs on the virtual machine
     */
    public function getGpucount(): ?int
    {
        $value = $this->raw['gpucount'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * the ID of the vgpu profile to which service offering is linked
     */
    public function getVgpuprofileid(): ?string
    {
        $value = $this->raw['vgpuprofileid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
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
     * SSH key-pairs
     */
    public function getKeypairs(): ?string
    {
        $value = $this->raw['keypairs'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The list of NICs associated with Instance
     */
    public function getNic(): ?array
    {
        $value = $this->raw['nic'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * the name of the gpu card to which service offering is linked
     */
    public function getGpucardname(): ?string
    {
        $value = $this->raw['gpucardname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Instance name of the user Instance; this parameter is returned to the ROOT admin only
     */
    public function getInstancename(): ?string
    {
        $value = $this->raw['instancename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the VM's primary IP address
     */
    public function getIpaddress(): ?string
    {
        $value = $this->raw['ipaddress'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The password (if exists) of the Instance
     */
    public function getPassword(): ?string
    {
        $value = $this->raw['password'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * List of allowed Vm details as comma separated string if VM instance settings are read from OVA.
     */
    public function getAlloweddetails(): ?string
    {
        $value = $this->raw['alloweddetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the backup offering of the Instance
     */
    public function getBackupofferingid(): ?string
    {
        $value = $this->raw['backupofferingid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * List of read-only Instance details as comma separated string.
     */
    public function getReadonlydetails(): ?string
    {
        $value = $this->raw['readonlydetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * All ISOs attached to the Instance, keyed by cdrom slot. The first entry mirrors isoid/isoname for back-compat.
     */
    public function getIsos(): ?array
    {
        $value = $this->raw['isos'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * Instance lease expiry date
     */
    public function getLeaseexpirydate(): ?string
    {
        $value = $this->raw['leaseexpirydate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Device ID of the root volume
     */
    public function getRootdeviceid(): ?int
    {
        $value = $this->raw['rootdeviceid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * true if vm has delete protection.
     */
    public function getDeleteprotection(): ?bool
    {
        $value = $this->raw['deleteprotection'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The User's ID who deployed the Instance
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
     * The amount of the Instance's CPU currently used
     */
    public function getCpuused(): ?string
    {
        $value = $this->raw['cpuused'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The control state of the host for the Instance
     */
    public function getHostcontrolstate(): ?string
    {
        $value = $this->raw['hostcontrolstate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of the host for the Instance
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
     * Disk read in MiB
     */
    public function getDiskread(): ?string
    {
        $value = $this->raw['diskread'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * OS type id of the Instance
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
     * The virtual Network for the service offering
     */
    public function getForvirtualnetwork(): ?bool
    {
        $value = $this->raw['forvirtualnetwork'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * OS type ID of the Instance
     */
    public function getGuestosid(): ?string
    {
        $value = $this->raw['guestosid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * VNF details
     */
    public function getVnfdetails(): ?array
    {
        $value = $this->raw['vnfdetails'] ?? null;
        if ($value === null) {
            return null;
        }

        return (array) $value;
    }

    /**
     * The pool type of the Instance
     */
    public function getPooltype(): ?string
    {
        $value = $this->raw['pooltype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The internal memory (KiB) that's free in Instance or zero if it can not be calculated
     */
    public function getMemoryintfreekbs(): ?int
    {
        $value = $this->raw['memoryintfreekbs'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The name of the domain in which the Instance exists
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
     * The ID of the service offering of the Instance
     */
    public function getServiceofferingid(): ?string
    {
        $value = $this->raw['serviceofferingid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The state of the Instance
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
     * Device type of the root volume
     */
    public function getRootdevicetype(): ?string
    {
        $value = $this->raw['rootdevicetype'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The group name of the Instance
     */
    public function getGroup(): ?string
    {
        $value = $this->raw['group'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The write (IO) of disk on the Instance
     */
    public function getDiskiowrite(): ?int
    {
        $value = $this->raw['diskiowrite'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * An optional field whether to the display the Instance to the end user or not.
     */
    public function getDisplayvm(): ?bool
    {
        $value = $this->raw['displayvm'] ?? null;
        if ($value === null) {
            return null;
        }

        return (bool) $value;
    }

    /**
     * The User's name who deployed the Instance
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
     * The name of the Template for the Instance
     */
    public function getTemplatename(): ?string
    {
        $value = $this->raw['templatename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Public IP address id associated with Instance via Static NAT rule
     */
    public function getPublicip(): ?string
    {
        $value = $this->raw['publicip'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the disk offering of the Instance. This parameter should not be used for retrieving disk offering details of DATA volumes. Use listVolumes API instead
     */
    public function getDiskofferingid(): ?string
    {
        $value = $this->raw['diskofferingid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Guest Instance Boot Mode
     */
    public function getBootmode(): ?string
    {
        $value = $this->raw['bootmode'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * User VM type
     */
    public function getVmtype(): ?string
    {
        $value = $this->raw['vmtype'] ?? null;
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
     * The date when this Instance was created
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
     * the maximum Y resolution
     */
    public function getMaxresolutiony(): ?int
    {
        $value = $this->raw['maxresolutiony'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The format of the template for the virtual machine
     */
    public function getTemplateformat(): ?string
    {
        $value = $this->raw['templateformat'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of userdata used for the Instance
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
     * List of variables and values for the variables declared in userdata
     */
    public function getUserdatadetails(): ?string
    {
        $value = $this->raw['userdatadetails'] ?? null;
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
     * Instance lease expiry action
     */
    public function getLeaseexpiryaction(): ?string
    {
        $value = $this->raw['leaseexpiryaction'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The name of the backup offering of the Instance
     */
    public function getBackupofferingname(): ?string
    {
        $value = $this->raw['backupofferingname'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the name of the vgpu profile to which service offering is linked
     */
    public function getVgpuprofilename(): ?string
    {
        $value = $this->raw['vgpuprofilename'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the availability zone for the Instance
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
     * The total memory capacity in GiB
     */
    public function getMemorytotal(): ?string
    {
        $value = $this->raw['memorytotal'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Maximum number of ISOs that may be attached to this Instance, after applying the cluster-scoped vm.iso.max.count and the hypervisor's own cap.
     */
    public function getIsomaxcount(): ?int
    {
        $value = $this->raw['isomaxcount'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The total cpu capacity in Ghz
     */
    public function getCputotal(): ?string
    {
        $value = $this->raw['cputotal'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Network read in MiB
     */
    public function getNetworkread(): ?string
    {
        $value = $this->raw['networkread'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * The ID of the Instance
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
     * State of the Service from LB rule
     */
    public function getServicestate(): ?string
    {
        $value = $this->raw['servicestate'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * Public IP address id associated with Instance via Static NAT rule
     */
    public function getPublicipid(): ?string
    {
        $value = $this->raw['publicipid'] ?? null;
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * the maximum number of display heads
     */
    public function getMaxheads(): ?int
    {
        $value = $this->raw['maxheads'] ?? null;
        if ($value === null) {
            return null;
        }

        return (int) $value;
    }

    /**
     * The project name of the Instance
     */
    public function getProject(): ?string
    {
        $value = $this->raw['project'] ?? null;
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
