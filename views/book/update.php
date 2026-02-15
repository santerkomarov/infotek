<?php
use yii\helpers\Html;

/** @var app\models\Book $model */
/** @var app\models\Author[] $authors */

$this->title = 'Редактировать книгу: ' . $model->title;
?>
<h1><?= Html::encode($this->title) ?></h1>

<?= $this->render('_form', ['model' => $model, 'authors' => $authors]) ?>
