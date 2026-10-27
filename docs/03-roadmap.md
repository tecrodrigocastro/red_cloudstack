# Roadmap

Ordem pensada para ter algo testável cedo e deixar o que é mais incerto para depois.

## Fase 0: ambiente (feito)

Simulator em Docker, bootstrap e cliente assinado de referência. Veja o [README](../README.md).

## Fase 1: gerador do SDK PHP

Gerar o cliente a partir do `listApis`, em vez de escrever método por método.

- Ler o JSON do `listApis` e gerar, para cada comando, uma classe de request tipada (parâmetros obrigatórios e opcionais) e um DTO de resposta
- Assinatura HMAC-SHA1 num middleware (ver [02-api-e-autenticacao.md](02-api-e-autenticacao.md))
- Tratamento de jobs assíncronos como cidadão de primeira classe
- Testes contra o simulator na CI

Referências que existem hoje e valem a leitura (nenhuma é Laravel-first e algumas estão abandonadas): `myena/cloudstack-client-generator` (gera a partir da API, v4.8+), `pcextreme/cloudstack` e `1stel/cloudstack-php-client` (abandonado).

## Fase 2: pacote Laravel

- Service provider, config publicável e facade
- Client sobre o `Http` do Laravel (ou Saloon), com retry e timeout
- Jobs e eventos para operações assíncronas
- Fake para testes (`CloudStack::fake()`)
- Publicação no Packagist

## Fase 3: backend + app mobile

O app **não** guarda API key e secret do CloudStack. Um backend Laravel usa o SDK e expõe uma API própria, com autenticação própria.

Escopo inicial do app, focado no dia a dia:

1. Listar VMs, iniciar, parar e reiniciar
2. Deploy a partir de template
3. Snapshots
4. Alertas e uso de recursos
5. Console (depois)

Criar zone, pod, cluster e storage fica fora do app. É um setup raro e cheio de detalhe de rede, melhor feito na UI web.

Stack do app: Flutter para um app de produção; NativePHP se a ideia for exercitar o SDK de ponta a ponta em PHP.

## Fase 4: MCP

Já existem MCPs de comunidade para o CloudStack (um deles com 477+ tools, outro com 45+). Não encontrei um oficial do projeto Apache. Plano:

1. Testar o mais enxuto contra o simulator
2. Avaliar o custo de contexto de expor centenas de tools
3. Se valer, construir um próprio em PHP reaproveitando o SDK, com chaves de escopo mínimo (somente leitura no começo)

## Decisões em aberto

- Qual tag do simulator fixar
- Gerador próprio ou adaptar o `myena/cloudstack-client-generator`
- Flutter ou NativePHP no app
