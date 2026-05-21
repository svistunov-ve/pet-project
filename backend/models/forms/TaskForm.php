<?php

declare(strict_types=1);

namespace app\models\forms;

use app\models\Task;
use yii\base\Model;

final class TaskForm extends Model
{
    public string $title = '';
    public ?string $description = null;
    public string $status = Task::STATUS_TODO;
    public string $priority = Task::PRIORITY_MEDIUM;
    public ?int $assignee_id = null;
    public ?string $due_date = null;

    public function rules(): array
    {
        return [
            ['title', 'required'],
            ['title', 'string', 'max' => 255, 'min' => 1],
            ['description', 'string'],
            ['status', 'in', 'range' => Task::statuses()],
            ['priority', 'in', 'range' => [
                Task::PRIORITY_LOW,
                Task::PRIORITY_MEDIUM,
                Task::PRIORITY_HIGH,
                Task::PRIORITY_CRITICAL,
            ]],
            ['assignee_id', 'integer'],
            ['due_date', 'date', 'format' => 'php:Y-m-d'],
        ];
    }
}
