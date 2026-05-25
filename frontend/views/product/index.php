<?php

use yii\helpers\Html;

$this->title = 'Catálogo de productos';
?>

<h1>Catálogo</h1>

<div class="row">

<?php foreach ($productos as $producto): ?>

    <div class="col-md-4" style="margin-bottom:20px;">
        <div class="card p-3">

            <h3><?= $producto->nombre ?></h3>

            <p><?= $producto->descripcion ?></p>

            <strong><?= $producto->precio ?> €</strong>

            <br><br>

            <?php if ($producto->imagen): ?>
                <img src="<?= Yii::getAlias('@web/uploads/' . $producto->imagen) ?>"
                     style="width:100%; height:200px; object-fit:cover;">
            <?php endif; ?>

            <br><br>

            <?= Html::a(
                'Añadir al carrito',
                ['/cart/add', 'id' => $producto->id_producto],
                ['class' => 'btn btn-success']
            ) ?>

        </div>
    </div>

<?php endforeach; ?>

</div>