<?php
class Clinic extends Model {
    public static function find(int $id): ?array { return self::row('SELECT * FROM clinics WHERE id = ?', [$id]); }
    public static function count(): int { return (int)self::val('SELECT COUNT(*) FROM clinics'); }
    public static function allWithServiceCount(): array {
        return self::rows('SELECT c.*, (SELECT COUNT(*) FROM services s WHERE s.clinic_id = c.id) svc FROM clinics c ORDER BY c.name');
    }
    public static function forMap(): array {
        $rows = self::rows("SELECT c.id, c.name, c.address, c.latitude, c.longitude, c.phone,
            TIME_FORMAT(c.opening_time, '%l:%i %p') opens, TIME_FORMAT(c.closing_time, '%l:%i %p') closes,
            (SELECT MIN(price) FROM services s WHERE s.clinic_id = c.id) from_price,
            (SELECT ROUND(AVG(rating), 1) FROM reviews r WHERE r.clinic_id = c.id) rating
            FROM clinics c ORDER BY c.name");
        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
            $r['latitude'] = (float)$r['latitude'];
            $r['longitude'] = (float)$r['longitude'];
            $r['from_price'] = $r['from_price'] !== null ? (float)$r['from_price'] : null;
            $r['rating'] = $r['rating'] !== null ? (float)$r['rating'] : null;
        }
        return $rows;
    }
    // Checks clinic input (used by the admin form and the REST API). Returns [cleanValues, errors].
    public static function validate(array $in): array {
        $c = []; $errors = [];
        foreach (['name', 'address', 'phone', 'opening_time', 'closing_time', 'latitude', 'longitude'] as $k) $c[$k] = trim((string)($in[$k] ?? ''));
        if ($c['name'] === '' || $c['address'] === '') $errors['name'] = 'Enter the clinic name and address.';
        if (mb_strlen($c['name']) > 120 || mb_strlen($c['address']) > 255) $errors['name'] = 'Name or address is too long.';
        if ($c['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{7,30}$/', $c['phone'])) $errors['phone'] = 'Enter a valid phone number, or leave it blank.';
        if (!is_numeric($c['latitude']) || abs($c['latitude']) > 90 || !is_numeric($c['longitude']) || abs($c['longitude']) > 180) $errors['location'] = 'Set the clinic location on the map.';
        if (!preg_match('/^\d{2}:\d{2}/', $c['opening_time']) || !preg_match('/^\d{2}:\d{2}/', $c['closing_time']) || substr($c['opening_time'], 0, 5) >= substr($c['closing_time'], 0, 5)) $errors['hours'] = 'Closing time must be after opening time.';
        return [$c, $errors];
    }
    public static function save(array $c, int $id = 0): int {
        $v = [$c['name'], $c['address'], $c['latitude'], $c['longitude'], $c['phone'] ?: null, $c['opening_time'], $c['closing_time']];
        if ($id) {
            self::q('UPDATE clinics SET name=?, address=?, latitude=?, longitude=?, phone=?, opening_time=?, closing_time=? WHERE id=?', [...$v, $id]);
            return $id;
        }
        self::q('INSERT INTO clinics (name, address, latitude, longitude, phone, opening_time, closing_time) VALUES (?,?,?,?,?,?,?)', $v);
        return (int)self::db()->lastInsertId();
    }
    public static function delete(int $id): void { self::q('DELETE FROM clinics WHERE id = ?', [$id]); }
}
