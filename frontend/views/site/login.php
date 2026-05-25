<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Iniciar sesión';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-login container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        Acceder a la tienda
                    </h2>

                    <p class="text-muted text-center">
                        Introduce tus credenciales para continuar
                    </p>

                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                    ]); ?>

                    <?= $form->field($model, 'username')
                        ->textInput([
                            'autofocus' => true,
                            'placeholder' => 'Usuario o email'
                        ]) ?>

                    <?= $form->field($model, 'password')
                        ->passwordInput([
                            'placeholder' => 'Contraseña'
                        ]) ?>

                    <?= $form->field($model, 'rememberMe')->checkbox() ?>

                    <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                        'captchaAction' => 'site/captcha',
                        'template' => '
                            <div class="row align-items-center">
                                <div class="col-4">{image}</div>
                                <div class="col-8">{input}</div>
                            </div>
                        ',
                    ]) ?>

                    <div class="d-grid mt-3">
                        <?= Html::submitButton('Entrar', [
                            'class' => 'btn btn-primary btn-lg'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>

    </div>

</div>