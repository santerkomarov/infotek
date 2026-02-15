<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\LoginForm $model */

$this->title = 'Login';
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>Тестовый логин: <code>admin</code> / <code>admin</code></p>

<?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

<?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
<?= $form->field($model, 'password')->passwordInput() ?>

<div class="form-group">
  <?= Html::submitButton('Login', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
