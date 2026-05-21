<?php

declare(strict_types=1);

namespace app\services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use yii\base\Component;

final class JwtService extends Component
{
    private string $secret;
    private int $accessTtl;
    private int $refreshTtl;
    private string $algo;

    public function init(): void
    {
        parent::init();
        $params = \Yii::$app->params['jwt'];
        $this->secret = $params['secret'];
        $this->accessTtl = $params['accessTtl'];
        $this->refreshTtl = $params['refreshTtl'];
        $this->algo = $params['algo'];
    }

    public function generateAccessToken(int $userId): string
    {
        return JWT::encode(
            [
                'sub' => $userId,
                'type' => 'access',
                'iat' => time(),
                'exp' => time() + $this->accessTtl,
            ],
            $this->secret,
            $this->algo,
        );
    }

    public function generateRefreshToken(int $userId): string
    {
        return JWT::encode(
            [
                'sub' => $userId,
                'type' => 'refresh',
                'iat' => time(),
                'exp' => time() + $this->refreshTtl,
            ],
            $this->secret,
            $this->algo,
        );
    }

    public function decode(string $token): object
    {
        return JWT::decode($token, new Key($this->secret, $this->algo));
    }

    public function getUserIdFromToken(string $token): int
    {
        $payload = $this->decode($token);
        return (int) $payload->sub;
    }
}
