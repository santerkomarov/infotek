<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var app\models\Book $model */
/** @var app\models\Author[] $authors */

$authorItems = ArrayHelper::map($authors, 'id', 'full_name');
?>

<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'publish_year')->input('number') ?>
<?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>
<?= $form->field($model, 'authorIds')->checkboxList($authorItems) ?>
<?= $form->field($model, 'coverFile')->fileInput() ?>

<?php if ($model->coverUrl): ?>
  <div style="margin:10px 0;">
    <div>Текущая обложка:</div>
    <?= Html::img($model->coverUrl, ['style' => 'max-width:200px;']) ?>
  </div>
<?php endif; ?>

<div class="form-group">
  <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
