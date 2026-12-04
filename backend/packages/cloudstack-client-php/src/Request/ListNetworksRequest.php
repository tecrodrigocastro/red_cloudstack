<?php

// GERADO AUTOMATICAMENTE (listNetworks) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

use Cloudstack\Client\MapParameter;

/**
 * Lists all available networks.
 */
final class ListNetworksRequest implements RequestInterface
{
    private ?string $traffictype = null;
    private ?bool $isrecursive = null;
    private ?bool $restartrequired = null;
    private ?bool $issystem = null;
    private ?string $associatednetworkid = null;
    private ?string $vlan = null;
    private ?string $networkofferingid = null;
    private ?string $id = null;
    private ?string $networkfilter = null;
    private ?string $acltype = null;
    private ?string $domainid = null;
    private ?array $tags = null;
    private ?string $projectid = null;
    private ?string $vpcid = null;
    private ?bool $forvpc = null;
    private ?string $account = null;
    private ?int $pagesize = null;
    private ?array $supportedservices = null;
    private ?bool $canusefordeploy = null;
    private ?bool $retrieveonlyresourcecount = null;
    private ?string $physicalnetworkid = null;
    private ?bool $displaynetwork = null;
    private ?string $type = null;
    private ?string $name = null;
    private ?int $page = null;
    private ?string $keyword = null;
    private ?bool $listall = null;
    private ?string $zoneid = null;
    private ?bool $specifyipranges = null;
    private ?bool $showicon = null;

    public function __construct() {}

    /**
     * Type of the traffic
     */
    public function withTraffictype(string $traffictype): static
    {
        $clone = clone $this;
        $clone->traffictype = $traffictype;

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
     * List networks by restartRequired
     */
    public function withRestartrequired(bool $restartrequired): static
    {
        $clone = clone $this;
        $clone->restartrequired = $restartrequired;

        return $clone;
    }

    /**
     * True if Network is system, false otherwise
     */
    public function withIssystem(bool $issystem): static
    {
        $clone = clone $this;
        $clone->issystem = $issystem;

        return $clone;
    }

    /**
     * List networks by associated networks. Only available if create a Shared network.
     */
    public function withAssociatednetworkid(string $associatednetworkid): static
    {
        $clone = clone $this;
        $clone->associatednetworkid = $associatednetworkid;

        return $clone;
    }

    /**
     * The ID or VID of the network
     */
    public function withVlan(string $vlan): static
    {
        $clone = clone $this;
        $clone->vlan = $vlan;

        return $clone;
    }

    /**
     * List networks by network offering ID
     */
    public function withNetworkofferingid(string $networkofferingid): static
    {
        $clone = clone $this;
        $clone->networkofferingid = $networkofferingid;

        return $clone;
    }

    /**
     * List Networks by ID
     */
    public function withId(string $id): static
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }

    /**
     * Possible values are "account", "domain", "accountdomain","shared", and "all". Default value is "all".* account : account networks that have been registered for or created by the calling User. * domain : domain networks that have been registered for or created by the calling User. * accountdomain : account and domain networks that have been registered for or created by the calling User. * shared : networks that have been granted to the calling User by another User. * all : all networks (account, domain and shared).
     */
    public function withNetworkfilter(string $networkfilter): static
    {
        $clone = clone $this;
        $clone->networkfilter = $networkfilter;

        return $clone;
    }

    /**
     * List Networks by ACL (access control list) type. Supported values are Account and domain
     */
    public function withAcltype(string $acltype): static
    {
        $clone = clone $this;
        $clone->acltype = $acltype;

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
     * List resources by tags (key/value pairs)
     */
    public function withTags(array $tags): static
    {
        $clone = clone $this;
        $clone->tags = $tags;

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
     * List networks by VPC
     */
    public function withVpcid(string $vpcid): static
    {
        $clone = clone $this;
        $clone->vpcid = $vpcid;

        return $clone;
    }

    /**
     * The network belongs to VPC
     */
    public function withForvpc(bool $forvpc): static
    {
        $clone = clone $this;
        $clone->forvpc = $forvpc;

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

    public function withPagesize(int $pagesize): static
    {
        $clone = clone $this;
        $clone->pagesize = $pagesize;

        return $clone;
    }

    /**
     * List Networks supporting certain services
     */
    public function withSupportedservices(array $supportedservices): static
    {
        $clone = clone $this;
        $clone->supportedservices = $supportedservices;

        return $clone;
    }

    /**
     * List networks available for Instance deployment
     */
    public function withCanusefordeploy(bool $canusefordeploy): static
    {
        $clone = clone $this;
        $clone->canusefordeploy = $canusefordeploy;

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
     * List Networks by physical Network ID
     */
    public function withPhysicalnetworkid(string $physicalnetworkid): static
    {
        $clone = clone $this;
        $clone->physicalnetworkid = $physicalnetworkid;

        return $clone;
    }

    /**
     * List resources by display flag; only ROOT admin is eligible to pass this parameter
     */
    public function withDisplaynetwork(bool $displaynetwork): static
    {
        $clone = clone $this;
        $clone->displaynetwork = $displaynetwork;

        return $clone;
    }

    /**
     * The type of the Network. Supported values are: isolated, l2, shared and all
     */
    public function withType(string $type): static
    {
        $clone = clone $this;
        $clone->type = $type;

        return $clone;
    }

    /**
     * list networks by name
     */
    public function withName(string $name): static
    {
        $clone = clone $this;
        $clone->name = $name;

        return $clone;
    }

    public function withPage(int $page): static
    {
        $clone = clone $this;
        $clone->page = $page;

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
     * If set to false, list only resources belonging to the command's caller; if set to true - list resources that the caller is authorized to see. Default value is false. Resources dedicated to a project are listed only if using the projectid parameter.
     */
    public function withListall(bool $listall): static
    {
        $clone = clone $this;
        $clone->listall = $listall;

        return $clone;
    }

    /**
     * The zone ID of the Network
     */
    public function withZoneid(string $zoneid): static
    {
        $clone = clone $this;
        $clone->zoneid = $zoneid;

        return $clone;
    }

    /**
     * True if need to list only networks which support specifying IP ranges
     */
    public function withSpecifyipranges(bool $specifyipranges): static
    {
        $clone = clone $this;
        $clone->specifyipranges = $specifyipranges;

        return $clone;
    }

    /**
     * Flag to display the resource icon for networks
     */
    public function withShowicon(bool $showicon): static
    {
        $clone = clone $this;
        $clone->showicon = $showicon;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'listNetworks';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function toArray(): array
    {
        $params = [];
        if ($this->traffictype !== null) {
            $params['traffictype'] = $this->traffictype;
        }
        if ($this->isrecursive !== null) {
            $params['isrecursive'] = ($this->isrecursive ? 'true' : 'false');
        }
        if ($this->restartrequired !== null) {
            $params['restartrequired'] = ($this->restartrequired ? 'true' : 'false');
        }
        if ($this->issystem !== null) {
            $params['issystem'] = ($this->issystem ? 'true' : 'false');
        }
        if ($this->associatednetworkid !== null) {
            $params['associatednetworkid'] = $this->associatednetworkid;
        }
        if ($this->vlan !== null) {
            $params['vlan'] = $this->vlan;
        }
        if ($this->networkofferingid !== null) {
            $params['networkofferingid'] = $this->networkofferingid;
        }
        if ($this->id !== null) {
            $params['id'] = $this->id;
        }
        if ($this->networkfilter !== null) {
            $params['networkfilter'] = $this->networkfilter;
        }
        if ($this->acltype !== null) {
            $params['acltype'] = $this->acltype;
        }
        if ($this->domainid !== null) {
            $params['domainid'] = $this->domainid;
        }
        if ($this->tags !== null) {
            foreach (MapParameter::flatten('tags', $this->tags) as $k => $v) {
                $params[$k] = $v;
            }
        }
        if ($this->projectid !== null) {
            $params['projectid'] = $this->projectid;
        }
        if ($this->vpcid !== null) {
            $params['vpcid'] = $this->vpcid;
        }
        if ($this->forvpc !== null) {
            $params['forvpc'] = ($this->forvpc ? 'true' : 'false');
        }
        if ($this->account !== null) {
            $params['account'] = $this->account;
        }
        if ($this->pagesize !== null) {
            $params['pagesize'] = $this->pagesize;
        }
        if ($this->supportedservices !== null) {
            $params['supportedservices'] = implode(',', $this->supportedservices);
        }
        if ($this->canusefordeploy !== null) {
            $params['canusefordeploy'] = ($this->canusefordeploy ? 'true' : 'false');
        }
        if ($this->retrieveonlyresourcecount !== null) {
            $params['retrieveonlyresourcecount'] = ($this->retrieveonlyresourcecount ? 'true' : 'false');
        }
        if ($this->physicalnetworkid !== null) {
            $params['physicalnetworkid'] = $this->physicalnetworkid;
        }
        if ($this->displaynetwork !== null) {
            $params['displaynetwork'] = ($this->displaynetwork ? 'true' : 'false');
        }
        if ($this->type !== null) {
            $params['type'] = $this->type;
        }
        if ($this->name !== null) {
            $params['name'] = $this->name;
        }
        if ($this->page !== null) {
            $params['page'] = $this->page;
        }
        if ($this->keyword !== null) {
            $params['keyword'] = $this->keyword;
        }
        if ($this->listall !== null) {
            $params['listall'] = ($this->listall ? 'true' : 'false');
        }
        if ($this->zoneid !== null) {
            $params['zoneid'] = $this->zoneid;
        }
        if ($this->specifyipranges !== null) {
            $params['specifyipranges'] = ($this->specifyipranges ? 'true' : 'false');
        }
        if ($this->showicon !== null) {
            $params['showicon'] = ($this->showicon ? 'true' : 'false');
        }

        return $params;
    }
}
