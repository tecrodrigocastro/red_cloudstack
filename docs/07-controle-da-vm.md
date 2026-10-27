# Controle da VM: dois planos

O app precisa mexer em duas coisas diferentes:

1. **Plano de controle (CloudStack):** criar, ligar, desligar, snapshot, redes, ofertas. Passa pela API do CloudStack
2. **Plano interno da VM (guest):** terminal, processos, disco usado, logs, memória real. O CloudStack não enxerga isso; é preciso outro canal

## O que o CloudStack vê

O CloudStack vê a VM **por fora**, do ponto de vista do hypervisor:

- Estado (rodando, parada), host, IPs, template, ofertas, eventos e jobs
- Recursos alocados: vCPU, RAM e tamanho dos volumes
- Métricas medidas pelo hypervisor: uso de CPU, tráfego de rede e I/O de disco. O comando `listVirtualMachinesMetrics` devolve isso; confirme os campos na sua versão com `listApis`

## O que ele não vê

- Processos, serviços e usuários dentro do sistema operacional
- Arquivos e quanto do disco está realmente usado (ele sabe o tamanho do volume, não o conteúdo)
- Logs
- Memória realmente usada pelo SO, que normalmente não é confiável sem ferramenta dentro do guest
- Terminal

Motivo: o CloudStack é IaaS. Ele entrega uma máquina e o cliente manda nela; o hypervisor só vê o hardware virtual, e o provedor não deveria ler os dados do cliente. É o mesmo modelo da AWS, onde memória e disco usado só aparecem com um agente dentro da instância.

## Canais para o plano interno

| Canal | Como funciona | Prós | Contras |
| --- | --- | --- | --- |
| **Console do CloudStack** | A Console Proxy VM entrega o console (VNC) no navegador; o app abre numa WebView | Funciona sem rede e sem SSH; bom para resgate | Experiência ruim no celular; o endpoint varia por versão |
| **SSH** | O backend abre a sessão SSH e repassa por WebSocket para um terminal no app | Simples e universal | A VM precisa estar alcançável pelo backend (rede privada, VPN ou port forwarding) |
| **Agente próprio na VM** | Um agente leve conecta de dentro para o backend (HTTPS/WebSocket de saída) e recebe comandos | Funciona atrás de NAT; métricas reais, logs e comandos | Mais trabalho e mais superfície de segurança |
| **QEMU Guest Agent** | Executa comandos no guest via libvirt, sem rede | Não precisa de rede nem SSH | Exige falar com o libvirt do host, fora da API do CloudStack; só KVM. Não recomendado de início |

Recursos do CloudStack que ajudam no deploy:

- **Par de chaves SSH:** `createSSHKeyPair` e o parâmetro `keypair` no deploy
- **`userdata` (cloud-init):** instala o agente e configura a máquina no primeiro boot
- **Reset de senha:** depende de o template ter o script de senha do CloudStack

## Ordem recomendada

1. **MVP:** controle via API, console numa WebView e chave SSH injetada no deploy
2. **Depois:** terminal no app via SSH proxiado pelo backend (WebSocket + `xterm`)
3. **Por último:** agente próprio instalado via `userdata`, para métricas, logs e comandos

## Segurança

- O app nunca recebe as chaves do CloudStack nem as chaves SSH. Tudo passa pelo backend
- Mapeie cada usuário do app para uma **account do CloudStack** e use as chaves dessa conta. Assim o próprio CloudStack aplica as permissões. Uma chave admin única no backend transforma qualquer bug de autorização em acesso a toda a nuvem
- Registre auditoria das ações, peça confirmação em ações destrutivas e limite a taxa de chamadas
- No terminal, a sessão é efêmera: o backend abre, repassa e não guarda credencial

## Testes

O simulator só cobre o plano de controle (inclusive as métricas, que são simuladas). Console, SSH e agente precisam de VM que realmente liga, então só dá para testar no lab com KVM. Veja [04-lab-real-kvm.md](04-lab-real-kvm.md).
