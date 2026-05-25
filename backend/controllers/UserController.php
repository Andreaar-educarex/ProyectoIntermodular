<?php

namespace backend\controllers;

use Yii;
use backend\controllers\ApiController;
use common\models\User;

class UserController extends ApiController
{
    public function actionList()
    {
        $users = User::find()->all();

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
            ]
        ];
    }
}