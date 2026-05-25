<?php

use yii\helpers\Html;

$this->title = 'Inicio';
?>

<div class="site-index">

    <div class="jumbotron text-center bg-light p-5 rounded">

        <h1 class="display-5">Bienvenido a nuestra tienda</h1>

        <p class="lead">
            Descubre nuestros productos, haz tu pedido y recíbelo en casa.
        </p>

        <?php if (Yii::$app->user->isGuest): ?>

            <p>
                <?= Html::a('Iniciar sesión', ['/site/login'], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Registrarse', ['/site/signup'], ['class' => 'btn btn-outline-secondary']) ?>
            </p>

        <?php else: ?>

            <p class="text-success">
                Bienvenido, <strong><?= Html::encode(Yii::$app->user->identity->username) ?></strong>
            </p>

            <p>
                <?= Html::a('Ver productos', ['/articulo/index'], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Mi cesta', ['/cesta/index'], ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::a('Mis pedidos', ['/pedido/index'], ['class' => 'btn btn-outline-secondary']) ?>
            </p>

        <?php endif; ?>

    </div>

    <div class="row mt-5">

        <div class="col-md-4 text-center">
            <h3>Catálogo</h3>
            <p>Explora todos nuestros productos organizados por categorías.</p>
        </div>

        <div class="col-md-4 text-center">
            <h3> Envíos</h3>
            <p>Recibe tus pedidos de forma rápida y segura.</p>
        </div>

        <div class="col-md-4 text-center">
            <h3>Pago seguro</h3>
            <p>Métodos de pago seguros: tarjeta, PayPal y Bizum.</p>
        </div>

    </div>

</div>