<?php
// Base model: small database helpers used by every model.
abstract class Model {
    protected static function db(): PDO { return Database::get(); }
    protected static function q(string $sql, array $p = []): PDOStatement { $s = self::db()->prepare($sql); $s->execute($p); return $s; }
    protected static function rows(string $sql, array $p = []): array { return self::q($sql, $p)->fetchAll(); }
    protected static function row(string $sql, array $p = []): ?array { return self::q($sql, $p)->fetch() ?: null; }
    protected static function val(string $sql, array $p = []) { return self::q($sql, $p)->fetchColumn(); }
}
