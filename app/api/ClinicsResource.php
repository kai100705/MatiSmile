<?php
// /api.php/clinics : anyone with a key can read; only admin keys can create, update or delete.
class ClinicsResource extends ApiResource {
    private function shape(array $c): array {
        return ['id' => (int)$c['id'], 'name' => $c['name'], 'address' => $c['address'], 'phone' => $c['phone'],
            'latitude' => (float)$c['latitude'], 'longitude' => (float)$c['longitude'],
            'opening_time' => substr($c['opening_time'], 0, 5), 'closing_time' => substr($c['closing_time'], 0, 5)];
    }
    private function find(int $id): array { $c = Clinic::find($id); if (!$c) ApiKernel::error(404, 'not_found', 'Clinic not found.'); return $c; }

    public function index(): void { ApiKernel::send(200, array_map([$this, 'shape'], Clinic::allWithServiceCount())); }

    public function show(int $id): void {
        $c = $this->shape($this->find($id));
        $c['services'] = array_map(fn($s) => ['id' => (int)$s['id'], 'name' => $s['name'], 'price' => (float)$s['price'], 'duration_minutes' => (int)$s['duration_minutes']], Service::forClinic($id));
        ApiKernel::send(200, $c);
    }

    public function store(): void {
        $this->requireAdmin();
        [$c, $errors] = Clinic::validate($this->body);
        if ($errors) ApiKernel::error(422, 'validation_failed', 'Some fields are not valid.', $errors);
        $id = Clinic::save($c);
        header('Location: api.php/clinics/' . $id);
        EventDispatcher::dispatch('api.clinic_created', ['user_id' => $this->user['id'], 'clinic' => $id]);
        ApiKernel::send(201, $this->shape(Clinic::find($id)));
    }

    public function update(int $id): void {
        $this->requireAdmin();
        $old = $this->find($id);                                   // PUT and PATCH both merge: send only what changes
        [$c, $errors] = Clinic::validate(array_merge($old, $this->body));
        if ($errors) ApiKernel::error(422, 'validation_failed', 'Some fields are not valid.', $errors);
        Clinic::save($c, $id);
        EventDispatcher::dispatch('api.clinic_updated', ['user_id' => $this->user['id'], 'clinic' => $id]);
        ApiKernel::send(200, $this->shape(Clinic::find($id)));
    }

    public function destroy(int $id): void {
        $this->requireAdmin();
        $this->find($id);
        Clinic::delete($id);
        EventDispatcher::dispatch('api.clinic_deleted', ['user_id' => $this->user['id'], 'clinic' => $id]);
        ApiKernel::send(204);
    }
}
