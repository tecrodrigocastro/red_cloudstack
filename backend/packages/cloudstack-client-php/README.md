# cloudstack-client-php

Cliente PHP para a API do [Apache CloudStack](https://cloudstack.apache.org/),
gerado a partir do `listApis` em vez de escrito método por método.

> **Projeto independente — não afiliado nem endossado pela Apache Software
> Foundation.** "Apache CloudStack" é marca da ASF.

Boa parte das classes de request/response é gerada automaticamente por
[`generator/generate.py`](generator/generate.py); veja o cabeçalho de cada
arquivo gerado. O que é escrito à mão fica em `src/Client.php`,
`src/Signature.php`, `src/AsyncJob.php`, `src/MapParameter.php` e
`src/Exception/ApiException.php`.

## Status

v1: subconjunto pequeno de comandos (listagem + ciclo de vida de VM + jobs
assíncronos + storage/observabilidade: volumes, snapshots, métricas, alerts,
events, networks, disk offerings), o suficiente pra testar contra o
[CloudStack Simulator](https://github.com/apache/cloudstack) local. Veja
`generator/commands.txt` pra lista completa. Cobertura de todos os ~865
comandos do `listApis` é trabalho futuro.

## Instalação

```bash
composer require tecrodrigocastro/cloudstack-client-php
```

## Uso

```php
use Cloudstack\Client\Client;
use Cloudstack\Client\Request\ListZonesRequest;
use Cloudstack\Client\Request\DeployVirtualMachineRequest;
use Cloudstack\Client\Response\ListZonesResponse;

$client = new Client(
    apiUrl: 'http://localhost:8080/client/api',
    apiKey: getenv('CLOUDSTACK_API_KEY'),
    secretKey: getenv('CLOUDSTACK_SECRET_KEY'),
);

// Comando sincrono: Client::send() devolve o array decodificado da resposta;
// a classe Response correspondente sabe tipar esse array.
$body = $client->send(new ListZonesRequest());
foreach (ListZonesResponse::fromResponseBody($body) as $zone) {
    echo $zone->getName(), "\n";
}

// Comando assincrono: Client::send() devolve um AsyncJob; Client::wait()
// faz o polling ate o job terminar (ou lanca ApiException se falhar).
$request = (new DeployVirtualMachineRequest(zoneid: $zoneId, serviceofferingid: $offeringId))
    ->withTemplateid($templateId)
    ->withName('minha-vm');

$job = $client->send($request);
$result = $client->wait($job);
```

## Autenticação

HMAC-SHA1 com API key/secret, igual à API nativa do CloudStack — sem sessão,
sem cookies. O algoritmo está em `src/Signature.php` e é o mesmo usado pelo
`scripts/cs_call.py` do repo de desenvolvimento
([`red_cloudstack`](https://github.com/tecrodrigocastro/red_cloudstack)),
documentado lá em `docs/02-api-e-autenticacao.md`.

## Gerador

```bash
python3 generator/generate.py
```

Lê `generator/fixtures/listApis.json` (um snapshot do `listApis`), filtra
pelos comandos listados em `generator/commands.txt` e escreve
`src/Request/*.php` e `src/Response/*.php`. Pra adicionar um comando novo:
inclua o nome em `commands.txt` (atualizando o fixture se for um comando
mais recente que o snapshot atual) e rode o gerador de novo.

## Testes

```bash
composer install
vendor/bin/phpunit tests/SignatureTest.php           # nao precisa do simulator
vendor/bin/phpunit tests/Integration                  # precisa do simulator no ar
```

Os testes de integração leem `CLOUDSTACK_API_URL`, `CLOUDSTACK_API_KEY` e
`CLOUDSTACK_SECRET_KEY` do ambiente (as mesmas geradas por `make bootstrap`
no repo `red_cloudstack`) e são pulados automaticamente se não estiverem
definidas.
