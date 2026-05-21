<?php

declare(strict_types=1);

namespace app\services;

use app\models\User;
use app\models\forms\{LoginForm, RegisterForm};
use app\repositories\UserRepository;

final class AuthService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly JwtService $jwtService,
    ) {}

    public function register(RegisterForm $form): array
    {
        if ($this->userRepository->findByEmail($form->email) !== null) {
            throw new \yii\web\UnprocessableEntityHttpException('Email already registered.');
        }

        $user = new User();
        $user->email = $form->email;
        $user->name = $form->name;
        $user->status = User::STATUS_ACTIVE;
        $user->created_at = date('Y-m-d H:i:s');
        $user->setPassword($form->password);

        $this->userRepository->save($user);

        return $this->issueTokens($user->getId());
    }

    public function login(LoginForm $form): array
    {
        $user = $this->userRepository->findByEmail($form->email);

        if ($user === null || !$user->validatePassword($form->password)) {
            throw new \yii\web\UnauthorizedHttpException('Invalid credentials.');
        }

        return $this->issueTokens($user->getId());
    }

    public function refresh(string $refreshToken): array
    {
        try {
            $payload = $this->jwtService->decode($refreshToken);
        } catch (\Throwable) {
            throw new \yii\web\UnauthorizedHttpException('Invalid refresh token.');
        }

        if (($payload->type ?? '') !== 'refresh') {
            throw new \yii\web\UnauthorizedHttpException('Invalid token type.');
        }

        return $this->issueTokens((int) $payload->sub);
    }

    private function issueTokens(int $userId): array
    {
        return [
            'access_token' => $this->jwtService->generateAccessToken($userId),
            'refresh_token' => $this->jwtService->generateRefreshToken($userId),
            'expires_in' => \Yii::$app->params['jwt']['accessTtl'],
        ];
    }
}
