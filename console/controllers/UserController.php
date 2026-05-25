<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use common\models\User;

class UserController extends Controller
{
    public function actionCreate ($username, $email, $password, $nif)
    {
        $user = new User();

        $user->username = $username;
        $user->email = $email;
        $user->setPassword($password);
        $user->generateAuthKey();
        $user->nif = $nif;
        $user->departamento_id = 2;

        $user->status = 10;
        $user->created_at = time();
        $user->updated_at = time();

        if($user->save()){
            echo "Usuario creado correctamente";
        }else{
            print_r($user->errors);
        }
    }
}