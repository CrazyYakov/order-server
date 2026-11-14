<?php

namespace Marketplace\Auth\Core\Application\Exceptions;

use Exception;
use Marketplace\Auth\Core\Domain\Values\Objects\Email;

class FailAuthorizationException extends Exception
{
    public function __construct(Email $email)
    {
        return parent::__construct("Fail authorization exception. [$email]");
    }
}
