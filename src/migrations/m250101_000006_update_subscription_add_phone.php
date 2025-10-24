<?php

use yii\db\Migration;

class m250101_000006_update_subscription_add_phone extends Migration
{
    public function safeUp()
    {
        // удалить поле email, если оно есть
        $table = $this->db->schema->getTableSchema('{{%subscription}}', true);
        if (isset($table->columns['email'])) {
            $this->dropColumn('{{%subscription}}', 'email');
        }

        // добавить поле phone
        if (!isset($table->columns['phone'])) {
            $this->addColumn('{{%subscription}}', 'phone', $this->string(20)->null());
            $this->createIndex('idx-subscription-phone', '{{%subscription}}', 'phone');
        }
    }

    public function safeDown()
    {
        $table = $this->db->schema->getTableSchema('{{%subscription}}', true);
        if (isset($table->columns['phone'])) {
            $this->dropColumn('{{%subscription}}', 'phone');
        }
        // вернуть email, если нужно откатить
        $this->addColumn('{{%subscription}}', 'email', $this->string(255)->null());
    }
}
