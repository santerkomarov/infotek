<?php

namespace app\assets;

use yii\web\AssetBundle;

final class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',
    ];
    public $depends = [
        'yii\bootstrap5\BootstrapAsset',
        'yii\web\YiiAsset'
    ];
}
