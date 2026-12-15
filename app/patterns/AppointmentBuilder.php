<?php
// PATTERN: Creational - Builder.
// Builds a valid appointment step by step (user, clinic, service, date/time, fee) and refuses to
// produce one that is incomplete, so no half-filled appointment ever reaches the database.
final class AppointmentBuilder {
    private array $d = [];

    public function forUser(int $id): self { $this->d['user_id'] = $id; return $this; }
    public function atClinic(int $id): self { $this->d['clinic_id'] = $id; return $this; }
    public function forService(array $service): self { $this->d['service'] = $service; return $this; }
    public function on(string $date, string $time): self { $this->d['date'] = $date; $this->d['time'] = $time; return $this; }
    public function withFee(float $fee): self { $this->d['fee'] = $fee; return $this; }

    public function build(): array {
        foreach (['user_id', 'clinic_id', 'service', 'date', 'time', 'fee'] as $k) {
            if (!isset($this->d[$k])) throw new InvalidArgumentException("Appointment is missing: $k");
        }
        $this->d['fee'] = min($this->d['fee'], (float)$this->d['service']['price']);   // fee is never more than the price
        return $this->d;
    }
}
