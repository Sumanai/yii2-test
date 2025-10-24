<?php

use yii\db\Migration;

class m210101_000002_create_book extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'year' => $this->integer()->null(),
            'description' => $this->text()->null(),
            'isbn' => $this->string(20)->null(),
            'cover' => $this->string(255)->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
        $this->createIndex('idx-book-isbn', '{{%book}}', 'isbn', true);
    }
    public function safeDown()
    {
        $this->dropTable('{{%book}}');
    }
}
