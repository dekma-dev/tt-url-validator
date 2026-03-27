<?php

use yii\db\Migration;

class m240101_000002_create_click_log_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%click_log}}', [
            'id' => $this->primaryKey(),
            'link_id' => $this->integer()->notNull(),
            'ip' => $this->string(45)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-click_log-link_id', '{{%click_log}}', 'link_id');
        $this->addForeignKey(
            'fk-click_log-link_id',
            '{{%click_log}}',
            'link_id',
            '{{%link}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%click_log}}');
    }
}
