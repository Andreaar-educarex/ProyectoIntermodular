<?php
use kartik\grid\GridView;
use yii\helpers\Html;

echo GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => null,

    'columns' => [
        'id',
        'username',
        'email',
        'nif',

        [
            'attribute' => 'status',
            'value' => function($model) {
                return $model->status == 10 ? 'Activo' : 'Inactivo';
            }
        ],

        [
            'class' => 'yii\grid\ActionColumn'
        ]
    ]
]);