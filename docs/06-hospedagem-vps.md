# Como funciona uma hospedagem de VPS

Descrição do modelo geral, não de uma empresa específica: o que cada provedor usa por baixo varia.

## Camadas

1. **Datacenter:** energia, refrigeração, racks, links de internet (ASN, BGP, trânsito, proteção contra DDoS)
2. **Hardware:** servidores, storage e switches
3. **Virtualização:** hypervisor (KVM, VMware etc.) nos servidores
4. **Orquestração:** decide onde cada VM roda e cuida de IPs, imagens, discos e rede
5. **Comercial:** site, carrinho, cobrança, painel do cliente e suporte

O negócio depende de três coisas:

- **Overcommit:** vender mais vCPU e RAM do que existe fisicamente, apostando que nem todos usam tudo ao mesmo tempo
- **IPv4:** escasso e caro
- **Operação previsível:** SLA, backup e monitoramento

## Fluxo de compra de uma VPS

1. O cliente escolhe o plano no site, paga e passa pela análise antifraude
2. O sistema de cobrança (próprio ou algo como WHMCS) cria o serviço e dispara o **provisionamento**
3. O orquestrador cria a VM: escolhe um servidor com capacidade, cria o disco a partir da imagem do SO, atribui IP, configura rede, senha ou chave SSH
4. O cliente recebe o acesso por e-mail e vê a VPS no painel
5. Depois entram cobrança recorrente, monitoramento, backups e, se faltar pagamento, suspensão automática

O passo 3 é onde o CloudStack entra, ou não.

## Sem CloudStack

- **Hypervisor direto com automação própria:** por exemplo KVM + libvirt chamados por um orquestrador caseiro. Controle total, mas é preciso construir scheduler (escolha do host), controle de IPs, catálogo de imagens, isolamento entre clientes, cotas, API e HA
- **Ferramentas prontas de VPS:** painéis como Proxmox com módulo de cobrança, SolusVM ou Virtualizor. Resolvem boa parte, normalmente para portes menores
- **Plataforma de virtualização corporativa:** por exemplo VMware com vCenter, com integração própria para cobrança

Em todos os casos, a cobrança chama um módulo que fala com a API ou scripts da plataforma.

## Com CloudStack

O CloudStack faz o papel de orquestrador pronto:

| Conceito do negócio | Conceito no CloudStack |
| --- | --- |
| Cliente | Account dentro de um Domain (multi-tenancy, isolamento e cotas) |
| Plano | Compute offering + disk offering |
| Imagem do SO | Template |
| Ordem de compra | Chamada de `deployVirtualMachine` em nome da conta |
| Consumo para faturar | Usage Server (tempo de VM, disco, tráfego) |
| Painel do cliente | UI do CloudStack ou portal próprio sobre a API |

Já vêm no pacote: planner de capacidade, console no navegador, snapshots, redes isoladas, firewall, NAT, load balancer e HA.

## Comparação

| | Sem CloudStack | Com CloudStack |
| --- | --- | --- |
| Escolha do host | Implementação própria | Planner pronto |
| Multi-tenant e cotas | Implementação própria | Accounts e domains |
| IPs e redes | IPAM próprio | Gerenciados, com Virtual Router em redes isoladas |
| Medição para cobrança | Implementação própria | Usage Server |
| Controle e flexibilidade | Total | Limitado ao que a plataforma permite |
| Custo de operar | Código próprio para manter | Plataforma grande para aprender e operar |

Não há opção melhor em todos os casos: o CloudStack troca código próprio por curva de aprendizado e por seguir o modelo dele.

## Onde este projeto se encaixa

No portal ou app do cliente: o cliente vê as VPS, liga, desliga, faz snapshot e abre chamado, enquanto o backend Laravel conversa com a API do CloudStack usando o SDK. Veja [07-controle-da-vm.md](07-controle-da-vm.md) e o [roadmap](03-roadmap.md).
