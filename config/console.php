<?php

$params = require __DIR__ . '/params.php';
$localParamsFile = __DIR__ . '/params-local.php';
if (is_file($localParamsFile)) {
    $params = array_merge($params, require $localParamsFile);
}

$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'book-catalog-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'app\commands',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', 'info'],
                ],
            ],
        ],
        'db' => $db,
        'authManager' => [
            'class' => yii\rbac\PhpManager::class,
            'itemFile' => '@app/rbac/items.php',
            'assignmentFile' => '@app/rbac/assignments.php',
            'ruleFile' => '@app/rbac/rules.php',
        ],

    ],
    'params' => $params,
];

return $config;
