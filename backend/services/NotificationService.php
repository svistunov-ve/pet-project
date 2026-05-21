<?php

declare(strict_types=1);

namespace app\services;

use app\models\Task;
use app\components\RabbitMQ\Producer;

final class NotificationService
{
    public function __construct(
        private readonly Producer $producer,
    ) {}

    public function notifyTaskAssigned(Task $task): void
    {
        $this->producer->publish(
            queue: 'notifications',
            payload: [
                'type' => 'task_assigned',
                'task_id' => $task->id,
                'assignee_id' => $task->assignee_id,
                'task_title' => $task->title,
                'timestamp' => time(),
            ],
        );
    }

    public function notifyTaskStatusChanged(Task $task, int $changedBy): void
    {
        $this->producer->publish(
            queue: 'task_events',
            payload: [
                'type' => 'status_changed',
                'task_id' => $task->id,
                'new_status' => $task->status,
                'changed_by' => $changedBy,
                'timestamp' => time(),
            ],
        );
    }
}
