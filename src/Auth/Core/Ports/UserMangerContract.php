<?php

declare(strict_types=1);

namespace Marketplace\Auth\Core\Ports;

use Marketplace\Auth\Core\Domain\Entities\User;
use Marketplace\Auth\Core\Domain\Values\Objects\Email;

interface UserMangerContract
{
    public function createToken(User $user): string;

    public function createUser(Email $email, string $name, string $password): User;
}
