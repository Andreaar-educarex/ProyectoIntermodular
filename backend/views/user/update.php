<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin();

echo $form->field($model, 'email');
echo $form->field($model, 'status')->dropDownList([
    10 => 'Activo',
    9 => 'Inactivo'
]);

echo Html::submitButton('Guardar', ['class' => 'btn btn-success']);

ActiveForm::end();