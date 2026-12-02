<?php
class Product extends Model {
    private const BASE = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                          FROM products p JOIN categories c ON c.id = p.category_id';

    public static function all(): array {
        return self::rows(self::BASE . ' ORDER BY c.sort_order, p.id');
    }
    public static function find(int $id): ?array {
        return self::row(self::BASE . ' WHERE p.id = ?', [$id]);
    }
    public static function favorites(int $limit = 3): array {
        return self::rows(self::BASE . ' WHERE p.is_favorite = 1 ORDER BY p.id LIMIT ' . (int)$limit);
    }
    public static function related(int $categoryId, int $exceptId, int $limit = 4): array {
        return self::rows(self::BASE . ' WHERE p.category_id = ? AND p.id <> ? ORDER BY p.id LIMIT ' . (int)$limit,
            [$categoryId, $exceptId]);
    }
    public static function startingPrices(): array {
        return self::rows('SELECT c.name, MIN(p.price_reg) AS price
                           FROM categories c JOIN products p ON p.category_id = c.id
                           WHERE c.slug <> "combo" GROUP BY c.id, c.name ORDER BY c.sort_order');
    }
}
