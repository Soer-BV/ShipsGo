<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Exceptions;

final class RateLimitException extends ApiException
{
    public function retryAfterSeconds(): ?int
    {
        foreach ($this->headers as $name => $values) {
            if (strcasecmp($name, 'Retry-After') === 0 && isset($values[0])) {
                $v = trim($values[0]);
                if ($v !== '' && ctype_digit($v)) {
                    return (int) $v;
                }
            }
        }
        return null;
    }
}
