<?php

declare(strict_types=1);

namespace app\commands;

use app\components\RabbitMQ\{Connection, Consumer};
use yii\console\Controller;

final class WorkerController extends Controller
{
    public function actionRun(): void
    {
        $connection = Connection::fromParams();
        $consumer = new Consumer($connection);

        pcntl_signal(SIGTERM, function () use ($connection): void {
            $connection->close();
            exit(0);
        });

        echo "Worker started. Listening to queues...\n";

        $consumer->consume('notifications', $this->handleNotification(...));
    }

    private function handleNotification(array $payload): void
    {
        $type = $payload['type'] ?? 'unknown';

        match ($type) {
            'task_assigned' => $this->processTaskAssigned($payload),
            'status_changed' => $this->processStatusChanged($payload),
            default => \Yii::warning("Unknown notification type: {$type}", 'worker'),
        };
    }

    private function processTaskAssigned(array $payload): void
    {
        \Yii::info(
            "Task #{$payload['task_id']} assigned to user #{$payload['assignee_id']}: {$payload['task_title']}",
            'worker',
        );
    }

    private function processStatusChanged(array $payload): void
    {
        \Yii::info(
            "Task #{$payload['task_id']} status changed to {$payload['new_status']} by user #{$payload['changed_by']}",
            'worker',
        );
    }
}
