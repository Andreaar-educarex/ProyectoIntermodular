<?php

use yii\helpers\Html;

/** @var $productos common\models\Articulo[] */

$this->title = 'Tienda';
?>

<div class="container mt-4">

    <h1 class="mb-4">Catálogo de productos</h1>

    <div class="row">

        <?php foreach ($productos as $producto): ?>

            <div class="col-md-3 mb-4">

                <div class="card h-100 shadow-sm">

                    <?php if ($producto->imagen): ?>
                        <img
                            src="<?= Yii::getAlias('@web/uploads/' . $producto->imagen) ?>"
                            class="card-img-top"
                            style="height:200px; object-fit:cover;"
                        >
                    <?php else: ?>
                        <div class="bg-light text-center p-5">Sin imagen</div>
                    <?php endif; ?>

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= Html::encode($producto->nombre) ?>
                        </h5>

                        <p class="text-muted small">
                            <?= Html::encode($producto->categoria->nombre ?? 'Sin categoría') ?>
                        </p>

                        <p class="fw-bold text-primary">
                            <?= number_format($producto->precio, 2) ?> €
                        </p>

                        <div class="d-grid gap-2">

                            <?= Html::a('Ver producto', [
                                'view',
                                'id' => $producto->id_producto
                            ], [
                                'class' => 'btn btn-outline-primary btn-sm'
                            ]) ?>

                            <?= Html::a('Añadir a cesta', [
                                '#'
                            ], [
                                'class' => 'btn btn-success btn-sm'
                            ]) ?>

                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>