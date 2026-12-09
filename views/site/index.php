<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Product[] $products */

$this->title = 'Каталог';
?>
<h1>Каталог товаров</h1>
<?php if (!$products): ?>
    <p>Товаров пока нет.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($products as $product): ?>
            <div class="card">
                <h3><?= Html::encode($product->name) ?></h3>
                <div><?= Html::encode($product->description) ?></div>
                <div class="price"><?= Yii::$app->formatter->asDecimal($product->price, 0) ?> ₽</div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
