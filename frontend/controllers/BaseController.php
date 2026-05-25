<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use frontend\components\UserStatusFilter;

class BaseController extends Controller
{
    public function behaviors()
    {
        return [
            'userStatus' => [
                'class' => UserStatusFilter::class,
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (!Yii::$app->user->isGuest) {

            $user = Yii::$app->user->identity;

            if ($user->status != \common\models\User::STATUS_ACTIVE) {

                Yii::$app->user->logout();

                Yii::$app->session->setFlash(
                    'error',
                    'Su cuenta ya no está activa.'
                );

                Yii::$app->response->redirect(['site/login'])->send();

                return false;
            }
        }

        return true;
    }
}