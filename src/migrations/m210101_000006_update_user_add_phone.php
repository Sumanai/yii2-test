<?php

use yii\db\Migration;

class m210101_000006_update_user_add_phone extends Migration
{
    public function safeUp()
    {
        $table = $this->db->schema->getTableSchema('{{%user}}', true);
        if ($table && !isset($table->columns['phone'])) {
            $this->addColumn('{{%user}}', 'phone', $this->string(20)->null());
            $this->createIndex('idx-user-phone', '{{%user}}', 'phone', true);
        }
    }

    public function safeDown()
    {
        $table = $this->db->schema->getTableSchema('{{%user}}', true);
        if ($table && isset($table->columns['phone'])) {
            $this->dropColumn('{{%user}}', 'phone');
        }
    }
}
