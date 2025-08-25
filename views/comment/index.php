<?php

use yii\helpers\Html;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $comments app\models\Comment[] */
/* @var $pagination yii\data\Pagination */

$this->title = '留言板';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="comment-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('新增留言', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php if (empty($comments)): ?>
        <div class="alert alert-info">
            目前沒有任何留言。
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($comments as $comment): ?>
                <div class="col-md-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($comment->name) ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?= Html::encode($comment->email) ?></h6>
                            <p class="card-text"><?= nl2br(Html::encode($comment->content)) ?></p>
                            <small class="text-muted">發表於: <?= $comment->created_at ?></small>
                            <div class="mt-2">
                                <?= Html::a('檢視', ['view', 'id' => $comment->id], ['class' => 'btn btn-primary btn-sm']) ?>
                                <?= Html::a('編輯', ['update', 'id' => $comment->id], ['class' => 'btn btn-warning btn-sm']) ?>
                                <?= Html::a('刪除', ['delete', 'id' => $comment->id], [
                                    'class' => 'btn btn-danger btn-sm',
                                    'data' => [
                                        'confirm' => '確定要刪除這則留言嗎？',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?= LinkPager::widget([
            'pagination' => $pagination,
        ]) ?>
    <?php endif; ?>

</div>