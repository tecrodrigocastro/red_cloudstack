<?php

// GERADO AUTOMATICAMENTE (startVirtualMachine) por generator/generate.py a partir de listApis.
// Nao edite a mao: ajuste o gerador e rode `python3 generator/generate.py`.

declare(strict_types=1);

namespace Cloudstack\Client\Request;

/**
 * Starts  an Instance.
 */
final class StartVirtualMachineRequest implements RequestInterface
{
    private ?string $hostid = null;
    private ?bool $bootintosetup = null;
    private ?string $podid = null;
    private ?bool $considerlasthost = null;
    private ?string $clusterid = null;
    private ?string $deploymentplanner = null;

    public function __construct(
        private readonly string $id
    ) {}

    /**
     * Destination Host ID to deploy the Instance to - parameter available for root admin only
     */
    public function withHostid(string $hostid): static
    {
        $clone = clone $this;
        $clone->hostid = $hostid;

        return $clone;
    }

    /**
     * Boot into hardware setup menu or not
     */
    public function withBootintosetup(bool $bootintosetup): static
    {
        $clone = clone $this;
        $clone->bootintosetup = $bootintosetup;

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
     * True by default, CloudStack will firstly try to start the Instance on the last host where it run on before stopping, if destination host is not specified. If false, CloudStack will not consider the last host and start the Instance by normal process.
     */
    public function withConsiderlasthost(bool $considerlasthost): static
    {
        $clone = clone $this;
        $clone->considerlasthost = $considerlasthost;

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
     * Deployment planner to use for Instance allocation. Available to ROOT admin only
     */
    public function withDeploymentplanner(string $deploymentplanner): static
    {
        $clone = clone $this;
        $clone->deploymentplanner = $deploymentplanner;

        return $clone;
    }

    public function getCommand(): string
    {
        return 'startVirtualMachine';
    }

    public function isAsync(): bool
    {
        return true;
    }

    public function toArray(): array
    {
        $params = [];
        $params['id'] = $this->id;
        if ($this->hostid !== null) {
            $params['hostid'] = $this->hostid;
        }
        if ($this->bootintosetup !== null) {
            $params['bootintosetup'] = ($this->bootintosetup ? 'true' : 'false');
        }
        if ($this->podid !== null) {
            $params['podid'] = $this->podid;
        }
        if ($this->considerlasthost !== null) {
            $params['considerlasthost'] = ($this->considerlasthost ? 'true' : 'false');
        }
        if ($this->clusterid !== null) {
            $params['clusterid'] = $this->clusterid;
        }
        if ($this->deploymentplanner !== null) {
            $params['deploymentplanner'] = $this->deploymentplanner;
        }

        return $params;
    }
}
