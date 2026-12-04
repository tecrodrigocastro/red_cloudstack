<?php

// GERADO AUTOMATICAMENTE (deployVirtualMachine) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * Creates and automatically starts  an Instance based on a service offering, disk offering, and Template.
 */
final class DeployVirtualMachineRequest implements RequestInterface
{
    private ?array $iptonetworklist = null;
    private ?string $hypervisor = null;
    private ?string $ipaddress = null;
    private ?string $domainid = null;
    private ?string $group = null;
    private ?int $nicmultiqueuenumber = null;
    private ?array $affinitygroupnames = null;
    private ?string $projectid = null;
    private ?bool $nicpackedvirtqueuesenabled = null;
    private ?array $affinitygroupids = null;
    private ?array $userdatadetails = null;
    private ?bool $iothreadsenabled = null;
    private ?string $password = null;
    private ?bool $dynamicscalingenabled = null;
    private ?array $nicnetworklist = null;
    private ?array $securitygroupids = null;
    private ?string $volumeid = null;
    private ?bool $blankinstance = null;
    private ?string $name = null;
    private ?string $clusterid = null;
    private ?string $boottype = null;
    private ?string $ip6address = null;
    private ?string $iodriverpolicy = null;
    private ?int $size = null;
    private ?string $keypair = null;
    private ?array $properties = null;
    private ?string $account = null;
    private ?string $userdata = null;
    private ?bool $bootintosetup = null;
    private ?array $externaldetails = null;
    private ?array $networkids = null;
    private ?string $overridediskofferingid = null;
    private ?string $bootmode = null;
    private ?string $customid = null;
    private ?string $displayname = null;
    private ?string $podid = null;
    private ?string $rootdiskkmskeyid = null;
    private ?array $datadisksdetails = null;
    private ?int $rootdisksize = null;
    private ?array $keypairs = null;
    private ?string $diskofferingid = null;
    private ?string $leaseexpiryaction = null;
    private ?int $leaseduration = null;
    private ?string $snapshotid = null;
    private ?string $extraconfig = null;
    private ?string $userdataid = null;
    private ?bool $displayvm = null;
    private ?string $macaddress = null;
    private ?array $dhcpoptionsnetworklist = null;
    private ?string $templateid = null;
    private ?bool $copyimagetags = null;
    private ?bool $startvm = null;
    private ?array $securitygroupnames = null;
    private ?array $datadiskofferinglist = null;
    private ?string $hostid = null;
    private ?string $deploymentplanner = null;
    private ?string $keyboard = null;
    private ?array $details = null;

    public function __construct(
        private readonly string $zoneid,
        private readonly string $serviceofferingid
    ) {}

    /**
     * ip to network mapping. Can't be specified with networkIds parameter. Example: iptonetworklist[0].ip=10.10.10.11&iptonetworklist[0].ipv6=fc00:1234:5678::abcd&iptonetworklist[0].networkid=uuid&iptonetworklist[0].mac=aa:bb:cc:dd:ee::ff - requests to use ip 10.10.10.11 in network id=uuid
     */
    public function withIptonetworklist(array $iptonetworklist): static
    {
        $clone = clone $this;
        $clone->iptonetworklist = $iptonetworklist;

        return $clone;
    }

    /**
     * the hypervisor on which to deploy the virtual machine. The parameter is required and respected only when hypervisor info is not set on the ISO/Template passed to the call
     */
    public function withHypervisor(string $hypervisor): static
    {
        $clone = clone $this;
        $clone->hypervisor = $hypervisor;

        return $clone;
    }

    /**
     * the ip address for default vm's network
     */
    public function withIpaddress(string $ipaddress): static
    {
        $clone = clone $this;
        $clone->ipaddress = $ipaddress;

        return $clone;
    }

    /**
     * an optional domainId for the virtual machine. If the account parameter is used, domainId must also be used. If account is NOT provided then virtual machine will be assigned to the caller account and domain.
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    /**
     * an optional group for the virtual machine
     */
    public function withGroup(string $group): static
    {
        $clone = clone $this;
        $clone->group = $group;

        return $clone;
    }

    /**
     * The number of queues for multiqueue NICs.
     */
    public function withNicmultiqueuenumber(int $nicmultiqueuenumber): static
    {
        $clone = clone $this;
        $clone->nicmultiqueuenumber = $nicmultiqueuenumber;

        return $clone;
    }

    /**
     * comma separated list of affinity groups names that are going to be applied to the virtual machine.Mutually exclusive with affinitygroupids parameter
     */
    public function withAffinitygroupnames(array $affinitygroupnames): static
    {
        $clone = clone $this;
        $clone->affinitygroupnames = $affinitygroupnames;

        return $clone;
    }

    /**
     * Deploy vm for the project
     */
    public function withProjectid(string $projectid): static
    {
        $clone = clone $this;
        $clone->projectid = $projectid;

        return $clone;
    }

    /**
     * Enable packed virtqueues or not.
     */
    public function withNicpackedvirtqueuesenabled(bool $nicpackedvirtqueuesenabled): static
    {
        $clone = clone $this;
        $clone->nicpackedvirtqueuesenabled = $nicpackedvirtqueuesenabled;

        return $clone;
    }

    /**
     * comma separated list of affinity groups id that are going to be applied to the virtual machine. Mutually exclusive with affinitygroupnames parameter
     */
    public function withAffinitygroupids(array $affinitygroupids): static
    {
        $clone = clone $this;
        $clone->affinitygroupids = $affinitygroupids;

        return $clone;
    }

    /**
     * used to specify the parameters values for the variables in userdata.
     */
    public function withUserdatadetails(array $userdatadetails): static
    {
        $clone = clone $this;
        $clone->userdatadetails = $userdatadetails;

        return $clone;
    }

    /**
     * IOThreads are dedicated event loop threads for supported disk devices to perform block I/O requests in order to improve scalability especially on an SMP host/guest with many LUNs.
     */
    public function withIothreadsenabled(bool $iothreadsenabled): static
    {
        $clone = clone $this;
        $clone->iothreadsenabled = $iothreadsenabled;

        return $clone;
    }

    /**
     * The password of the virtual machine. If null, a random password will be generated for the VM.
     */
    public function withPassword(string $password): static
    {
        $clone = clone $this;
        $clone->password = $password;

        return $clone;
    }

    /**
     * true if virtual machine needs to be dynamically scalable
     */
    public function withDynamicscalingenabled(bool $dynamicscalingenabled): static
    {
        $clone = clone $this;
        $clone->dynamicscalingenabled = $dynamicscalingenabled;

        return $clone;
    }

    /**
     * VMware only: used to specify network mapping of a vApp VMware template registered "as-is". Example nicnetworklist[0].ip=Nic-101&nicnetworklist[0].network=uuid
     */
    public function withNicnetworklist(array $nicnetworklist): static
    {
        $clone = clone $this;
        $clone->nicnetworklist = $nicnetworklist;

        return $clone;
    }

    /**
     * comma separated list of security groups id that going to be applied to the virtual machine. Should be passed only when vm is created from a zone with Basic Network support. Mutually exclusive with securitygroupnames parameter
     */
    public function withSecuritygroupids(array $securitygroupids): static
    {
        $clone = clone $this;
        $clone->securitygroupids = $securitygroupids;

        return $clone;
    }

    public function withVolumeid(string $volumeid): static
    {
        $clone = clone $this;
        $clone->volumeid = $volumeid;

        return $clone;
    }

    /**
     * Whether to create a blank instance without storage and network
     */
    public function withBlankinstance(bool $blankinstance): static
    {
        $clone = clone $this;
        $clone->blankinstance = $blankinstance;

        return $clone;
    }

    /**
     * host name for the virtual machine
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    /**
     * Destination Cluster ID to deploy the Instance to - parameter available for root admin only
     */
    public function withClusterid(string $clusterid): static
    {
        $clone = clone $this;
        $clone->clusterid = $clusterid;

        return $clone;
    }

    /**
     * Guest VM Boot option either custom[UEFI] or default boot [BIOS]. Not applicable with VMware if the template is marked as deploy-as-is, as we honour what is defined in the template.
     */
    public function withBoottype(string $boottype): static
    {
        $clone = clone $this;
        $clone->boottype = $boottype;

        return $clone;
    }

    /**
     * the ipv6 address for default vm's network
     */
    public function withIp6address(string $ip6address): static
    {
        $clone = clone $this;
        $clone->ip6address = $ip6address;

        return $clone;
    }

    /**
     * Controls specific policies on IO
     */
    public function withIodriverpolicy(string $iodriverpolicy): static
    {
        $clone = clone $this;
        $clone->iodriverpolicy = $iodriverpolicy;

        return $clone;
    }

    /**
     * the arbitrary size for the DATADISK volume. Mutually exclusive with diskOfferingId
     */
    public function withSize(int $size): static
    {
        $clone = clone $this;
        $clone->size = $size;

        return $clone;
    }

    /**
     * name of the ssh key pair used to login to the virtual machine
     */
    public function withKeypair(string $keypair): static
    {
        $clone = clone $this;
        $clone->keypair = $keypair;

        return $clone;
    }

    /**
     * used to specify the vApp properties.
     */
    public function withProperties(array $properties): static
    {
        $clone = clone $this;
        $clone->properties = $properties;

        return $clone;
    }

    /**
     * an optional account for the virtual machine. Must be used with domainId.
     */
    public function withAccount(string $account): static
    {
        $clone = clone $this;
        $clone->account = $account;

        return $clone;
    }

    /**
     * an optional binary data that can be sent to the virtual machine upon a successful deployment. This binary data must be base64 encoded before adding it to the request. Using HTTP GET (via querystring), you can send up to 4KB of data after base64 encoding. Using HTTP POST (via POST body), you can send up to 1MB of data after base64 encoding. You also need to change vm.userdata.max.length value
     */
    public function withUserdata(string $userdata): static
    {
        $clone = clone $this;
        $clone->userdata = $userdata;

        return $clone;
    }

    /**
     * Boot into hardware setup or not (ignored if startVm = false, only valid for vmware)
     */
    public function withBootintosetup(bool $bootintosetup): static
    {
        $clone = clone $this;
        $clone->bootintosetup = $bootintosetup;

        return $clone;
    }

    /**
     * Details in key/value pairs using format externaldetails[i].keyname=keyvalue. Example: externaldetails[0].server.type=typevalue
     */
    public function withExternaldetails(array $externaldetails): static
    {
        $clone = clone $this;
        $clone->externaldetails = $externaldetails;

        return $clone;
    }

    /**
     * list of network ids used by virtual machine. Can't be specified with ipToNetworkList parameter
     */
    public function withNetworkids(array $networkids): static
    {
        $clone = clone $this;
        $clone->networkids = $networkids;

        return $clone;
    }

    /**
     * the ID of the disk offering for the virtual machine to be used for root volume instead of the disk offering mapped in service offering.In case of virtual machine deploying from ISO, then the diskofferingid specified for root volume is ignored and uses this override disk offering id
     */
    public function withOverridediskofferingid(string $overridediskofferingid): static
    {
        $clone = clone $this;
        $clone->overridediskofferingid = $overridediskofferingid;

        return $clone;
    }

    /**
     * Boot Mode [Legacy] or [Secure] Applicable when Boot Type Selected is UEFI, otherwise Legacy only for BIOS. Not applicable with VMware if the template is marked as deploy-as-is, as we honour what is defined in the template.
     */
    public function withBootmode(string $bootmode): static
    {
        $clone = clone $this;
        $clone->bootmode = $bootmode;

        return $clone;
    }

    /**
     * An optional field, in case you want to set a custom id to the resource. Allowed to Root Admins only
     */
    public function withCustomid(string $customid): static
    {
        $clone = clone $this;
        $clone->customid = $customid;

        return $clone;
    }

    /**
     * an optional user generated name for the virtual machine
     */
    public function withDisplayname(string $displayname): static
    {
        $clone = clone $this;
        $clone->displayname = $displayname;

        return $clone;
    }

    /**
     * Destination Pod ID to deploy the Instance to - parameter available for root admin only
     */
    public function withPodid(string $podid): static
    {
        $clone = clone $this;
        $clone->podid = $podid;

        return $clone;
    }

    /**
     * ID of the KMS Key to use for root disk encryption
     */
    public function withRootdiskkmskeyid(string $rootdiskkmskeyid): static
    {
        $clone = clone $this;
        $clone->rootdiskkmskeyid = $rootdiskkmskeyid;

        return $clone;
    }

    /**
     * Disk offering details for creating multiple data volumes. Mutually exclusive with diskOfferingId. Example: datadisksdetails[0].diskofferingid=a2a73a84-19db-4852-8930-dfddef053341&datadisksdetails[0].size=10&datadisksdetails[0].miniops=100&datadisksdetails[0].maxiops=200&datadisksdetails[0].kmskeyid=<uuid>
     */
    public function withDatadisksdetails(array $datadisksdetails): static
    {
        $clone = clone $this;
        $clone->datadisksdetails = $datadisksdetails;

        return $clone;
    }

    /**
     * Optional field to resize root disk on deploy. Value is in GB. Only applies to template-based deployments. Analogous to details[0].rootdisksize, which takes precedence over this parameter if both are provided
     */
    public function withRootdisksize(int $rootdisksize): static
    {
        $clone = clone $this;
        $clone->rootdisksize = $rootdisksize;

        return $clone;
    }

    /**
     * names of the ssh key pairs used to login to the virtual machine
     */
    public function withKeypairs(array $keypairs): static
    {
        $clone = clone $this;
        $clone->keypairs = $keypairs;

        return $clone;
    }

    /**
     * the ID of the disk offering for the virtual machine. If the template is of ISO format, the diskOfferingId is for the root disk volume. Otherwise this parameter is used to indicate the offering for the data disk volume. If the templateId parameter passed is from a Template object, the diskOfferingId refers to a DATA Disk Volume created. If the templateId parameter passed is from an ISO object, the diskOfferingId refers to a ROOT Disk Volume created.
     */
    public function withDiskofferingid(string $diskofferingid): static
    {
        $clone = clone $this;
        $clone->diskofferingid = $diskofferingid;

        return $clone;
    }

    /**
     * Lease expiry action, valid values are STOP and DESTROY
     */
    public function withLeaseexpiryaction(string $leaseexpiryaction): static
    {
        $clone = clone $this;
        $clone->leaseexpiryaction = $leaseexpiryaction;

        return $clone;
    }

    /**
     * Number of days instance is leased for.
     */
    public function withLeaseduration(int $leaseduration): static
    {
        $clone = clone $this;
        $clone->leaseduration = $leaseduration;

        return $clone;
    }

    public function withSnapshotid(string $snapshotid): static
    {
        $clone = clone $this;
        $clone->snapshotid = $snapshotid;

        return $clone;
    }

    /**
     * an optional URL encoded string that can be passed to the virtual machine upon successful deployment
     */
    public function withExtraconfig(string $extraconfig): static
    {
        $clone = clone $this;
        $clone->extraconfig = $extraconfig;

        return $clone;
    }

    /**
     * the ID of the Userdata
     */
    public function withUserdataid(string $userdataid): static
    {
        $clone = clone $this;
        $clone->userdataid = $userdataid;

        return $clone;
    }

    /**
     * an optional field, whether to the display the vm to the end user or not.
     */
    public function withDisplayvm(bool $displayvm): static
    {
        $clone = clone $this;
        $clone->displayvm = $displayvm;

        return $clone;
    }

    /**
     * the mac address for default vm's network
     */
    public function withMacaddress(string $macaddress): static
    {
        $clone = clone $this;
        $clone->macaddress = $macaddress;

        return $clone;
    }

    /**
     * DHCP options which are passed to the VM on start up Example: dhcpoptionsnetworklist[0].dhcp:114=url&dhcpoptionsetworklist[0].networkid=networkid&dhcpoptionsetworklist[0].dhcp:66=www.test.com
     */
    public function withDhcpoptionsnetworklist(array $dhcpoptionsnetworklist): static
    {
        $clone = clone $this;
        $clone->dhcpoptionsnetworklist = $dhcpoptionsnetworklist;

        return $clone;
    }

    /**
     * The ID of the Template for the Instance
     */
    public function withTemplateid(string $templateid): static
    {
        $clone = clone $this;
        $clone->templateid = $templateid;

        return $clone;
    }

    /**
     * if true the image tags (if any) will be copied to the VM, default value is false
     */
    public function withCopyimagetags(bool $copyimagetags): static
    {
        $clone = clone $this;
        $clone->copyimagetags = $copyimagetags;

        return $clone;
    }

    /**
     * true if start vm after creating; defaulted to true if not specified
     */
    public function withStartvm(bool $startvm): static
    {
        $clone = clone $this;
        $clone->startvm = $startvm;

        return $clone;
    }

    /**
     * comma separated list of security groups names that going to be applied to the virtual machine. Should be passed only when vm is created from a zone with Basic Network support. Mutually exclusive with securitygroupids parameter
     */
    public function withSecuritygroupnames(array $securitygroupnames): static
    {
        $clone = clone $this;
        $clone->securitygroupnames = $securitygroupnames;

        return $clone;
    }

    /**
     * datadisk template to disk-offering mapping; an optional parameter used to create additional data disks from datadisk templates; can't be specified with diskOfferingId parameter
     */
    public function withDatadiskofferinglist(array $datadiskofferinglist): static
    {
        $clone = clone $this;
        $clone->datadiskofferinglist = $datadiskofferinglist;

        return $clone;
    }

    /**
     * destination Host ID to deploy the VM to - parameter available for root admin only
     */
    public function withHostid(string $hostid): static
    {
        $clone = clone $this;
        $clone->hostid = $hostid;

        return $clone;
    }

    /**
     * Deployment planner to use for vm allocation. Available to ROOT admin only
     */
    public function withDeploymentplanner(string $deploymentplanner): static
    {
        $clone = clone $this;
        $clone->deploymentplanner = $deploymentplanner;

        return $clone;
    }

    /**
     * an optional keyboard device type for the virtual machine. valid value can be one of de,de-ch,es,es-latam,fi,fr,fr-be,fr-ch,is,it,jp,nl-be,no,pt,uk,us
     */
    public function withKeyboard(string $keyboard): static
    {
        $clone = clone $this;
        $clone->keyboard = $keyboard;

        return $clone;
    }

    /**
     * used to specify the custom parameters. 'extraconfig' is not allowed to be passed in details
     */
    public function withDetails(array $details): static
    {
        $clone = clone $this;
        $clone->details = $details;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'deployVirtualMachine';
    }

    public function isAsync(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        $params = [];
        $params['zoneid'] = $this->zoneid;
        $params['serviceofferingid'] = $this->serviceofferingid;
        if ($this->iptonetworklist !== null) {
            foreach (MapParameter::flatten('iptonetworklist', $this->iptonetworklist) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->hypervisor !== null) {
            $params['hypervisor'] = $this->hypervisor;
        }
        if ($this->ipaddress !== null) {
            $params['ipaddress'] = $this->ipaddress;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->group !== null) {
            $params['group'] = $this->group;
        }
        if ($this->nicmultiqueuenumber !== null) {
            $params['nicmultiqueuenumber'] = $this->nicmultiqueuenumber;
        }
        if ($this->affinitygroupnames !== null) {
            $params['affinitygroupnames'] = implode(',', $this->affinitygroupnames);
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->nicpackedvirtqueuesenabled !== null) {
            $params['nicpackedvirtqueuesenabled'] = ($this->nicpackedvirtqueuesenabled ? 'true' : 'false');
        }
        if ($this->affinitygroupids !== null) {
            $params['affinitygroupids'] = implode(',', $this->affinitygroupids);
        }
        if ($this->userdatadetails !== null) {
            foreach (MapParameter::flatten('userdatadetails', $this->userdatadetails) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->iothreadsenabled !== null) {
            $params['iothreadsenabled'] = ($this->iothreadsenabled ? 'true' : 'false');
        }
        if ($this->password !== null) {
            $params['password'] = $this->password;
        }
        if ($this->dynamicscalingenabled !== null) {
            $params['dynamicscalingenabled'] = ($this->dynamicscalingenabled ? 'true' : 'false');
        }
        if ($this->nicnetworklist !== null) {
            foreach (MapParameter::flatten('nicnetworklist', $this->nicnetworklist) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->securitygroupids !== null) {
            $params['securitygroupids'] = implode(',', $this->securitygroupids);
        }
        if ($this->volumeid !== null) {
            $params['volumeid'] = $this->volumeid;
        }
        if ($this->blankinstance !== null) {
            $params['blankinstance'] = ($this->blankinstance ? 'true' : 'false');
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->clusterid !== null) {
            $params['clusterid'] = $this->clusterid;
        }
        if ($this->boottype !== null) {
            $params['boottype'] = $this->boottype;
        }
        if ($this->ip6address !== null) {
            $params['ip6address'] = $this->ip6address;
        }
        if ($this->iodriverpolicy !== null) {
            $params['iodriverpolicy'] = $this->iodriverpolicy;
        }
        if ($this->size !== null) {
            $params['size'] = $this->size;
        }
        if ($this->keypair !== null) {
            $params['keypair'] = $this->keypair;
        }
        if ($this->properties !== null) {
            foreach (MapParameter::flatten('properties', $this->properties) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->userdata !== null) {
            $params['userdata'] = $this->userdata;
        }
        if ($this->bootintosetup !== null) {
            $params['bootintosetup'] = ($this->bootintosetup ? 'true' : 'false');
        }
        if ($this->externaldetails !== null) {
            foreach (MapParameter::flatten('externaldetails', $this->externaldetails) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->networkids !== null) {
            $params['networkids'] = implode(',', $this->networkids);
        }
        if ($this->overridediskofferingid !== null) {
            $params['overridediskofferingid'] = $this->overridediskofferingid;
        }
        if ($this->bootmode !== null) {
            $params['bootmode'] = $this->bootmode;
        }
        if ($this->customid !== null) {
            $params['customid'] = $this->customid;
        }
        if ($this->displayname !== null) {
            $params['displayname'] = $this->displayname;
        }
        if ($this->podid !== null) {
            $params['podid'] = $this->podid;
        }
        if ($this->rootdiskkmskeyid !== null) {
            $params['rootdiskkmskeyid'] = $this->rootdiskkmskeyid;
        }
        if ($this->datadisksdetails !== null) {
            foreach (MapParameter::flatten('datadisksdetails', $this->datadisksdetails) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->rootdisksize !== null) {
            $params['rootdisksize'] = $this->rootdisksize;
        }
        if ($this->keypairs !== null) {
            $params['keypairs'] = implode(',', $this->keypairs);
        }
        if ($this->diskofferingid !== null) {
            $params['diskofferingid'] = $this->diskofferingid;
        }
        if ($this->leaseexpiryaction !== null) {
            $params['leaseexpiryaction'] = $this->leaseexpiryaction;
        }
        if ($this->leaseduration !== null) {
            $params['leaseduration'] = $this->leaseduration;
        }
        if ($this->snapshotid !== null) {
            $params['snapshotid'] = $this->snapshotid;
        }
        if ($this->extraconfig !== null) {
            $params['extraconfig'] = $this->extraconfig;
        }
        if ($this->userdataid !== null) {
            $params['userdataid'] = $this->userdataid;
        }
        if ($this->displayvm !== null) {
            $params['displayvm'] = ($this->displayvm ? 'true' : 'false');
        }
        if ($this->macaddress !== null) {
            $params['macaddress'] = $this->macaddress;
        }
        if ($this->dhcpoptionsnetworklist !== null) {
            foreach (MapParameter::flatten('dhcpoptionsnetworklist', $this->dhcpoptionsnetworklist) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->templateid !== null) {
            $params['templateid'] = $this->templateid;
        }
        if ($this->copyimagetags !== null) {
            $params['copyimagetags'] = ($this->copyimagetags ? 'true' : 'false');
        }
        if ($this->startvm !== null) {
            $params['startvm'] = ($this->startvm ? 'true' : 'false');
        }
        if ($this->securitygroupnames !== null) {
            $params['securitygroupnames'] = implode(',', $this->securitygroupnames);
        }
        if ($this->datadiskofferinglist !== null) {
            foreach (MapParameter::flatten('datadiskofferinglist', $this->datadiskofferinglist) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->hostid !== null) {
            $params['hostid'] = $this->hostid;
        }
        if ($this->deploymentplanner !== null) {
            $params['deploymentplanner'] = $this->deploymentplanner;
        }
        if ($this->keyboard !== null) {
            $params['keyboard'] = $this->keyboard;
        }
        if ($this->details !== null) {
            foreach (MapParameter::flatten('details', $this->details) as $k => $v) {
                $params[$k] = $v;
            }
        }

        return $params;
    }
}
