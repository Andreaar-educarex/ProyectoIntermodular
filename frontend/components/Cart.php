<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use common\models\User;
use yii\web\NotFoundHttpException;

class UserController extends BaseController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $apiUrl = 'http://localhost:8082/index.php?r=user/list';

        $response = file_get_contents($apiUrl);
        $json = json_decode($response, true);

        $users = $json['data'] ?? [];

        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $users,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => [
                    'id',
                    'username',
                    'email',
                    'role',
                    'status',
                ],
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $apiUrl = "http://localhost:8082/index.php?r=user/view&id={$id}";

        $response = file_get_contents($apiUrl);
        $json = json_decode($response, true);

        if ($json['estado'] !== 'ok') {
            throw new NotFoundHttpException('Usuario no encontrado');
        }

        return $this->render('view', [
            'user' => $json['data'],
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $model->scenario = 'update';

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Usuario actualizado correctamente.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->status == User::STATUS_DELETED) {
            Yii::$app->session->setFlash('info', 'El usuario ya está eliminado.');
            return $this->redirect(['index']);
        }

        $model->status = User::STATUS_DELETED;
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Usuario eliminado correctamente.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException("El usuario con ID $id no existe.");
    }
}