<?php

namespace app\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Book extends ActiveRecord
{
    /** @var int[] */
    public array $authorIds = [];

    /** @var mixed */
    public $coverFile = null;

    public static function tableName(): string
    {
        return '{{%book}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'publish_year', 'isbn', 'authorIds'], 'required'],
            [['description'], 'string'],
            [['publish_year'], 'integer', 'min' => 1800, 'max' => 2026],

            [['isbn'], 'string', 'max' => 50],
            [['isbn'], 'unique'],

            [['title'], 'string', 'max' => 255],
            [['cover_path'], 'string', 'max' => 500],

            [['authorIds'], 'each', 'rule' => ['integer']],

            [['coverFile'], 'file',
                'skipOnEmpty' => true,
                'extensions' => ['png', 'jpg', 'jpeg', 'webp'],
                'maxSize' => 3 * 1024 * 1024,
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Название книги',
            'publish_year' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'isbn',
            'cover_path' => 'Обложка (путь)',
            'coverFile' => 'Обложка (файл)',
            'authorIds' => 'Авторы',
        ];
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    public function getCoverUrl(): ?string
    {
        return $this->cover_path ? Yii::getAlias('@web') . $this->cover_path : null;
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $now = time();

        if ($insert) {
            $this->created_at = $now;
        }
        $this->updated_at = $now;

        return true;
    }

    public function afterSave($insert, $changedAttributes): void
    {
        parent::afterSave($insert, $changedAttributes);

        // Пересобираем связи книга-автор
        Yii::$app->db->createCommand()
            ->delete('{{%book_author}}', ['book_id' => $this->id])
            ->execute();

        if (!$this->authorIds) {
            return;
        }

        $rows = [];
        foreach ($this->authorIds as $authorId) {
            $rows[] = [$this->id, (int)$authorId];
        }

        Yii::$app->db->createCommand()
            ->batchInsert('{{%book_author}}', ['book_id', 'author_id'], $rows)
            ->execute();
    }

    /**
     * Удаляем связи с авторами и обложку и папку для её хранения при удалении книги.
     */
    public function afterDelete(): void
    {
        parent::afterDelete();

        Yii::$app->db->createCommand()
            ->delete('{{%book_author}}', ['book_id' => $this->id])
            ->execute();

        if ($this->cover_path) {
            $absoluteCoverPath = Yii::getAlias('@webroot') . $this->cover_path;

            @unlink($absoluteCoverPath);

            $bookUploadDir = dirname($absoluteCoverPath);
            @rmdir($bookUploadDir);
        }
    }
}
