<?php

use yii\helpers\Html;

$this->title = $model->nombre;
?>

<h1><?= $model->nombre ?></h1>

<p><strong>Descripción:</strong></p>
<p><?= $model->descripcion ?></p>

<p><strong>Precio:</strong> <?= $model->precio ?> €</p>

<p><strong>Imagen:</strong> 
<?php if ($model->imagen): ?>

    <img
        src="<?= Yii::getAlias('@web/uploads/' . $model->imagen) ?>"
        width="300"
    >

<?php endif; ?>

<p><strong>Acabado:</strong> <?= $model->acabado ?></p>

<p><strong>Categoría:</strong> <?= $model->id_categoria ?></p>

<p>
    <?= Html::a('Editar', ['update', 'id' => $model->id_producto], ['class' => 'btn btn-warning']) ?>
</p>