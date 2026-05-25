<?php

namespace frontend\controllers;

use yii\web\Controller;
use common\models\Articulo;

class ProductoController extends Controller
{
    public function actionIndex()
    {
        $productos = Articulo::find()->all();

        return $this->render('index', [
            'productos' => $productos
        ]);
    }

    public function actionView($id)
    {
        $producto = Articulo::findOne($id);

        if (!$producto) {
            throw new \yii\web\NotFoundHttpException();
        }

        return $this->render('view', [
            'producto' => $producto
        ]);
    }
}