<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data;

use SoerBV\Shipsgo\Http\Credits;

/**
 * @template T
 */
final class PaginatedList implements \Countable, \IteratorAggregate
{
    /**
     * @param list<T> $data
     */
    public function __construct(
        public readonly array $data,
        public readonly ListMeta $meta,
        public readonly Credits $credits,
    ) {}

    public function count(): int
    {
        return count($this->data);
    }

    /**
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->data);
    }
}
