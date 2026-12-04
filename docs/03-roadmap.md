# Roadmap

Ordem pensada para ter algo testável cedo e deixar o que é mais incerto para depois.

## Fase 0: ambiente (feito)

Simulator em Docker, bootstrap e cliente assinado de referência. Veja o [README](../README.md).

## Fase 1: gerador do SDK PHP (feito, subconjunto)

Gerar o cliente a partir do `listApis`, em vez de escrever método por método.
Implementado em `backend/packages/cloudstack-client-php`: gerador em Python
(`generator/generate.py`), request/response tipados, assinatura HMAC-SHA1
(`src/Signature.php`), jobs assíncronos (`AsyncJob` + `Client::wait()`).
Cobertura hoje é um subconjunto curado (zones, service offerings,
templates, ciclo de vida de VM, volumes, snapshots, métricas, alerts,
events — ver `generator/commands.txt`), não os ~865 comandos. CI contra o
simulator ainda não existe (só testes locais via `vendor/bin/phpunit`).

Falta: CI contra o simulator, e expandir a cobertura de comandos conforme o backend for precisando.

Referências que existem hoje e valem a leitura (nenhuma é Laravel-first e algumas estão abandonadas): `myena/cloudstack-client-generator` (gera a partir da API, v4.8+), `pcextreme/cloudstack` e `1stel/cloudstack-php-client` (abandonado).

## Fase 2: pacote Laravel

> Decisão revista: o SDK ficou dentro do monorepo (`backend/packages/cloudstack-client-php`),
> não num repositório próprio, pra simplificar o dia a dia do backend (Fase 3).
> Virar pacote standalone no Packagist é opcional, pra depois.

- [x] Fake para testes (`Gateways\FakeCloudstackGateway`, no módulo `control` do backend)
- [ ] Service provider, config publicável e facade standalone (hoje a config mora no backend, `config/cloudstack.php`)
- [ ] Client sobre o `Http` do Laravel (ou Saloon), com retry e timeout — hoje é cURL puro, sem retry
- [ ] Publicação no Packagist

### Publicação do SDK (opcional, pra depois)

Se decidir extrair pra repositório próprio e público:

- **Licença:** MIT (padrão no ecossistema Laravel) ou Apache-2.0 (alinhada ao CloudStack, com concessão de patentes)
- **Nome:** "Apache CloudStack" é marca da Apache Software Foundation. Evite nome de pacote que pareça oficial (como `apache/cloudstack`) e declare no README que o projeto não é afiliado nem endossado pela ASF
- **Código gerado:** versionar o código gerado junto com o gerador, para que quem instala não precise rodar nada e o diff mostre o que mudou entre versões do CloudStack
- **CI:** rodar a suíte contra o container do simulator (a imagem é pesada, o job demora)
- **Versionamento:** começar em `0.x`, com aviso de que a API pública pode mudar, e documentar com quais versões do CloudStack foi testado
- **Segurança:** nenhuma chave real em exemplos ou testes e um `SECURITY.md`
- **Antes de publicar:** teste de unidade da assinatura HMAC, fluxo completo de job assíncrono, README com exemplo em Laravel, `CONTRIBUTING.md` e `LICENSE`

## Fase 3: backend + app mobile

O app **não** guarda API key e secret do CloudStack. Um backend Laravel usa o SDK e expõe uma API própria, com autenticação própria.

O app opera em **dois planos** (detalhes em [07-controle-da-vm.md](07-controle-da-vm.md)):

1. **Plano de controle (CloudStack):** via API
2. **Plano interno da VM (guest):** via console, SSH ou agente próprio, porque o CloudStack só vê a VM por fora

### 3a. Plano de controle (testável no simulator)

1. [x] Listar VMs, iniciar, parar e reiniciar — `backend/app-modules/control`, endpoints `/api/v1/virtual-machines/*`
2. [x] Deploy a partir de template — `POST /api/v1/virtual-machines`
3. [ ] Snapshots — o SDK já suporta (`createSnapshot`/`listSnapshots`/`deleteSnapshot`), falta expor no backend
4. [ ] Métricas vindas do hypervisor (CPU, rede e I/O de disco) e alertas — idem, SDK pronto (`listVirtualMachinesMetrics`, `listAlerts`, `listEvents`), falta endpoint

Criar zone, pod, cluster e storage fica fora do app. É um setup raro e cheio de detalhe de rede, melhor feito na UI web.

### 3b. Plano interno da VM (exige o lab com KVM)

1. **MVP:** console do CloudStack numa WebView e chave SSH injetada no deploy
2. **Terminal no app:** SSH proxiado pelo backend, com WebSocket e `xterm`
3. **Agente próprio:** instalado via `userdata` (cloud-init), para métricas reais, logs, processos e comandos

### Segurança do backend

- [ ] Cada usuário do app mapeia para uma **account do CloudStack**, e o backend usa as chaves dessa conta, para o CloudStack aplicar as permissões — hoje o backend usa uma única credencial de API pra todo mundo (ver limitação conhecida em `backend/README.md`)
- [x] Auditoria das ações — módulo `audit`, trilha append-only em `audit_logs`
- [x] Confirmação em ações destrutivas — `DestroyVirtualMachineRequest` exige `confirm: true`
- [x] Limite de taxa — `throttle:cloudstack-write` nas rotas que mutam

Stack do app: Flutter para um app de produção; NativePHP se a ideia for exercitar o SDK de ponta a ponta em PHP.

## Fase 4: MCP

Já existem MCPs de comunidade para o CloudStack (um deles com 477+ tools, outro com 45+). Não encontrei um oficial do projeto Apache. Plano:

1. Testar o mais enxuto contra o simulator
2. Avaliar o custo de contexto de expor centenas de tools
3. Se valer, construir um próprio em PHP reaproveitando o SDK, com chaves de escopo mínimo (somente leitura no começo)

### IA local no app (ex.: Gemma on-device) + MCP

A ideia é o app ter uma IA local pra conversar em linguagem natural e operar a
nuvem (e, no limite, até fazer deploy a partir de um repositório do GitHub).
O ponto importante: o MCP **não roda no celular**. O modelo local é só a
camada de linguagem; quem executa qualquer coisa continua sendo o backend
já previsto na Fase 3 (com conta mapeada, chaves escopadas, auditoria e
confirmação em ações destrutivas).

```
App (Gemma local, chat/voz)
   -> interpreta a intencao, decide quais tools chamar
   -> acao destrutiva/multi-etapa: monta um plano e pede confirmacao
        | (qualquer acao real exige rede)
Backend (dono do MCP server, PHP, reaproveita o SDK)
   -> autentica o usuario, mapeia pra account do CloudStack
   -> rate limit + auditoria (ja previsto na Fase 3)
   -> expoe so um subconjunto curado de tools, nao os ~865 comandos
        |
SDK PHP -> API do CloudStack / API do GitHub
```

Pontos que isso muda em relação ao plano original do MCP:

- **"Local" tem limite de utilidade.** Toda ação real depende de rede de
  qualquer jeito — o ganho de rodar o modelo local é latência/privacidade da
  conversa e funcionar offline só pra perguntas que não dependem de estado
  (ex.: "o que é um pod?"), não autonomia de infra offline.
- **Curadoria de tools é ainda mais crítica aqui.** Um modelo pequeno
  on-device tem tool-calling mais frágil que os de nuvem. Mesmo padrão já
  usado no SDK (ver `cloudstack-client-php`): poucos comandos bem modelados
  por domínio, não os ~865 de uma vez.
- **Gate de confirmação pra ações irreversíveis.** Mesma regra da seção de
  segurança da Fase 3: o modelo nunca executa `destroyVirtualMachine` ou um
  deploy sozinho, só monta a intenção; o app confirma explicitamente antes
  de mandar pro backend.
- **Deploy via GitHub é um domínio à parte, não "mais uma tool do
  CloudStack".** Rodar código de um repo é execução de código arbitrário,
  risco bem maior que provisionar VM. Trataria como uma extensão nova
  (possível Fase 5), com namespace de tools próprio (`deploy.*` separado de
  `cloudstack.*`), GitHub App com permissão restrita a repositório
  específico (nunca org inteira), e o caminho técnico provavelmente passa
  pelo "agente próprio" já previsto na Fase 3b (o agente na VM recebe o
  comando de deploy, o MCP não mexe na VM por fora).
- **Modelo híbrido pra raciocínio pesado.** Pedidos multi-etapa (ex.: "faz
  deploy dessa branch e escala se CPU passar de 80%") tendem a quebrar o
  plano de um modelo pequeno local. Faz sentido o backend escalar pra um
  modelo maior de nuvem quando detectar que o pedido é multi-step, mantendo
  o modelo local só pra intents simples e diretas.

## Decisões em aberto

- Qual tag do simulator fixar
- Flutter ou NativePHP no app
- Canal inicial para o plano interno da VM: SSH proxiado ou agente próprio
- Se/quando extrair o SDK e o backend pro repositório próprio e público (hoje os dois vivem no monorepo)
- Qual modelo local usar no app (ex.: Gemma on-device) e onde fica o corte entre ele e um modelo maior de nuvem
- Escopo exato das tools do MCP expostas pro app (quais comandos, por domínio)
- Se/quando entrar deploy via GitHub: escopo do GitHub App e se vira mesmo uma Fase 5 separada
