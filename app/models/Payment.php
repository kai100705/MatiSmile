<?php
class Payment extends Model {
    public static function detail(int $appointmentId, int $userId): ?array {
        return self::row("SELECT a.id, a.appointment_date, a.appointment_time, c.name clinic, s.name service,
            p.id pid, p.amount, p.status pstatus, p.reference_no
            FROM appointments a JOIN clinics c ON c.id = a.clinic_id JOIN services s ON s.id = a.service_id
            JOIN payments p ON p.appointment_id = a.id WHERE a.id = ? AND a.user_id = ? AND a.status <> 'cancelled'", [$appointmentId, $userId]);
    }
    public static function markPaid(int $id, string $method, ?string $ref = null): void {
        self::q("UPDATE payments SET status = 'paid', method = ?, reference_no = COALESCE(?, reference_no) WHERE id = ?", [$method, $ref, $id]);
    }
    public static function setReference(int $id, string $ref): void { self::q('UPDATE payments SET reference_no = ? WHERE id = ?', [$ref, $id]); }
    public static function all(): array {
        return self::rows("SELECT p.*, u.name uname, c.name clinic FROM payments p JOIN appointments a ON a.id = p.appointment_id
            JOIN users u ON u.id = a.user_id JOIN clinics c ON c.id = a.clinic_id ORDER BY p.created_at DESC");
    }
    public static function countPaid(): int { return (int)self::val("SELECT COUNT(*) FROM payments WHERE status = 'paid'"); }
    public static function revenue(): float { return (float)self::val("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid'"); }
}
