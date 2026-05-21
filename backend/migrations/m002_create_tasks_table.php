<?php

declare(strict_types=1);

use yii\db\Migration;

final class m002_create_tasks_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%tasks}}', [
            'id' => $this->primaryKey()->unsigned(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text()->null(),
            'status' => "ENUM('todo','in_progress','review','done') NOT NULL DEFAULT 'todo'",
            'priority' => "ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium'",
            'creator_id' => $this->integer()->unsigned()->notNull(),
            'assignee_id' => $this->integer()->unsigned()->null(),
            'due_date' => $this->date()->null(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ]);

        $this->createIndex('idx_tasks_status', '{{%tasks}}', 'status');
        $this->createIndex('idx_tasks_priority', '{{%tasks}}', 'priority');
        $this->createIndex('idx_tasks_creator', '{{%tasks}}', 'creator_id');
        $this->createIndex('idx_tasks_assignee', '{{%tasks}}', 'assignee_id');
        $this->createIndex('idx_tasks_created_at', '{{%tasks}}', 'created_at');

        $this->addForeignKey(
            'fk_tasks_creator',
            '{{%tasks}}', 'creator_id',
            '{{%users}}', 'id',
            'RESTRICT', 'CASCADE',
        );

        $this->addForeignKey(
            'fk_tasks_assignee',
            '{{%tasks}}', 'assignee_id',
            '{{%users}}', 'id',
            'SET NULL', 'CASCADE',
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_tasks_creator', '{{%tasks}}');
        $this->dropForeignKey('fk_tasks_assignee', '{{%tasks}}');
        $this->dropTable('{{%tasks}}');
    }
}
