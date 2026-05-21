<?php

declare(strict_types=1);

namespace app\repositories;

use app\models\Task;
use yii\db\ActiveQuery;

final class TaskRepository
{
    public function findById(int $id): ?Task
    {
        return Task::findOne($id);
    }

    public function findByIdOrFail(int $id): Task
    {
        $task = $this->findById($id);
        if ($task === null) {
            throw new \yii\web\NotFoundHttpException("Task #{$id} not found.");
        }
        return $task;
    }

    public function query(array $filters = []): ActiveQuery
    {
        $query = Task::find();

        if (!empty($filters['status'])) {
            $query->andWhere(['status' => $filters['status']]);
        }

        if (!empty($filters['priority'])) {
            $query->andWhere(['priority' => $filters['priority']]);
        }

        if (!empty($filters['assignee_id'])) {
            $query->andWhere(['assignee_id' => (int) $filters['assignee_id']]);
        }

        if (!empty($filters['creator_id'])) {
            $query->andWhere(['creator_id' => (int) $filters['creator_id']]);
        }

        if (!empty($filters['search'])) {
            $query->andWhere(['like', 'title', $filters['search']]);
        }

        return $query;
    }

    public function save(Task $task): void
    {
        if (!$task->save()) {
            throw new \yii\base\InvalidArgumentException(
                json_encode($task->getFirstErrors(), JSON_THROW_ON_ERROR)
            );
        }
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}
