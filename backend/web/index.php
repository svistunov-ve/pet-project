<?php

declare(strict_types=1);

defined('YII_DEBUG') or define('YII_DEBUG', (bool) ($_ENV['APP_DEBUG'] ?? false));
defined('YII_ENV') or define('YII_ENV', $_ENV['APP_ENV'] ?? 'prod');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

$config = require __DIR__ . '/../config/main.php';

(new yii\web\Application($config))->run();
