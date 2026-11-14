<?php

namespace Marketplace\Auth\Infrastructure\Repositories;

use App\Models\User as UserModel;
use Marketplace\Auth\Core\Application\Factories\UserFactory;
use Marketplace\Auth\Core\Domain\Entities\User;
use Marketplace\Auth\Core\Domain\Values\Objects\Email;
use Marketplace\Auth\Core\Ports\UserRepositoryContract;

readonly class UserRepository implements UserRepositoryContract
{
    public function __construct(
        private UserFactory $userFactory
    ) {}

    public function getByEmail(Email $email): ?User
    {
        return transform(
            UserModel::query()->firstWhere('email', (string) $email),
            fn(UserModel $user) => $this->userFactory->create($user->toArray())
        );
    }
}
