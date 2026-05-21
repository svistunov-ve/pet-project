<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveRecord;

final class Task extends ActiveRecord
{
    public const STATUS_TODO = 'todo';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_REVIEW = 'review';
    public const STATUS_DONE = 'done';

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_CRITICAL = 'critical';

    public static function tableName(): string
    {
        return '{{%tasks}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'creator_id'], 'required'],
            ['title', 'string', 'max' => 255],
            ['description', 'string'],
            ['status', 'in', 'range' => [
                self::STATUS_TODO,
                self::STATUS_IN_PROGRESS,
                self::STATUS_REVIEW,
                self::STATUS_DONE,
            ]],
            ['priority', 'in', 'range' => [
                self::PRIORITY_LOW,
                self::PRIORITY_MEDIUM,
                self::PRIORITY_HIGH,
                self::PRIORITY_CRITICAL,
            ]],
            [['creator_id', 'assignee_id'], 'integer'],
            ['due_date', 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function fields(): array
    {
        return ['id', 'title', 'description', 'status', 'priority', 'creator_id', 'assignee_id', 'due_date', 'created_at', 'updated_at'];
    }

    public function extraFields(): array
    {
        return ['creator', 'assignee'];
    }

    public function getCreator(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'creator_id']);
    }

    public function getAssignee(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'assignee_id']);
    }

    public function isOwnedBy(int $userId): bool
    {
        return $this->creator_id === $userId;
    }

    public static function statuses(): array
    {
        return [self::STATUS_TODO, self::STATUS_IN_PROGRESS, self::STATUS_REVIEW, self::STATUS_DONE];
    }
}
