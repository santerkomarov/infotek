<?php
use yii\helpers\Html;
use app\components\Access;

/** @var app\models\Author $model */

$this->title = $model->full_name;
$books = $model->books;
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>
  <?= Html::a('Назад', ['index'], ['class' => 'btn btn-secondary']) ?>

  <?php if (!Access::canAdmin()): ?>
    <?= Html::a('Подписаться на автора', ['subscribe', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
  <?php else: ?>
    <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
      'class' => 'btn btn-danger',
      'data' => ['method' => 'post', 'confirm' => 'Точно удалить?']
    ]) ?>
  <?php endif; ?>
</p>

<h3>Книги автора</h3>
<?php if (!$books): ?>
  <div>Пока нет книг.</div>
<?php else: ?>
  <ol>
    <?php foreach ($books as $book): ?>
      <li>
        <?= Html::a(Html::encode($book->title), ['/book/view', 'id' => $book->id]) ?>
        (<?= (int)$book->publish_year ?>)
      </li>
    <?php endforeach; ?>
  </ol>
<?php endif; ?>
