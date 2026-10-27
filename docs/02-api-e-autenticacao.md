# API e autenticação

A API do CloudStack é uma única URL (`/client/api`) que recebe um parâmetro `command` e devolve JSON ou XML. Não há rotas REST por recurso, e isso influencia o desenho do SDK.

## Chamada básica

```
POST http://localhost:8080/client/api
command=listZones&response=json&apikey=<API_KEY>&signature=<ASSINATURA>
```

Sempre mande `response=json`.

## Assinatura (HMAC-SHA1)

Cada chamada com API key é assinada com a secret key. O algoritmo:

1. Monte os parâmetros, incluindo `command`, `response` e `apikey` (sem `signature`).
2. Ordene pelo nome do parâmetro, em minúsculas.
3. Monte a query `nome=valor` com os valores url-encoded (espaço vira `%20`, não `+`).
4. Converta a query inteira para minúsculas.
5. Calcule HMAC-SHA1 dessa string com a secret key e codifique em base64.
6. Envie o resultado, url-encoded, no parâmetro `signature`.

Implementação de referência: [`scripts/cs_call.py`](../scripts/cs_call.py). O SDK PHP deve replicar exatamente essa lógica, e o teste de unidade do cálculo da assinatura é o primeiro que vale a pena escrever.

Erros comuns:

- Esquecer de converter a query para minúsculas antes do HMAC
- Usar `+` para espaço em vez de `%20`
- Incluir `signature` no cálculo
- Ordenar com diferenciação de maiúsculas

## Autenticação por sessão (login)

A UI usa `command=login`, que devolve `sessionkey` e um cookie `JSESSIONID`. Chamadas autenticadas por sessão precisam mandar o `sessionkey` como parâmetro. O `scripts/bootstrap.sh` usa esse fluxo só para gerar as chaves de API; o SDK e o backend devem usar apenas API key e secret.

## Gerando chaves de API

Pela API (com sessão): `registerUserKeys` com o `id` do usuário. Se o usuário já tem chaves, `getUserKeys` devolve as existentes. Pela UI: usuário → *Generate Keys*.

## Jobs assíncronos

Quase toda operação que muda estado (deploy de VM, start/stop, snapshot) é assíncrona. A resposta traz um `jobid`, e o resultado vem de `queryAsyncJobResult`:

```
deployVirtualMachine -> { "jobid": "..." }
queryAsyncJobResult(jobid) -> { "jobstatus": 0 | 1 | 2, "jobresult": {...} }
```

`jobstatus`: `0` em andamento, `1` sucesso, `2` falha.

No SDK Laravel isso deve virar um objeto de job (ou uma Job de fila) com polling configurável e eventos (`CloudStackJobFinished`, `CloudStackJobFailed`). Para o app mobile, o backend avisa por push quando o job termina.

## `listApis`: a fonte da verdade

`listApis` devolve todos os comandos disponíveis para o usuário, com descrição, parâmetros (nome, tipo, obrigatório) e o formato da resposta. O que o usuário pode ver depende do papel dele (admin vê mais comandos).

Essa é a base para gerar o SDK:

```bash
python3 scripts/cs_call.py listApis > docs/listApis.json   # opcional, para inspecionar
```

Com isso o SDK acompanha cada release do CloudStack sem escrever método na mão.

## Paginação

Comandos `list*` aceitam `page` e `pagesize`. Use `listall=true` para listar recursos de todas as contas (como admin).
