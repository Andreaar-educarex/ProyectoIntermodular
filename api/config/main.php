<?php

$params = [];

$db = require __DIR__ . '/../../common/config/main-local.php';

return [
    'id' => 'app-api',

    'basePath' => dirname(__DIR__),

    'controllerNamespace' => 'api\controllers',

    'bootstrap' => ['log'],

    'components' => [
        
        'db' => $db['components']['db'],

        'request' => [
            'cookieValidationKey' => 'api-secret-key',
            'enableCsrfValidation' => false,
            'parsers' => [
            'application/json' => 'yii\web\JsonParser',
            ],
        ],

        'user' => [
            'identityClass' => 'common\models\User',
            'enableSession' => false,
            'enableAutoLogin' => false,
        ],

        'response' => [
            'class' => 'yii\web\Response',
            'format' => yii\web\Response::FORMAT_JSON,
        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],

        'urlManager' => [
            'enablePrettyUrl' => false,
            'showScriptName' => true,
        ],
    ],

    'params' => $params,
];