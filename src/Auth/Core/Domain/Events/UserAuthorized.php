<?php

namespace Marketplace\Auth\Core\Domain\Events;

use Marketplace\Shared\Core\Domain\Contracts\DomainEventContract;

class UserAuthorized implements DomainEventContract
{
    public function __construct(
        public readonly int $userId,
    ) {
    }
}
