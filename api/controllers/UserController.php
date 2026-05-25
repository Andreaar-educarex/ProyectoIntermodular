<?php

namespace api\controllers;

use yii\rest\Controller;
use yii\web\Response;
use common\models\User;

class UserController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['contentNegotiator'] = [
            'class' => \yii\filters\ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        return $behaviors;
    }

    public function actionList()
    {
        $users = User::find()
            ->orderBy('username')
            ->all();

        $data = [];

        foreach ($users as $user) {
            $data[] = [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'nombre' => $user->nombre,
                'telefono' => $user->telefono,
                'direccion' => $user->direccion,
            ];
        }

        return [
            'status' => 'ok',
            'data' => $data,
        ];
    }

    public function actionView($id)
    {
        $user = User::findOne($id);

        if (!$user) {
            return [
                'status' => 'error',
                'message' => 'Usuario no encontrado',
            ];
        }

        return [
            'status' => 'ok',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'nombre' => $user->nombre,
                'telefono' => $user->telefono,
                'direccion' => $user->direccion,
                'created_at' => $user->created_at,
            ],
        ];
    }
}