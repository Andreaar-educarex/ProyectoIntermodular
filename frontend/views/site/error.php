<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;

$statusCode = $exception->statusCode ?? 500;
?>

<div class="site-error container text-center mt-5">

    <h1 class="display-1 text-danger">
        <?= Html::encode($statusCode) ?>
    </h1>

    <h2 class="mb-3">
        <?= $statusCode == 404 ? 'Página no encontrada' : '' ?>
        <?= $statusCode == 403 ? 'Acceso denegado' : '' ?>
        <?= $statusCode == 500 ? 'Error del servidor' : '' ?>
        <?= !in_array($statusCode, [404,403,500]) ? 'Ha ocurrido un error' : '' ?>
    </h2>

    <p class="text-muted lead">
        <?= nl2br(Html::encode($message)) ?>
    </p>

    <p>
        <?= $statusCode == 403
            ? 'No tienes permisos para acceder a esta sección.'
            : 'Si el problema continúa, vuelve al inicio o intenta más tarde.' ?>
    </p>

    <div class="mt-4">

        <?= Html::a('Volver al inicio', ['/site/index'], [
            'class' => 'btn btn-primary me-2'
        ]) ?>

        <?= Html::a('Ir a la tienda', ['/articulo/index'], [
            'class' => 'btn btn-outline-primary'
        ]) ?>

    </div>

</div>