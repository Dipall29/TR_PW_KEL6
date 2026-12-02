<?php
abstract class Model {
    protected static function rows(string $sql, array $params = []): array {
        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }
    protected static function row(string $sql, array $params = []): ?array {
        return self::rows($sql, $params)[0] ?? null;
    }
}
