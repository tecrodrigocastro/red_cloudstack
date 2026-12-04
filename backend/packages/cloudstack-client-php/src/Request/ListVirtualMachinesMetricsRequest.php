<?php

// GERADO AUTOMATICAMENTE (listVirtualMachinesMetrics) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * Lists VM metrics
 */
final class ListVirtualMachinesMetricsRequest implements RequestInterface
{
    private ?bool $haenable = null;
    private ?string $autoscalevmgroupid = null;
    private ?bool $gpuenabled = null;
    private ?string $state = null;
    private ?bool $isrecursive = null;
    private ?string $id = null;
    private ?string $userdataid = null;
    private ?string $account = null;
    private ?string $securitygroupid = null;
    private ?string $hostid = null;
    private ?string $keypair = null;
    private ?bool $leased = null;
    private ?string $backupofferingid = null;
    private ?array $details = null;
    private ?string $isoid = null;
    private ?array $tags = null;
    private ?string $userid = null;
    private ?string $arch = null;
    private ?string $groupid = null;
    private ?string $networkid = null;
    private ?string $projectid = null;
    private ?string $affinitygroupid = null;
    private ?array $ids = null;
    private ?string $podid = null;
    private ?bool $displayvm = null;
    private ?string $templateid = null;
    private ?bool $listall = null;
    private ?bool $userdata = null;
    private ?bool $retrieveonlyresourcecount = null;
    private ?string $hypervisor = null;
    private ?string $domainid = null;
    private ?string $storageid = null;
    private ?int $pagesize = null;
    private ?string $name = null;
    private ?string $keyword = null;
    private ?string $clusterid = null;
    private ?string $serviceofferingid = null;
    private ?bool $forvirtualnetwork = null;
    private ?bool $isvnf = null;
    private ?string $zoneid = null;
    private ?bool $accumulate = null;
    private ?string $extensionid = null;
    private ?int $page = null;
    private ?bool $showicon = null;
    private ?string $vpcid = null;

    public function __construct() {}

    /**
     * List by the High Availability offering; true if filtering Instances with HA enabled; false for Instances with HA disabled
     */
    public function withHaenable(bool $haenable): static
    {
        $clone = clone $this;
        $clone->haenable = $haenable;

        return $clone;
    }

    /**
     * The ID of AutoScaling Instance Group
     */
    public function withAutoscalevmgroupid(string $autoscalevmgroupid): static
    {
        $clone = clone $this;
        $clone->autoscalevmgroupid = $autoscalevmgroupid;

        return $clone;
    }

    /**
     * Flag to indicate if the VMs should be filtered by GPU support. If set to true, only VMs that support GPU will be returned.
     */
    public function withGpuenabled(bool $gpuenabled): static
    {
        $clone = clone $this;
        $clone->gpuenabled = $gpuenabled;

        return $clone;
    }

    /**
     * State of the Instance. Possible values are: Running, Stopped, Present, Destroyed, Expunged. Present is used for the state equal not destroyed.
     */
    public function withState(string $state): static
    {
        $clone = clone $this;
        $clone->state = $state;

        return $clone;
    }

    /**
     * Defaults to false, but if true, lists all resources from the parent specified by the domainId till leaves.
     */
    public function withIsrecursive(bool $isrecursive): static
    {
        $clone = clone $this;
        $clone->isrecursive = $isrecursive;

        return $clone;
    }

    /**
     * The ID of the Instance
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }

    /**
     * the instances by userdata
     */
    public function withUserdataid(string $userdataid): static
    {
        $clone = clone $this;
        $clone->userdataid = $userdataid;

        return $clone;
    }

    /**
     * List resources by Account. Must be used with the domainId parameter.
     */
    public function withAccount(string $account): static
    {
        $clone = clone $this;
        $clone->account = $account;

        return $clone;
    }

    /**
     * The security group ID
     */
    public function withSecuritygroupid(string $securitygroupid): static
    {
        $clone = clone $this;
        $clone->securitygroupid = $securitygroupid;

        return $clone;
    }

    /**
     * The host ID
     */
    public function withHostid(string $hostid): static
    {
        $clone = clone $this;
        $clone->hostid = $hostid;

        return $clone;
    }

    /**
     * List Instances by SSH keypair name
     */
    public function withKeypair(string $keypair): static
    {
        $clone = clone $this;
        $clone->keypair = $keypair;

        return $clone;
    }

    /**
     * Whether to return only leased instances
     */
    public function withLeased(bool $leased): static
    {
        $clone = clone $this;
        $clone->leased = $leased;

        return $clone;
    }

    /**
     * List by the backup offering
     */
    public function withBackupofferingid(string $backupofferingid): static
    {
        $clone = clone $this;
        $clone->backupofferingid = $backupofferingid;

        return $clone;
    }

    /**
     * Comma separated list of Instance details requested, value can be a list of [all, group, nics, stats, secgrp, tmpl, servoff, diskoff, backoff, iso, volume, min, affgrp]. When no parameters are passed, all the details are returned if list.vm.default.details.stats is true (default), otherwise when list.vm.default.details.stats is false the API response will exclude the stats details.
     */
    public function withDetails(array $details): static
    {
        $clone = clone $this;
        $clone->details = $details;

        return $clone;
    }

    /**
     * List Instances by ISO
     */
    public function withIsoid(string $isoid): static
    {
        $clone = clone $this;
        $clone->isoid = $isoid;

        return $clone;
    }

    /**
     * List resources by tags (key/value pairs)
     */
    public function withTags(array $tags): static
    {
        $clone = clone $this;
        $clone->tags = $tags;

        return $clone;
    }

    /**
     * The user ID that created the Instance and is under the Account that owns the Instance
     */
    public function withUserid(string $userid): static
    {
        $clone = clone $this;
        $clone->userid = $userid;

        return $clone;
    }

    /**
     * CPU arch of the VM
     */
    public function withArch(string $arch): static
    {
        $clone = clone $this;
        $clone->arch = $arch;

        return $clone;
    }

    /**
     * The group ID
     */
    public function withGroupid(string $groupid): static
    {
        $clone = clone $this;
        $clone->groupid = $groupid;

        return $clone;
    }

    /**
     * List by Network ID
     */
    public function withNetworkid(string $networkid): static
    {
        $clone = clone $this;
        $clone->networkid = $networkid;

        return $clone;
    }

    /**
     * List objects by project; if projectid=-1 lists All Instances
     */
    public function withProjectid(string $projectid): static
    {
        $clone = clone $this;
        $clone->projectid = $projectid;

        return $clone;
    }

    /**
     * List Instances by affinity group
     */
    public function withAffinitygroupid(string $affinitygroupid): static
    {
        $clone = clone $this;
        $clone->affinitygroupid = $affinitygroupid;

        return $clone;
    }

    /**
     * The IDs of the Instances, mutually exclusive with id
     */
    public function withIds(array $ids): static
    {
        $clone = clone $this;
        $clone->ids = $ids;

        return $clone;
    }

    /**
     * The pod ID
     */
    public function withPodid(string $podid): static
    {
        $clone = clone $this;
        $clone->podid = $podid;

        return $clone;
    }

    /**
     * List resources by display flag; only ROOT admin is eligible to pass this parameter
     */
    public function withDisplayvm(bool $displayvm): static
    {
        $clone = clone $this;
        $clone->displayvm = $displayvm;

        return $clone;
    }

    /**
     * List Instances by Template
     */
    public function withTemplateid(string $templateid): static
    {
        $clone = clone $this;
        $clone->templateid = $templateid;

        return $clone;
    }

    /**
     * If set to false, list only resources belonging to the command's caller; if set to true - list resources that the caller is authorized to see. Default value is false. Resources dedicated to a project are listed only if using the projectid parameter.
     */
    public function withListall(bool $listall): static
    {
        $clone = clone $this;
        $clone->listall = $listall;

        return $clone;
    }

    /**
     * Whether to return the Instances' User data or not. By default, User data will not be returned.
     */
    public function withUserdata(bool $userdata): static
    {
        $clone = clone $this;
        $clone->userdata = $userdata;

        return $clone;
    }

    /**
     * Makes the API's response contains only the resource count
     */
    public function withRetrieveonlyresourcecount(bool $retrieveonlyresourcecount): static
    {
        $clone = clone $this;
        $clone->retrieveonlyresourcecount = $retrieveonlyresourcecount;

        return $clone;
    }

    /**
     * The target hypervisor for the Template
     */
    public function withHypervisor(string $hypervisor): static
    {
        $clone = clone $this;
        $clone->hypervisor = $hypervisor;

        return $clone;
    }

    /**
     * List only resources belonging to the domain specified
     */
    public function withDomainid(string $domainid): static
    {
        $clone = clone $this;
        $clone->domainid = $domainid;

        return $clone;
    }

    /**
     * The storage ID where vm's volumes belong to
     */
    public function withStorageid(string $storageid): static
    {
        $clone = clone $this;
        $clone->storageid = $storageid;

        return $clone;
    }

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

        return $clone;
    }

    /**
     * Name of the Instance (a substring match is made against the parameter value, data for all matching Instances will be returned)
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    /**
     * List by keyword
     */
    public function withKeyword(string $keyword): static
    {
        $clone = clone $this;
        $clone->keyword = $keyword;

        return $clone;
    }

    /**
     * The cluster ID
     */
    public function withClusterid(string $clusterid): static
    {
        $clone = clone $this;
        $clone->clusterid = $clusterid;

        return $clone;
    }

    /**
     * List by the service offering
     */
    public function withServiceofferingid(string $serviceofferingid): static
    {
        $clone = clone $this;
        $clone->serviceofferingid = $serviceofferingid;

        return $clone;
    }

    /**
     * List by Network type; true if need to list Instances using Virtual Network, false otherwise
     */
    public function withForvirtualnetwork(bool $forvirtualnetwork): static
    {
        $clone = clone $this;
        $clone->forvirtualnetwork = $forvirtualnetwork;

        return $clone;
    }

    /**
     * flag to list vms created from VNF templates (as known as VNF appliances) or not; true if need to list VNF appliances, false otherwise.
     */
    public function withIsvnf(bool $isvnf): static
    {
        $clone = clone $this;
        $clone->isvnf = $isvnf;

        return $clone;
    }

    /**
     * The availability zone ID
     */
    public function withZoneid(string $zoneid): static
    {
        $clone = clone $this;
        $clone->zoneid = $zoneid;

        return $clone;
    }

    /**
     * Accumulates the Instance metrics data instead of returning only the most recent data collected. The default behavior is set by the global configuration vm.stats.increment.metrics.
     */
    public function withAccumulate(bool $accumulate): static
    {
        $clone = clone $this;
        $clone->accumulate = $accumulate;

        return $clone;
    }

    /**
     * The ID of the Orchestrator extension for the VM
     */
    public function withExtensionid(string $extensionid): static
    {
        $clone = clone $this;
        $clone->extensionid = $extensionid;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

        return $clone;
    }

    /**
     * Flag to display the resource icon for Instances
     */
    public function withShowicon(bool $showicon): static
    {
        $clone = clone $this;
        $clone->showicon = $showicon;

        return $clone;
    }

    /**
     * List Instances by VPC
     */
    public function withVpcid(string $vpcid): static
    {
        $clone = clone $this;
        $clone->vpcid = $vpcid;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listVirtualMachinesMetrics';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->haenable !== null) {
            $params['haenable'] = ($this->haenable ? 'true' : 'false');
        }
        if ($this->autoscalevmgroupid !== null) {
            $params['autoscalevmgroupid'] = $this->autoscalevmgroupid;
        }
        if ($this->gpuenabled !== null) {
            $params['gpuenabled'] = ($this->gpuenabled ? 'true' : 'false');
        }
        if ($this->state !== null) {
            $params['state'] = $this->state;
        }
        if ($this->isrecursive !== null) {
            $params['isrecursive'] = ($this->isrecursive ? 'true' : 'false');
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->userdataid !== null) {
            $params['userdataid'] = $this->userdataid;
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->securitygroupid !== null) {
            $params['securitygroupid'] = $this->securitygroupid;
        }
        if ($this->hostid !== null) {
            $params['hostid'] = $this->hostid;
        }
        if ($this->keypair !== null) {
            $params['keypair'] = $this->keypair;
        }
        if ($this->leased !== null) {
            $params['leased'] = ($this->leased ? 'true' : 'false');
        }
        if ($this->backupofferingid !== null) {
            $params['backupofferingid'] = $this->backupofferingid;
        }
        if ($this->details !== null) {
            $params['details'] = implode(',', $this->details);
        }
        if ($this->isoid !== null) {
            $params['isoid'] = $this->isoid;
        }
        if ($this->tags !== null) {
            foreach (MapParameter::flatten('tags', $this->tags) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->userid !== null) {
            $params['userid'] = $this->userid;
        }
        if ($this->arch !== null) {
            $params['arch'] = $this->arch;
        }
        if ($this->groupid !== null) {
            $params['groupid'] = $this->groupid;
        }
        if ($this->networkid !== null) {
            $params['networkid'] = $this->networkid;
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->affinitygroupid !== null) {
            $params['affinitygroupid'] = $this->affinitygroupid;
        }
        if ($this->ids !== null) {
            $params['ids'] = implode(',', $this->ids);
        }
        if ($this->podid !== null) {
            $params['podid'] = $this->podid;
        }
        if ($this->displayvm !== null) {
            $params['displayvm'] = ($this->displayvm ? 'true' : 'false');
        }
        if ($this->templateid !== null) {
            $params['templateid'] = $this->templateid;
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->userdata !== null) {
            $params['userdata'] = ($this->userdata ? 'true' : 'false');
        }
        if ($this->retrieveonlyresourcecount !== null) {
            $params['retrieveonlyresourcecount'] = ($this->retrieveonlyresourcecount ? 'true' : 'false');
        }
        if ($this->hypervisor !== null) {
            $params['hypervisor'] = $this->hypervisor;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->storageid !== null) {
            $params['storageid'] = $this->storageid;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->clusterid !== null) {
            $params['clusterid'] = $this->clusterid;
        }
        if ($this->serviceofferingid !== null) {
            $params['serviceofferingid'] = $this->serviceofferingid;
        }
        if ($this->forvirtualnetwork !== null) {
            $params['forvirtualnetwork'] = ($this->forvirtualnetwork ? 'true' : 'false');
        }
        if ($this->isvnf !== null) {
            $params['isvnf'] = ($this->isvnf ? 'true' : 'false');
        }
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->accumulate !== null) {
            $params['accumulate'] = ($this->accumulate ? 'true' : 'false');
        }
        if ($this->extensionid !== null) {
            $params['extensionid'] = $this->extensionid;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->showicon !== null) {
            $params['showicon'] = ($this->showicon ? 'true' : 'false');
        }
        if ($this->vpcid !== null) {
            $params['vpcid'] = $this->vpcid;
        }

        return $params;
    }
}
