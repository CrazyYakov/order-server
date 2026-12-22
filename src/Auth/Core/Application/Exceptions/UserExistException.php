<?php

declare(strict_types=1);

namespace Marketplace\Auth\Core\Application\Exceptions;

use Marketplace\Auth\Core\Domain\Values\Objects\Email;

class UserExistException extends \Exception
{
    public function __construct(Email $email)
    {
        parent::__construct("User exist exception. [$email]");
    }
}
