<?php

declare(strict_types=1);

namespace app\models\forms;

use yii\base\Model;

final class LoginForm extends Model
{
    public string $email = '';
    public string $password = '';

    public function rules(): array
    {
        return [
            [['email', 'password'], 'required'],
            ['email', 'email'],
        ];
    }
}
