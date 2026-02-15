<?php

namespace app\services;

use app\components\SmsPilotSender;
use app\models\Book;
use app\models\Subscription;
use Yii;

class BookService
{
    public function __construct(private readonly SmsPilotSender $smsSender) {}

    /**
     * Вызывается после успешного сохранения новой книги.
     */
    public function notifyNewBook(Book $book): void
    {
        $authorIds = (new \yii\db\Query())
            ->select('author_id')
            ->from('{{%book_author}}')
            ->where(['book_id' => $book->id])
            ->column();

        if (!$authorIds) {
            return;
        }

        $message = "Новая книга: {$book->title} ({$book->publish_year}). isbn: {$book->isbn}";

        foreach ($authorIds as $authorId) {
            $subs = Subscription::find()->where(['author_id' => (int)$authorId])->all();

            foreach ($subs as $sub) {
                // защита от повторов
                if ($sub->last_notified_book_id !== null && (int)$sub->last_notified_book_id >= (int)$book->id) {
                    continue;
                }

                $ok = $this->smsSender->sendSms($sub->phone, $message);

                if ($ok) {
                    $sub->last_notified_book_id = (int)$book->id;
                    $sub->save(false, ['last_notified_book_id']);
                }
            }
        }
    }

    public static function fromParams(): self
    {
        return new self(SmsPilotSender::fromParams());
    }
}
