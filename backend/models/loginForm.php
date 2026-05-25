<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use common\models\User;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;
    public $verifyCode;


    public function rules()
    {
        return [
            [['username', 'password', 'verifyCode'], 'required'],
            ['rememberMe', 'boolean'],
            [
                'verifyCode',
                'captcha',
                'captchaAction' => 'site/captcha'
            ],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Usuario o contraseña incorrectos.');
            }

            if ($user && $user->status != User::STATUS_ACTIVE) {
                $this->addError($attribute, 'El usuario no está activo.');
            }
        }
    }

    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }

    public function login()
    {
        return $this->validate()
            ? Yii::$app->user->login(
                $this->getUser(),
                $this->rememberMe ? 3600 * 24 * 30 : 0
            )
            : false;
    }
}