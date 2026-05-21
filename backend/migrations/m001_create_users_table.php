<?php

declare(strict_types=1);

use yii\db\Migration;

final class m001_create_users_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey()->unsigned(),
            'email' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'name' => $this->string(100)->notNull(),
            'status' => "ENUM('active','inactive') NOT NULL DEFAULT 'active'",
            'created_at' => $this->dateTime()->notNull(),
        ]);

        $this->createIndex('idx_users_email', '{{%users}}', 'email');
        $this->createIndex('idx_users_status', '{{%users}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%users}}');
    }
}
