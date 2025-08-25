<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Comment */

$this->title = '更新留言: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => '留言板', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => '留言詳情', 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = '更新';
?>
<div class="comment-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>