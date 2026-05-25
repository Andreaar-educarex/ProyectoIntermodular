<?php
use yii\helpers\Html;

$this->title = $model->username;
?>

<h1><?= Html::encode($model->username) ?></h1>

<p>Email: <?= $model->email ?></p>
<p>NIF: <?= $model->nif ?></p>
<p>Status: <?= $model->status ?></p>
<p>Departamento: <?= $model->departamento ? $model->departamento->nombre : '-' ?></p>

<?= Html::a('Actualizar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>