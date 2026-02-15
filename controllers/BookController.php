<?php

namespace app\controllers;

use app\models\Author;
use app\models\Book;
use app\services\BookService;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class BookController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['index', 'view'], 'roles' => ['?', '@']],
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
            'query' => Book::find()->with('authors')->orderBy(['id' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', [
            'dataProvider' => $dp,
        ]);
    }

    public function actionView(int $id): string
    {
        $book = $this->findBookById($id);

        return $this->render('view', [
            'model' => $book,
        ]);
    }

    public function actionCreate()
    {
        $book = new Book();
        $authors = Author::find()->orderBy(['full_name' => SORT_ASC])->all();

        if ($book->load(Yii::$app->request->post())) {
            $book->coverFile = UploadedFile::getInstance($book, 'coverFile');

            if ($book->validate()) {
                $isNew = $book->getIsNewRecord();

                if ($book->save(false)) {
                    if ($isNew) {
                        BookService::fromParams()->notifyNewBook($book);
                    }

                    $this->trySaveCover($book);

                    Yii::$app->session->setFlash('success', 'Книга создана.');
                    return $this->redirect(['view', 'id' => $book->id]);
                }

                Yii::$app->session->setFlash('error', 'Не удалось сохранить книгу.');
            }
        }

        return $this->render('create', [
            'model' => $book,
            'authors' => $authors,
        ]);
    }

    public function actionUpdate(int $id)
    {
        $book = $this->findBookById($id);
        $authors = Author::find()->orderBy(['full_name' => SORT_ASC])->all();

        $book->authorIds = $book->getAuthors()->select('id')->column();

        if ($book->load(Yii::$app->request->post())) {
            $book->coverFile = UploadedFile::getInstance($book, 'coverFile');

            if ($book->validate()) {
                if ($book->save(false)) {
                    
                    $this->trySaveCover($book);
                    Yii::$app->session->setFlash('success', 'Книга обновлена.');

                    return $this->redirect(['view', 'id' => $book->id]);
                }

                Yii::$app->session->setFlash('error', 'Не удалось сохранить книгу.');
            }
        }

        return $this->render('update', [
            'model' => $book,
            'authors' => $authors,
        ]);
    }

    public function actionDelete(int $id)
    {
        $book = $this->findBookById($id);
        $book->delete();

        Yii::$app->session->setFlash('success', 'Книга удалена.');
        return $this->redirect(['index']);
    }

    private function findBookById(int $id): Book
    {
        $book = Book::find()->with('authors')->where(['id' => $id])->one();
        if ($book === null) {
            throw new NotFoundHttpException('Книга не найдена.');
        }
        return $book;
    }

    /**
     * Создаём папку и сохраняем в /web/uploads/books/{id}/ и сохраняем путь в БД
     */
    private function trySaveCover(Book $book): void
    {
        if ($book->coverFile === null) {
            return;
        }

        $dir = Yii::getAlias('@webroot') . "/uploads/books/{$book->id}";
        \yii\helpers\FileHelper::createDirectory($dir);

        $ext = strtolower($book->coverFile->extension ?: 'jpg');
        $name = 'cover_' . bin2hex(random_bytes(8)) . '.' . $ext;

        $absPath = $dir . '/' . $name;
        if ($book->coverFile->saveAs($absPath)) {
            $book->cover_path = "/uploads/books/{$book->id}/{$name}";
            $book->save(false, ['cover_path']);
        }
    }
}
