<?php

declare(strict_types=1);

namespace app\components;

use yii\web\ErrorHandler;
use yii\web\HttpException;

final class ErrorHandler extends ErrorHandler
{
    public function renderException($exception): void
    {
        $response = \Yii::$app->response;
        $response->format = \yii\web\Response::FORMAT_JSON;

        if ($exception instanceof HttpException) {
            $response->statusCode = $exception->statusCode;
            $response->data = [
                'success' => false,
                'error' => [
                    'code' => $exception->statusCode,
                    'message' => $exception->getMessage(),
                ],
            ];
        } else {
            $response->statusCode = 500;
            $response->data = [
                'success' => false,
                'error' => [
                    'code' => 500,
                    'message' => YII_DEBUG ? $exception->getMessage() : 'Internal server error.',
                ],
            ];
            \Yii::error($exception->getMessage() . "\n" . $exception->getTraceAsString());
        }

        $response->send();
    }
}
