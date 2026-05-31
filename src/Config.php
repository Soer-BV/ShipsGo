<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo;

final class Config
{
    public readonly string $token;
    public readonly string $baseUri;
    public readonly int $timeoutSeconds;

    public function __construct(
        string $token,
        string $baseUri = 'https://api.shipsgo.com/v2',
        int $timeoutSeconds = 30,
    ) {
        $this->token = $token;
        $this->baseUri = rtrim($baseUri, '/');
        $this->timeoutSeconds = $timeoutSeconds;
    }
}
