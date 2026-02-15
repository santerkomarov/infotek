<?php

namespace app\controllers;

use app\models\Author;
use app\models\Subscription;
use app\models\Book;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\db\Query;

class AuthorController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['index', 'view', 'subscribe'], 'roles' => ['?', '@']],
                    ['allow' => true, 'actions' => ['create', 'update', 'delete'], 'roles' => ['admin']],

                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $dp = new ActiveDataProvider([
            'query' => Author::find()->orderBy(['full_name' => SORT_ASC]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $dp]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findAuthorById($id),
        ]);
    }

    public function actionCreate()
    {
        $author = new Author();

        if ($author->load(Yii::$app->request->post()) && $author->validate() && $author->save()) {
            Yii::$app->session->setFlash('success', 'Автор создан.');
            return $this->redirect(['view', 'id' => $author->id]);
        }

        return $this->render('create', ['model' => $author]);
    }

    public function actionUpdate(int $id)
    {
        $author = $this->findAuthorById($id);

        if ($author->load(Yii::$app->request->post()) && $author->validate() && $author->save()) {
            Yii::$app->session->setFlash('success', 'Автор обновлён.');
            return $this->redirect(['view', 'id' => $author->id]);
        }

        return $this->render('update', ['model' => $author]);
    }

    public function actionDelete(int $id)
    {
        $author = $this->findAuthorById($id);

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $bookIds = (new Query())
                ->select('book_id')
                ->from('{{%book_author}}')
                ->where(['author_id' => $author->id])
                ->column();

            // Удаление связей
            $db->createCommand()
                ->delete('{{%book_author}}', ['author_id' => $author->id])
                ->execute();

            $author->delete();

            // Удаление книг без авторов
            foreach ($bookIds as $bookId) {
                $hasAnyAuthor = (new Query())
                    ->from('{{%book_author}}')
                    ->where(['book_id' => (int)$bookId])
                    ->exists();

                if (!$hasAnyAuthor) {
                    $book = Book::findOne((int)$bookId);
                    if ($book !== null) {
                        $book->delete();
                    }
                }
            }

            $transaction->commit();
            Yii::$app->session->setFlash('success', 'Автор удалён.');
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e, __METHOD__);
            Yii::$app->session->setFlash('error', 'Ошибка удаления автора.');
        }

        return $this->redirect(['index']);
    }

    public function actionSubscribe(int $id)
    {
        $author = $this->findAuthorById($id);
        $smsPilotParams = Yii::$app->params['smspilot'] ?? [];
        $testPhone = $smsPilotParams['testPhone'] ?? '79081234567';
        $testText  = $smsPilotParams['testText'] ?? 'проверка';
        $smsResult = null;

        $subscription = new Subscription([
            'author_id'  => $author->id,
        ]);

        if ($subscription->load(Yii::$app->request->post()) && $subscription->validate()) {

            $service = Yii::$app->subscriptionService;
            $smsResult = $service->subscribeAndSendSms($subscription, $testPhone, $testText);

            Yii::$app->session->setFlash('success', 'Подписка оформлена.');
        }

        return $this->render('subscribe', [
            'author'       => $author,
            'model'        => $subscription,
            'smsResult'    => $smsResult,
            'enteredPhone' => $subscription->phone,
            'sentPhone'    => $testPhone,
        ]);
    }

    private function findAuthorById(int $id): Author
    {
        $author = Author::findOne($id);
        if (!$author) {
            throw new NotFoundHttpException('Автор не найден.');
        }
        return $author;
    }
}
