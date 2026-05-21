<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\User;
use app\services\JwtService;
use yii\filters\Cors;
use yii\rest\Controller;
use yii\web\UnauthorizedHttpException;

abstract class BaseController extends Controller
{
    protected ?User $currentUser = null;

    public function behaviors(): array
    {
        return [
            'cors' => [
                'class' => Cors::class,
                'cors' => [
                    'Origin' => ['*'],
                    'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
                    'Access-Control-Request-Headers' => ['*'],
                    'Access-Control-Allow-Credentials' => false,
                    'Access-Control-Max-Age' => 86400,
                ],
            ],
        ];
    }

    protected function requireAuth(): User
    {
        if ($this->currentUser !== null) {
            return $this->currentUser;
        }

        $token = $this->extractBearerToken();

        try {
            /** @var JwtService $jwtService */
            $jwtService = \Yii::$container->get(JwtService::class);
            $userId = $jwtService->getUserIdFromToken($token);
        } catch (\Throwable) {
            throw new UnauthorizedHttpException('Invalid or expired token.');
        }

        $user = User::findIdentity($userId);
        if ($user === null) {
            throw new UnauthorizedHttpException('User not found.');
        }

        $this->currentUser = $user;
        return $user;
    }

    private function extractBearerToken(): string
    {
        $authHeader = \Yii::$app->request->headers->get('Authorization', '');
        if (!str_starts_with($authHeader, 'Bearer ')) {
            throw new UnauthorizedHttpException('Authorization header missing.');
        }
        return substr($authHeader, 7);
    }

    protected function success(mixed $data, int $status = 200): array
    {
        \Yii::$app->response->statusCode = $status;
        return ['success' => true, 'data' => $data];
    }

    protected function paginated(mixed $data, array $meta): array
    {
        return ['success' => true, 'data' => $data, 'meta' => $meta];
    }
}
