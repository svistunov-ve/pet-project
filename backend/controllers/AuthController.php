<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\forms\{LoginForm, RegisterForm};
use app\services\AuthService;
use yii\web\BadRequestHttpException;

final class AuthController extends BaseController
{
    public function __construct(
        $id,
        $module,
        private readonly AuthService $authService,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionRegister(): array
    {
        $form = new RegisterForm();
        $form->load(\Yii::$app->request->bodyParams, '');

        if (!$form->validate()) {
            throw new BadRequestHttpException(json_encode($form->getFirstErrors()));
        }

        $tokens = $this->authService->register($form);

        return $this->success($tokens, 201);
    }

    public function actionLogin(): array
    {
        $form = new LoginForm();
        $form->load(\Yii::$app->request->bodyParams, '');

        if (!$form->validate()) {
            throw new BadRequestHttpException(json_encode($form->getFirstErrors()));
        }

        $tokens = $this->authService->login($form);

        return $this->success($tokens);
    }

    public function actionRefresh(): array
    {
        $refreshToken = \Yii::$app->request->bodyParams['refresh_token'] ?? '';

        if (empty($refreshToken)) {
            throw new BadRequestHttpException('refresh_token is required.');
        }

        $tokens = $this->authService->refresh($refreshToken);

        return $this->success($tokens);
    }
}
