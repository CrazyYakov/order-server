<?php

namespace Marketplace\Auth\Core\Application\Actions;

use Marketplace\Auth\Core\Application\Exceptions\FailAuthorizationException;
use Marketplace\Auth\Core\Domain\Entities\User;
use Marketplace\Auth\Core\Domain\Events\UserAuthorized;
use Marketplace\Auth\Core\Domain\Values\Objects\Email;
use Marketplace\Auth\Core\Ports\UserRepositoryContract;
use Marketplace\Shared\Core\Ports\DomainEventDispatcherContract;
use Marketplace\Shared\Core\Ports\TransactionContract;
use Throwable;

final class AuthorizationAction
{
    public function __construct(
        private UserRepositoryContract $userRepository,
        private readonly TransactionContract $transaction,
        private readonly DomainEventDispatcherContract $eventDispatcher,
    ) {
    }

    public function execute(string $email, string $password): User
    {
        try {
            $this->transaction->begin();

            $email = new Email($email);

            $user = $this->userRepository->getByEmail($email);

            if ($user === null || !$user->checkPassword($password)) {
                throw new FailAuthorizationException($email);
            }

            $this->eventDispatcher->dispatch(new UserAuthorized($user->id));

            $this->transaction->commit();

            return $user;
        } catch (Throwable $throwable) {
            $this->transaction->rollback();

            throw $throwable;
        }
    }
}
