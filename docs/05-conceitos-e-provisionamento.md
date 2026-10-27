# Conceitos e provisionamento

Material de estudo sobre como o CloudStack organiza a infraestrutura e o que acontece quando uma VM é criada.

## Hierarquia

```
Region
└── Zone                    (datacenter; secondary storage mora aqui)
    ├── Pod                 (rack / sub-rede L2)
    │   └── Cluster         (hosts do mesmo hypervisor; primary storage compartilhado)
    │       └── Host        (servidor KVM/VMware/XenServer rodando o agente)
    └── Secondary Storage   (templates, ISOs, snapshots)
```

| Nível | O que é |
| --- | --- |
| **Zone** | Maior unidade. Representa um datacenter e é o limite de isolamento: a VM nasce numa zona e fica nela. É na zona que se escolhe o tipo de rede (Basic ou Advanced) |
| **Pod** | Normalmente um rack ou um segmento L2. Define a faixa de IPs de gerenciamento usada pelos hosts e pelas VMs de sistema do pod |
| **Cluster** | Hosts do mesmo hypervisor com o mesmo primary storage. É o limite de live migration |
| **Host** | O servidor físico, com o agente do CloudStack falando com o libvirt (no KVM) |
| **Primary storage** | Discos das VMs em execução (NFS, Ceph RBD, local etc.). Escopo de cluster ou de zona |
| **Secondary storage** | Templates, ISOs e snapshots. Por zona (NFS ou object store) |

Além disso, o CloudStack roda **VMs de sistema**:

- **Secondary Storage VM:** copia templates e snapshots entre storages
- **Console Proxy VM:** entrega o console da VM no navegador
- **Virtual Router:** DHCP, DNS, NAT e firewall da rede do cliente

O cérebro é o **management server**, com MySQL.

## Redes

- **Basic:** rede flat única, isolamento por security groups. Mais simples, bom para começar
- **Advanced:** redes isoladas por conta, VLAN/VXLAN, VPC, NAT, firewall e load balancer. É onde o Virtual Router trabalha

Tipos de tráfego: gerenciamento, guest (das VMs), público e storage.

## Catálogo: o que o usuário pode pedir

- **Compute offering:** CPU e RAM
- **Disk offering:** tamanho e tipo do disco de dados
- **Network offering:** como a rede é montada
- **Template:** imagem do sistema operacional

Overcommit de CPU e RAM fica nas configurações globais ou por cluster.

## Provisionamento de uma VM

Parâmetros principais de `deployVirtualMachine`: `zoneid`, `templateid`, `serviceofferingid` e, opcionalmente, `diskofferingid` e `networkids`.

1. A API cria um **job assíncrono** e devolve o `jobid`. A VM fica em `Starting`
2. O **deployment planner** escolhe onde colocar: zona → pod → cluster → host → storage pool. Considera capacidade (CPU, RAM, disco), tags de host e storage, anti-affinity e o algoritmo de alocação configurado
3. **Rede:** aloca IP e configura DHCP no Virtual Router (na rede advanced)
4. **Disco:** na primeira vez que um template é usado num primary storage, ele é copiado do secondary para o primary. Depois fica em cache, e o disco root é criado a partir dele
5. O **agente do host** manda o libvirt iniciar a VM
6. O job termina com sucesso e a VM vai para `Running`

## Exercícios no simulator

O simulator roda o management server real, então o planner e os jobs funcionam; só o hypervisor é simulado. Para explorar a hierarquia:

```bash
python3 scripts/cs_call.py listZones
python3 scripts/cs_call.py listPods
python3 scripts/cs_call.py listClusters
python3 scripts/cs_call.py listHosts
python3 scripts/cs_call.py listStoragePools
python3 scripts/cs_call.py listCapacity
python3 scripts/cs_call.py listServiceOfferings
python3 scripts/cs_call.py listTemplates templatefilter=all
```

Depois:

1. Faça um `deployVirtualMachine` com os IDs que apareceram
2. Acompanhe com `queryAsyncJobResult`, `listVirtualMachines` e `listEvents`
3. Compare os perfis `basic` e `advanced`: `make reset`, troque `CLOUDSTACK_ZONE_PROFILE` em `.env` e rode `make bootstrap`

Perguntas para responder estudando:

- Em qual host e storage pool a VM caiu, e por quê?
- O que muda em `listCapacity` antes e depois do deploy?
- Quais eventos aparecem em `listEvents` para um deploy?
