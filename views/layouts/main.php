<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $content */

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title ?: 'Магазин') ?></title>
    <?php $this->head() ?>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6f8; color: #222; }
        header { background: #1f2937; color: #fff; padding: 16px 24px; font-size: 20px; }
        main { max-width: 960px; margin: 24px auto; padding: 0 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .card { background: #fff; border-radius: 8px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .card h3 { margin: 0 0 8px; }
        .price { font-weight: bold; margin-top: 12px; }
    </style>
</head>
<body>
<?php $this->beginBody() ?>
<header>Магазин на Yii2</header>
<main><?= $content ?></main>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
