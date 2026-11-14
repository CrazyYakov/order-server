<?php

namespace Marketplace\Auth\Core\Ports;

use Marketplace\Auth\Core\Domain\Entities\User;
use Marketplace\Auth\Core\Domain\Values\Objects\Email;

interface UserRepositoryContract
{
    public function getByEmail(Email $email): ?User;
}
