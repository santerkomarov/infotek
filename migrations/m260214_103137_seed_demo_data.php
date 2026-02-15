<?php

use yii\db\Migration;

class m260214_103137_seed_demo_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // 1) Авторы
        $this->batchInsert('{{%author}}', ['full_name'], [
            ['Л.Толстой'],
            ['Достоевский'],
            ['Чехов А.'],
        ]);

        // 2) Книги (связи с авторами делать вручную на странице редактирования.)
        $now = time();
        $this->batchInsert('{{%book}}', [
            'title', 'publish_year', 'isbn', 'description', 'cover_path', 'created_at', 'updated_at'
        ], [
            ['Война и мир', 1808, 'isbn-001', 'Демо-книга', null, $now, $now],
            ['Преступление и наказание', 1809, 'isbn-002', 'Демо-книга', null, $now, $now],
            ['Вишнёвый сад', 1977, 'isbn-003', 'Демо-книга', null, $now, $now],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return false;
    }
}
