<?php

namespace app\controllers;

use app\models\Author;
use Yii;
use yii\db\Expression;
use yii\web\Controller;

class ReportController extends Controller
{
    public function actionTopAuthors(): string
    {
        $year = $this->normalizeYear();

        $authors = Author::find()
            ->alias('a')
            ->select([
                'a.id',
                'a.full_name',
                'book_count' => new Expression('COUNT(DISTINCT b.id)'),
            ])
            ->innerJoin('{{%book_author}} ba', 'ba.author_id = a.id')
            ->innerJoin('{{%book}} b', 'b.id = ba.book_id')
            ->andWhere(['b.publish_year' => $year])
            ->groupBy(['a.id', 'a.full_name'])
            ->orderBy(['book_count' => SORT_DESC, 'a.full_name' => SORT_ASC])
            ->limit(10)
            ->asArray()
            ->all();

        return $this->render('top-authors', [
            'year'    => $year,
            'authors' => $authors,
        ]);
    }

    private function normalizeYear(): int
    {
        $currentYear = (int)date('Y');

        $p = Yii::$app->params['yearOfSearching'] ?? [];
        $minYear = (int)($p['minYear'] ?? 1500);
        $maxYear = (int)($p['maxYear'] ?? $currentYear);
    
        $year = (int)Yii::$app->request->get('year', $currentYear);
    
        if ($year < $minYear || $year > $maxYear) {
            Yii::$app->session->setFlash(
                'warning',
                "Некорректный год. Укажите в диапазоне от {$minYear} до {$maxYear}."
            );
            return $currentYear;
        }
    
        return $year;
    }
}
