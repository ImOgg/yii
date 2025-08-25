<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Comment */

$this->title = '留言詳情';
$this->params['breadcrumbs'][] = ['label' => '留言板', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="comment-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('編輯', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('刪除', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => '確定要刪除這則留言嗎？',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('回到列表', ['index'], ['class' => 'btn btn-secondary']) ?>
    </p>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><?= Html::encode($model->name) ?></h5>
            <h6 class="card-subtitle mb-2 text-muted"><?= Html::encode($model->email) ?></h6>
            <p class="card-text"><?= nl2br(Html::encode($model->content)) ?></p>
            <small class="text-muted">
                發表於: <?= $model->created_at ?>
                <?php if ($model->updated_at !== $model->created_at): ?>
                    <br>最後更新: <?= $model->updated_at ?>
                <?php endif; ?>
            </small>
        </div>
    </div>

</div>