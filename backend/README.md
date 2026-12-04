# backend

API Laravel 13 / PHP 8.4 por cima do SDK `cloudstack-client-php`, modular
(`internachi/modular`), com o mesmo setup de engenharia (Pint, Larastan,
Rector, Pest) de um projeto de referência pessoal. Plano de controle da
Fase 3 do roadmap (`../docs/03-roadmap.md`): listar/iniciar/parar/reiniciar
VM, deploy a partir de template, com auditoria e confirmação em ação
destrutiva.

## Módulos

- `app-modules/audit`: trilha de auditoria genérica. Qualquer evento que
  implemente `Modules\Audit\Contracts\Auditable` vira uma linha em
  `audit_logs` via o listener `RecordAuditableEvent` (registrado
  automaticamente por event discovery, sem precisar cadastrar nada).
- `app-modules/control`: zones, service offerings, templates e ciclo de
  vida de VM. `Contracts\CloudstackGateway` abstrai o SDK
  (`Gateways\SdkCloudstackGateway` usa o `Cloudstack\Client\Client` de
  verdade; `Gateways\FakeCloudstackGateway` é usado nos testes de feature).

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

As credenciais do CloudStack (`CLOUDSTACK_API_URL`/`API_KEY`/`SECRET_KEY`)
são as mesmas geradas por `make bootstrap` na raiz do monorepo
(`red_cloudstack/.env.local`) — copie de lá pro `.env` daqui.

Criar um usuário e pegar um token Sanctum pra testar:

```bash
php artisan control:make-admin dev@local algumasenha
php artisan serve
```

```bash
curl http://127.0.0.1:8000/api/v1/zones -H "Authorization: Bearer <token>" -H "Accept: application/json"
```

## Endpoints (v1)

| Método | Rota | O que faz |
| --- | --- | --- |
| GET | `/api/v1/zones` | Lista zones |
| GET | `/api/v1/service-offerings` | Lista service offerings |
| GET | `/api/v1/templates?filter=featured` | Lista templates |
| GET | `/api/v1/virtual-machines` | Lista VMs |
| POST | `/api/v1/virtual-machines` | Deploy (202 + `job_id`) |
| POST | `/api/v1/virtual-machines/{id}/start` | Start (202 + `job_id`) |
| POST | `/api/v1/virtual-machines/{id}/stop` | Stop (202 + `job_id`) |
| POST | `/api/v1/virtual-machines/{id}/reboot` | Reboot (202 + `job_id`) |
| DELETE | `/api/v1/virtual-machines/{id}` | Destroy — exige `{"confirm": true}` no corpo (202 + `job_id`) |
| GET | `/api/v1/jobs/{jobId}` | Poll único de `queryAsyncJobResult` |

Tudo atrás de `auth:sanctum`. As rotas que mutam (deploy/start/stop/reboot/
destroy) passam por `throttle:cloudstack-write`
(`RATE_LIMIT_CLOUDSTACK_WRITE` no `.env`, padrão 20/min).

## Limitações conhecidas (v1)

- Autenticação própria existe (Sanctum), mas **não** tem o mapeamento
  usuário-do-app → account-do-CloudStack previsto na Fase 3 do roadmap:
  hoje o backend usa uma única credencial de API do CloudStack pra todo
  mundo. Sem RBAC/policies ainda.
- Sem fila/push: os endpoints de ação devolvem o `job_id` na hora; o app
  precisa fazer polling em `/api/v1/jobs/{jobId}` até o status mudar.
- Plano interno da VM (Fase 3b: console, SSH, agente) ainda não existe.

## Qualidade

```bash
composer check   # pint + phpstan (larastan) + rector --dry-run + pest
```

## Testes

```bash
./vendor/bin/pest --testsuite=Unit,Feature   # rapido, sem rede (FakeCloudstackGateway)
./vendor/bin/pest --testsuite=Integration    # precisa do simulator da raiz no ar
```

Os testes de integração usam as mesmas credenciais do `.env` e são pulados
automaticamente se `CLOUDSTACK_API_KEY`/`CLOUDSTACK_SECRET_KEY` não
estiverem definidas.
