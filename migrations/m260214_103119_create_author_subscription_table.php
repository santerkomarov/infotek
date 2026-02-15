<?php

use yii\db\Migration;

class m260214_103119_create_author_subscription_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author_subscription}}', [
            'id' => $this->primaryKey(),
            'author_id' => $this->integer()->notNull(),
            'phone' => $this->string(20)->notNull(),
            'created_at' => $this->integer()->notNull(),
            //защита от повторных SMS (хранит id последней книги, по которой уже уведомляли)
            'last_notified_book_id' => $this->integer(), 
        ]);

        $this->createIndex('uq_author_subscription_author_phone', '{{%author_subscription}}', ['author_id', 'phone'], true);
        $this->createIndex('idx_author_subscription_author', '{{%author_subscription}}', 'author_id');

        $this->addForeignKey(
            'fk_author_subscription_author',
            '{{%author_subscription}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_author_subscription_author', '{{%author_subscription}}');
        $this->dropTable('{{%author_subscription}}');
    }
}
