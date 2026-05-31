<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Http;

use SoerBV\Shipsgo\Config;
use SoerBV\Shipsgo\Exceptions\ApiException;
use SoerBV\Shipsgo\Exceptions\TransportException;

/**
 * @internal
 */
final class HttpClient
{
    public ?Credits $lastCredits = null;

    public function __construct(private readonly Config $config) {}

    /**
     * @param array<string, mixed> $query
     */
    public function get(string $path, array $query = []): Response
    {
        return $this->request('GET', $path, $query, null);
    }

    /**
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     */
    public function post(string $path, array $body = [], array $query = []): Response
    {
        return $this->request('POST', $path, $query, $body);
    }

    /**
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     */
    public function patch(string $path, array $body = [], array $query = []): Response
    {
        return $this->request('PATCH', $path, $query, $body);
    }

    /**
     * @param array<string, mixed> $query
     */
    public function delete(string $path, array $query = []): Response
    {
        return $this->request('DELETE', $path, $query, null);
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     */
    private function request(string $method, string $path, array $query, ?array $body): Response
    {
        $url = $this->config->baseUri . '/' . ltrim($path, '/');
        if ($query !== []) {
            $url .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        }

        $headers = [
            'Accept: application/json',
            'X-Shipsgo-User-Token: ' . $this->config->token,
        ];

        $encodedBody = null;
        if ($body !== null) {
            $encodedBody = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($encodedBody === false) {
                throw new TransportException('Failed to encode request body: ' . json_last_error_msg());
            }
            $headers[] = 'Content-Type: application/json';
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => $this->config->timeoutSeconds,
        ]);

        if ($encodedBody !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedBody);
        }

        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            $no = curl_errno($ch);
            curl_close($ch);
            throw new TransportException("cURL error {$no}: {$err}");
        }

        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $rawHeaders = substr((string) $raw, 0, $headerSize);
        $rawBody = substr((string) $raw, $headerSize);

        $parsedHeaders = $this->parseHeaders($rawHeaders);
        $credits = Credits::fromHeaders($parsedHeaders);
        $this->lastCredits = $credits;

        $decoded = null;
        if ($rawBody !== '') {
            $tmp = json_decode($rawBody, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        if ($status < 200 || $status >= 300) {
            throw ApiException::fromStatus($status, $parsedHeaders, $decoded, $rawBody);
        }

        return new Response(
            statusCode: $status,
            body: $decoded ?? [],
            headers: $parsedHeaders,
            credits: $credits,
        );
    }

    /**
     * @return array<string, list<string>>
     */
    private function parseHeaders(string $rawHeaders): array
    {
        $blocks = preg_split("/\r\n\r\n|\n\n|\r\r/", trim($rawHeaders)) ?: [];
        $last = (string) end($blocks);

        $lines = preg_split("/\r\n|\n|\r/", $last) ?: [];
        $headers = [];

        foreach ($lines as $line) {
            if (!str_contains($line, ':')) {
                continue;
            }
            [$name, $value] = array_map('trim', explode(':', $line, 2));
            $headers[$name][] = $value;
        }

        return $headers;
    }
}
