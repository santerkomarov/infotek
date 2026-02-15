<?php
use yii\grid\GridView;
use yii\helpers\Html;
use app\components\Access;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Книги';
?>
<h1><?= Html::encode($this->title) ?></h1>

<?php if (Access::canAdmin()): ?>
  <p><?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?></p>
<?php endif; ?>

<?= GridView::widget([
  'dataProvider' => $dataProvider,
  'columns' => [
    'id',
    'title',
    'publish_year',
    'isbn',
    [
      'label' => 'Авторы',
      'value' => function($model) {
          $names = array_map(fn($a) => $a->full_name, $model->authors);
          return implode(', ', $names);
      }
    ],
    [
      'class' => 'yii\grid\ActionColumn',
      'template' => Access::canAdmin() ? '{view} {update} {delete}' : '{view}',
    ],
  ],
]); ?>
