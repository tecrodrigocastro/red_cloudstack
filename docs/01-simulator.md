# CloudStack Simulator

## O que é

O simulator é um build do CloudStack que troca o agente do hypervisor por um mock. A imagem oficial é `apache/cloudstack-simulator` e é a mesma usada nos testes e na CI do projeto. Tudo roda num container só: management server, MySQL e o simulador.

## Subindo na mão (sem o Makefile)

```bash
docker run --name cloudstack-simulator -p 8080:5050 -d apache/cloudstack-simulator
```

A imagem escuta na porta 5050 dentro do container, por isso o mapeamento `8080:5050`.

O datacenter simulado não vem pronto. Crie um com um dos perfis da imagem:

```bash
docker exec -it cloudstack-simulator python /root/tools/marvin/marvin/deployDataCenter.py -i /root/setup/dev/basic.cfg
```

Perfis disponíveis: `basic`, `advanced` e `advancedsg` (arquivos em `/root/setup/dev/`).

| Perfil | Quando usar |
| --- | --- |
| `basic` | Padrão para o SDK e o app. Rede flat, mais simples de raciocinar |
| `advanced` | Quando for testar VPC, redes isoladas, NAT e firewall |
| `advancedsg` | Advanced com security groups |

O `scripts/bootstrap.sh` faz isso por você e é idempotente: se já existir zona, não recria.

## O que o simulator cobre

- Toda a API: `listApis`, assinatura, paginação, erros, jobs assíncronos
- Ciclo de vida de recursos: VMs, volumes, snapshots, redes, templates, ofertas
- Contas, domínios, usuários e chaves de API

## O que o simulator NÃO cobre

- VM que de fato liga (as VMs são simuladas, não existe SO rodando)
- Console real e rede real
- Comportamento de storage e de hypervisor reais

Para validar isso, só num host KVM de verdade. Veja [04-lab-real-kvm.md](04-lab-real-kvm.md).

## Versão da imagem

Por padrão o compose usa `latest`, que acompanha o branch `main` e pode mudar sem aviso. Para testes reprodutíveis:

1. Veja as tags em <https://hub.docker.com/r/apache/cloudstack-simulator/tags>.
2. Fixe uma em `.env`: `CLOUDSTACK_SIM_TAG=<tag>`.
3. Rode `make reset && make bootstrap`.

Depois que escolher uma tag que funciona, anote aqui qual foi.

Não use a imagem antiga `cloudstack/simulator`; está parada há anos.

## Recursos

A imagem é pesada. Reserve pelo menos 4 GB de RAM para o Docker (estimativa, não vem da documentação). Se o container ficar reiniciando ou a API nunca subir, comece por aqui.

## Estado e persistência

O estado (banco, datacenter, chaves) vive dentro do container. `make down` mantém; `make reset` apaga tudo. Depois de um `reset`, rode `make bootstrap` de novo, que gera chaves novas.

## Troubleshooting

**A API não responde depois de vários minutos**
`make logs`. O management server demora a subir; se aparecer erro de memória, aumente a RAM do Docker Desktop.

**Login falha no bootstrap**
Confira usuário e senha em `.env` (`admin` / `password` é o padrão do simulator). Tente também abrir a UI e logar manualmente.

**`deployDataCenter.py` não encontrado ou erro de `python`**
O script chama `python` ou `python3` dentro do container. Se o caminho mudou na sua tag, entre com `make shell` e procure com `find / -name deployDataCenter.py`.

**Falha ao gerar as chaves (`registerUserKeys`)**
Gere pela UI (usuário `admin` → *Generate Keys*) e coloque em `.env.local`:

```
CLOUDSTACK_API_URL=http://localhost:8080/client/api
CLOUDSTACK_API_KEY=...
CLOUDSTACK_SECRET_KEY=...
```

**Porta 8080 ocupada**
Mude `CLOUDSTACK_PORT` em `.env`.
