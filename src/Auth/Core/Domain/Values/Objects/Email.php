<?php

namespace Marketplace\Auth\Core\Domain\Values\Objects;

use Stringable;

final class Email implements Stringable
{
    public function __construct(
        private string $email,
    )
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address');
        }
    }

    public function __toString(): string
    {
        return $this->email;
    }
}
