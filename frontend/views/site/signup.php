<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Crear cuenta';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-signup container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        Registro de cliente
                    </h2>

                    <p class="text-muted text-center">
                        Crea tu cuenta para empezar a comprar
                    </p>

                    <?php $form = ActiveForm::begin([
                        'id' => 'form-signup',
                    ]); ?>

                    <?= $form->field($model, 'username')
                        ->textInput(['autofocus' => true, 'placeholder' => 'Usuario']) ?>

                    <?= $form->field($model, 'email')
                        ->input('email', ['placeholder' => 'Correo electrónico']) ?>

                    <?= $form->field($model, 'password')
                        ->passwordInput(['placeholder' => 'Contraseña']) ?>

                    <?= $form->field($model, 'nif')
                        ->textInput(['maxlength' => true, 'placeholder' => 'DNI / NIF']) ?>

                    <div class="d-grid mt-3">
                        <?= Html::submitButton('Registrarse', [
                            'class' => 'btn btn-success btn-lg'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>

    </div>

</div>