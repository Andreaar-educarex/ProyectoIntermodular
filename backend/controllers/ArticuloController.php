<?php

namespace backend\controllers;

use Yii;
use common\models\Articulo;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\web\UploadedFile;

class ArticuloController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity->role === 'admin';
                        }
                    ]
                ]
            ]
        ];
    }

    public function actionIndex()
    {
        $articulos = Articulo::find()->all();

        return $this->render('index', [
            'articulos' => $articulos
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id)
        ]);
    }

    public function actionCreate()
    {
        $model = new Articulo();

        if ($model->load(Yii::$app->request->post())) {

            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if ($model->upload() && $model->save()) {

                return $this->redirect([
                    'view',
                    'id' => $model->id_producto
                ]);
            }
        }

        return $this->render('create', [
            'model' => $model
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldImage = $model->imagen;

        if ($model->load(Yii::$app->request->post())) {

            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if (!$model->imageFile) {
                $model->imagen = $oldImage;
            }

            if ($model->upload() && $model->save()) {

                return $this->redirect([
                    'view',
                    'id' => $model->id_producto
                ]);
            }
        }

        return $this->render('update', [
            'model' => $model
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->imagen) {

            $path = Yii::getAlias('@backend/web/uploads/')
            . $model->imagen;

            if (file_exists($path)) {
                unlink($path);
            }
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Articulo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Producto no encontrado.');
    }
}