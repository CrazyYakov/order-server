<?php

declare(strict_types=1);

namespace Marketplace\Auth\Infrastructure\Manager;

use Marketplace\Auth\Core\Application\Factories\UserFactory;
use Marketplace\Auth\Core\Domain\Entities\User;
use Marketplace\Auth\Core\Domain\Values\Objects\Email;
use Marketplace\Auth\Core\Ports\UserMangerContract;

class UserManager implements UserMangerContract
{
    public function __construct(
        private UserFactory $userFactory
    ) {}

    public function createToken(User $user): string
    {
        $model = \App\Models\User::query()->findOrFail($user->id);

        return $model->createToken('token')->plainTextToken;
    }

    public function createUser(Email $email, string $name, string $password): User
    {
        $model = new \App\Models\User();
        $model->email = (string) $email;
        $model->password = $password;
        $model->name = $name;
        $model->save();

        return $this->userFactory->create($model->toArray());
    }
}
