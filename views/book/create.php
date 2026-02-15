<?php
use yii\helpers\Html;

/** @var app\models\Book $model */
/** @var app\models\Author[] $authors */

$this->title = 'Создать книгу';
?>
<h1><?= Html::encode($this->title) ?></h1>

<?= $this->render('_form', ['model' => $model, 'authors' => $authors]) ?>
