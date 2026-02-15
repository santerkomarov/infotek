<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\Author $author */
/** @var app\models\Subscription $model */

$this->title = 'Подписка на автора: ' . $author->full_name;
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>Введите телефон. SMS отправляется после подписки на автора.</p>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'phone')->textInput(['placeholder' => '8 999 999 99 99']) ?>

<div class="form-group">
    <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
<?php if (!empty($smsResult)): ?>
    <hr>
    <h3>Ответ от SMSPilot</h3>

    <div>
        Введённый телефон: <b><?= Html::encode($enteredPhone) ?></b><br>
        Фактический отправленый телефонн: <b><?= Html::encode($sentPhone) ?></b>
    </div>
    <pre><?= Html::encode(print_r($smsResult['json'] ?? $smsResult, true)) ?></pre>
<?php endif; ?>
