<?php

use yii\db\Migration;

class m260214_103030_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'publish_year' => $this->integer()->notNull(),
            'isbn' => $this->string(50)->notNull(),
            'description' => $this->text(),
            'cover_path' => $this->string(500),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('uq_book_isbn', '{{%book}}', 'isbn', true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%book}}');
    }
}
