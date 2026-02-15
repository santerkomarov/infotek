<?php

$params = require __DIR__ . '/params.php';
$localParamsFile = __DIR__ . '/params-local.php';
if (is_file($localParamsFile)) {
    $params = array_merge($params, require $localParamsFile);
}

$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'book-catalog',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@webroot' => dirname(__DIR__) . '/web',
        '@web' => '/',
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => '312a1ec0224e6dec0d941734cecdb7e7221ec9a08cacc76235ed85ec23d2e5ef',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'authManager' => [
            'class' => yii\rbac\PhpManager::class,
            'itemFile' => '@app/rbac/items.php',
            'assignmentFile' => '@app/rbac/assignments.php',
            'ruleFile' => '@app/rbac/rules.php',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', 'info'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',

                'books' => 'book/index',
                'book/create' => 'book/create',
                'book/<id:\d+>' => 'book/view',
                'book/<id:\d+>/update' => 'book/update',
                'book/<id:\d+>/delete' => 'book/delete',

                'authors' => 'author/index',
                'author/create' => 'author/create',
                'author/<id:\d+>' => 'author/view',
                'author/<id:\d+>/update' => 'author/update',
                'author/<id:\d+>/delete' => 'author/delete',
                'author/<id:\d+>/subscribe' => 'author/subscribe',

                'report/top-authors' => 'report/top-authors',
            ],
        ],
        'assetManager' => [
            'appendTimestamp' => true,
            'basePath' => '@webroot/assets',
            'baseUrl'  => '@web/assets',
        ],
        'subscriptionService' => [
            'class' => \app\services\SubscriptionService::class,
        ],
    ],
    'params' => $params,
    'language' => 'ru-RU',
];

// Debug and Gii only in dev.
if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
