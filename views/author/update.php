<?php
use yii\helpers\Html;

/** @var app\models\Author $model */
$this->title = 'Редактировать автора: ' . $model->full_name;
?>
<h1><?= Html::encode($this->title) ?></h1>

<?= $this->render('_form', ['model' => $model]) ?>
