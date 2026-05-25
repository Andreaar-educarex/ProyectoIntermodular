<?php

namespace frontend\components;

use Yii;

class Cart
{
    const SESSION_KEY = 'cart';

    public static function getCart()
    {
        return Yii::$app->session->get(self::SESSION_KEY, []);
    }

    public static function add($productId, $quantity = 1)
    {
        $cart = self::getCart();

        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        Yii::$app->session->set(self::SESSION_KEY, $cart);
    }

    public static function remove($productId)
    {
        $cart = self::getCart();

        unset($cart[$productId]);

        Yii::$app->session->set(self::SESSION_KEY, $cart);
    }

    public static function clear()
    {
        Yii::$app->session->remove(self::SESSION_KEY);
    }

    public static function count()
    {
        return array_sum(self::getCart());
    }
}