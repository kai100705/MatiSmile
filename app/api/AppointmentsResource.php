<?php
// /api.php/appointments
//   patient key: list/read/create/cancel their own appointments only
//   admin key:   list/read everything, move any appointment through its allowed statuses, delete
class AppointmentsResource extends ApiResource {
    private function find(int $id): array {
        $a = Appointment::find($id);
        // A patient asking for someone else's appointment gets the same 404 as a missing one (no information leak).
        if (!$a || (!$this->isAdmin() && (int)$a['user_id'] !== (int)$this->user['id'])) ApiKernel::error(404, 'not_found', 'Appointment not found.');
        return $a;
    }
    private function shape(array $a): array {
        return ['id' => (int)$a['id'], 'user_id' => (int)$a['user_id'], 'clinic_id' => (int)$a['clinic_id'], 'service_id' => (int)$a['service_id'],
            'date' => $a['appointment_date'], 'time' => substr($a['appointment_time'], 0, 5), 'status' => $a['status'],
            'next_statuses' => AppointmentState::for($a['status'])->next()];
    }

    public function index(): void {
        $rows = Appointment::forApi($this->isAdmin() ? null : (int)$this->user['id']);
        if (isset($_GET['status'])) $rows = array_values(array_filter($rows, fn($r) => $r['status'] === $_GET['status']));
        ApiKernel::send(200, array_map([$this, 'shape'], $rows));
    }
    public function show(int $id): void { ApiKernel::send(200, $this->shape($this->find($id))); }

    public function store(): void {
        if ($this->isAdmin()) ApiKernel::error(403, 'forbidden', 'Admin keys cannot book. Use a patient account key.');
        $b = $this->body; $errors = [];
        foreach (['clinic_id', 'service_id'] as $k) if (!isset($b[$k]) || !ctype_digit((string)$b[$k])) $errors[$k] = 'Required, whole number.';
        if (!isset($b['date']) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$b['date'])) $errors['date'] = 'Required, format YYYY-MM-DD.';
        if (!isset($b['time']) || !preg_match('/^\d{2}:\d{2}$/', (string)$b['time'])) $errors['time'] = 'Required, format HH:MM (24-hour).';
        if ($errors) ApiKernel::error(422, 'validation_failed', 'Some fields are not valid.', $errors);
        $r = BookingFacade::book((int)$this->user['id'], (int)$b['clinic_id'], (int)$b['service_id'], $b['date'], $b['time']);
        if (!$r['ok']) ApiKernel::error(409, 'slot_unavailable', $r['error']);
        header('Location: api.php/appointments/' . $r['id']);
        ApiKernel::send(201, $this->shape(Appointment::find($r['id'])));
    }

    public function update(int $id): void {
        $a = $this->find($id);
        $to = (string)($this->body['status'] ?? '');
        if (!in_array($to, Appointment::STATUSES, true)) ApiKernel::error(422, 'validation_failed', 'Some fields are not valid.', ['status' => 'Use one of: ' . implode(', ', Appointment::STATUSES) . '.']);
        if (!$this->isAdmin() && $to !== 'cancelled') ApiKernel::error(403, 'forbidden', 'Patients can only cancel their own appointments.');
        if (!Appointment::transition($id, $to)) ApiKernel::error(409, 'invalid_transition', "A {$a['status']} appointment cannot become $to.");
        ApiKernel::send(200, $this->shape(Appointment::find($id)));
    }

    public function destroy(int $id): void {
        $this->requireAdmin();
        $this->find($id);
        Appointment::delete($id);
        EventDispatcher::dispatch('api.appointment_deleted', ['user_id' => $this->user['id'], 'appointment' => $id]);
        ApiKernel::send(204);
    }
}
