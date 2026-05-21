<?php

declare(strict_types=1);

namespace app\services;

use app\models\Task;
use app\models\forms\TaskForm;
use app\repositories\TaskRepository;
use yii\data\ActiveDataProvider;

final class TaskService
{
    public function __construct(
        private readonly TaskRepository $taskRepository,
        private readonly NotificationService $notificationService,
    ) {}

    public function getList(array $filters, int $page, int $pageSize): ActiveDataProvider
    {
        $query = $this->taskRepository->query($filters);

        return new ActiveDataProvider([
            'query' => $query->with(['creator', 'assignee'])->orderBy(['created_at' => SORT_DESC]),
            'pagination' => [
                'page' => $page,
                'pageSize' => min($pageSize, \Yii::$app->params['pagination']['maxPageSize']),
            ],
        ]);
    }

    public function create(TaskForm $form, int $creatorId): Task
    {
        $task = new Task();
        $task->title = $form->title;
        $task->description = $form->description;
        $task->status = $form->status;
        $task->priority = $form->priority;
        $task->creator_id = $creatorId;
        $task->assignee_id = $form->assignee_id;
        $task->due_date = $form->due_date;
        $task->created_at = date('Y-m-d H:i:s');
        $task->updated_at = date('Y-m-d H:i:s');

        $this->taskRepository->save($task);

        if ($task->assignee_id !== null && $task->assignee_id !== $creatorId) {
            $this->notificationService->notifyTaskAssigned($task);
        }

        return $task;
    }

    public function update(int $id, TaskForm $form, int $userId): Task
    {
        $task = $this->taskRepository->findByIdOrFail($id);

        $this->assertCanModify($task, $userId);

        $previousAssignee = $task->assignee_id;

        $task->title = $form->title;
        $task->description = $form->description;
        $task->status = $form->status;
        $task->priority = $form->priority;
        $task->assignee_id = $form->assignee_id;
        $task->due_date = $form->due_date;
        $task->updated_at = date('Y-m-d H:i:s');

        $this->taskRepository->save($task);

        if ($task->assignee_id !== null && $task->assignee_id !== $previousAssignee) {
            $this->notificationService->notifyTaskAssigned($task);
        }

        return $task;
    }

    public function changeStatus(int $id, string $status, int $userId): Task
    {
        $task = $this->taskRepository->findByIdOrFail($id);

        if (!in_array($status, Task::statuses(), true)) {
            throw new \yii\web\UnprocessableEntityHttpException("Invalid status: {$status}");
        }

        $task->status = $status;
        $task->updated_at = date('Y-m-d H:i:s');

        $this->taskRepository->save($task);
        $this->notificationService->notifyTaskStatusChanged($task, $userId);

        return $task;
    }

    public function delete(int $id, int $userId): void
    {
        $task = $this->taskRepository->findByIdOrFail($id);
        $this->assertCanModify($task, $userId);
        $this->taskRepository->delete($task);
    }

    private function assertCanModify(Task $task, int $userId): void
    {
        if (!$task->isOwnedBy($userId)) {
            throw new \yii\web\ForbiddenHttpException('Access denied.');
        }
    }
}
