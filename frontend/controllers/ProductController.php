<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use common\models\Articulo;

class ProductController extends BaseController
{
    public function actionIndex()
    {
        $productos = Articulo::find()->all();

        return $this->render('index', [
            'productos' => $productos,
        ]);
    }
}