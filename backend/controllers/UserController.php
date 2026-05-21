<?php

declare(strict_types=1);

namespace app\controllers;

use app\repositories\UserRepository;
use yii\web\BadRequestHttpException;

final class UserController extends BaseController
{
    public function __construct(
        $id,
        $module,
        private readonly UserRepository $userRepository,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionMe(): array
    {
        $user = $this->requireAuth();
        return $this->success($user->toArray());
    }

    public function actionUpdate(): array
    {
        $user = $this->requireAuth();
        $params = \Yii::$app->request->bodyParams;

        if (isset($params['name'])) {
            $user->name = trim($params['name']);
        }

        if (isset($params['password'])) {
            if (strlen($params['password']) < 8) {
                throw new BadRequestHttpException('Password must be at least 8 characters.');
            }
            $user->setPassword($params['password']);
        }

        if (!$user->validate()) {
            throw new BadRequestHttpException(json_encode($user->getFirstErrors()));
        }

        $this->userRepository->save($user);

        return $this->success($user->toArray());
    }

    public function actionIndex(): array
    {
        $this->requireAuth();
        $users = $this->userRepository->findAll();

        return $this->success(array_map(
            fn($u) => $u->toArray(),
            $users,
        ));
    }
}
