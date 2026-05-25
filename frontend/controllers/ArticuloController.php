<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use common\models\Articulo;
use yii\web\NotFoundHttpException;

class ArticuloController extends Controller
{
    public function actionIndex()
    {
        $productos = Articulo::find()
            ->with('categoria')
            ->all();

        return $this->render('index', [
            'productos' => $productos
        ]);
    }

    public function actionView($id)
    {
        $producto = Articulo::find()
            ->with('categoria')
            ->where(['id_producto' => $id])
            ->one();

        if (!$producto) {
            throw new NotFoundHttpException('Producto no encontrado');
        }

        return $this->render('view', [
            'producto' => $producto
        ]);
    }
}