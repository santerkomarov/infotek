<?php
use yii\helpers\Html;

/** @var app\models\Author $model */
$this->title = 'Создать автора';
?>
<h1><?= Html::encode($this->title) ?></h1>

<?= $this->render('_form', ['model' => $model]) ?>
