<?php

declare(strict_types=1);

namespace app\models\forms;

use yii\base\Model;

final class RegisterForm extends Model
{
    public string $email = '';
    public string $password = '';
    public string $name = '';

    public function rules(): array
    {
        return [
            [['email', 'password', 'name'], 'required'],
            ['email', 'email'],
            ['password', 'string', 'min' => 8],
            ['name', 'string', 'max' => 100, 'min' => 2],
        ];
    }
}
