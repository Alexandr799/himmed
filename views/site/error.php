<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error" style="text-align: center; padding: 50px 20px;">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-danger">
        <?= nl2br(Html::encode($message)) ?>
    </div>

    <p>
        Запрашиваемая страница не найдена.
    </p>
    <p>
        <a href="/">Вернуться на главную</a> | 
        <a href="/swagger">Swagger UI</a> | 
        <a href="/api/tasks">API</a>
    </p>
</div>

