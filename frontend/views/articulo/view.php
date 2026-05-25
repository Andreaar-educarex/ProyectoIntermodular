<?php

use yii\helpers\Html;

/** @var $producto common\models\Articulo */

$this->title = $producto->nombre;
?>

<div class="container mt-5">

    <div class="row">

        <div class="col-md-5">

            <?php if ($producto->imagen): ?>
                <img
                    src="<?= Yii::getAlias('@web/uploads/' . $producto->imagen) ?>"
                    class="img-fluid rounded shadow"
                >
            <?php else: ?>
                <div class="bg-light p-5 text-center">Sin imagen</div>
            <?php endif; ?>

        </div>

        <div class="col-md-7">

            <h1><?= Html::encode($producto->nombre) ?></h1>

            <p class="text-muted">
                <?= Html::encode($producto->categoria->nombre ?? '') ?>
            </p>

            <h3 class="text-primary">
                <?= number_format($producto->precio, 2) ?> €
            </h3>

            <p class="mt-3">
                <?= Html::encode($producto->descripcion) ?>
            </p>

            <div class="mt-4">

                <button class="btn btn-success btn-lg">
                    Añadir a la cesta
                </button>

                <?= Html::a('← Volver', ['/articulo/index'], [
                    'class' => 'btn btn-secondary btn-lg'
                ]) ?>

            </div>

        </div>

    </div>

</div>