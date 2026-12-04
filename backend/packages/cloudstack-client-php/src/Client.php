<?php

declare(strict_types=1);

namespace Cloudstack\Client;

use Cloudstack\Client\Exception\ApiException;
use Cloudstack\Client\Request\QueryAsyncJobResultRequest;
use Cloudstack\Client\Request\RequestInterface;

/**
 * Cliente HTTP assinado pra API do CloudStack.
 *
 * send() devolve o corpo decodificado (array associativo) pra comandos
 * sincronos, ou um AsyncJob pros assincronos. As classes geradas em
 * src/Response/ sabem transformar esse array em objetos tipados
 * (Response::fromArray() / Response::fromResponseBody()).
 */
final class Client
{
    public function __construct(
        private readonly string $apiUrl,
        private readonly string $apiKey,
        private readonly string $secretKey,
        private readonly int $timeoutSeconds = 60,
    ) {}

    /** @return array<string, mixed>|AsyncJob */
    public function send(RequestInterface $request): array|AsyncJob
    {
        $body = $this->call($request->getCommand(), $request->toArray());

        if ($request->isAsync()) {
            return new AsyncJob((string) ($body['jobid'] ?? ''));
        }

        return $body;
    }

    /**
     * Faz polling de queryAsyncJobResult ate o job terminar.
     *
     * @return array<string, mixed> O "jobresult" quando jobstatus == 1 (sucesso).
     *
     * @throws ApiException Quando jobstatus == 2 (falha) ou o timeout estoura.
     */
    public function wait(AsyncJob $job, int $timeoutSeconds = 300, int $pollIntervalSeconds = 2): array
    {
        $deadline = microtime(true) + $timeoutSeconds;
        $request = new QueryAsyncJobResultRequest();
        $request = $request->withJobId($job->jobId);

        while (true) {
            $body = $this->call($request->getCommand(), $request->toArray());
            $status = (int) ($body['jobstatus'] ?? 0);

            if ($status === 1) {
                return (array) ($body['jobresult'] ?? []);
            }
            if ($status === 2) {
                $result = (array) ($body['jobresult'] ?? []);
                throw new ApiException(
                    (int) ($result['errorcode'] ?? 0),
                    (string) ($result['errortext'] ?? 'Job assincrono falhou'),
                );
            }
            if (microtime(true) >= $deadline) {
                throw new ApiException(0, "Timeout esperando o job {$job->jobId}");
            }
            usleep($pollIntervalSeconds * 1_000_000);
        }
    }

    /** @param array<string, scalar> $extra */
    private function call(string $command, array $extra): array
    {
        $params = ['command' => $command, 'response' => 'json', 'apikey' => $this->apiKey, ...$extra];
        $signature = Signature::sign($params, $this->secretKey);
        $body = http_build_query(['signature' => $signature, ...$params]);

        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeoutSeconds,
        ]);
        $raw = curl_exec($ch);
        if ($raw === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new ApiException(0, "Falha HTTP: {$error}");
        }
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            throw new ApiException($httpCode, "Resposta invalida da API: {$raw}");
        }

        $wrapperKey = mb_strtolower($command).'response';
        $payload = $decoded[$wrapperKey] ?? $decoded;

        if ($httpCode >= 400 || isset($payload['errorcode'])) {
            throw new ApiException(
                (int) ($payload['errorcode'] ?? $httpCode),
                (string) ($payload['errortext'] ?? "HTTP {$httpCode}"),
            );
        }

        return (array) $payload;
    }
}
