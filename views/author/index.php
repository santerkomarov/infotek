<?php
use yii\grid\GridView;
use yii\helpers\Html;
use app\components\Access;

$this->title = 'Авторы';
?>
<h1><?= Html::encode($this->title) ?></h1>

<?php
if (Access::canAdmin()) {
    echo Html::a('Добавить автора', ['create']);
}

echo GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'id',
        'full_name',
        [
            'class' => 'yii\grid\ActionColumn',
            'template' => Access::canAdmin() ? '{view} {update} {delete}' : '{view}',
        ],
    ],
]);
