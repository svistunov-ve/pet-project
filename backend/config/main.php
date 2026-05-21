<?php

declare(strict_types=1);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

return [
    'id' => 'taskboard-api',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'class' => \yii\web\Request::class,
            'enableCookieValidation' => false,
            'enableCsrfValidation' => false,
            'parsers' => [
                'application/json' => \yii\web\JsonParser::class,
            ],
        ],
        'response' => [
            'class' => \yii\web\Response::class,
            'format' => \yii\web\Response::FORMAT_JSON,
            'on beforeSend' => function (\yii\base\Event $event) {
                $response = $event->sender;
                if ($response->data !== null && isset($response->data['name'], $response->data['message'])) {
                    $response->data = [
                        'success' => false,
                        'error' => [
                            'code' => $response->statusCode,
                            'message' => $response->data['message'],
                        ],
                    ];
                }
            },
        ],
        'db' => $db,
        'cache' => [
            'class' => \yii\redis\Cache::class,
            'redis' => [
                'hostname' => $_ENV['REDIS_HOST'] ?? 'redis',
                'port' => (int) ($_ENV['REDIS_PORT'] ?? 6379),
            ],
            'keyPrefix' => 'taskboard:',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                    'logFile' => '@runtime/logs/app.log',
                    'maxFileSize' => 10240,
                    'maxLogFiles' => 10,
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => true,
            'rules' => [
                'POST api/auth/register' => 'auth/register',
                'POST api/auth/login' => 'auth/login',
                'POST api/auth/refresh' => 'auth/refresh',

                'GET api/tasks' => 'task/index',
                'POST api/tasks' => 'task/create',
                'GET api/tasks/<id:\d+>' => 'task/view',
                'PUT api/tasks/<id:\d+>' => 'task/update',
                'DELETE api/tasks/<id:\d+>' => 'task/delete',
                'PATCH api/tasks/<id:\d+>/status' => 'task/status',

                'GET api/users/me' => 'user/me',
                'PUT api/users/me' => 'user/update',
                'GET api/users' => 'user/index',
            ],
        ],
        'errorHandler' => [
            'class' => \app\components\ErrorHandler::class,
        ],
    ],
    'params' => $params,
];
