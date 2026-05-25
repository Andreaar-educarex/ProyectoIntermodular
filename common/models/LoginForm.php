<?php

namespace common\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private $_user = null;

    public function rules()
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],

            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if ($this->hasErrors()) {
            return;
        }

        $user = $this->getUser();

        if (!$user) {
            $this->addError('username', 'Usuario no encontrado.');
            return;
        }

        if ($user->status != \common\models\User::STATUS_ACTIVE) {
            $this->addError('username', 'Usuario inactivo.');
            return;
        }

        if (!$user->validatePassword($this->password)) {
            $this->addError('password', 'Contraseña incorrecta.');
            return;
        }
    }

    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login(
                $this->getUser(),
                $this->rememberMe ? 3600 * 24 * 30 : 0
            );
        }

        return false;
    }

    protected function getUser()
    {
        if ($this->_user === null) {
            $this->_user = \common\models\User::findByUsername($this->username);
        }

        return $this->_user;
    }
}