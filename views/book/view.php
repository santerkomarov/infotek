<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\components\Access;

/** @var app\models\Book $model */

$this->title = $model->title;
$authors = implode(', ', array_map(fn($a) => $a->full_name, $model->authors));
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>
  <?= Html::a('Назад', ['index'], ['class' => 'btn btn-secondary']) ?>
  <?php if (Access::canAdmin()): ?>
    <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>

    <?= Html::beginForm(['delete', 'id' => $model->id], 'post', ['class' => 'd-inline']) ?>
    <?= Html::submitButton('Удалить', [
        'class' => 'btn btn-danger',
        'data' => [
            'confirm' => 'Вы уверены, что хотите удалить книгу "' . $model->title . '"?',
        ],
    ]) ?>
<?= Html::endForm() ?>
  <?php endif; ?>
</p>

<?php if ($model->coverUrl): ?>
  <p><?= Html::img($model->coverUrl, ['style' => 'max-width:250px;']) ?></p>
<?php endif; ?>

<?= DetailView::widget([
  'model' => $model,
  'attributes' => [
    'id',
    'title',
    'publish_year',
    'isbn',
    'description:ntext',
    [
      'label' => 'Авторы',
      'value' => $authors,
    ],
  ],
]); ?>
