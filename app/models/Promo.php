<?php
class Promo extends Model {
    public static function active(): array {
        return self::rows('SELECT * FROM promos WHERE is_active = 1 ORDER BY FIELD(type, "combo", "promo", "pengumuman"), id DESC');
    }
}
