<?php
use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $content */

AppAsset::register($this);

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
  <meta charset="<?= Yii::$app->charset ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?= Html::csrfMetaTags() ?>
  <title><?= Html::encode($this->title) ?></title>
  <?php $this->head(); ?>
</head>
<body>
<?php $this->beginBody(); ?>

<?php
NavBar::begin([
    'brandLabel' => 'Каталог книг',
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar navbar-expand-lg navbar-dark bg-dark fixed-top'],
]);

$menuItems = [
    ['label' => 'Книги', 'url' => ['/book/index']],
    ['label' => 'Авторы', 'url' => ['/author/index']],
    ['label' => 'Отчёт ТОП-10', 'url' => ['/report/top-authors']],
];

if (Yii::$app->user->isGuest) {
    $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
} else {
    $menuItems[] = '<li class="nav-item">'
        . Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline'])
        . Html::submitButton(
            'Logout (' . Html::encode(Yii::$app->user->identity->username) . ')',
            ['class' => 'nav-link btn btn-link p-0', 'style' => 'color:#fff;']
        )
        . Html::endForm()
        . '</li>';
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav me-auto mb-2 mb-lg-0'],
    'items' => $menuItems,
]);

NavBar::end();
?>

<div class="container">
    <?= Alert::widget() ?>
    <?= $content ?>
</div>

<?php $this->endBody(); ?>
</body>
</html>
<?php $this->endPage(); ?>
