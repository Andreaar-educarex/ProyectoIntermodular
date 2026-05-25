<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use yii\web\UnauthorizedHttpException;
use common\models\User;

class UserController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['contentNegotiator']['formats']['application/json']
            = Response::FORMAT_JSON;

        return $behaviors;
    }

    /**
     * Autenticación por headers
     */
    private function authenticate()
    {
        $username = Yii::$app->request->headers->get('username');
        $password = Yii::$app->request->headers->get('password');

        if (!$username || !$password) {
            throw new UnauthorizedHttpException('Faltan credenciales');
        }

        $user = User::findByUsername($username);

        if (!$user || !$user->validatePassword($password)) {
            throw new UnauthorizedHttpException('Credenciales incorrectas');
        }

        return $user;
    }

    /**
     * GET api/user/list
     */
    public function actionList()
    {
        $this->authenticate();

        $users = User::find()
            ->orderBy(['username' => SORT_ASC])
            ->all();

        return [
            'status' => 'ok',
            'error' => null,
            'data' => $users,
        ];
    }

    /**
     * GET api/user/view?id=1
     */
    public function actionView($id)
    {
        $this->authenticate();

        $user = User::findOne($id);

        if (!$user) {
            return [
                'status' => 'error',
                'error' => 'Usuario no encontrado',
                'data' => null,
            ];
        }

        return [
            'status' => 'ok',
            'error' => null,
            'data' => $user,
        ];
    }
}