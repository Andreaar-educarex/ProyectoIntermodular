<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Panel de Administración';
?>

<div class="site-index">

    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
        <div class="container-fluid py-4">
            <h1 class="display-5 fw-bold">Panel de Administración</h1>

            <p class="fs-5">
                Bienvenido <?= Yii::$app->user->identity->username ?>
            </p>
        </div>
    </div>

    <div class="row g-4">

        <!-- MI USUARIO -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h3 class="card-title">Mi usuario</h3>

                    <p class="card-text">
                        Ver información de tu perfil.
                    </p>

                    <a href="<?= \yii\helpers\Url::to(['/user/view', 'id' => Yii::$app->user->id]) ?>"
                        class="btn btn-primary">
                            Ver mi usuario
                    </a>
                </div>
            </div>
        </div>

        <!-- DEPARTAMENTOS -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h3 class="card-title">Departamentos</h3>

                    <p class="card-text">
                        Gestión completa de departamentos.
                    </p>

                    <a href="<?= \yii\helpers\Url::to(['/departamento/index']) ?>"
                       class="btn btn-success">
                        Ir a Departamentos
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>