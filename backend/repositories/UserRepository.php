<?php

declare(strict_types=1);

namespace app\repositories;

use app\models\User;

final class UserRepository
{
    public function findById(int $id): ?User
    {
        return User::findOne($id);
    }

    public function findByEmail(string $email): ?User
    {
        return User::findByEmail($email);
    }

    public function findAll(): array
    {
        return User::find()
            ->where(['status' => User::STATUS_ACTIVE])
            ->orderBy(['name' => SORT_ASC])
            ->all();
    }

    public function save(User $user): void
    {
        if (!$user->save()) {
            throw new \yii\base\InvalidArgumentException(
                json_encode($user->getFirstErrors(), JSON_THROW_ON_ERROR)
            );
        }
    }
}
