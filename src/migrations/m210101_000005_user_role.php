<?php

use yii\db\Migration;

class m210101_000005_user_role extends Migration
{
    public function safeUp()
    {
        if (\Yii::$app->db->schema->getTableSchema('{{%user}}', true)) {
            $this->addColumn('{{%user}}', 'role', $this->string(32)->notNull()->defaultValue('user'));
            $this->createIndex('idx-user-role', '{{%user}}', 'role');
        }
    }
    public function safeDown()
    {
        if (\Yii::$app->db->schema->getTableSchema('{{%user}}', true)) {
            $this->dropColumn('{{%user}}', 'role');
        }
    }
}
