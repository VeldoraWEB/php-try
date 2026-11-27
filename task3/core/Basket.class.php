<?php
class Basket {
    private static $basket = [];

    public static function init(): void {
        if (isset($_COOKIE['eshop'])) {
            self::$basket = json_decode($_COOKIE['eshop'], true) ?: [];
        }
    }

    public static function add(int $id): void {
        if (isset(self::$basket[$id])) {
            self::$basket[$id]++; 
        } else {
            self::$basket[$id] = 1; 
        }
        self::save();
    }

    public static function remove(int $id): void {
        unset(self::$basket[$id]);
        self::save();
    }

    public static function getBasket(): array {
        return self::$basket;
    }

    public static function getCount(): int {
        return array_sum(self::$basket);
    }

    public static function save(): void {
        setcookie('eshop', json_encode(self::$basket), time() + 3600 * 24 * 30, '/');
    }

    public static function clear(): void {
        self::$basket = [];
        self::save();
    }
}