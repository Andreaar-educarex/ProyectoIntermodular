<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $nif;
    public $departamento_id;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This username has already been taken.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This email address has already been taken.'],

            ['password', 'required'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],

            [['nif'], 'required'],
            [['nif'], 'string', 'length' => 9],
            [['nif'], 'match', 'pattern' => '/^\d{8}[A-Za-z]$/', 'message' => 'Formato de NIF incorrecto.'],
            [['nif'], 'validateNif'],

        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

    $user = new User();
    $user->username = $this->username;
    $user->email = $this->email;
    $user->nif = $this->nif;
    $user->departamento_id = $this->departamento_id; 

    $user->setPassword($this->password);
    $user->generateAuthKey();

    $user->status = User::STATUS_ACTIVE;

    return $user->save() ? $user : null; 
    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }

    public function validateNif($attribute, $params)
    {
        $nif = strtoupper($this->$attribute); // Convertir a mayúsculas
        if (!preg_match('/^\d{8}[A-Z]$/', $nif)) {
            $this->addError($attribute, 'Formato de NIF incorrecto.');
            return;
        }

        $numero = (int) substr($nif, 0, 8);
        $letraCorrecta = 'TRWAGMYFPDXBNJZSQVHLCKE'[$numero % 23];

        if ($letraCorrecta !== substr($nif, 8, 1)) {
            $this->addError($attribute, 'NIF inválido.');
        } else {
            $this->$attribute = $nif; // Guardar en mayúsculas
        }
    }
}
