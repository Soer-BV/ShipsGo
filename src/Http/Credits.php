<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Http;

final class Credits
{
    public function __construct(
        public readonly ?int $cost,
        public readonly ?int $remaining,
    ) {}

    /**
     * @param array<string, list<string>> $headers
     */
    public static function fromHeaders(array $headers): self
    {
        return new self(
            cost: self::firstInt($headers, 'X-Shipsgo-Credits-Cost'),
            remaining: self::firstInt($headers, 'X-Shipsgo-Credits-Remaining'),
        );
    }

    /**
     * @param array<string, list<string>> $headers
     */
    private static function firstInt(array $headers, string $name): ?int
    {
        foreach ($headers as $k => $vals) {
            if (strcasecmp($k, $name) === 0 && isset($vals[0])) {
                $v = trim((string) $vals[0]);
                return $v === '' ? null : (int) $v;
            }
        }
        return null;
    }
}
