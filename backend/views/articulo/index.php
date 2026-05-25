<?php

use yii\helpers\Html;

$this->title = 'Artículos';
?>

<h1>Catálogo de productos</h1>

<p>
    <?= Html::a(
        'Crear producto',
        ['create'],
        ['class' => 'btn btn-success']
    ) ?>
</p>

<table class="table table-bordered table-striped">

    <tr>
        <th>ID</th>
        <th>Imagen</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Categoría</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($articulos as $articulo): ?>

        <tr>

            <td>
                <?= $articulo->id_producto ?>
            </td>

            <td>

                <?php if ($articulo->imagen): ?>

                    <img
                        src="<?= Yii::getAlias('@web/uploads/' . $articulo->imagen) ?>"
                        width="80"
                        style="border-radius: 8px;"
                    >

                <?php else: ?>

                    Sin imagen

                <?php endif; ?>

            </td>

            <td>
                <?= Html::encode($articulo->nombre) ?>
            </td>

            <td>
                <?= number_format($articulo->precio, 2) ?> €
            </td>

            <td>
                <?= $articulo->categoria
                    ? Html::encode($articulo->categoria->nombre)
                    : 'Sin categoría'
                ?>
            </td>

            <td>

                <?= Html::a(
                    'Ver',
                    ['view', 'id' => $articulo->id_producto],
                    ['class' => 'btn btn-primary btn-sm']
                ) ?>

                <?= Html::a(
                    'Editar',
                    ['update', 'id' => $articulo->id_producto],
                    ['class' => 'btn btn-warning btn-sm']
                ) ?>

                <?= Html::a(
                    'Eliminar',
                    ['delete', 'id' => $articulo->id_producto],
                    [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => [
                            'confirm' => '¿Eliminar producto?',
                            'method' => 'post',
                        ],
                    ]
                ) ?>

            </td>

        </tr>

    <?php endforeach; ?>

</table>