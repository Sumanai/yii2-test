<?php

use yii\db\Migration;

class m210101_000004_create_subscription extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->null(), // если подписан зарегистрированный пользователь
            'email' => $this->string(255)->null(), // если гость
            'created_at' => $this->integer()->notNull(),
        ]);
        $this->addForeignKey('fk-subscription-author', '{{%subscription}}', 'author_id', '{{%author}}', 'id', 'CASCADE');
        // user_id optional FK если есть таблица user
        if (\Yii::$app->db->schema->getTableSchema('{{%user}}', true)) {
            $this->addForeignKey('fk-subscription-user', '{{%subscription}}', 'user_id', '{{%user}}', 'id', 'SET NULL');
            $this->createIndex('idx-subscription-user', '{{%subscription}}', 'user_id');
        }
        $this->createIndex('idx-subscription-author', '{{%subscription}}', 'author_id');
        $this->createIndex('idx-subscription-email_author', '{{%subscription}}', ['email', 'author_id'], true);
    }
    public function safeDown()
    {
        if (\Yii::$app->db->schema->getTableSchema('{{%subscription}}', true)) {
            $this->dropTable('{{%subscription}}');
        }
    }
}
