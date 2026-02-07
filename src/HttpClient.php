<?php

declare(strict_types=1);

namespace Authensure;

use Authensure\Exceptions\AuthensureException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Message\ResponseInterface;

class HttpClient
{
    private GuzzleClient $client;
    private Configuration $config;

    public function __construct(Configuration $config)
    {
        $this->config = $config;
        $this->client = $this->createClient();
    }

    private function createClient(): GuzzleClient
    {
        $stack = HandlerStack::create();

        if ($this->config->getRetryAttempts() > 0) {
            $stack->push(Middleware::retry($this->retryDecider(), $this->retryDelay()));
        }

        return new GuzzleClient([
            'base_uri' => $this->config->getBaseUrl(),
            'timeout' => $this->config->getTimeout(),
            'handler' => $stack,
            'http_errors' => false,
        ]);
    }

    private function retryDecider(): callable
    {
        $maxRetries = $this->config->getRetryAttempts();

        return function (
            int $retries,
            Request $request,
            ?ResponseInterface $response = null,
            ?\Throwable $exception = null
        ) use ($maxRetries): bool {
            if ($retries >= $maxRetries) {
                return false;
            }

            if ($response !== null) {
                $statusCode = $response->getStatusCode();
                return in_array($statusCode, [429, 500, 502, 503, 504], true);
            }

            return $exception instanceof GuzzleException;
        };
    }

    private function retryDelay(): callable
    {
        return function (int $retries): int {
            return (int) (1000 * pow(2, $retries));
        };
    }

    private function getHeaders(): array
    {
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => 'authensure-php/' . Authensure::VERSION,
        ];

        if ($this->config->getApiKey() !== null) {
            $headers['X-API-Key'] = $this->config->getApiKey();
        }

        if ($this->config->getAccessToken() !== null) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        return $headers;
    }

    public function get(string $path, array $query = []): array
    {
        return $this->request('GET', $path, ['query' => $query]);
    }

    public function post(string $path, array $data = []): array
    {
        return $this->request('POST', $path, ['json' => $data]);
    }

    public function patch(string $path, array $data = []): array
    {
        return $this->request('PATCH', $path, ['json' => $data]);
    }

    public function put(string $path, array $data = []): array
    {
        return $this->request('PUT', $path, ['json' => $data]);
    }

    public function delete(string $path): array
    {
        return $this->request('DELETE', $path);
    }

    public function upload(string $path, string $fileContent, string $filename, array $data = []): array
    {
        $multipart = [
            [
                'name' => 'file',
                'contents' => $fileContent,
                'filename' => $filename,
            ],
        ];

        foreach ($data as $key => $value) {
            $multipart[] = [
                'name' => $key,
                'contents' => is_array($value) ? json_encode($value) : (string) $value,
            ];
        }

        $headers = $this->getHeaders();
        unset($headers['Content-Type']);

        try {
            $response = $this->client->request('POST', $path, [
                'headers' => $headers,
                'multipart' => $multipart,
            ]);

            return $this->handleResponse($response);
        } catch (RequestException $e) {
            throw $this->handleException($e);
        }
    }

    public function downloadRaw(string $path): string
    {
        try {
            $response = $this->client->request('GET', $path, [
                'headers' => $this->getHeaders(),
            ]);

            if ($response->getStatusCode() >= 400) {
                $body = json_decode($response->getBody()->getContents(), true) ?? [];
                throw AuthensureException::fromResponse($body, $response->getStatusCode());
            }

            return $response->getBody()->getContents();
        } catch (RequestException $e) {
            throw $this->handleException($e);
        }
    }

    private function request(string $method, string $path, array $options = []): array
    {
        $options['headers'] = $this->getHeaders();

        try {
            $response = $this->client->request($method, $path, $options);
            return $this->handleResponse($response);
        } catch (RequestException $e) {
            throw $this->handleException($e);
        }
    }

    private function handleResponse(ResponseInterface $response): array
    {
        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        $data = json_decode($body, true) ?? [];

        if ($statusCode >= 400) {
            throw AuthensureException::fromResponse($data, $statusCode);
        }

        return $data;
    }

    private function handleException(RequestException $e): AuthensureException
    {
        $response = $e->getResponse();

        if ($response !== null) {
            $body = json_decode($response->getBody()->getContents(), true) ?? [];
            return AuthensureException::fromResponse($body, $response->getStatusCode());
        }

        return new AuthensureException($e->getMessage());
    }
}
