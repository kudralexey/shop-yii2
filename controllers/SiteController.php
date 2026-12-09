<?php

namespace app\controllers;

use app\models\Product;
use yii\web\Controller;

class SiteController extends Controller
{
    public function actions()
    {
        return [
            'error' => ['class' => 'yii\web\ErrorAction'],
        ];
    }

    public function actionIndex()
    {
        $products = Product::find()->orderBy(['id' => SORT_ASC])->all();

        return $this->render('index', ['products' => $products]);
    }
}
