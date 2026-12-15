<?php
class Service extends Model {
    public static function forClinic(int $clinicId): array { return self::rows('SELECT * FROM services WHERE clinic_id = ? ORDER BY name', [$clinicId]); }
    public static function findById(int $id): ?array { return self::row('SELECT * FROM services WHERE id = ?', [$id]); }
    public static function find(int $id, int $clinicId): ?array { return self::row('SELECT * FROM services WHERE id = ? AND clinic_id = ?', [$id, $clinicId]); }
    // Checks service input (used by the admin page and the REST API). Returns [cleanValues, errors].
    public static function validate(array $in): array {
        $name = trim((string)($in['name'] ?? '')); $price = $in['price'] ?? ''; $dur = $in['duration_minutes'] ?? ($in['duration'] ?? '');
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) $errors['name'] = 'Enter a service name (up to 100 characters).';
        if (!is_numeric($price) || $price < 0 || $price > 1000000) $errors['price'] = 'Enter a price of 0 or more.';
        if (!is_numeric($dur) || (int)$dur < 15 || (int)$dur > 480) $errors['duration_minutes'] = 'Duration must be 15 to 480 minutes.';
        return [['name' => $name, 'price' => (float)$price, 'duration_minutes' => (int)$dur], $errors];
    }
    public static function save(int $clinicId, string $name, float $price, int $minutes, int $id = 0): void {
        if ($id) self::q('UPDATE services SET name=?, price=?, duration_minutes=? WHERE id=? AND clinic_id=?', [$name, $price, $minutes, $id, $clinicId]);
        else self::q('INSERT INTO services (clinic_id, name, price, duration_minutes) VALUES (?,?,?,?)', [$clinicId, $name, $price, $minutes]);
    }
    public static function delete(int $id, int $clinicId): void { self::q('DELETE FROM services WHERE id = ? AND clinic_id = ?', [$id, $clinicId]); }
}
