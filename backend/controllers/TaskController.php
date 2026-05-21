<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\forms\TaskForm;
use app\repositories\TaskRepository;
use app\services\TaskService;
use yii\web\BadRequestHttpException;

final class TaskController extends BaseController
{
    public function __construct(
        $id,
        $module,
        private readonly TaskService $taskService,
        private readonly TaskRepository $taskRepository,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionIndex(): array
    {
        $this->requireAuth();
        $request = \Yii::$app->request;

        $filters = array_filter([
            'status'      => $request->get('status'),
            'priority'    => $request->get('priority'),
            'assignee_id' => $request->get('assignee_id'),
            'search'      => $request->get('search'),
        ]);

        $page     = max(0, (int) $request->get('page', 0));
        $pageSize = min(100, max(1, (int) $request->get('per_page', 20)));

        $provider = $this->taskService->getList($filters, $page, $pageSize);

        return $this->paginated(
            $provider->getModels(),
            [
                'total'       => $provider->getTotalCount(),
                'page'        => $page,
                'per_page'    => $pageSize,
                'total_pages' => (int) ceil($provider->getTotalCount() / $pageSize),
            ],
        );
    }

    public function actionView(int $id): array
    {
        $this->requireAuth();
        $task = $this->taskRepository->findByIdOrFail($id);

        return $this->success($task->toArray([], ['creator', 'assignee']));
    }

    public function actionCreate(): array
    {
        $user = $this->requireAuth();

        $form = new TaskForm();
        $form->load(\Yii::$app->request->bodyParams, '');

        if (!$form->validate()) {
            throw new BadRequestHttpException(json_encode($form->getFirstErrors()));
        }

        $task = $this->taskService->create($form, $user->getId());

        return $this->success($task->toArray(), 201);
    }

    public function actionUpdate(int $id): array
    {
        $user = $this->requireAuth();

        $form = new TaskForm();
        $form->load(\Yii::$app->request->bodyParams, '');

        if (!$form->validate()) {
            throw new BadRequestHttpException(json_encode($form->getFirstErrors()));
        }

        $task = $this->taskService->update($id, $form, $user->getId());

        return $this->success($task->toArray());
    }

    public function actionStatus(int $id): array
    {
        $user   = $this->requireAuth();
        $status = \Yii::$app->request->bodyParams['status'] ?? '';

        if (empty($status)) {
            throw new BadRequestHttpException('status is required.');
        }

        $task = $this->taskService->changeStatus($id, $status, $user->getId());

        return $this->success($task->toArray());
    }

    public function actionDelete(int $id): array
    {
        $user = $this->requireAuth();
        $this->taskService->delete($id, $user->getId());

        \Yii::$app->response->statusCode = 204;
        return [];
    }
}
