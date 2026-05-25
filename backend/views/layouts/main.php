<?php

use yii\helpers\Html;
use yii\helpers\Url;
use backend\assets\AdminLteAsset;

AdminLteAsset::register($this);
?>

<?php $this->beginPage() ?>

<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php $this->registerCsrfMetaTags() ?>

    <title><?= Html::encode($this->title ?? 'Panel Admin') ?></title>

    <?php $this->head() ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<?php $this->beginBody() ?>

<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav ml-auto">

            <li class="nav-item">
                <span class="nav-link">
                    <?= Yii::$app->user->isGuest
                        ? 'Invitado'
                        : 'Usuario: ' . Html::encode(Yii::$app->user->identity->username)
                    ?>
                </span>
            </li>

            <li class="nav-item">
                <?php if (!Yii::$app->user->isGuest): ?>
                    <?= Html::beginForm(['/site/logout'], 'post') ?>
                    <?= Html::submitButton(
                        'Salir',
                        ['class' => 'btn btn-link nav-link', 'style' => 'border:0']
                    ) ?>
                    <?= Html::endForm() ?>
                <?php endif; ?>
            </li>

        </ul>

    </nav>

    <!-- CONTENT -->
    <div class="content-wrapper">

        <section class="content pt-3">
            <div class="container-fluid">
                <?= $content ?>
            </div>
        </section>

    </div>

    <!-- FOOTER -->
    <footer class="main-footer text-center">
        <strong>&copy; <?= date('Y') ?> Mi aplicación Yii2</strong>
    </footer>

</div>

<?php $this->endBody() ?>
</body>
</html>

<?php $this->endPage() ?>