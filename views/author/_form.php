<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\Author $model */
?>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'full_name')->textInput(['maxlength' => true]) ?>

<div class="form-group">
  <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
