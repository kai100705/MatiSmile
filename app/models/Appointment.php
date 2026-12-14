<?php
class Appointment extends Model {
    const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    // Rows for the REST API: one user's own appointments, or everyone's when $userId is null (admin).
    public static function forApi(?int $userId): array {
        return self::rows('SELECT id, user_id, clinic_id, service_id, appointment_date, appointment_time, status, created_at FROM appointments'
            . ($userId ? ' WHERE user_id = ?' : '') . ' ORDER BY appointment_date DESC, appointment_time DESC', $userId ? [$userId] : []);
    }

    public static function find(int $id): ?array { return self::row('SELECT * FROM appointments WHERE id = ?', [$id]); }
    public static function owned(int $id, int $userId): ?array { return self::row('SELECT * FROM appointments WHERE id = ? AND user_id = ?', [$id, $userId]); }
    public static function countPending(): int { return (int)self::val("SELECT COUNT(*) FROM appointments WHERE status = 'pending'"); }
    public static function delete(int $id): bool { return self::q('DELETE FROM appointments WHERE id = ?', [$id])->rowCount() > 0; }

    // Moves an appointment to a new status, but only if the State pattern allows it. Returns true when it changed.
    public static function transition(int $id, string $to): bool {
        $a = self::find($id);
        if (!$a || !AppointmentState::for($a['status'])->canMoveTo($to)) return false;
        self::q('UPDATE appointments SET status = ? WHERE id = ?', [$to, $id]);
        EventDispatcher::dispatch('appointment.status_changed', ['appointment' => $id, 'from' => $a['status'], 'to' => $to]);
        return true;
    }

    // Creates the appointment and its unpaid reservation-fee payment together (data comes from AppointmentBuilder).
    // The clinic row is locked first so two people cannot grab the same slot at the same moment.
    // Returns the new id, or 0 when the slot was taken in the meantime.
    public static function create(array $d): int {
        $db = self::db();
        $db->beginTransaction();
        try {
            self::q('SELECT id FROM clinics WHERE id = ? FOR UPDATE', [$d['clinic_id']]);
            $busy = (int)self::val("SELECT COUNT(*) FROM appointments WHERE clinic_id = ? AND appointment_date = ? AND appointment_time = ? AND status IN ('pending','confirmed')",
                [$d['clinic_id'], $d['date'], $d['time']]);
            if ($busy) { $db->rollBack(); return 0; }
            self::q('INSERT INTO appointments (user_id, clinic_id, service_id, appointment_date, appointment_time) VALUES (?,?,?,?,?)',
                [$d['user_id'], $d['clinic_id'], $d['service']['id'], $d['date'], $d['time']]);
            $id = (int)$db->lastInsertId();
            self::q('INSERT INTO payments (appointment_id, amount) VALUES (?,?)', [$id, $d['fee']]);
            $db->commit();
            return $id;
        } catch (Throwable $e) { if ($db->inTransaction()) $db->rollBack(); throw $e; }
    }

    public static function forUser(int $userId): array {
        return self::rows("SELECT a.*, c.name clinic, s.name service, p.status pstatus, p.amount,
            (SELECT COUNT(*) FROM reviews r WHERE r.user_id = a.user_id AND r.clinic_id = a.clinic_id) reviewed
            FROM appointments a JOIN clinics c ON c.id = a.clinic_id JOIN services s ON s.id = a.service_id
            LEFT JOIN payments p ON p.appointment_id = a.id WHERE a.user_id = ?
            ORDER BY a.appointment_date DESC, a.appointment_time DESC", [$userId]);
    }
    public static function upcoming(int $userId): array {
        return self::rows("SELECT a.appointment_date, a.appointment_time, c.name clinic, s.name service, a.status FROM appointments a
            JOIN clinics c ON c.id = a.clinic_id JOIN services s ON s.id = a.service_id
            WHERE a.user_id = ? AND a.appointment_date >= CURDATE() AND a.status IN ('pending','confirmed')
            ORDER BY a.appointment_date, a.appointment_time LIMIT 3", [$userId]);
    }
    public static function all(): array {
        return self::rows("SELECT a.*, u.name uname, u.phone uphone, c.name clinic, s.name service, p.status pstatus FROM appointments a
            JOIN users u ON u.id = a.user_id JOIN clinics c ON c.id = a.clinic_id JOIN services s ON s.id = a.service_id
            LEFT JOIN payments p ON p.appointment_id = a.id ORDER BY a.appointment_date DESC, a.appointment_time DESC");
    }

    // Open "HH:MM" start times for a clinic, service, and date.
    public static function availableSlots(int $clinicId, int $serviceId, string $date): array {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) return [];
        $clinic = Clinic::find($clinicId);
        $svc = Service::find($serviceId, $clinicId);
        if (!$clinic || !$svc) return [];
        $taken = array_column(self::rows("SELECT TIME_FORMAT(appointment_time, '%H:%i') t FROM appointments
            WHERE clinic_id = ? AND appointment_date = ? AND status IN ('pending','confirmed')", [$clinicId, $date]), 't');
        $step = max(15, (int)$svc['duration_minutes']) * 60;
        $at = strtotime("$date {$clinic['opening_time']}");
        $end = strtotime("$date {$clinic['closing_time']}");
        $out = [];
        for (; $at + $step <= $end; $at += $step) {
            if ($at > time() && !in_array(date('H:i', $at), $taken, true)) $out[] = date('H:i', $at);
        }
        return $out;
    }
}
