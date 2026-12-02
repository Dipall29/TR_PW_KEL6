<?php
class Category extends Model {
    public static function all(): array {
        return self::rows('SELECT * FROM categories ORDER BY sort_order');
    }
}
