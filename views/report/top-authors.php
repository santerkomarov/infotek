<?php
use yii\helpers\Html;

/** @var int $year */
/** @var int $minYear */
/** @var int $maxYear */
/** @var array $authors */

$this->title = 'ТОП-10 авторов за год';
?>
<h1><?= Html::encode($this->title) ?></h1>

<form method="get" action="">
  <label>Год:</label>
  <input type="number" name="year" value="<?= $year ?>">
  <button type="submit" class="btn btn-primary">Показать</button>
</form>

<hr>

<?php if (!$authors): ?>
  <div>Нет данных за <?= (int)$year ?>.</div>
<?php else: ?>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Автор</th>
        <th>Кол-во книг</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($authors as $i => $author): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= Html::a(Html::encode($author['full_name']), ['/author/view', 'id' => $author['id']]) ?></td>
          <td><?= (int)$author['book_count'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
