<?php

declare(strict_types=1);

return [
    'jwt' => [
        'secret' => $_ENV['JWT_SECRET'] ?? 'change-me-in-production',
        'accessTtl' => (int) ($_ENV['JWT_ACCESS_TTL'] ?? 3600),
        'refreshTtl' => (int) ($_ENV['JWT_REFRESH_TTL'] ?? 604800),
        'algo' => 'HS256',
    ],
    'rabbitmq' => [
        'host' => $_ENV['RABBITMQ_HOST'] ?? 'rabbitmq',
        'port' => (int) ($_ENV['RABBITMQ_PORT'] ?? 5672),
        'user' => $_ENV['RABBITMQ_USER'] ?? 'app',
        'pass' => $_ENV['RABBITMQ_PASS'] ?? 'secret',
        'vhost' => $_ENV['RABBITMQ_VHOST'] ?? '/',
        'queues' => [
            'notifications' => 'notifications',
            'task_events' => 'task_events',
        ],
    ],
    'pagination' => [
        'defaultPageSize' => 20,
        'maxPageSize' => 100,
    ],
];
