<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data;

final class ListMeta
{
    public function __construct(
        public readonly bool $more,
        public readonly ?int $total,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            more: (bool) ($data['more'] ?? false),
            total: isset($data['total']) ? (int) $data['total'] : null,
        );
    }
}
