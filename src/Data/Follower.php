<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data;

final class Follower
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            email: (string) $data['email'],
        );
    }
}
